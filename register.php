<?php
require_once 'includes/db_config.php';

$pageTitle = 'FreshCoop Farms | Register';
$successMessage = '';
$errorMessage = '';
$old = ['name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']  = trim($_POST['fullname'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');
    $old['phone'] = trim($_POST['phone'] ?? '');
    $password     = $_POST['password'] ?? '';
    $agree        = isset($_POST['agree']);

    // ---- Server-side validation (mirrors validation.js, never trust the client) ----
    if ($old['name'] === '' || $old['email'] === '' || $old['phone'] === '' || $password === '') {
        $errorMessage = 'Please fill in all required fields.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } elseif (!preg_match('/^[0-9]{7,15}$/', $old['phone'])) {
        $errorMessage = 'Phone number must contain digits only.';
    } elseif (strlen($password) < 6) {
        $errorMessage = 'Password must be at least 6 characters.';
    } elseif (!$agree) {
        $errorMessage = 'You must agree to the Terms & Conditions.';
    } else {
        try {
            $conn = getDbConnection();
            if (!$conn) {
                throw new Exception($GLOBALS['db_error'] ?? 'Could not connect to the database.');
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare('CALL sp_RegisterCustomer(?, ?, ?, ?)');
            $stmt->bind_param('ssss', $old['name'], $old['phone'], $old['email'], $passwordHash);
            $stmt->execute();
            $stmt->close();

            $successMessage = 'Welcome to FreshCoop Farms, ' . htmlspecialchars($old['name']) . '! Your account has been created — you can log in now.';
            $old = ['name' => '', 'email' => '', 'phone' => ''];
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $errorMessage = 'An account with that email already exists.';
            } else {
                $errorMessage = 'A database error occurred while registering: ' . $e->getMessage();
            }
        } catch (Exception $e) {
            $errorMessage = 'Something went wrong: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<section class="page-hero" style="background-image:url('images/slide4_crate_window.jpg'); min-height:38vh;">
  <div class="hero-content">
    <span class="eyebrow">JOIN THE FLOCK</span>
    <h1>Create Your <em>Account</em></h1>
  </div>
</section>

<section class="section">
  <div class="form-card reveal">
    <div class="form-card-inner">
      <h2 style="text-align:center; font-size:28px;">Register</h2>

      <?php if ($successMessage): ?>
        <div class="alert alert-success"><?= $successMessage ?></div>
      <?php endif; ?>
      <?php if ($errorMessage): ?>
        <div class="alert alert-error"><?= htmlspecialchars($errorMessage) ?></div>
      <?php endif; ?>

      <form method="post" action="register.php" data-validate-form novalidate>
        <div class="field">
          <label for="fullname">Full Name</label>
          <input type="text" id="fullname" name="fullname" data-validate="required" value="<?= htmlspecialchars($old['name']) ?>">
          <span class="field-error"></span>
        </div>

        <div class="field">
          <label for="email">Email</label>
          <input type="text" id="email" name="email" data-validate="required email" value="<?= htmlspecialchars($old['email']) ?>">
          <span class="field-error"></span>
        </div>

        <div class="field">
          <label for="phone">Phone Number</label>
          <input type="text" id="phone" name="phone" data-validate="required phone" value="<?= htmlspecialchars($old['phone']) ?>">
          <span class="field-error"></span>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" data-validate="required minlength6">
          <span class="field-error"></span>
        </div>

        <div class="checkbox-field field">
          <input type="checkbox" id="agree" name="agree" data-validate="checkbox">
          <label for="agree" style="margin:0; text-transform:none; letter-spacing:normal; font-size:13px; color:var(--muted-foreground);">I agree to the Terms &amp; Conditions</label>
          <span class="field-error"></span>
        </div>

        <button type="submit" class="btn btn-gold btn-block">Register</button>
      </form>

      <p class="form-note">Already have an account? <a href="login.php">Login</a></p>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
