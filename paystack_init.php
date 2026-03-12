<?php

declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config.php';

requireRole('parent');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /dashboards/parent.php');
    exit;
}

$studentId = (int) ($_POST['student_id'] ?? 0);
$purpose = trim($_POST['purpose'] ?? 'School Fees');
$amountKobo = ((int) ($_POST['amount_naira'] ?? 0)) * 100;
$parent = user();
$reference = 'PHIA_' . strtoupper(bin2hex(random_bytes(6)));

$stmt = db()->prepare('INSERT INTO payments (parent_id, student_id, reference, amount, purpose, status) VALUES (:parent_id, :student_id, :reference, :amount, :purpose, :status)');
$stmt->execute([
    'parent_id' => $parent['id'],
    'student_id' => $studentId,
    'reference' => $reference,
    'amount' => $amountKobo,
    'purpose' => $purpose,
    'status' => 'pending',
]);

$payload = [
    'email' => $parent['email'],
    'amount' => $amountKobo,
    'reference' => $reference,
    'callback_url' => rtrim(envValue('APP_URL', 'http://localhost:8000'), '/') . '/paystack_callback.php',
    'metadata' => [
        'student_id' => $studentId,
        'purpose' => $purpose,
        'parent_id' => $parent['id'],
    ],
];

$ch = curl_init('https://api.paystack.co/transaction/initialize');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . envValue('PAYSTACK_SECRET_KEY', ''),
        'Content-Type: application/json',
    ],
    CURLOPT_POSTFIELDS => json_encode($payload),
]);

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode((string) $response, true);
if ($status >= 200 && $status < 300 && !empty($data['data']['authorization_url'])) {
    header('Location: ' . $data['data']['authorization_url']);
    exit;
}

header('Location: /dashboards/parent.php?msg=Unable+to+initialize+payment');
