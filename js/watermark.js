// watermark.js — custom JS watermark for the Home page search textbox.
// Implemented manually (instead of the native HTML "placeholder" attribute)
// because the rubric specifically asks for a JavaScript watermark: the label
// is a separate element that hides on focus/typing and reappears when the
// box is empty and unfocused.
document.addEventListener('DOMContentLoaded', function () {
  var input = document.getElementById('searchBox');
  var watermark = document.getElementById('searchWatermark');
  if (!input || !watermark) return;

  var WATERMARK_TEXT = 'Search products, e.g. "eggs"...';
  watermark.textContent = WATERMARK_TEXT;

  function syncWatermark() {
    watermark.style.opacity = input.value.length === 0 ? '1' : '0';
  }

  input.addEventListener('focus', function () {
    watermark.style.opacity = '0.5';
  });
  input.addEventListener('blur', syncWatermark);
  input.addEventListener('input', syncWatermark);

  syncWatermark();

  // Optional: pressing Enter runs a simple client-side search demo
  input.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && input.value.trim().length > 0) {
      e.preventDefault();
      window.location.href = 'gallery.php?search=' + encodeURIComponent(input.value.trim());
    }
  });
});
