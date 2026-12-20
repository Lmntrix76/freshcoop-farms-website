<?php
require_once 'includes/db_config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$pageTitle = 'FreshCoop Farms | Login';
$errorMessage = '';
$oldEmail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldEmail = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($oldEmail === '' || $password === '') {
        $errorMessage = 'Please enter both email and password.';
    } else {
        try {
            $conn = getDbConnection();
            if (!$conn) {
                throw new Exception($GLOBALS['db_error'] ?? 'Could not connect to the database.');
            }

            $stmt = $conn->prepare('CALL sp_GetCustomerByEmail(?)');
            $stmt->bind_param('s', $oldEmail);
            $stmt->execute();
            $result = $stmt->get_result();
            $customer = $result ? $result->fetch_assoc() : null;
            $stmt->close();

            if ($customer && password_verify($password, $customer['PasswordHash'])) {
                $_SESSION['customer_id']   = $customer['CustomerID'];
                $_SESSION['customer_name'] = $customer['CustomerName'];
                header('Location: order.php');
                exit;
            } else {
                $errorMessage = 'Incorrect email or password.';
            }
        } catch (Exception $e) {
            $errorMessage = 'Something went wrong: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<section class="page-hero" style="background-image:url('images/slide3_market_eggs.jpg'); min-height:38vh;">
  <div class="hero-content">
    <span class="eyebrow">WELCOME BACK</span>
    <h1>Login to Your <em>Account</em></h1>
  </div>
</section>

<section class="section">
  <div class="form-card reveal">
    <div class="form-card-inner">
      <h2 style="text-align:center; font-size:28px;">Welcome Back</h2>

      <?php if ($errorMessage): ?>
        <div class="alert alert-error"><?= htmlspecialchars($errorMessage) ?></div>
      <?php endif; ?>

      <form method="post" action="login.php" data-validate-form novalidate>
        <div class="field">
          <label for="email">Email</label>
          <input type="text" id="email" name="email" data-validate="required email" value="<?= htmlspecialchars($oldEmail) ?>">
          <span class="field-error"></span>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" data-validate="required">
          <span class="field-error"></span>
        </div>

        <button type="submit" class="btn btn-gold btn-block">Login</button>
      </form>

      <p class="form-note">Don't have an account? <a href="register.php">Register</a></p>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
