<?php
require_once 'includes/db_config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$pageTitle = 'FreshCoop Farms | Order';
$successMessage = '';
$errorMessage = '';
$isLoggedIn = isset($_SESSION['customer_id']);

$old = ['name' => '', 'email' => '', 'phone' => '', 'address' => '', 'product' => 'Farm Fresh Eggs (Dozen)', 'qty' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']    = trim($_POST['fullname'] ?? '');
    $old['email']   = trim($_POST['email'] ?? '');
    $old['phone']   = trim($_POST['phone'] ?? '');
    $old['address'] = trim($_POST['address'] ?? '');
    $old['product'] = trim($_POST['product'] ?? '');
    $old['qty']     = trim($_POST['quantity'] ?? '');

    if ($old['name'] === '' || $old['email'] === '' || $old['phone'] === '' || $old['product'] === '' || $old['qty'] === '') {
        $errorMessage = 'Please fill in all required fields.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } elseif (!preg_match('/^[0-9]{7,15}$/', $old['phone'])) {
        $errorMessage = 'Phone number must contain digits only.';
    } elseif (!is_numeric($old['qty']) || (int)$old['qty'] <= 0) {
        $errorMessage = 'Quantity must be a number greater than 0.';
    } else {
        try {
            $conn = getDbConnection();
            if (!$conn) {
                throw new Exception($GLOBALS['db_error'] ?? 'Could not connect to the database.');
            }

            // Find an existing customer by email, otherwise create a
            // lightweight guest record so Sales.CustomerID has somewhere to point.
            if ($isLoggedIn) {
                $customerId = $_SESSION['customer_id'];
            } else {
                $stmt = $conn->prepare('CALL sp_GetCustomerByEmail(?)');
                $stmt->bind_param('s', $old['email']);
                $stmt->execute();
                $result = $stmt->get_result();
                $existing = $result ? $result->fetch_assoc() : null;
                $stmt->close();

                if ($existing) {
                    $customerId = $existing['CustomerID'];
                } else {
                    $guestHash = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
                    $stmt = $conn->prepare('CALL sp_RegisterCustomer(?, ?, ?, ?)');
                    $stmt->bind_param('ssss', $old['name'], $old['phone'], $old['email'], $guestHash);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    $row = $res ? $res->fetch_assoc() : null;
                    $customerId = $row['NewCustomerID'] ?? $conn->insert_id;
                    $stmt->close();
                }
            }

            $stmt = $conn->prepare('CALL sp_PlaceOrder(?, ?, ?)');
            $qtyInt = (int) $old['qty'];
            $stmt->bind_param('isi', $customerId, $old['product'], $qtyInt);
            $stmt->execute();
            $stmt->close();

            $successMessage = 'Thanks, ' . htmlspecialchars($old['name']) . '! Your order for ' . htmlspecialchars($old['qty']) . ' x ' . htmlspecialchars($old['product']) . ' has been placed.';
            $old = ['name' => '', 'email' => '', 'phone' => '', 'address' => '', 'product' => 'Farm Fresh Eggs (Dozen)', 'qty' => ''];
        } catch (Exception $e) {
            $errorMessage = 'Something went wrong placing your order: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<section class="page-hero" style="background-image:url('images/slide4_crate_window.jpg'); min-height:38vh;">
  <div class="hero-content">
    <span class="eyebrow"><?= $isLoggedIn ? 'WELCOME BACK, ' . htmlspecialchars($_SESSION['customer_name']) : 'HOME &rsaquo; PLACE ORDER' ?></span>
    <h1>Place Your <em>Order</em></h1>
  </div>
</section>

<section class="section">
  <div class="form-card reveal">
    <div class="form-card-inner">
      <?php if ($successMessage): ?>
        <div class="alert alert-success"><?= $successMessage ?></div>
      <?php endif; ?>
      <?php if ($errorMessage): ?>
        <div class="alert alert-error"><?= htmlspecialchars($errorMessage) ?></div>
      <?php endif; ?>

      <form method="post" action="order.php" data-validate-form novalidate>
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
          <label for="phone">Phone No.</label>
          <input type="text" id="phone" name="phone" data-validate="required phone" value="<?= htmlspecialchars($old['phone']) ?>">
          <span class="field-error"></span>
        </div>

        <div class="field">
          <label for="address">Delivery Address</label>
          <input type="text" id="address" name="address" data-validate="" value="<?= htmlspecialchars($old['address']) ?>">
          <span class="field-error"></span>
        </div>

        <div class="field">
          <label for="product">Product Name</label>
          <select id="product" name="product" data-validate="required">
            <?php foreach (['Farm Fresh Eggs (Dozen)', 'Farm Fresh Eggs (Half Dozen)', 'Free-Range Whole Chicken', 'Egg Crate (30 Eggs)'] as $opt): ?>
              <option <?= $old['product'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
          <span class="field-error"></span>
        </div>

        <div class="field">
          <label for="quantity">Quantity</label>
          <input type="text" id="quantity" name="quantity" data-validate="required numberpositive" value="<?= htmlspecialchars($old['qty']) ?>">
          <span class="field-error"></span>
        </div>

        <button type="submit" class="btn btn-gold btn-block">Submit Order</button>
      </form>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
