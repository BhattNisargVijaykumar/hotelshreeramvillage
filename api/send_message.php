<?php
/**
 * API Endpoint: Contact Message Submission
 * Stores visitor inquiries into MySQL table `contact_messages`.
 */

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../config/db.php';

$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!is_array($input)) {
    $input = $_POST;
}

$name    = trim((string)($input['name'] ?? ''));
$phone   = trim((string)($input['phone'] ?? ''));
$message = trim((string)($input['message'] ?? ''));

if ($name === '' || $phone === '' || $message === '') {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Please fill in your name, phone, and message. (કૃપા કરીને નામ, ફોન અને મેસેજ ભરો.)',
    ]);
    exit;
}

$dbError = null;
$pdo = getDbConnection($dbError);

if (!$pdo) {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'message' => 'Database not connected. Please import database/shreeramvillage.sql in phpMyAdmin.',
        'debug'   => $dbError,
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO contact_messages (name, phone, message) VALUES (:name, :phone, :message)');
    $stmt->execute([
        ':name'    => $name,
        ':phone'   => $phone,
        ':message' => $message,
    ]);

    echo json_encode([
        'success'    => true,
        'message'    => 'Thank you! Your message has been sent to Hotel Shree Ram Village.',
        'message_gu' => 'આભાર! તમારો મેસેજ અમને મળી ગયો છે. અમે જલ્દી સંપર્ક કરીશું.',
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Could not save message. Ensure contact_messages table exists.',
        'debug'   => $e->getMessage(),
    ]);
}
