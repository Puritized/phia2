<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';

requireRole('parent');

$parentId = user()['id'];
$studentsStmt = db()->prepare('SELECT * FROM students WHERE parent_user_id = :pid');
$studentsStmt->execute(['pid' => $parentId]);
$children = $studentsStmt->fetchAll();
$childIds = array_column($children, 'id');

$results = [];
$payments = [];
if ($childIds) {
    $in = implode(',', array_map('intval', $childIds));
    $results = db()->query("SELECT r.*, s.name AS student_name FROM results r JOIN students s ON s.id = r.student_id WHERE r.admin_approved = 1 AND r.student_id IN ($in) ORDER BY r.created_at DESC")->fetchAll();
    $payments = db()->query("SELECT p.*, s.name AS student_name FROM payments p JOIN students s ON s.id = p.student_id WHERE p.parent_id = {$parentId} ORDER BY p.created_at DESC")->fetchAll();
}

renderHeader('Parent Dashboard');
?>
<section class="grid cols-2">
  <article class="card">
    <h2>Approved Results</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Student</th><th>Subject</th><th>Score</th><th>Term</th><th>Admin Remark</th></tr></thead>
        <tbody>
        <?php foreach ($results as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['student_name']) ?></td>
            <td><?= htmlspecialchars($r['subject']) ?></td>
            <td><?= (int) $r['score'] ?></td>
            <td><?= htmlspecialchars($r['term'] . ' ' . $r['session']) ?></td>
            <td><?= htmlspecialchars((string) $r['admin_remark']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </article>

  <article class="card">
    <h2>Make School Payment</h2>
    <?php flash($_GET['msg'] ?? null, 'success'); ?>
    <form method="post" action="/paystack_init.php" class="stack">
      <label>Child
        <select name="student_id" required>
          <?php foreach ($children as $child): ?>
            <option value="<?= (int) $child['id'] ?>"><?= htmlspecialchars($child['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Purpose
        <select name="purpose">
          <option value="School Fees">School Fees</option>
          <option value="PTA Dues">PTA Dues</option>
          <option value="Bus Fee">Bus Fee</option>
          <option value="Other Payment">Other Payment</option>
        </select>
      </label>
      <label>Amount (NGN) <input type="number" min="100" name="amount_naira" required></label>
      <button class="btn" type="submit">Pay with Paystack</button>
    </form>

    <h3>Payment History</h3>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Student</th><th>Purpose</th><th>Amount</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($payments as $p): ?>
          <tr>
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
