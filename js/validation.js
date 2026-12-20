// validation.js — external JavaScript validation shared by every form on the
// site (Register, Login, Order, Contact). Required per rubric:
//   - required fields must not be empty
//   - phone number field must contain digits only
//   - email must look like a real address (@ sign + .com or .co.za etc.)

(function () {
  var EMAIL_PATTERN = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.(com|co\.za|org|net|co|io)$/i;
  var PHONE_PATTERN = /^[0-9]{7,15}$/;

  function showError(field, message) {
    field.classList.add('has-error');
    var errorEl = field.querySelector('.field-error');
    if (errorEl) errorEl.textContent = message;
  }

  function clearError(field) {
    field.classList.remove('has-error');
  }

  function validateForm(form) {
    var isValid = true;
    var fields = form.querySelectorAll('[data-validate]');

    fields.forEach(function (input) {
      var wrapper = input.closest('.field');
      if (!wrapper) return;
      clearError(wrapper);

      var rules = input.getAttribute('data-validate').split(' ');
      var value = input.value.trim();

      if (rules.indexOf('required') !== -1 && value === '') {
        showError(wrapper, 'This field is required.');
        isValid = false;
        return;
      }

      if (rules.indexOf('email') !== -1 && value !== '' && !EMAIL_PATTERN.test(value)) {
        showError(wrapper, 'Enter a valid email address (e.g. name@example.com).');
        isValid = false;
        return;
      }

      if (rules.indexOf('phone') !== -1 && value !== '' && !PHONE_PATTERN.test(value)) {
        showError(wrapper, 'Phone number must contain digits only (7-15 digits).');
        isValid = false;
        return;
      }

      if (rules.indexOf('minlength6') !== -1 && value !== '' && value.length < 6) {
        showError(wrapper, 'Must be at least 6 characters.');
        isValid = false;
        return;
      }

      if (rules.indexOf('checkbox') !== -1 && !input.checked) {
        showError(wrapper, 'You must agree before continuing.');
        isValid = false;
        return;
      }

      if (rules.indexOf('numberpositive') !== -1 && value !== '') {
        var n = Number(value);
        if (isNaN(n) || n <= 0) {
          showError(wrapper, 'Enter a quantity greater than 0.');
          isValid = false;
        }
      }
    });

    return isValid;
  }

  // Restrict a phone field to digits only as the user types
  function attachDigitsOnly(input) {
    input.addEventListener('input', function () {
      input.value = input.value.replace(/[^0-9]/g, '');
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-validate-form]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        if (!validateForm(form)) {
          e.preventDefault();
        }
      });

      form.querySelectorAll('[data-validate~="phone"]').forEach(attachDigitsOnly);

      // Checkbox fields wrap the input differently (checkbox-field, not .field)
      form.querySelectorAll('.checkbox-field input[data-validate]').forEach(function (cb) {
        cb.closest('.checkbox-field').classList.add('field');
      });
    });
  });
})();
