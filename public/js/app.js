(function () {
  var d = document.documentElement, $ = function (i) { return document.getElementById(i); };
  var IC = {
    sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.5 1.5M17.5 17.5L19 19M19 5l-1.5 1.5M6.5 17.5L5 19"/>',
    moon: '<path d="M21 13A9 9 0 1111 3a7 7 0 0010 10z"/>'
  };
  function ic(n) { return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' + IC[n] + '</svg>'; }
  function setTheme(t) {
    d.setAttribute('data-theme', t);
    try { localStorage.setItem('th', t); } catch (e) {}
    var b = $('th'); if (b) b.innerHTML = ic(t === 'dark' ? 'sun' : 'moon');
  }
  function swap(e) {
    var n = d.getAttribute('data-theme') === 'dark' ? 'light' : 'dark',
      r = e.target.closest('#th').getBoundingClientRect(), x = r.left + r.width / 2, y = r.top + r.height / 2,
      R = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
    if (document.startViewTransition && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
      document.startViewTransition(function () { setTheme(n); }).ready.then(function () {
        d.animate({ clipPath: ['circle(0 at ' + x + 'px ' + y + 'px)', 'circle(' + R + 'px at ' + x + 'px ' + y + 'px)'] },
          { duration: 550, easing: 'ease-in-out', pseudoElement: '::view-transition-new(root)' });
      });
    } else {
      d.classList.add('tt'); setTheme(n); setTimeout(function () { d.classList.remove('tt'); }, 450);
    }
  }
  function clock() {
    var t = new Date();
    $('tm').textContent = t.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    $('dt').textContent = t.toLocaleDateString([], { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
  }
  var SK = '<div><i class="sk" style="width:220px;height:26px"></i><i class="sk" style="width:340px;max-width:80%;height:14px;margin:10px 0 20px"></i></div><div class="grid">' +
    [1, 2, 3, 4].map(function () { return '<div class="card"><i class="sk" style="width:38px;height:38px;border-radius:50%"></i><i class="sk" style="width:60%;height:12px;margin-top:14px"></i><i class="sk" style="width:40%;height:24px;margin-top:10px"></i></div>'; }).join('') +
    '</div><div class="card">' + [1, 2, 3, 4, 5].map(function () { return '<i class="sk" style="height:16px;margin-bottom:16px"></i>'; }).join('') + '</div>';
  setTheme(d.getAttribute('data-theme') || 'light');
  clock(); setInterval(clock, 1000);
  document.addEventListener('click', function (e) {
    var t = e.target;
    if (t.closest('#th')) return swap(e);
    if (t.closest('#mb')) return document.body.classList.toggle('mn');
    if (t.closest('#av')) return $('um').classList.toggle('open');
    var g = t.closest('.gh');
    if (g) { g.classList.toggle('open'); g.nextElementSibling.classList.toggle('open'); return; }
    var a = t.closest('nav a, .menu a, .qa a');
    if (a && a.origin === location.origin && a.pathname !== location.pathname && !e.metaKey && !e.ctrlKey) $('main').innerHTML = SK;
    if (!t.closest('.um')) $('um').classList.remove('open');
    if (!t.closest('nav')) document.body.classList.remove('mn');
  });
})();
