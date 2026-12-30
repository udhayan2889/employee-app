<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/csrf.php';
verify_csrf();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid employee ID.');
}
$stmt = db()->prepare('DELETE FROM employees WHERE id = :id');
$stmt->execute(['id' => $id]);
header('Location: index.php?deleted=1');
exit;
