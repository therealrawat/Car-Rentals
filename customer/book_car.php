<?php
// customer/book_car.php — Handle car booking (POST only)

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

// Only logged-in customers can access this
requireCustomer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . url("index.php"));

    exit();
}

$customer   = getCustomer();
$conn       = getDBConnection();

$car_id     = (int)($_POST['car_id'] ?? 0);
$num_days   = (int)($_POST['num_days'] ?? 0);
$start_date = sanitize($conn, $_POST['start_date'] ?? '');

// Validate inputs
if ($car_id < 1 || $num_days < 1 || empty($start_date)) {
    header("Location: " . url("index.php?error=Invalid+booking+details.+Please+try+again."));

    exit();
}

// Validate date is not in the past
if (strtotime($start_date) < strtotime(date('Y-m-d'))) {
    header("Location: " . url("index.php?error=Start+date+cannot+be+in+the+past."));

    exit();
}

// Fetch car details
$stmt = $conn->prepare("SELECT * FROM cars WHERE id = ? AND is_available = 1");
$stmt->bind_param("i", $car_id);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();

if (!$car) {
    header("Location: " . url("index.php?error=This+car+is+not+available+for+booking."));

    exit();
}

// Check for overlapping bookings
$end_date_time = strtotime($start_date . ' + ' . ($num_days - 1) . ' days');
$end_date = date('Y-m-d', $end_date_time);

$overlap_query = "
    SELECT id FROM bookings 
    WHERE car_id = ? 
    AND start_date <= ? 
    AND DATE_ADD(start_date, INTERVAL (num_days - 1) DAY) >= ?
";
$stmt_overlap = $conn->prepare($overlap_query);
$stmt_overlap->bind_param("iss", $car_id, $end_date, $start_date);
$stmt_overlap->execute();
$overlap_result = $stmt_overlap->get_result();

if ($overlap_result && $overlap_result->num_rows > 0) {
    header("Location: " . url("index.php?error=Car+is+already+booked+for+the+selected+dates."));
    exit();
}

// Calculate total cost
$total_cost = $car['rent_per_day'] * $num_days;

// Insert booking
$insert = $conn->prepare("INSERT INTO bookings (car_id, customer_id, start_date, num_days, total_cost) VALUES (?, ?, ?, ?, ?)");
$insert->bind_param("iisid", $car_id, $customer['id'], $start_date, $num_days, $total_cost);

if ($insert->execute()) {
    $conn->close();
    $msg = urlencode("Car booked successfully! Total: ₹" . number_format($total_cost, 2) . " for {$num_days} day(s) starting " . date('d M Y', strtotime($start_date)) . ".");
    header("Location: " . url("index.php?success=" . $msg));

    exit();
} else {
    $conn->close();
    header("Location: " . url("index.php?error=Booking+failed.+Please+try+again."));

    exit();
}
?>
