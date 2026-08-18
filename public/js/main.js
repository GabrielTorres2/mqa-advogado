(function () {
  var nav = document.getElementById('site-nav');
  var openBtn = document.querySelector('[data-nav-open]');
  var closeBtn = document.querySelector('[data-nav-close]');

  if (!nav || !openBtn || !closeBtn) return;

  openBtn.addEventListener('click', function () {
    nav.classList.add('is-open');
  });

  closeBtn.addEventListener('click', function () {
    nav.classList.remove('is-open');
  });

  nav.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', function () {
      nav.classList.remove('is-open');
    });
  });
})();
