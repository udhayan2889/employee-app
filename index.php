<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/csrf.php';

$stmt = db()->query("SELECT id, name, email, department, created_at FROM employees ORDER BY id DESC");
$employees = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Employee Manager</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
  <header>
    <div><p class="eyebrow">PHP + MySQL Demo</p><h1>Employee Manager</h1><p class="muted">A small CRUD application for Azure App Service practice.</p></div>
    <a class="button" href="add.php">+ Add employee</a>
  </header>
  <?php if (!empty($_GET['saved'])): ?><div class="notice">Employee saved successfully.</div><?php endif; ?>
  <?php if (!empty($_GET['deleted'])): ?><div class="notice">Employee deleted successfully.</div><?php endif; ?>
  <section class="panel">
    <div class="panel-heading"><h2>Employees</h2><span><?= count($employees) ?> total</span></div>
    <?php if (!$employees): ?>
      <p class="empty">No employees yet. Select “Add employee” to create the first record.</p>
    <?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($employees as $employee): ?>
        <tr>
          <td><?= (int)$employee['id'] ?></td>
          <td><?= htmlspecialchars($employee['name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($employee['email'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($employee['department'], ENT_QUOTES, 'UTF-8') ?></td>
          <td>
            <a class="link-danger" href="delete.php?id=<?= (int)$employee['id'] ?>&token=<?= urlencode(csrf_token()) ?>" onclick="return confirm('Delete this employee?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </section>
  <footer>Employee Manager · PHP PDO · MySQL</footer>
</main>
</body>
</html>
