/**
 * JSprocket – layout "tables": optional horizontal slider with group/single stepping, dots, loop and autoplay.
 * Scrolling itself is native (CSS scroll snap), so touch, trackpad and keyboard work as usual.
 * (C) 2026 Ewando LLC – GNU General Public License version 2 or later
 */
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

const setup = (root) => {
  const viewport = root.querySelector('.jps-tables-viewport');
  const track = root.querySelector('.jps-tables-track');
  const cards = [...root.querySelectorAll('.jps-plan')];
  const nav = root.querySelector('.jps-tables-nav');
  const prev = root.querySelector('[data-prev]');
  const next = root.querySelector('[data-next]');
  const dots = root.querySelector('[data-dots]');
  const toggle = root.querySelector('[data-jps-toggle]');
  const sets = root.dataset.sets === '1';
  const loop = root.dataset.loop === '1';
  const delay = Number(root.dataset.autoplay) || 0;

  if (!viewport || !track || cards.length === 0) {
    return;
  }

  const maxScroll = () => Math.max(0, viewport.scrollWidth - viewport.clientWidth);
  const offset = (index) => cards[index].offsetLeft - cards[0].offsetLeft;
  const stepWidth = () => (cards.length > 1 ? offset(1) : track.clientWidth);
  const perPage = () => Math.max(1, Math.round((track.clientWidth + 1) / Math.max(1, stepWidth())));
  const stride = () => (sets ? perPage() : 1);
  const pageCount = () => {
    const visible = perPage();
    if (cards.length <= visible) return 1;
    return sets ? Math.ceil(cards.length / visible) : cards.length - visible + 1;
  };
  const atStart = () => viewport.scrollLeft <= 2;
  const atEnd = () => viewport.scrollLeft >= maxScroll() - 2;
  const currentIndex = () => (atEnd() ? Math.max(0, cards.length - perPage()) : Math.round(viewport.scrollLeft / Math.max(1, stepWidth())));

  const goToIndex = (index) => {
    const maxIndex = Math.max(0, cards.length - 1);
    const target = Math.max(0, Math.min(maxIndex, index));
    viewport.scrollTo({
      left: Math.min(offset(target), maxScroll()),
      behavior: reducedMotion.matches ? 'auto' : 'smooth',
    });
  };

  const goToPage = (page) => goToIndex(page * stride());

  const stepBy = (dir) => {
    const jump = stride();
    if (dir < 0) {
      if (atStart()) {
        if (loop) goToPage(pageCount() - 1);
        return;
      }
      goToIndex(Math.max(0, Math.round(viewport.scrollLeft / Math.max(1, stepWidth())) - jump));
      return;
    }
    if (atEnd()) {
      if (loop) goToIndex(0);
      return;
    }
    goToIndex(Math.round(viewport.scrollLeft / Math.max(1, stepWidth())) + jump);
  };

  const update = () => {
    const overflow = maxScroll() > 2;
    if (nav) nav.hidden = !overflow;
    if (prev) prev.disabled = !loop && (!overflow || atStart());
    if (next) next.disabled = !loop && (!overflow || atEnd());

    if (!dots) {
      return;
    }

    const count = pageCount();
    if (dots.children.length !== count) {
      dots.replaceChildren(...Array.from({ length: count }, (_, page) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.setAttribute('aria-label', (root.dataset.labelPage || '%d').replace('%d', String(page + 1)));
        dot.addEventListener('click', () => goToPage(page));
        return dot;
      }));
    }

    const active = atEnd()
      ? count - 1
      : Math.min(count - 1, Math.floor(currentIndex() / stride()));
    [...dots.children].forEach((dot, page) => dot.setAttribute('aria-current', String(page === active)));
  };

  prev?.addEventListener('click', () => stepBy(-1));
  next?.addEventListener('click', () => stepBy(1));

  viewport.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowLeft') {
      event.preventDefault();
      stepBy(-1);
    } else if (event.key === 'ArrowRight') {
      event.preventDefault();
      stepBy(1);
    }
  });

  let frame = 0;
  viewport.addEventListener('scroll', () => {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(update);
  }, { passive: true });

  new ResizeObserver(update).observe(viewport);
  update();

  if (!delay) {
    return;
  }

  let timer = 0;
  let playing = !reducedMotion.matches;
  let hovered = false;

  const tick = () => (atEnd() ? goToIndex(0) : stepBy(1));
  const restart = () => {
    window.clearInterval(timer);
    if (playing && !hovered && maxScroll() > 2) timer = window.setInterval(tick, delay);
  };

  const setPlaying = (value) => {
    playing = value;
    if (toggle) {
      toggle.setAttribute('aria-pressed', String(!playing));
      toggle.setAttribute('aria-label', playing ? toggle.dataset.labelPause : toggle.dataset.labelPlay);
      toggle.firstElementChild.className = playing ? 'jps-icon-pause' : 'jps-icon-play';
    }
    restart();
  };

  root.addEventListener('mouseenter', () => { hovered = true; restart(); });
  root.addEventListener('mouseleave', () => { hovered = false; restart(); });
  viewport.addEventListener('focusin', () => { hovered = true; restart(); });
  viewport.addEventListener('focusout', () => { hovered = false; restart(); });
  toggle?.addEventListener('click', () => setPlaying(!playing));

  setPlaying(playing);
};

document.querySelectorAll('[data-jps-tables-slider]').forEach(setup);
