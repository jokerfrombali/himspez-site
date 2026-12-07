(function () {
  'use strict';
  var goal = function (name) {
    try { if (window.ym && window.HS && HS.metrica) ym(parseInt(HS.metrica, 10), 'reachGoal', name); } catch (e) {}
  };

  // каталог: выпадающее меню
  var cb = document.getElementById('catbtn');
  if (cb) {
    var btn = cb.querySelector('button');
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = cb.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', function (e) {
      if (!cb.contains(e.target)) { cb.classList.remove('open'); btn.setAttribute('aria-expanded', 'false'); }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { cb.classList.remove('open'); btn.setAttribute('aria-expanded', 'false'); }
    });
  }

  // фильтр карточек внутри категории
  var f = document.getElementById('prodfilter');
  if (f) {
    var items = [].slice.call(document.querySelectorAll('[data-name]'));
    var cnt = document.getElementById('prodcount');
    f.addEventListener('input', function () {
      var q = f.value.trim().toLowerCase(), n = 0;
      items.forEach(function (el) {
        var ok = !q || el.getAttribute('data-name').indexOf(q) !== -1;
        el.style.display = ok ? '' : 'none';
        if (ok) n++;
      });
      if (cnt) cnt.textContent = n;
    });
  }

  // цели Метрики
  document.querySelectorAll('form[data-goal]').forEach(function (form) {
    form.addEventListener('submit', function () { goal(form.getAttribute('data-goal')); });
  });
  document.querySelectorAll('a[href^="tel:"]').forEach(function (a) {
    a.addEventListener('click', function () { goal('phone_click'); });
  });
  document.querySelectorAll('a[href^="mailto:"]').forEach(function (a) {
    a.addEventListener('click', function () { goal('email_click'); });
  });
  document.querySelectorAll('[data-rfq]').forEach(function (a) {
    a.addEventListener('click', function () { goal('rfq_click'); });
  });
})();
