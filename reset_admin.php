
<?php
require_once "db_connect.php";

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (username, password) VALUES (?, ?)"
);

$stmt->bind_param("ss", $username, $password);

if ($stmt->execute()) {
    echo "Admin account successfully created!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
