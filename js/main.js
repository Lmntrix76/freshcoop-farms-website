// main.js — shared site behaviour (nav scroll state, mobile menu, scroll reveals)
document.addEventListener('DOMContentLoaded', function () {

  // ---- Navbar background on scroll ----
  var nav = document.getElementById('siteNav');
  function updateNavState() {
    if (!nav) return;
    if (window.scrollY > 80) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
  }
  updateNavState();
  window.addEventListener('scroll', updateNavState);

  // ---- Mobile hamburger menu ----
  var hamburger = document.getElementById('hamburgerBtn');
  var mobileMenu = document.getElementById('mobileMenu');
  if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', function () {
      mobileMenu.classList.toggle('open');
    });
    mobileMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mobileMenu.classList.remove('open');
      });
    });
  }

  // ---- Scroll-triggered reveal animations ----
  var revealEls = document.querySelectorAll('.reveal, .gold-heading');
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '-40px' });

    revealEls.forEach(function (el) { observer.observe(el); });

    // Safety net: if something is above the fold but the observer's first
    // check somehow misses it (e.g. very short viewport), don't leave
    // content permanently invisible.
    setTimeout(function () {
      revealEls.forEach(function (el) { el.classList.add('in-view'); });
    }, 4000);
  } else {
    // Fallback: show everything immediately
    revealEls.forEach(function (el) { el.classList.add('in-view'); });
  }

  // ---- Simple auto-advancing slideshow used inside the Animate iframe's
  //      caption strip on the Home page (see animate/slideshow.html) ----
  var caption = document.getElementById('slideshowCaption');
  if (caption) {
    var captions = JSON.parse(caption.getAttribute('data-captions') || '[]');
    var idx = 0;
    if (captions.length) {
      setInterval(function () {
        idx = (idx + 1) % captions.length;
        caption.textContent = captions[idx];
      }, 4000);
    }
  }
});
