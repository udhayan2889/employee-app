<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $provided = $_POST['csrf_token'] ?? $_GET['token'] ?? '';
    if (!is_string($provided) || !hash_equals(csrf_token(), $provided)) {
        http_response_code(403);
        exit('Invalid request token.');
    }
}
