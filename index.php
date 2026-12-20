<?php $pageTitle = 'FreshCoop Farms | Home'; include 'includes/header.php'; ?>

<section class="page-hero home-hero" style="background-image:url('images/slide1_sunrise_coop.jpg');">
  <div class="hero-content">
    <span class="eyebrow">FAMILY OWNED — GREENFIELD, USA</span>
    <h1>Healthy Chickens,<br>Fresh <em>Eggs</em>, Better Living</h1>
    <p class="hero-sub">Free-range, pasture-raised, and delivered straight from our coop to your kitchen — no shortcuts, no fillers.</p>

    <div class="search-wrap" style="margin-bottom: 28px;">
      <input type="text" id="searchBox" autocomplete="off">
      <span class="search-watermark" id="searchWatermark"></span>
    </div>

    <div class="hero-actions">
      <a href="order.php" class="btn btn-gold">Shop Now</a>
      <a href="gallery.php" class="btn btn-ghost">View the Farm</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="gold-heading section-center" style="display:block; text-align:center;">
    <h2>Why Choose Us</h2>
    <div class="gold-underline" style="margin: 0 auto;"></div>
  </div>
  <div class="icon-grid reveal">
    <div class="icon-card">
      <img src="images/icon_farmfresh.png" alt="Farm fresh icon">
      <h3>Farm Fresh</h3>
      <p>100% natural and healthy — nothing artificial, ever.</p>
    </div>
    <div class="icon-card">
      <img src="images/icon_sustainable.png" alt="Sustainable icon">
      <h3>Sustainable</h3>
      <p>Eco-friendly practices that respect the land and the flock.</p>
    </div>
    <div class="icon-card">
      <img src="images/icon_localproduce.png" alt="Local produce icon">
      <h3>Local Produce</h3>
      <p>Supporting local farms and shortening the trip to your table.</p>
    </div>
  </div>
</section>

<section class="slideshow-wrap">
  <div class="gold-heading section-center" style="display:block; text-align:center; margin-bottom: 32px;">
    <h2>This Week on the Farm</h2>
    <div class="gold-underline" style="margin:0 auto;"></div>
  </div>
  <iframe class="slideshow-frame reveal" src="animate/slideshow.html" title="FreshCoop Farms slideshow" loading="lazy"></iframe>
  <p class="slideshow-caption" id="slideshowCaption"
     data-captions='["Fresh Moments from Our Farm"]'>Fresh Moments from Our Farm</p>
</section>

<section class="split">
  <div class="split-text reveal">
    <div class="gold-heading">
      <h2>Raised the Right Way</h2>
      <div class="gold-underline"></div>
    </div>
    <p>Every hen on our farm roams free across open pasture, shaded by trees and fed a natural diet — no cages, no crowding, no shortcuts.</p>
    <p>That's why our eggs taste the way eggs are supposed to taste, and why families across Greenfield trust FreshCoop Farms week after week.</p>
    <a href="about.php" class="btn btn-outline" style="margin-top:12px; width:fit-content;">Our Story</a>
  </div>
  <div class="split-image" style="background-image:url('images/slide2_pasture_shade.jpg');"></div>
</section>

<?php include 'includes/footer.php'; ?>
