
<?php
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header('Location: login.html?error=' . urlencode('Please enter both username and password.'));
    exit;
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = new mysqli('localhost', 'root', '', 'login_db', 3306);
    $conn->set_charset('utf8mb4');

    $stmt = $conn->prepare(
        'SELECT id, username, password FROM users WHERE username = ?'
    );

    $stmt->bind_param('s', $username);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    $valid = false;

    if ($user) {
        $valid = password_verify($password, $user['password']);

        // Support old MD5 demo passwords
        if (!$valid && preg_match('/^[a-f0-9]{32}$/i', $user['password'])) {
            $valid = hash_equals(
                strtolower($user['password']),
                md5($password)
            );

            if ($valid) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);

                $update = $conn->prepare(
                    'UPDATE users SET password = ? WHERE id = ?'
                );
                $update->bind_param('si', $newHash, $user['id']);
                $update->execute();
                $update->close();
            }
        }
    }

    $conn->close();

    if ($valid) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: welcome.php');
        exit;
    }

    header('Location: login.html?error=' . urlencode('Invalid username or password.'));
    exit;

} catch (Throwable $e) {
    error_log('Login error: ' . $e->getMessage());

    header('Location: login.html?error=' . urlencode('Unable to sign in. Check your database.'));
    exit;
}
