/* Menu mobile des pages intérieures (l'accueil a le même code dans son script inline). */
(function () {
  var t = document.getElementById('toggle'), m = document.getElementById('menu');
  if (!t || !m) return;
  t.addEventListener('click', function () {
    var o = m.classList.toggle('open');
    t.setAttribute('aria-expanded', String(o));
  });
  m.querySelectorAll('a').forEach(function (a) {
    a.addEventListener('click', function () { m.classList.remove('open'); t.setAttribute('aria-expanded', 'false'); });
  });
})();
