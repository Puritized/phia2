<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';

requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['result_id'])) {
    $stmt = db()->prepare('UPDATE results SET admin_approved = :approved, admin_remark = :remark, approved_by = :admin_id WHERE id = :id');
    $stmt->execute([
        'approved' => isset($_POST['approve']) ? 1 : 0,
        'remark' => $_POST['admin_remark'] ?? '',
        'admin_id' => user()['id'],
        'id' => (int) $_POST['result_id'],
    ]);
    header('Location: /dashboards/admin.php?msg=Result+updated');
    exit;
}

$pending = db()->query('SELECT r.*, s.name AS student_name, s.class_name FROM results r JOIN students s ON s.id = r.student_id ORDER BY r.created_at DESC')->fetchAll();
$payments = db()->query('SELECT p.*, s.name AS student_name, u.name AS parent_name FROM payments p JOIN students s ON s.id = p.student_id JOIN users u ON u.id = p.parent_id ORDER BY p.created_at DESC LIMIT 20')->fetchAll();

renderHeader('Admin Dashboard');
?>
<section class="grid cols-2">
  <article class="card">
    <h2>Result Approval Queue</h2>
    <?php flash($_GET['msg'] ?? null, 'success'); ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Student</th><th>Class</th><th>Subject</th><th>Score</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($pending as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row['student_name']) ?></td>
            <td><?= htmlspecialchars($row['class_name']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= (int) $row['score'] ?></td>
            <td><?= $row['admin_approved'] ? 'Approved' : 'Pending' ?></td>
            <td>
              <form method="post" class="inline-form">
                <input type="hidden" name="result_id" value="<?= (int) $row['id'] ?>">
                <input type="text" name="admin_remark" placeholder="Admin remark" value="<?= htmlspecialchars((string) $row['admin_remark']) ?>">
                <label><input type="checkbox" name="approve" <?= $row['admin_approved'] ? 'checked' : '' ?>> Approve</label>
                <button class="btn sm" type="submit">Save</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>

  <article class="card">
    <h2>Recent Parent Payments</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Parent</th><th>Student</th><th>Purpose</th><th>Amount</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($payments as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['parent_name']) ?></td>
            <td><?= htmlspecialchars($p['student_name']) ?></td>
            <td><?= htmlspecialchars($p['purpose']) ?></td>
            <td>₦<?= number_format(((int) $p['amount']) / 100, 2) ?></td>
            <td><span class="badge <?= htmlspecialchars($p['status']) ?>"><?= htmlspecialchars($p['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>
</section>
<?php renderFooter(); ?>
