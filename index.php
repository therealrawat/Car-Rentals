<?php
// index.php — Available cars listing (accessible to everyone)

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Available Cars — DriveEasy';
$customer  = getCustomer();
$agency    = getAgency();

$conn = getDBConnection();

// Fetch all available cars with agency name
$sql = "
    SELECT c.*, a.agency_name
    FROM cars c
    JOIN agencies a ON c.agency_id = a.id
    WHERE c.is_available = 1
    ORDER BY c.created_at DESC
";
$result = $conn->query($sql);
$cars = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $cars[] = $row;
    }
}

$conn->close();

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner -->
<div class="hero">
    <div class="container">
        <h1><i class="bi bi-car-front-fill me-2"></i>Find Your Perfect Ride</h1>
        <p>Browse available cars and book instantly</p>
    </div>
</div>

<div class="container pb-5">

    <div class="section-header">
        <div>
            <h2 class="page-title">Available Cars</h2>
            <p class="page-subtitle"><?= count($cars) ?> car<?= count($cars) !== 1 ? 's' : '' ?> ready for rental</p>
        </div>
        <?php if ($customer): ?>
            <div class="text-muted small">
                <i class="bi bi-person-check-fill text-success me-1"></i>
                Logged in as <strong><?= htmlspecialchars($customer['name']) ?></strong>
            </div>
        <?php elseif (!$agency): ?>
            <a href="<?= url('login.php') ?>" class="btn btn-outline-primary btn-sm">

                <i class="bi bi-box-arrow-in-right me-1"></i>Login to Book
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($cars)): ?>
        <div class="empty-state">
            <i class="bi bi-car-front"></i>
            <p>No cars are currently available for rental. Please check back later.</p>
        </div>
    <?php else: ?>

    <div class="row g-4">
        <?php foreach ($cars as $car): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card car-card h-100">

                <!-- Card Header -->
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-car-front-fill me-2"></i>
                        <strong><?= htmlspecialchars($car['vehicle_model']) ?></strong>
                    </div>
                    <span class="badge-capacity">
                        <i class="bi bi-people-fill me-1"></i><?= $car['seating_capacity'] ?> seats
                    </span>
                </div>

                <div class="card-body d-flex flex-column">

                    <!-- Car Details -->
                    <div class="mb-3">
                        <div class="detail-row">
                            <span class="detail-label"><i class="bi bi-hash me-1"></i>Vehicle No.</span>
                            <span class="fw-600"><?= htmlspecialchars($car['vehicle_number']) ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label"><i class="bi bi-building me-1"></i>Agency</span>
                            <span><?= htmlspecialchars($car['agency_name']) ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Rent</span>
                            <span class="price-tag">
                                ₹<?= number_format($car['rent_per_day'], 2) ?>
                                <small>/ day</small>
                            </span>
                        </div>
                    </div>

                    <div class="mt-auto">

                        <?php if ($customer): ?>
                            <!-- Customer: show booking form -->
                            <form action="<?= url('customer/book_car.php') ?>" method="POST"

                                  class="rent-form" data-rent="<?= $car['rent_per_day'] ?>">
                                <input type="hidden" name="car_id" value="<?= $car['id'] ?>">

                                <div class="mb-2">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" name="start_date"
                                           class="form-control form-control-sm start-date" required>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label">Number of Days</label>
                                    <select name="num_days" class="form-select form-select-sm select-days" required>
                                        <option value="">-- Select Days --</option>
                                        <?php for ($d = 1; $d <= 30; $d++): ?>
                                            <option value="<?= $d ?>"><?= $d ?> day<?= $d > 1 ? 's' : '' ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <small class="text-muted">Total:</small>
                                    <strong class="total-cost text-primary">--</strong>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 btn-sm">
                                    <i class="bi bi-check2-circle me-1"></i>Rent This Car
                                </button>
                            </form>

                        <?php elseif ($agency): ?>
                            <!-- Agency: cannot rent -->
                            <button class="btn btn-secondary w-100 btn-sm" disabled>
                                <i class="bi bi-x-circle me-1"></i>Agencies Cannot Book
                            </button>

                        <?php else: ?>
                            <!-- Not logged in -->
                            <a href="<?= url('login.php') ?>" class="btn btn-primary w-100 btn-sm">

                                <i class="bi bi-box-arrow-in-right me-1"></i>Login to Rent
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
