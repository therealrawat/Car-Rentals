<?php
// login.php — Single login page for both customers and agencies

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

// Redirect if already logged in
if (isCustomerLoggedIn()) {
    header("Location: " . url("index.php")); exit();

}
if (isAgencyLoggedIn()) {
    header("Location: " . url("agency/add_car.php")); exit();

}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn     = getDBConnection();
    $email    = sanitize($conn, $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'customer'; // 'customer' or 'agency'

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        if ($role === 'customer') {
            $stmt = $conn->prepare("SELECT id, full_name, email, password FROM customers WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user   = $result->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['customer_id']    = $user['id'];
                $_SESSION['customer_name']  = $user['full_name'];
                $_SESSION['customer_email'] = $user['email'];
                header("Location: " . url("index.php?success=Welcome+back,+" . urlencode($user['full_name']) . "!"));

                exit();
            } else {
                $error = 'Invalid email or password.';
            }

        } else {
            $stmt = $conn->prepare("SELECT id, agency_name, email, password FROM agencies WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user   = $result->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['agency_id']    = $user['id'];
                $_SESSION['agency_name']  = $user['agency_name'];
                $_SESSION['agency_email'] = $user['email'];
                header("Location: " . url("agency/add_car.php?success=Welcome+back,+" . urlencode($user['agency_name']) . "!"));

                exit();
            } else {
                $error = 'Invalid email or password.';
            }
        }

        $conn->close();
    }
}

$pageTitle = 'Login — DriveEasy';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card card">

        <!-- Header -->
        <div class="auth-header">
            <i class="bi bi-box-arrow-in-right"></i>
            <h4>Sign In</h4>
            <p>Login as a customer or agency</p>
        </div>

        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger py-2 px-3 mb-3" style="font-size:0.88rem;">
                    <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= url('login.php') ?>">


                <!-- Role Selector -->
                <div class="mb-3">
                    <label class="form-label">I am a...</label>
                    <div class="d-flex gap-2">
                        <div class="form-check flex-fill border rounded p-3 pe-2" id="role-customer-box">
                            <input class="form-check-input" type="radio" name="role"
                                   id="role-customer" value="customer" checked>
                            <label class="form-check-label fw-500" for="role-customer">
                                <i class="bi bi-person me-1"></i>Customer
                            </label>
                        </div>
                        <div class="form-check flex-fill border rounded p-3 pe-2" id="role-agency-box">
                            <input class="form-check-input" type="radio" name="role"
                                   id="role-agency" value="agency">
                            <label class="form-check-label fw-500" for="role-agency">
                                <i class="bi bi-building me-1"></i>Agency
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control"
                           placeholder="you@example.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
                </button>
            </form>

            <div class="divider-text">or</div>

            <div class="text-center" style="font-size:0.88rem;">
                New customer?
                <a href="<?= url('register_customer.php') ?>" class="text-primary fw-500">Create an account</a>

            </div>
            <div class="text-center mt-1" style="font-size:0.88rem;">
                New agency?
                <a href="<?= url('register_agency.php') ?>" class="text-primary fw-500">Register your agency</a>

            </div>
        </div>
    </div>
</div>

<script>
// Highlight selected role box
document.querySelectorAll('input[name="role"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.getElementById('role-customer-box').classList.remove('border-primary', 'bg-light');
        document.getElementById('role-agency-box').classList.remove('border-primary', 'bg-light');
        document.getElementById('role-' + this.value + '-box').classList.add('border-primary', 'bg-light');
    });
});
// Set initial highlight
document.getElementById('role-customer-box').classList.add('border-primary', 'bg-light');
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
