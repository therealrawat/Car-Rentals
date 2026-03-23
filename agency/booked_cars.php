<?php
// agency/booked_cars.php — Agency: See all bookings for their cars

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireAgency();

$agency = getAgency();
$conn   = getDBConnection();

// Fetch all bookings for cars owned by this agency, with customer and car details
$sql = "
    SELECT
        b.id            AS booking_id,
        b.start_date,
        b.num_days,
        b.total_cost,
        b.booked_at,
        c.vehicle_model,
        c.vehicle_number,
        cu.full_name    AS customer_name,
        cu.email        AS customer_email,
        cu.phone        AS customer_phone
    FROM bookings b
    JOIN cars c    ON b.car_id = c.id
    JOIN customers cu ON b.customer_id = cu.id
    WHERE c.agency_id = ?
    ORDER BY b.booked_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $agency['id']);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$conn->close();

$pageTitle = 'Bookings — DriveEasy';
include __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">

    <div class="section-header">
        <div>
            <h2 class="page-title"><i class="bi bi-list-check me-2 text-primary"></i>Bookings</h2>
            <p class="page-subtitle"><?= count($bookings) ?> booking<?= count($bookings) !== 1 ? 's' : '' ?> for <?= htmlspecialchars($agency['name']) ?></p>
        </div>
        <a href="<?= url('agency/add_car.php') ?>" class="btn btn-primary btn-sm">

            <i class="bi bi-plus-circle me-1"></i>Add New Car
        </a>
    </div>

    <?php if (empty($bookings)): ?>
        <div class="empty-state">
            <i class="bi bi-journal-x"></i>
            <p>No bookings yet. Once customers book your cars, they'll appear here.</p>
        </div>
    <?php else: ?>

        <div class="table-card card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Car</th>
                            <th>Reg. No.</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Start Date</th>
                            <th>Days</th>
                            <th>Total (₹)</th>
                            <th>Booked On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $i => $b): ?>
                        <tr>
                            <td class="text-muted"><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($b['vehicle_model']) ?></td>
                            <td><code><?= htmlspecialchars($b['vehicle_number']) ?></code></td>
                            <td>
                                <div><?= htmlspecialchars($b['customer_name']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($b['customer_email']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($b['customer_phone']) ?></td>
                            <td><?= date('d M Y', strtotime($b['start_date'])) ?></td>
                            <td><?= $b['num_days'] ?></td>
                            <td><strong>₹<?= number_format($b['total_cost'], 2) ?></strong></td>
                            <td><small><?= date('d M Y, h:i A', strtotime($b['booked_at'])) ?></small></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Summary card -->
        <?php
        $totalRevenue = array_sum(array_column($bookings, 'total_cost'));
        ?>
        <div class="mt-4 card p-4 d-inline-flex flex-row align-items-center gap-4">
            <div>
                <small class="text-muted d-block">Total Bookings</small>
                <strong class="fs-4"><?= count($bookings) ?></strong>
            </div>
            <div class="border-start ps-4">
                <small class="text-muted d-block">Total Revenue</small>
                <strong class="fs-4 text-primary">₹<?= number_format($totalRevenue, 2) ?></strong>
            </div>
        </div>

    <?php endif; ?>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
