<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';

requireRole('teacher');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['form_type'] ?? '') === 'attendance') {
        $stmt = db()->prepare('INSERT INTO attendance (student_id, attendance_date, status, taken_by) VALUES (:student_id, :date, :status, :teacher_id) ON DUPLICATE KEY UPDATE status = VALUES(status), taken_by = VALUES(taken_by)');
        foreach ($_POST['status'] ?? [] as $studentId => $status) {
            $stmt->execute([
                'student_id' => (int) $studentId,
                'date' => $_POST['attendance_date'] ?? date('Y-m-d'),
                'status' => $status,
                'teacher_id' => user()['id'],
            ]);
        }
        header('Location: /dashboards/teacher.php?msg=Attendance+saved');
        exit;
    }

    if (($_POST['form_type'] ?? '') === 'result') {
        $stmt = db()->prepare('INSERT INTO results (student_id, term, session, subject, score, teacher_remark, recorded_by, admin_approved) VALUES (:student_id, :term, :session, :subject, :score, :remark, :teacher_id, 0)');
        $stmt->execute([
            'student_id' => (int) $_POST['student_id'],
            'term' => $_POST['term'],
            'session' => $_POST['session'],
            'subject' => $_POST['subject'],
            'score' => (int) $_POST['score'],
            'remark' => $_POST['teacher_remark'] ?? '',
            'teacher_id' => user()['id'],
        ]);
        header('Location: /dashboards/teacher.php?msg=Result+recorded+awaiting+admin+approval');
        exit;
    }
}

$students = db()->query('SELECT * FROM students ORDER BY class_name, name')->fetchAll();

renderHeader('Teacher Dashboard');
?>
<section class="grid cols-2">
  <article class="card">
    <h2>Take Attendance</h2>
    <?php flash($_GET['msg'] ?? null, 'success'); ?>
    <form method="post" class="stack">
      <input type="hidden" name="form_type" value="attendance">
      <label>Date <input type="date" name="attendance_date" value="<?= date('Y-m-d') ?>"></label>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Student</th><th>Class</th><th>Status</th></tr></thead>
          <tbody>
          <?php foreach ($students as $student): ?>
            <tr>
              <td><?= htmlspecialchars($student['name']) ?></td>
              <td><?= htmlspecialchars($student['class_name']) ?></td>
              <td>
                <select name="status[<?= (int) $student['id'] ?>]">
                  <option value="present">Present</option>
                  <option value="absent">Absent</option>
                  <option value="late">Late</option>
                </select>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <button class="btn" type="submit">Save Attendance</button>
    </form>
  </article>

  <article class="card">
    <h2>Record Student Result</h2>
    <form method="post" class="stack">
      <input type="hidden" name="form_type" value="result">
      <label>Student
        <select name="student_id" required>
          <?php foreach ($students as $student): ?>
            <option value="<?= (int) $student['id'] ?>"><?= htmlspecialchars($student['name'] . ' - ' . $student['class_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Term <input name="term" required placeholder="First Term"></label>
      <label>Session <input name="session" required placeholder="2025/2026"></label>
      <label>Subject <input name="subject" required></label>
      <label>Score <input type="number" min="0" max="100" name="score" required></label>
      <label>Remark <textarea name="teacher_remark" rows="3"></textarea></label>
      <button class="btn" type="submit">Submit Result</button>
    </form>
  </article>
</section>
<?php renderFooter(); ?>
