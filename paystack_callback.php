<?php

declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/config.php';

$reference = $_GET['reference'] ?? '';
if ($reference === '') {
    header('Location: /dashboards/parent.php?msg=Missing+payment+reference');
    exit;
}

$ch = curl_init('https://api.paystack.co/transaction/verify/' . urlencode($reference));
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . envValue('PAYSTACK_SECRET_KEY', '')],
]);
$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode((string) $response, true);
$isSuccess = $status >= 200 && $status < 300 && (($data['data']['status'] ?? '') === 'success');

$stmt = db()->prepare('UPDATE payments SET status = :status, paid_at = NOW(), metadata = :metadata WHERE reference = :reference');
$stmt->execute([
    'status' => $isSuccess ? 'success' : 'failed',
    'metadata' => json_encode($data),
    'reference' => $reference,
]);

header('Location: /dashboards/parent.php?msg=' . ($isSuccess ? 'Payment+successful' : 'Payment+verification+failed'));
