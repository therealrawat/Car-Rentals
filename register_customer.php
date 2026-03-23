<?php
// register_customer.php — Customer Registration

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

if (isCustomerLoggedIn() || isAgencyLoggedIn()) {
    header("Location: " . url("index.php")); exit();

}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn      = getDBConnection();
    $full_name = sanitize($conn, $_POST['full_name'] ?? '');
    $email     = sanitize($conn, $_POST['email'] ?? '');
    $phone     = sanitize($conn, $_POST['phone'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    // Basic validation
    if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM customers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'An account with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO customers (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
            $insert->bind_param("ssss", $full_name, $email, $phone, $hashed);

            if ($insert->execute()) {
                header("Location: " . url("login.php?success=Account+created+successfully!+Please+log+in."));

                exit();
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
    $conn->close();
}

$pageTitle = 'Customer Registration — DriveEasy';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card card" style="max-width:500px;">

        <div class="auth-header">
            <i class="bi bi-person-plus"></i>
            <h4>Create Customer Account</h4>
            <p>Register to start renting cars</p>
        </div>

        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger py-2 px-3 mb-3" style="font-size:0.88rem;">
                    <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= url('register_customer.php') ?>">


                <div class="mb-3">
                    <label class="form-label" for="full_name">Full Name</label>
                    <input type="text" name="full_name" id="full_name" class="form-control"
                           placeholder="Rahul Sharma" required
                           value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control"
                           placeholder="rahul@example.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input type="tel" name="phone" id="phone" class="form-control"
                           placeholder="9876543210" required
                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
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
                    <i class="bi bi-person-check me-1"></i>Create Account
                </button>
            </form>

            <div class="divider-text">already have an account?</div>

            <div class="text-center" style="font-size:0.88rem;">
                <a href="<?= url('login.php') ?>" class="text-primary fw-500">Sign in here</a>

            </div>
            <div class="text-center mt-2" style="font-size:0.88rem;">
                Are you an agency?
                <a href="<?= url('register_agency.php') ?>" class="text-primary fw-500">Register Agency</a>

            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
