const toggleButtons = document.querySelectorAll('.toggle-password');

toggleButtons.forEach(function (button) {
  button.addEventListener('click', function () {
    const fieldId = button.dataset.toggleFor;
    const input = document.getElementById(fieldId);

    if (input.type === 'password') {
      input.type = 'text';
      button.textContent = 'Скрыть';
    } else {
      input.type = 'password';
      button.textContent = 'Показать';
    }
  });
});

function showError(fieldId, message) {
  const field = document.getElementById(fieldId);
  const errorSpan = document.querySelector('[data-error-for="' + fieldId + '"]');
  const wrapper = field.closest('.auth-form__field');

  if (wrapper) {
    wrapper.classList.add('has-error');
  }
  if (errorSpan) {
    errorSpan.textContent = message;
  }
}

function clearError(fieldId) {
  const field = document.getElementById(fieldId);
  const errorSpan = document.querySelector('[data-error-for="' + fieldId + '"]');
  const wrapper = field.closest('.auth-form__field');

  if (wrapper) {
    wrapper.classList.remove('has-error');
  }
  if (errorSpan) {
    errorSpan.textContent = '';
  }
}

function isValidEmail(value) {
  // простая проверка: что-то@что-то.домен
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
}

const registerForm = document.getElementById('register-form');

if (registerForm) {
  const successBlock = document.getElementById('form-success');

  registerForm.addEventListener('submit', function (event)