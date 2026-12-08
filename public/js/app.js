(function () {
  'use strict';
  var d = document.documentElement;
  var $ = function (id) { return document.getElementById(id); };
  var IC = {
    sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.5 1.5M17.5 17.5L19 19M19 5l-1.5 1.5M6.5 17.5L5 19"/>',
    moon: '<path d="M21 13A9 9 0 1111 3a7 7 0 0010 10z"/>'
  };

  function ic(name) {
    return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' + IC[name] + '</svg>';
  }

  function setTheme(theme) {
    d.setAttribute('data-theme', theme);
    try { localStorage.setItem('th', theme); } catch (error) {}
    var button = $('th');
    if (button) button.innerHTML = ic(theme === 'dark' ? 'sun' : 'moon');
  }

  function swapTheme(event) {
    var next = d.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    var button = event.target.closest('#th');
    if (!button) return;
    var rect = button.getBoundingClientRect();
    var x = rect.left + rect.width / 2;
    var y = rect.top + rect.height / 2;
    var radius = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
    if (document.startViewTransition && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
      document.startViewTransition(function () { setTheme(next); }).ready.then(function () {
        d.animate(
          { clipPath: ['circle(0 at ' + x + 'px ' + y + 'px)', 'circle(' + radius + 'px at ' + x + 'px ' + y + 'px)'] },
          { duration: 550, easing: 'ease-in-out', pseudoElement: '::view-transition-new(root)' }
        );
      });
    } else {
      d.classList.add('tt');
      setTheme(next);
      setTimeout(function () { d.classList.remove('tt'); }, 450);
    }
  }

  function clock() {
    var time = $('tm');
    var date = $('dt');
    if (!time && !date) return;
    var now = new Date();
    if (time) time.textContent = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    if (date) date.textContent = now.toLocaleDateString([], { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
  }

  var skeleton = '<div><i class="sk" style="width:220px;height:26px"></i><i class="sk" style="width:340px;max-width:80%;height:14px;margin:10px 0 20px"></i></div><div class="grid">' +
    [1, 2, 3, 4].map(function () { return '<div class="card"><i class="sk" style="width:38px;height:38px;border-radius:50%"></i><i class="sk" style="width:60%;height:12px;margin-top:14px"></i><i class="sk" style="width:40%;height:24px;margin-top:10px"></i></div>'; }).join('') +
    '</div><div class="card">' + [1, 2, 3, 4, 5].map(function () { return '<i class="sk" style="height:16px;margin-bottom:16px"></i>'; }).join('') + '</div>';

  function initAuth() {
    var form = document.querySelector('[data-auth-form]');
    if (!form) return;

    var password = $('password');
    var confirmation = $('password_confirmation');
    var strength = document.querySelector('.auth-strength');
    var strengthText = $('password-strength-text');
    var matchText = $('password-match-message');
    var submitButton = form.querySelector('[data-submit-button]');
    var submitLabel = submitButton ? submitButton.querySelector('.auth-submit-label') : null;
    var isRegister = !!confirmation;
    var originalLabel = submitLabel ? submitLabel.textContent : '';

    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
      button.addEventListener('click', function () {
        var input = $(button.getAttribute('data-password-toggle'));
        if (!input) return;
        var reveal = input.type === 'password';
        input.type = reveal ? 'text' : 'password';
        button.textContent = reveal ? 'Hide' : 'Show';
        button.setAttribute('aria-label', (reveal ? 'Hide' : 'Show') + (input.id === 'password' ? ' password' : ' confirm password'));
        button.setAttribute('aria-pressed', reveal ? 'true' : 'false');
        input.focus();
      });
    });

    function updateStrength() {
      if (!password || !strength) return;
      var value = password.value;
      var score = 0;
      if (value.length >= 8) score++;
      if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
      if (/\d/.test(value)) score++;
      if (/[^A-Za-z0-9]/.test(value)) score++;
      if (!value) {
        strength.removeAttribute('data-strength');
        if (strengthText) strengthText.textContent = 'Use at least 8 characters with a mix of letters and numbers.';
        return;
      }
      strength.setAttribute('data-strength', String(Math.max(1, score)));
      if (strengthText) {
        strengthText.textContent = ['Try a longer password.', 'Weak password', 'Fair password', 'Good password', 'Strong password'][score];
      }
    }

    function updateMatch() {
      if (!password || !confirmation) return true;
      var hasValue = confirmation.value.length > 0;
      var matches = password.value === confirmation.value;
      confirmation.setCustomValidity(hasValue && !matches ? 'Passwords do not match.' : '');
      if (matchText) matchText.textContent = hasValue && !matches ? 'Passwords do not match.' : (hasValue && matches ? 'Passwords match.' : '');
      if (matchText) matchText.classList.toggle('match-ok', hasValue && matches);
      return !hasValue || matches;
    }

    if (password) password.addEventListener('input', function () { updateStrength(); updateMatch(); });
    if (confirmation) confirmation.addEventListener('input', updateMatch);
    updateStrength();

    form.addEventListener('submit', function (event) {
      updateMatch();
      if (!form.reportValidity()) {
        event.preventDefault();
        var invalid = form.querySelector(':invalid');
        if (invalid) invalid.focus();
        return;
      }
      if (form.dataset.submitting === 'true') {
        event.preventDefault();
        return;
      }
      form.dataset.submitting = 'true';
      form.classList.add('is-submitted');
      if (submitButton) {
        submitButton.classList.add('is-loading');
        submitButton.setAttribute('aria-busy', 'true');
        submitButton.disabled = true;
      }
      if (submitLabel) submitLabel.textContent = isRegister ? 'Creating account…' : 'Signing in…';
    });

    var errorNotice = document.querySelector('[data-auth-error]');
    if (errorNotice) {
      errorNotice.setAttribute('tabindex', '-1');
      window.requestAnimationFrame(function () { errorNotice.focus({ preventScroll: true }); });
    }
  }

  setTheme(d.getAttribute('data-theme') || 'dark');
  clock();
  if ($('tm') || $('dt')) window.setInterval(clock, 1000);
  initAuth();

  document.addEventListener('click', function (event) {
    var target = event.target;
    if (!target || !target.closest) return;
    if (target.closest('#th')) return swapTheme(event);
    if (target.closest('#mb')) { document.body.classList.toggle('mn'); return; }
    if (target.closest('#av')) {
      var userMenu = $('um');
      if (userMenu) userMenu.classList.toggle('open');
      return;
    }
    var group = target.closest('.gh');
    if (group) {
      group.classList.toggle('open');
      if (group.nextElementSibling) group.nextElementSibling.classList.toggle('open');
      return;
    }
    var anchor = target.closest('nav a, .menu a, .qa a');
    if (anchor && anchor.origin === location.origin && anchor.pathname !== location.pathname && !event.metaKey && !event.ctrlKey) {
      var main = $('main');
      if (main) main.innerHTML = skeleton;
    }
    var menu = $('um');
    if (menu && !target.closest('.um')) menu.classList.remove('open');
    if (!target.closest('nav')) document.body.classList.remove('mn');
  });
})();
