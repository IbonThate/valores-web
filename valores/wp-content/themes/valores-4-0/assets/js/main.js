(function () {
  var root = document.documentElement, KEY = 'v4-a11y', s = { size: 100, contrast: false };
  try { s = Object.assign(s, JSON.parse(localStorage.getItem(KEY) || '{}')); } catch (e) {}

  function apply() {
    root.style.fontSize = s.size + '%';
    root.classList.toggle('hc', !!s.contrast);
    document.querySelectorAll('[data-a11y="contrast"]').forEach(function (b) { b.setAttribute('aria-pressed', String(!!s.contrast)); });
    try { localStorage.setItem(KEY, JSON.stringify(s)); } catch (e) {}
  }
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-a11y]'); if (!b) return;
    var a = b.dataset.a11y;
    if (a === 'bigger') s.size = Math.min(150, s.size + 10);
    if (a === 'smaller') s.size = Math.max(80, s.size - 10);
    if (a === 'contrast') s.contrast = !s.contrast;
    if (a === 'reset') s = { size: 100, contrast: false };
    apply();
  });
  apply();

  var t = document.getElementById('nav-toggle'), n = document.getElementById('primary-nav');
  if (t && n) {
    t.addEventListener('click', function () {
      var open = t.getAttribute('aria-expanded') === 'true';
      t.setAttribute('aria-expanded', String(!open));
      n.classList.toggle('hidden', open);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && t.getAttribute('aria-expanded') === 'true') { t.click(); t.focus(); }
    });
  }
})();

document.querySelectorAll('[data-poster-carousel]').forEach(function (carousel) {
  var slides = Array.from(carousel.querySelectorAll('[data-poster-slide]'));
  var stack = carousel.querySelector('.v4-gallery-stack');
  var previews = Array.from(stack.querySelectorAll('[data-poster-preview]'));
  var status = carousel.querySelector('[data-poster-status]');
  var panel = carousel.querySelector('.v4-home-gallery');
  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  var resize;
  var index = 0;

  function show(next) {
    var previousHeight = panel.getBoundingClientRect().height;
    if (resize) {
      resize.cancel();
      resize = null;
    }
    panel.classList.remove('v4-gallery-resizing');
    index = next;
    slides.forEach(function (slide, position) {
      var active = position === index;
      var preview = previews[position];
      slide.hidden = !active;
      preview.dataset.position = active ? 'front' : position === (index + 1) % slides.length ? 'right' : 'left';
      preview.setAttribute('aria-label', active ? preview.dataset.viewLabel : preview.dataset.selectLabel);
      if (active) preview.setAttribute('aria-current', 'true');
      else preview.removeAttribute('aria-current');
    });
    status.textContent = (index + 1) + ' / ' + slides.length + ' · ' + slides[index].querySelector('h3').textContent;

    if (!carousel.classList.contains('v4-gallery-enhanced') || reducedMotion.matches) return;
    var nextHeight = panel.getBoundingClientRect().height;
    if (Math.abs(previousHeight - nextHeight) < 1) return;

    panel.classList.add('v4-gallery-resizing');
    resize = panel.animate(
      { height: [previousHeight + 'px', nextHeight + 'px'] },
      { duration: 280, easing: 'ease-in-out' }
    );
    resize.onfinish = function () {
      panel.classList.remove('v4-gallery-resizing');
      resize = null;
    };
  }

  previews.forEach(function (preview, position) {
    preview.addEventListener('click', function (event) {
      if (position === index) return;
      event.preventDefault();
      show(position);
    });
  });
  show(0);
  carousel.classList.add('v4-gallery-enhanced');
  stack.hidden = false;
  status.hidden = false;
});
