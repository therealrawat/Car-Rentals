<?php
// register_agency.php — Car Rental Agency Registration

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

if (isCustomerLoggedIn() || isAgencyLoggedIn()) {
    header("Location: " . url("index.php")); exit();

}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn         = getDBConnection();
    $agency_name  = sanitize($conn, $_POST['agency_name'] ?? '');
    $email        = sanitize($conn, $_POST['email'] ?? '');
    $phone        = sanitize($conn, $_POST['phone'] ?? '');
    $address      = sanitize($conn, $_POST['address'] ?? '');
    $password     = $_POST['password'] ?? '';
    $confirm      = $_POST['confirm_password'] ?? '';

    if (empty($agency_name) || empty($email) || empty($phone) || empty($address) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $conn->prepare("SELECT id FROM agencies WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'An agency with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO agencies (agency_name, email, phone, address, password) VALUES (?, ?, ?, ?, ?)");
            $insert->bind_param("sssss", $agency_name, $email, $phone, $address, $hashed);

            if ($insert->execute()) {
                header("Location: " . url("login.php?success=Agency+registered+successfully!+Please+log+in."));

                exit();
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
    $conn->close();
}

$pageTitle = 'Agency Registration — DriveEasy';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card card" style="max-width:500px;">

        <div class="auth-header">
            <i class="bi bi-building-add"></i>
            <h4>Register Your Agency</h4>
            <p>List your cars and manage bookings</p>
        </div>

        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger py-2 px-3 mb-3" style="font-size:0.88rem;">
                    <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= url('register_agency.php') ?>">


                <div class="mb-3">
                    <label class="form-label" for="agency_name">Agency Name</label>
                    <input type="text" name="agency_name" id="agency_name" class="form-control"
                           placeholder="QuickDrive Rentals" required
                           value="<?= htmlspecialchars($_POST['agency_name'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control"
                           placeholder="agency@example.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input type="tel" name="phone" id="phone" class="form-control"
                           placeholder="9876543210" required
                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="address">Agency Address</label>
                    <textarea name="address" id="address" class="form-control" rows="2"
                              placeholder="Full address of your agency" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Password <small class="text-muted">(min. 6 characters)</small></label>
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Create a password" required>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="confirm_password">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                           placeholder="Re-enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-building-check me-1"></i>Register Agency
                </button>
            </form>

            <div class="divider-text">already registered?</div>

            <div class="text-center" style="font-size:0.88rem;">
                <a href="<?= url('login.php') ?>" class="text-primary fw-500">Sign in here</a>

            </div>
            <div class="text-center mt-2" style="font-size:0.88rem;">
                Are you a customer?
                <a href="<?= url('register_customer.php') ?>" class="text-primary fw-500">Register as Customer</a>

            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
