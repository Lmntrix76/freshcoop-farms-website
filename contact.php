<?php
require_once 'includes/db_config.php';

$pageTitle = 'FreshCoop Farms | Contact Us';
$successMessage = '';
$errorMessage = '';
$old = ['name' => '', 'email' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']    = trim($_POST['fullname'] ?? '');
    $old['email']   = trim($_POST['email'] ?? '');
    $old['message'] = trim($_POST['message'] ?? '');

    if ($old['name'] === '' || $old['email'] === '' || $old['message'] === '') {
        $errorMessage = 'Please fill in all required fields.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } else {
        try {
            $conn = getDbConnection();
            if (!$conn) {
                throw new Exception($GLOBALS['db_error'] ?? 'Could not connect to the database.');
            }
            $stmt = $conn->prepare('CALL sp_AddContactMessage(?, ?, ?)');
            $stmt->bind_param('sss', $old['name'], $old['email'], $old['message']);
            $stmt->execute();
            $stmt->close();

            $successMessage = 'Thanks ' . htmlspecialchars($old['name']) . ' — we\'ve received your message and will reply soon.';
            $old = ['name' => '', 'email' => '', 'message' => ''];
        } catch (Exception $e) {
            $errorMessage = 'Something went wrong sending your message: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<section class="page-hero" style="background-image:url('images/slide3_market_eggs.jpg'); min-height:38vh;">
  <div class="hero-content">
    <span class="eyebrow">GET IN TOUCH</span>
    <h1>Contact <em>Us</em></h1>
  </div>
</section>

<section class="section">
  <div class="contact-grid">
    <div class="reveal">
      <div class="gold-heading">
        <h2>Contact Us</h2>
        <div class="gold-underline"></div>
      </div>

      <div class="contact-info-item">
        <span>&#128205;</span>
        <div><strong>Address</strong><span>123 Farm Road, Greenfield, USA</span></div>
      </div>
      <div class="contact-info-item">
        <span>&#128222;</span>
        <div><strong>Phone</strong><span>(123) 456-7890</span></div>
      </div>
      <div class="contact-info-item">
        <span>&#9993;</span>
        <div><strong>Email</strong><span>info@freshcoopfarms.com</span></div>
      </div>

      <iframe class="map-frame" loading="lazy"
        src="https://www.openstreetmap.org/export/embed.html?bbox=-95.6%2C39.5%2C-95.4%2C39.7&layer=mapnik"
        title="FreshCoop Farms location map"></iframe>
    </div>

    <div class="reveal">
      <div class="form-card">
        <div class="form-card-inner">
          <?php if ($successMessage): ?>
            <div class="alert alert-success"><?= $successMessage ?></div>
          <?php endif; ?>
          <?php if ($errorMessage): ?>
            <div class="alert alert-error"><?= htmlspecialchars($errorMessage) ?></div>
          <?php endif; ?>

          <form method="post" action="contact.php" data-validate-form novalidate>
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
              <label for="message">Message</label>
              <textarea id="message" name="message" data-validate="required"><?= htmlspecialchars($old['message']) ?></textarea>
              <span class="field-error"></span>
            </div>
            <button type="submit" class="btn btn-gold btn-block">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
