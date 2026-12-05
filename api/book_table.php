<?php
/**
 * API Endpoint: Online Table Booking
 * Accepts JSON or form-encoded POST and inserts into MySQL table `table_bookings`.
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

$name           = trim((string)($input['customer_name'] ?? ''));
$phone          = trim((string)($input['phone'] ?? ''));
$guests         = (int)($input['guests'] ?? 0);
$bookingDate    = trim((string)($input['booking_date'] ?? ''));
$bookingTime    = trim((string)($input['booking_time'] ?? ''));
$bookingType    = trim((string)($input['booking_type'] ?? 'Regular Family Dining'));
$specialRequest = trim((string)($input['special_request'] ?? ''));

$errors = [];
if ($name === '' || mb_strlen($name) < 2) {
    $errors[] = 'Please enter your full name (નામ દાખલ કરો).';
}
$digits = preg_replace('/\D+/', '', $phone);
if (strlen($digits) < 10) {
    $errors[] = 'Please enter a valid 10-digit phone number (માન્ય ફોન નંબર દાખલ કરો).';
}
if ($guests < 1 || $guests > 200) {
    $errors[] = 'Please enter valid number of guests (1 to 200).';
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $bookingDate)) {
    $errors[] = 'Please select a valid booking date (તારીખ પસંદ કરો).';
}
if ($bookingTime === '') {
    $errors[] = 'Please select a booking time (સમય પસંદ કરો).';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

$dbError = null;
$pdo = getDbConnection($dbError);

if (!$pdo) {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed. Please import database/shreeramvillage.sql into phpMyAdmin and verify config/db.php.',
        'debug'   => $dbError,
    ]);
    exit;
}

try {
    $bookingCode = 'SRV-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 6));

    $stmt = $pdo->prepare(
        'INSERT INTO table_bookings
        (booking_code, customer_name, phone, guests, booking_date, booking_time, booking_type, special_request, status)
        VALUES (:booking_code, :customer_name, :phone, :guests, :booking_date, :booking_time, :booking_type, :special_request, :status)'
    );

    $stmt->execute([
        ':booking_code'    => $bookingCode,
        ':customer_name'   => $name,
        ':phone'           => $phone,
        ':guests'          => $guests,
        ':booking_date'    => $bookingDate,
        ':booking_time'    => $bookingTime,
        ':booking_type'    => $bookingType !== '' ? $bookingType : 'Regular Family Dining',
        ':special_request' => $specialRequest !== '' ? $specialRequest : null,
        ':status'          => 'pending',
    ]);

    echo json_encode([
        'success'      => true,
        'booking_code' => $bookingCode,
        'message'      => 'Your table booking request has been confirmed! Reference: ' . $bookingCode,
        'message_gu'   => 'તમારું ટેબલ બુકિંગ સફળતાપૂર્વક નોંધાયું છે! રેફરન્સ નંબર: ' . $bookingCode,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Could not save booking. Ensure table_bookings exists in phpMyAdmin.',
        'debug'   => $e->getMessage(),
    ]);
}
