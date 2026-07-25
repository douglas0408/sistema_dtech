/**
 * Máscara e validação - Delivery Auth
 * Telefone: (00) 0000-0000 ou (00) 00000-0000
 * Email: formato válido com @
 */
(function (window) {
  'use strict';

  function onlyDigits(v) {
    return String(v || '').replace(/\D/g, '');
  }

  function maskPhoneBR(value) {
    var v = onlyDigits(value).slice(0, 11);
    var ddd = v.slice(0, 2);
    var rest = v.slice(2);
    if (!v.length) return '';
    if (v.length <= 2) return '(' + ddd;
    if (v.length <= 6) {
      // (00) 0000
      return '(' + ddd + ') ' + rest;
    }
    if (v.length <= 10) {
      // (00) 0000-0000
      return '(' + ddd + ') ' + rest.slice(0, 4) + '-' + rest.slice(4);
    }
    // (00) 00000-0000
    return '(' + ddd + ') ' + rest.slice(0, 5) + '-' + rest.slice(5);
  }

  function isValidEmail(email) {
    email = String(email || '').trim();
    if (!email) return false;
    // usuario@dominio.tld (permite .com, .com.br, etc.)
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/i.test(email);
  }

  function isValidPhoneDigits(d) {
    d = onlyDigits(d);
    return d.length === 10 || d.length === 11;
  }

  /** Campo que aceita telefone OU e-mail (login) */
  function bindMailPhoneInput(el) {
    if (!el) return;
    el.setAttribute('autocomplete', 'username');
    el.setAttribute('inputmode', 'text');

    el.addEventListener('input', function () {
      var raw = el.value;
      // se tem letras ou @ trata como e-mail (sem máscara)
      if (/[a-zA-Z@]/.test(raw)) {
        // remove caracteres inválidos básicos de telefone residual
        return;
      }
      el.value = maskPhoneBR(raw);
    });

    el.addEventListener('blur', function () {
      var v = el.value.trim();
      if (!v) return;
      if (v.indexOf('@') >= 0) {
        if (!isValidEmail(v)) {
          el.classList.add('is-invalid');
          showHint(el, 'Informe um e-mail válido (ex: nome@gmail.com)');
        } else {
          el.classList.remove('is-invalid');
          clearHint(el);
        }
      } else {
        var d = onlyDigits(v);
        if (!isValidPhoneDigits(d)) {
          el.classList.add('is-invalid');
          showHint(el, 'Telefone: (00) 0000-0000 ou (00) 00000-0000');
        } else {
          el.classList.remove('is-invalid');
          el.value = maskPhoneBR(d);
          clearHint(el);
        }
      }
    });
  }

  function bindPhoneInput(el) {
    if (!el) return;
    el.setAttribute('inputmode', 'numeric');
    el.setAttribute('maxlength', '15');
    // formata valor inicial
    if (el.value) el.value = maskPhoneBR(el.value);

    el.addEventListener('input', function () {
      el.value = maskPhoneBR(el.value);
    });
    el.addEventListener('blur', function () {
      var d = onlyDigits(el.value);
      if (d && !isValidPhoneDigits(d)) {
        el.classList.add('is-invalid');
        showHint(el, 'Use DDD + número: (00) 0000-0000 ou (00) 00000-0000');
      } else if (d) {
        el.classList.remove('is-invalid');
        el.value = maskPhoneBR(d);
        clearHint(el);
      }
    });
  }

  function bindEmailInput(el) {
    if (!el) return;
    el.setAttribute('type', 'email');
    el.addEventListener('blur', function () {
      var v = el.value.trim();
      if (!v) return;
      if (!isValidEmail(v)) {
        el.classList.add('is-invalid');
        showHint(el, 'E-mail inválido. Ex: nome@gmail.com');
      } else {
        el.classList.remove('is-invalid');
        clearHint(el);
      }
    });
  }

  function showHint(el, msg) {
    clearHint(el);
    var s = document.createElement('small');
    s.className = 'delivery-auth-hint text-danger';
    s.style.display = 'block';
    s.style.marginTop = '4px';
    s.textContent = msg;
    el.parentNode.appendChild(s);
  }
  function clearHint(el) {
    if (!el || !el.parentNode) return;
    var old = el.parentNode.querySelectorAll('.delivery-auth-hint');
    old.forEach(function (n) { n.remove(); });
  }

  function bindLoginForm(form) {
    if (!form) return;
    form.addEventListener('submit', function (e) {
      var mp = form.querySelector('[name="mail_phone"], #mail_phone');
      if (!mp) return;
      var v = (mp.value || '').trim();
      if (v.indexOf('@') >= 0) {
        if (!isValidEmail(v)) {
          e.preventDefault();
          mp.classList.add('is-invalid');
          showHint(mp, 'Informe um e-mail válido (ex: nome@gmail.com)');
          mp.focus();
          return false;
        }
      } else {
        var d = onlyDigits(v);
        if (!isValidPhoneDigits(d)) {
          e.preventDefault();
          mp.classList.add('is-invalid');
          showHint(mp, 'Telefone inválido. Ex: (43) 9999-9999 ou (43) 99999-9999');
          mp.focus();
          return false;
        }
        // envia só dígitos no telefone para facilitar backend
        mp.value = d;
      }
    });
  }

  function bindAdminClientForm(form) {
    if (!form) return;
    form.addEventListener('submit', function (e) {
      var cel = form.querySelector('[name="celular"]');
      var em = form.querySelector('[name="email"]');
      if (cel) {
        var d = onlyDigits(cel.value);
        if (!isValidPhoneDigits(d)) {
          e.preventDefault();
          cel.classList.add('is-invalid');
          showHint(cel, 'Celular inválido. Ex: (43) 99999-9999');
          cel.focus();
          return false;
        }
        // mantém máscara visual; backend normaliza
      }
      if (em && em.value && !isValidEmail(em.value)) {
        e.preventDefault();
        em.classList.add('is-invalid');
        showHint(em, 'E-mail inválido');
        em.focus();
        return false;
      }
    });
  }

  window.DeliveryAuth = {
    maskPhoneBR: maskPhoneBR,
    onlyDigits: onlyDigits,
    isValidEmail: isValidEmail,
    isValidPhoneDigits: isValidPhoneDigits,
    bindMailPhoneInput: bindMailPhoneInput,
    bindPhoneInput: bindPhoneInput,
    bindEmailInput: bindEmailInput,
    bindLoginForm: bindLoginForm,
    bindAdminClientForm: bindAdminClientForm
  };

  document.addEventListener('DOMContentLoaded', function () {
    var mailPhone = document.getElementById('mail_phone');
    if (mailPhone) {
      bindMailPhoneInput(mailPhone);
      var form = mailPhone.closest('form');
      bindLoginForm(form);
    }
    var tel = document.getElementById('telefone') || document.getElementById('celular');
    if (tel && tel.name === 'celular') bindPhoneInput(tel);
    // admin edit
    var adminCel = document.querySelector('form [name="celular"]');
    if (adminCel && !mailPhone) bindPhoneInput(adminCel);
    var adminEmail = document.querySelector('form [name="email"]');
    if (adminEmail && adminEmail.closest('form') && !mailPhone) {
      bindEmailInput(adminEmail);
      bindAdminClientForm(adminEmail.closest('form'));
    }
    // registro delivery
    var regEmail = document.querySelector('form[action*="registro"] [name="email"]');
    if (regEmail) bindEmailInput(regEmail);
  });
})(window);
