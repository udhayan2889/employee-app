<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/csrf.php';

$errors = [];
$name = $email = $department = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $department = trim($_POST['department'] ?? '');

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if ($department === '') $errors[] = 'Department is required.';

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO employees (name, email, department) VALUES (:name, :email, :department)');
        $stmt->execute(['name' => $name, 'email' => $email, 'department' => $department]);
        header('Location: index.php?saved=1');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Add employee</title><link rel="stylesheet" href="style.css"></head>
<body>
<main class="container narrow">
  <a class="back" href="index.php">← Back to employees</a>
  <section class="panel form-panel">
    <p class="eyebrow">New record</p><h1>Add employee</h1>
    <?php foreach ($errors as $error): ?><div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endforeach; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
      <label>Name<input name="name" maxlength="100" required value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"></label>
      <label>Email<input type="email" name="email" maxlength="190" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"></label>
      <label>Department<input name="department" maxlength="100" required value="<?= htmlspecialchars($department, ENT_QUOTES, 'UTF-8') ?>"></label>
      <button class="button" type="submit">Save employee</button>
    </form>
  </section>
</main>
</body>
</html>
