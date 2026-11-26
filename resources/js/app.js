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
let current = null;

function openDetails(index) {
  $.get($links.eq(index).attr('href'), function (html) {
    $('#details-modal .modal-content').html(html);
    initPopovers();
    current = index;
    Modal.getOrCreateInstance(modalElement).show();
  });
}

if (modalElement) {
  $links.on('click', function (e) {
    e.preventDefault();
    openDetails($links.index(this));
  });

  modalElement.addEventListener('hidden.bs.modal', function () {
    current = null;
  });

  $(document).on('keydown', function (e) {
    if (current === null) return; // окно не открыто

    if (e.key === 'ArrowRight') {
      openDetails((current + 1) % $links.length);
    } else if (e.key === 'ArrowLeft') {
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
