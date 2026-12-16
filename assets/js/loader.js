/**
 * KhareedBecho Page Loader
 *
 * Non-blocking: only appears if the page is genuinely slow (>400ms),
 * never intercepts clicks, and always removes itself within 1.8s —
 * previously it flashed over already-rendered pages and could stick
 * until every CDN asset finished loading.
 */
(function () {
  var shown = false;
  var container = null;

  function hide() {
    if (!container) return;
    container.classList.add('loaded');
    var el = container;
    container = null;
    setTimeout(function () {
      if (el.parentNode) el.parentNode.removeChild(el);
    }, 300);
  }

  function show() {
    if (shown || !document.body) return;
    shown = true;
    container = document.createElement('div');
    container.className = 'kb-page-loading';
    container.setAttribute('aria-hidden', 'true');

    var spinner = document.createElement('div');
    spinner.className = 'kb-spinner';
    container.appendChild(spinner);

    var text = document.createElement('div');
    text.className = 'kb-loading-text';
    text.textContent = 'Loading...';
    container.appendChild(text);

    document.body.appendChild(container);
    // Hard failsafe: never stay on screen.
    setTimeout(hide, 1800);
  }

  var showTimer = setTimeout(show, 400);

  function ready() {
    clearTimeout(showTimer);
    hide();
  }

  if (document.readyState === 'interactive' || document.readyState === 'complete') {
    ready();
  } else {
    document.addEventListener('DOMContentLoaded', ready);
  }
  window.addEventListener('load', ready);
})();
