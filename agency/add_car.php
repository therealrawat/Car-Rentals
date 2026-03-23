<?php
// agency/add_car.php — Agency: Add or Edit a Car (restricted to agencies)

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireAgency(); // Redirect if not logged in as agency

$agency = getAgency();
$conn   = getDBConnection();
$error  = '';
$editCar = null;

// Check if editing an existing car
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
if ($edit_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM cars WHERE id = ? AND agency_id = ?");
    $stmt->bind_param("ii", $edit_id, $agency['id']);
    $stmt->execute();
    $result  = $stmt->get_result();
    $editCar = $result->fetch_assoc();

    if (!$editCar) {
        header("Location: " . url("agency/add_car.php?error=Car+not+found+or+access+denied."));

        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $model    = sanitize($conn, $_POST['vehicle_model'] ?? '');
    $number   = sanitize($conn, $_POST['vehicle_number'] ?? '');
    $capacity = (int)($_POST['seating_capacity'] ?? 0);
    $rent     = (float)($_POST['rent_per_day'] ?? 0);
    $car_id   = (int)($_POST['car_id'] ?? 0);

    if (empty($model) || empty($number) || $capacity < 1 || $rent <= 0) {
        $error = 'Please fill in all fields correctly.';
    } else {
        if ($car_id > 0) {
            // Update existing car
            $stmt = $conn->prepare("UPDATE cars SET vehicle_model=?, vehicle_number=?, seating_capacity=?, rent_per_day=? WHERE id=? AND agency_id=?");
            $stmt->bind_param("ssidii", $model, $number, $capacity, $rent, $car_id, $agency['id']);
        } else {
            // Insert new car
            $stmt = $conn->prepare("INSERT INTO cars (agency_id, vehicle_model, vehicle_number, seating_capacity, rent_per_day) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issid", $agency['id'], $model, $number, $capacity, $rent);
        }

        if ($stmt->execute()) {
            $msg = $car_id > 0 ? 'Car+updated+successfully!' : 'Car+added+successfully!';
            header("Location: " . url("agency/add_car.php?success=" . $msg));

            exit();
        } else {
            $error = 'Failed to save car. Vehicle number may already exist.';
        }
    }
}

// Fetch all cars of this agency
$sql = "SELECT * FROM cars WHERE agency_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $agency['id']);
$stmt->execute();
$myCars = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$conn->close();

$pageTitle = 'Manage Cars — DriveEasy';
include __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">

    <div class="section-header">
        <div>
            <h2 class="page-title"><i class="bi bi-plus-circle me-2 text-primary"></i><?= $editCar ? 'Edit Car' : 'Add New Car' ?></h2>
            <p class="page-subtitle">Manage cars for <?= htmlspecialchars($agency['name']) ?></p>
        </div>
    </div>

    <div class="row g-4">

        <!-- Add / Edit Form -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body p-4">

                    <?php if ($error): ?>
                        <div class="alert alert-danger py-2 px-3 mb-3" style="font-size:0.88rem;">
                            <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= url('agency/add_car.php') ?>">

                        <input type="hidden" name="car_id" value="<?= $editCar ? $editCar['id'] : 0 ?>">

                        <div class="mb-3">
                            <label class="form-label" for="vehicle_model">Vehicle Model</label>
                            <input type="text" name="vehicle_model" id="vehicle_model" class="form-control"
                                   placeholder="e.g. Maruti Swift, Honda City"
                                   value="<?= htmlspecialchars($editCar['vehicle_model'] ?? $_POST['vehicle_model'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="vehicle_number">Vehicle Number</label>
                            <input type="text" name="vehicle_number" id="vehicle_number" class="form-control"
                                   placeholder="e.g. KA01AB1234"
                                   value="<?= htmlspecialchars($editCar['vehicle_number'] ?? $_POST['vehicle_number'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="seating_capacity">Seating Capacity</label>
                            <select name="seating_capacity" id="seating_capacity" class="form-select" required>
                                <option value="">-- Select --</option>
                                <?php foreach ([2, 4, 5, 6, 7, 8, 10, 12] as $s): ?>
                                    <option value="<?= $s ?>"
                                        <?= (($editCar['seating_capacity'] ?? $_POST['seating_capacity'] ?? '') == $s) ? 'selected' : '' ?>>
                                        <?= $s ?> Seats
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="rent_per_day">Rent Per Day (₹)</label>
                            <input type="number" name="rent_per_day" id="rent_per_day" class="form-control"
                                   placeholder="e.g. 1500" step="0.01" min="1"
                                   value="<?= htmlspecialchars($editCar['rent_per_day'] ?? $_POST['rent_per_day'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-fill">
                                <i class="bi bi-<?= $editCar ? 'pencil-square' : 'plus-circle' ?> me-1"></i>
                                <?= $editCar ? 'Update Car' : 'Add Car' ?>
                            </button>
                            <?php if ($editCar): ?>
                                <a href="<?= url('agency/add_car.php') ?>" class="btn btn-outline-secondary">

                                    Cancel
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <!-- My Cars List -->
        <div class="col-lg-7">
            <h5 class="fw-600 mb-3">My Cars <span class="badge bg-primary ms-1"><?= count($myCars) ?></span></h5>

            <?php if (empty($myCars)): ?>
                <div class="empty-state">
                    <i class="bi bi-car-front"></i>
                    <p>You haven't added any cars yet.</p>
                </div>
            <?php else: ?>
                <div class="table-card card">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Model</th>
                                    <th>Reg. No.</th>
                                    <th>Seats</th>
                                    <th>Rent/Day</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($myCars as $car): ?>
                                <tr>
                                    <td><?= htmlspecialchars($car['vehicle_model']) ?></td>
                                    <td><code><?= htmlspecialchars($car['vehicle_number']) ?></code></td>
                                    <td><?= $car['seating_capacity'] ?></td>
                                    <td>₹<?= number_format($car['rent_per_day'], 2) ?></td>
                                    <td>
                                        <a href="<?= url('agency/add_car.php?edit=' . $car['id']) ?>"

                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
