// ==========================================================
// main.js — интерактивность сайта
// 1) Мобильное меню (гамбургер)
// 2) Фильтрация каталога по направлению
// 3) Расписание на неделю (переключение дней)
// 4) Аккордеон "Популярные направления"
// ==========================================================

// ---------- 1. Мобильное меню ----------
const navToggle = document.getElementById('nav-toggle');
const siteNav = document.getElementById('site-nav');

if (navToggle && siteNav) {
  navToggle.addEventListener('click', function () {
    const isOpen = siteNav.classList.toggle('is-open');
    navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  });
}

// ---------- 2. Фильтрация каталога ----------
const filterButtons = document.querySelectorAll('.filter-btn');
const cards = document.querySelectorAll('.catalog-card');
const emptyMessage = document.getElementById('catalog-empty');

if (filterButtons.length > 0 && cards.length > 0) {
  filterButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      filterButtons.forEach(function (btn) {
        btn.classList.remove('is-active');
      });
      button.classList.add('is-active');

      const category = button.dataset.category;
      let visibleCount = 0;

      cards.forEach(function (card) {
        const cardCategory = card.dataset.category;
        const matches = category === 'all' || cardCategory === category;

        if (matches) {
          card.classList.remove('is-hidden');
          visibleCount++;
        } else {
          card.classList.add('is-hidden');
        }
      });

      if (emptyMessage) {
        if (visibleCount === 0) {
          emptyMessage.classList.remove('is-hidden');
        } else {
          emptyMessage.classList.add('is-hidden');
        }
      }
    });
  });
}

// ---------- 3. Расписание на неделю ----------
const scheduleData = {
  mon: [
    { time: '08:00', title: 'Силовой тренинг', trainer: 'А. Соколов' },
    { time: '18:30', title: 'Йога и растяжка', trainer: 'Е. Ким' }
  ],
  tue: [
    { time: '09:00', title: 'Интервальное кардио', trainer: 'М. Орлова' },
    { time: '19:00', title: 'Функциональный тренинг', trainer: 'Д. Волков' }
  ],
  wed: [
    { time: '08:00', title: 'Пауэрлифтинг', trainer: 'С. Громов' },
    { time: '18:00', title: 'HIIT-микс', trainer: 'О. Белова' }
  ],
  thu: [
    { time: '10:00', title: 'Йога и растяжка', trainer: 'Е. Ким' },
    { time: '19:30', title: 'Силовой тренинг', trainer: 'А. Соколов' }
  ],
  fri: [
    { time: '09:00', title: 'HIIT-микс', trainer: 'О. Белова' },
    { time: '18:00', title: 'Интервальное кардио', trainer: 'М. Орлова' }
  ],
  sat: [
    { time: '11:00', title: 'Функциональный тренинг', trainer: 'Д. Волков' },
    { time: '13:00', title: 'Пауэрлифтинг', trainer: 'С. Громов' }
  ],
  sun: [
    { time: '11:00', title: 'Йога и растяжка', trainer: 'Е. Ким' }
  ]
};

const scheduleDayButtons = document.querySelectorAll('.schedule-day');
const scheduleList = document.getElementById('schedule-list');

function renderSchedule(dayKey) {
  if (!scheduleList) return;

  const items = scheduleData[dayKey] || [];
  scheduleList.innerHTML = '';

  if (items.length === 0) {
    const li = document.createElement('li');
    li.className = 'schedule__item';
    li.textContent = 'В этот день тренировок нет.';
    scheduleList.appendChild(li);
    return;
  }

  items.forEach(function (item) {
    const li = document.createElement('li');
    li.className = 'schedule__item';

    const time = document.createElement('span');
    time.className = 'schedule__time';
    time.textContent = item.time;

    const info = document.createElement('span');
    info.className = 'schedule__info';
    info.textContent = item.title + ' · ' + item.trainer;

    li.appendChild(time);
    li.appendChild(info);
    scheduleList.appendChild(li);
  });
}

if (scheduleDayButtons.length > 0) {
  scheduleDayButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      scheduleDayButtons.forEach(function (btn) {
        btn.classList.remove('is-active');
      });
      button.classList.add('is-active');

      const dayKey = button.dataset.day;
      renderSchedule(dayKey);
    });
  });

  renderSchedule('mon');
}

// ---------- 4. Аккордеон "Популярные направления" ----------
const faqItems = document.querySelectorAll('.faq-item');

faqItems.forEach(function (item) {
  const head = item.querySelector('.faq-item__head');
  const body = item.querySelector('.faq-item__body');
  const icon = item.querySelector('.faq-item__icon');

  if (!head || !body) return;

  head.addEventListener('click', function () {
    const isOpen = item.classList.contains('is-open');

    faqItems.forEach(function (otherItem) {
      otherItem.classList.remove('is-open');
      const otherHead = otherItem.querySelector('.faq-item__head');
      const otherIcon = otherItem.querySelector('.faq-item__icon');
      if (otherHead) otherHead.setAttribute('aria-expanded', 'false');
      if (otherIcon) otherIcon.textContent = '+';
    });

    if (!isOpen) {
      item.classList.add('is-open');
      head.setAttribute('aria-expanded', 'true');
      if (icon) icon.textContent = '−';
    }
  });
});