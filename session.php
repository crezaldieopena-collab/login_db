<?php

function startApplicationSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    // The XAMPP session directory may not be writable by the PHP process.
    // Keep session files in a private system temp directory instead.
    $sessionPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'login_db_sessions';
    if (!is_dir($sessionPath)) {
        @mkdir($sessionPath, 0700, true);
    }

    if (is_dir($sessionPath) && is_writable($sessionPath)) {
        session_save_path($sessionPath);
    }

    session_start();
}

startApplicationSession();
