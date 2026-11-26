import $ from 'jquery';
import { Modal, Popover, Toast } from 'bootstrap';

// ---------- Popover: подсказки внутри модального окна ----------
function initPopovers() {
  $('[data-bs-toggle="popover"]').each(function () {
    Popover.getOrCreateInstance(this);
  });
}

initPopovers();

// ---------- Toast: кнопка "Загрузить" ----------
const toast = new Toast($('#download-toast')[0]);

$(document).on('click', '.btn-download', function () {
  toast.show();
});

// ---------- Модальное окно: содержимое берём из действия show, переключение стрелками ----------
const modalElement = $('#details-modal')[0];
const $links = $('.btn-details');
let current = null;     // индекс открытого локомотива (null, если окно закрыто)
let switching = false;  // идёт анимация открытия или переключения

function showDetails(index, html) {
  switching = true;
  $('#details-modal .modal-content').html(html);
  initPopovers();
  current = index;
  Modal.getOrCreateInstance(modalElement).show();
}

function openDetails(index) {
  $.get($links.eq(index).attr('href'), function (html) {
    if (current === null) {
      // окно закрыто: просто открываем
      showDetails(index, html);
    } else {
      // окно открыто: закрываем и открываем с новым содержимым (анимация fade)
      modalElement.addEventListener('hidden.bs.modal', function () {
        showDetails(index, html);
      }, { once: true });

      Modal.getOrCreateInstance(modalElement).hide();
    }
  }).fail(function () {
    switching = false;
  });
}

if (modalElement) {
  $links.on('click', function (e) {
    e.preventDefault();
    openDetails($links.index(this));
  });

  modalElement.addEventListener('shown.bs.modal', function () {
    switching = false;
  });

  modalElement.addEventListener('hidden.bs.modal', function () {
    current = null;
  });

  $(document).on('keydown', function (e) {
    if (current === null || switching) return; // окно закрыто или идёт анимация

    if (e.key === 'ArrowRight') {
      switching = true;
      openDetails((current + 1) % $links.length);
    } else if (e.key === 'ArrowLeft') {
      switching = true;
      openDetails((current - 1 + $links.length) % $links.length);
    }
  });
}

// ---------- Валидация форм Bootstrap ----------
(() => {
  'use strict'

  const forms = document.querySelectorAll('.needs-validation')

  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }

      form.classList.add('was-validated')
    }, false)
  })
})()
