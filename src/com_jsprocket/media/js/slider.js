/** JSprocket Slider. (C) 2026 Ewando LLC; GPL version 2 or later. */
const reduced = matchMedia('(prefers-reduced-motion: reduce)');

for (const root of document.querySelectorAll('[data-jps-slider]')) {
  const track = root.querySelector('.jps-slider-track');
  const items = [...root.querySelectorAll('[data-slider-item]')];
  const prev = root.querySelector('[data-slider-prev]');
  const next = root.querySelector('[data-slider-next]');
  const dots = root.querySelector('[data-slider-dots]');
  const play = root.querySelector('[data-slider-play]');
  const status = root.querySelector('[data-slider-status]');
  const centered = root.classList.contains('jps-slider-centered');
  let visible = items.slice(), index = 0, timer = 0, pages = [];
  let filtering = false, filterKey = '*', filterRevision = 0, filterAnimations = [], cardObserver = null;
  const filterSpeed = ['fast', 'slow'].includes(root.dataset.filterSpeed) ? root.dataset.filterSpeed : 'normal';
  const filterDuration = {fast: 220, normal: 380, slow: 600}[filterSpeed];
  let paused = reduced.matches, hovered = false, focused = false, drag = null, dragged = false;

  const perView = () => Math.max(1, Math.min(Number(root.dataset.columns) || 3,
    parseFloat(getComputedStyle(root).getPropertyValue('--slider-per-view')) || 1));
  const stride = () => root.dataset.sets === '1' ? Math.floor(perView()) : 1;
  const limits = () => {
    // Center a middle card on wide rows. Never reserve an empty card before the first image.
    const side = centered ? Math.floor((Math.min(perView(), visible.length) - 1) / 2) : 0;
    return [Math.max(0, side), Math.max(0, visible.length - (centered ? 1 + side : Math.floor(perView())))];
  };
  const position = item => {
    const a = item.getBoundingClientRect(), b = track.getBoundingClientRect();
    const target = a.left - b.left + track.scrollLeft - (centered ? (track.clientWidth - a.width) / 2 : 2);
    return Math.max(0, Math.min(track.scrollWidth - track.clientWidth, target));
  };
  const update = () => {
    const [first, last] = limits();
    const fits = track.scrollWidth <= track.clientWidth + 2;
    if (prev) prev.disabled = filtering || fits || !visible.length || (root.dataset.loop !== '1' && index <= first);
    if (next) next.disabled = filtering || fits || !visible.length || (root.dataset.loop !== '1' && index >= last);
    const activePage = pages.reduce((best, n, i) => Math.abs(n - index) < Math.abs(pages[best] - index) ? i : best, 0);
    [...(dots?.children || [])].forEach((button, n) => {
      button.setAttribute('aria-current', String(n === activePage));
      button.disabled = filtering;
    });
    if (status) status.textContent = visible.length ? `${Math.min(index + 1, visible.length)} / ${visible.length}` : '0 / 0';
  };
  const go = n => {
    if (!visible.length || filtering) return;
    const [first, last] = limits();
    if (root.dataset.loop === '1') n = n < first ? last : n > last ? first : n;
    index = Math.max(first, Math.min(last, n));
    track.scrollTo({left: position(visible[index]), behavior: reduced.matches ? 'auto' : 'smooth'});
    update();
  };
  const rebuild = () => {
    const [first, last] = limits();
    track.classList.toggle('jps-slider-short', centered && visible.length <= perView());
    pages = [];
    for (let i = first; i <= last; i += stride()) pages.push(i);
    if (pages.at(-1) !== last) pages.push(last);
    index = Math.max(first, Math.min(index, last));
    if (visible[index]) track.scrollTo({left: position(visible[index]), behavior: 'instant'});
    if (dots) {
      dots.replaceChildren();
      if (track.scrollWidth > track.clientWidth + 2) {
        for (const n of pages) {
          const button = document.createElement('button');
          button.type = 'button';
          button.setAttribute('aria-label', `${n + 1} / ${visible.length}`);
          button.addEventListener('click', () => go(n));
          dots.append(button);
        }
      }
    }
    update();
  };
  const cycle = () => {
    clearInterval(timer);
    const ms = Number(root.dataset.autoplay);
    if (ms && !filtering && !paused && !hovered && !focused && !document.hidden) {
      timer = setInterval(() => go(index >= limits()[1] ? limits()[0] : index + stride()), ms);
    }
  };

  prev?.addEventListener('click', () => go(index - stride()));
  next?.addEventListener('click', () => go(index + stride()));
  const applyFilter = revision => {
    if (revision !== filterRevision) return;
    cardObserver?.disconnect();
    root.classList.add('is-filter-reset');
    for (const item of items) {
      // Restart appearance panels even on cards that match both the old and new filter.
      item.classList.remove('is-in-view');
      item.hidden = filterKey !== '*' && !item.dataset.tags.split(' ').includes(filterKey);
      item.toggleAttribute('data-jps-filtered', item.hidden);
    }
    visible = items.filter(item => !item.hidden);
    index = 0;
    rebuild();
    void track.offsetWidth;
    root.classList.remove('is-filter-reset');
    if (cardObserver) visible.forEach(item => cardObserver.observe(item));
    else visible.forEach(item => item.classList.add('is-in-view'));
  };
  const finishFilter = revision => {
    if (revision !== filterRevision) return;
    filtering = false;
    filterAnimations = [];
    root.classList.remove('is-filtering');
    track.removeAttribute('aria-busy');
    rebuild();
    cycle();
  };
  const onScreen = item => {
    const a = item.getBoundingClientRect(), b = track.getBoundingClientRect();
    return !item.hidden && a.right > Math.max(0, b.left) && a.left < Math.min(innerWidth, b.right)
      && a.bottom > 0 && a.top < innerHeight;
  };
  root.querySelectorAll('[data-slider-filter]').forEach(button => button.addEventListener('click', () => {
    if (button.dataset.sliderFilter === filterKey) return;
    const revision = ++filterRevision;
    filterKey = button.dataset.sliderFilter;
    const before = new Map(visible.filter(onScreen).map(item => [item, item.getBoundingClientRect()]));
    filterAnimations.forEach(animation => animation.cancel());
    filterAnimations = [];
    filtering = true;
    root.classList.add('is-filtering');
    track.setAttribute('aria-busy', 'true');
    root.querySelectorAll('[data-slider-filter]').forEach(b => b.setAttribute('aria-pressed', String(b === button)));
    cycle();
    update();

    if (root.dataset.filterAnimation === '0' || reduced.matches || document.visibilityState !== 'visible') {
      applyFilter(revision);
      finishFilter(revision);
      return;
    }
    // FLIP keeps retained cards gliding like Mosaic, with no page-wide snapshots that block rapid clicks.
    // The native scroll track clips all movement, and no interactive links are cloned.
    applyFilter(revision);
    filterAnimations = visible.filter(onScreen).flatMap((item, n) => {
      if (!item.animate) return [];
      const after = item.getBoundingClientRect(), old = before.get(item);
      const base = getComputedStyle(item).transform;
      const rest = base === 'none' ? '' : base;
      const x = old ? old.left - after.left : 0;
      const y = old && Math.abs(x) > 2 ? old.top - after.top : 14;
      return [item.animate([
        {opacity: old ? .55 : 0, transform: `translate(${x}px, ${y}px) ${rest}`},
        {opacity: 1, transform: base},
      ], {duration: filterDuration, delay: Math.min(n, 3) * 45, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'backwards'})];
    });
    Promise.allSettled(filterAnimations.map(animation => animation.finished)).then(() => finishFilter(revision));
  }));
  let frame = 0;
  track.addEventListener('scroll', () => {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(() => {
      if (!visible.length || filtering) return;
      const [first, last] = limits();
      index = first;
      for (let i = first + 1; i <= last; i++) {
        if (Math.abs(position(visible[i]) - track.scrollLeft) < Math.abs(position(visible[index]) - track.scrollLeft)) index = i;
      }
      update();
    });
  }, {passive: true});
  track.addEventListener('keydown', event => {
    if (event.target !== track || !['ArrowRight', 'ArrowLeft'].includes(event.key)) return;
    event.preventDefault();
    go(index + (event.key === 'ArrowRight' ? stride() : -stride()));
  });
  track.addEventListener('pointerdown', event => {
    if (filtering || event.pointerType !== 'mouse' || event.button !== 0) return;
    drag = {x: event.clientX, left: track.scrollLeft};
    dragged = false;
  });
  track.addEventListener('pointermove', event => {
    if (!drag || Math.abs(event.clientX - drag.x) <= 7) return;
    dragged = true;
    track.classList.add('is-dragging');
    track.setPointerCapture(event.pointerId);
    track.scrollLeft = drag.left - (event.clientX - drag.x);
    event.preventDefault();
  });
  const end = () => {drag = null; track.classList.remove('is-dragging');};
  track.addEventListener('pointerup', end);
  track.addEventListener('pointercancel', end);
  track.addEventListener('pointerleave', () => {if (!dragged) end();});
  track.addEventListener('dragstart', event => event.preventDefault());
  track.addEventListener('click', event => {
    if (!dragged) return;
    event.preventDefault();
    event.stopPropagation();
    dragged = false;
  }, true);
  root.addEventListener('mouseenter', () => {hovered = true; cycle();});
  root.addEventListener('mouseleave', () => {hovered = false; cycle();});
  root.addEventListener('focusin', () => {focused = true; cycle();});
  root.addEventListener('focusout', event => {focused = root.contains(event.relatedTarget); cycle();});
  if (play) {
    const paint = () => {
      play.setAttribute('aria-pressed', String(paused));
      play.setAttribute('aria-label', paused ? play.dataset.play : play.dataset.pause);
      play.textContent = paused ? '▷' : 'Ⅱ';
    };
    paint();
    play.addEventListener('click', () => {paused = !paused; paint(); cycle();});
    reduced.addEventListener('change', () => {paused = reduced.matches; paint(); cycle();});
  }

  // Observe the actual clipped card, including horizontal scrolling and page scrolling.
  // Without JS/IntersectionObserver the panels stay visible; focus and touch never depend on hover.
  if ('IntersectionObserver' in window) {
    cardObserver = new IntersectionObserver(entries => {
      for (const entry of entries) entry.target.classList.toggle('is-in-view', entry.isIntersecting && entry.intersectionRatio >= .1);
    }, {threshold: [0, .1]});
    items.forEach(item => cardObserver.observe(item));
  } else {
    items.forEach(item => item.classList.add('is-in-view'));
  }
  root.classList.add('jps-slider-ready');
  document.addEventListener('visibilitychange', cycle);
  new ResizeObserver(() => {if (!filtering) rebuild();}).observe(track);
  reduced.addEventListener('change', () => {
    if (!reduced.matches) return;
    filterAnimations.forEach(animation => animation.cancel());
  });
  rebuild();
  cycle();
}
