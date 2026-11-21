import $ from 'jquery';
import { Toast } from 'bootstrap';

// ---------- Toast: кнопка "Загрузить" ----------
const toast = new Toast($('#download-toast')[0]);

$('.btn-download').on('click', function () {
  toast.show();
});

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
