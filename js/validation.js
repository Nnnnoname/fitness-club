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
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
}

const registerForm = document.getElementById('register-form');

if (registerForm) {
  const successBlock = document.getElementById('form-success');

  registerForm.addEventListener('submit', function (event) {
    event.preventDefault();
    let isValid = true;

    const fullname = document.getElementById('fullname').value.trim();
    clearError('fullname');
    if (fullname === '') {
      showError('fullname', 'Укажите ФИО.');
      isValid = false;
    }

    const email = document.getElementById('email').value.trim();
    clearError('email');
    if (email === '') {
      showError('email', 'Укажите email.');
      isValid = false;
    } else if (!isValidEmail(email)) {
      showError('email', 'Некорректный формат email.');
      isValid = false;
    }

    const login = document.getElementById('login').value.trim();
    clearError('login');
    if (login === '') {
      showError('login', 'Укажите логин.');
      isValid = false;
    } else if (login.length < 3) {
      showError('login', 'Логин должен быть не короче 3 символов.');
      isValid = false;
    }

    const password = document.getElementById('password').value;
    clearError('password');
    if (password === '') {
      showError('password', 'Введите пароль.');
      isValid = false;
    } else if (password.length < 8) {
      showError('password', 'Пароль должен содержать минимум 8 символов.');
      isValid = false;
    }

    const confirm = document.getElementById('confirm').value;
    clearError('confirm');
    if (confirm === '') {
      showError('confirm', 'Повторите пароль.');
      isValid = false;
    } else if (confirm !== password) {
      showError('confirm', 'Пароли не совпадают.');
      isValid = false;
    }

    if (isValid) {
      successBlock.classList.remove('is-hidden');
      registerForm.reset();
    } else {
      successBlock.classList.add('is-hidden');
    }
  });
}

const loginForm = document.getElementById('login-form');

if (loginForm) {
  const successBlock = document.getElementById('form-success');

  loginForm.addEventListener('submit', function (event) {
    event.preventDefault();
    let isValid = true;

    const login = document.getElementById('login').value.trim();
    clearError('login');
    if (login === '') {
      showError('login', 'Введите логин.');
      isValid = false;
    }

    const password = document.getElementById('password').value;
    clearError('password');
    if (password === '') {
      showError('password', 'Введите пароль.');
      isValid = false;
    }

    if (isValid) {
      successBlock.classList.remove('is-hidden');
    } else {
      successBlock.classList.add('is-hidden');
    }
  });
}