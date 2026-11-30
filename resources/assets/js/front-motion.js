/**
 * UPG KKP — Subtle, accessible Motion animations (compositor-only, LCP-safe, low-jank)
 */
import { animate, inView, stagger, press } from 'motion';

const EASE_OUT = [0.22, 1, 0.36, 1];
const animatedElements = new WeakSet();

function prefersReducedMotion() {
  return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function isBelowFold(el) {
  const rect = el.getBoundingClientRect();
  return rect.top > window.innerHeight * 0.94;
}

function clearInlineMotionStyles(el) {
  el.style.opacity = '';
  el.style.transform = '';
  el.style.willChange = '';
}

function initHeroMotion() {
  const heroItems = Array.from(document.querySelectorAll('[data-motion="hero-item"]'));
  if (heroItems.length) {
    heroItems.forEach(el => {
      el.style.willChange = 'transform';
    });
    const controls = animate(
      heroItems,
      { y: [12, 0] },
      { duration: 0.45, delay: stagger(0.05), ease: EASE_OUT }
    );
    controls.then(() => heroItems.forEach(clearInlineMotionStyles));
  }

  const heroCard = document.querySelector('[data-motion="hero-card"]');
  if (heroCard) {
    heroCard.style.willChange = 'transform, opacity';
    const controls = animate(
      heroCard,
      { opacity: [0.9, 1], y: [14, 0], scale: [0.99, 1] },
      { duration: 0.5, delay: 0.06, ease: EASE_OUT }
    );
    controls.then(() => clearInlineMotionStyles(heroCard));
  }
}

function initStatCounters() {
  const counters = document.querySelectorAll('[data-motion-count]');
  if (!counters.length) return;

  const formatter = new Intl.NumberFormat('en-US');

  counters.forEach(el => {
    const target = parseInt(el.getAttribute('data-motion-count') || '0', 10);
    if (!Number.isFinite(target) || target <= 0) return;

    inView(
      el,
      () => {
        if (animatedElements.has(el)) return;
        animatedElements.add(el);

        animate(0, target, {
          duration: 0.95,
          ease: EASE_OUT,
          onUpdate: latest => {
            el.textContent = formatter.format(Math.round(latest));
          },
          onComplete: () => {
            el.textContent = formatter.format(target);
          }
        });
      },
      { amount: 0.5 }
    );
  });
}

function initScrollReveals() {
  // Single section heading / block reveals
  document.querySelectorAll('[data-motion="reveal"]').forEach(el => {
    if (!isBelowFold(el)) return;

    el.style.opacity = '0';
    el.style.transform = 'translateY(14px)';

    inView(
      el,
      () => {
        if (animatedElements.has(el)) return;
        animatedElements.add(el);

        el.style.willChange = 'transform, opacity';
        const controls = animate(
          el,
          { opacity: [0, 1], y: [14, 0] },
          { duration: 0.42, ease: EASE_OUT }
        );
        controls.then(() => clearInlineMotionStyles(el));
      },
      { margin: '0px 0px -32px 0px' }
    );
  });

  // Per-card reveals with subtle row-column stagger (avoids GPU spike on tall multi-row grids)
  document.querySelectorAll('[data-motion-stagger]').forEach(group => {
    const items = Array.from(group.querySelectorAll('[data-motion-item]'));
    if (!items.length) return;

    const cols = window.innerWidth >= 992 ? 3 : window.innerWidth >= 768 ? 2 : 1;

    items.forEach((item, idx) => {
      if (!isBelowFold(item)) return;

      item.style.opacity = '0';
      item.style.transform = 'translateY(14px)';

      const colDelay = (idx % cols) * 0.045;

      inView(
        item,
        () => {
          if (animatedElements.has(item)) return;
          animatedElements.add(item);

          item.style.willChange = 'transform, opacity';
          const controls = animate(
            item,
            { opacity: [0, 1], y: [14, 0] },
            { duration: 0.38, delay: colDelay, ease: EASE_OUT }
          );
          controls.then(() => clearInlineMotionStyles(item));
        },
        { margin: '0px 0px -24px 0px' }
      );
    });
  });
}

function initTactilePress() {
  const buttons = document.querySelectorAll('.upg-btn-gol, .upg-btn-teal-outline, #landingHero .btn-primary');
  if (!buttons.length) return;

  press(buttons, element => {
    animate(element, { scale: 0.97 }, { duration: 0.12, ease: 'easeOut' });
    return () => {
      const controls = animate(element, { scale: 1 }, { duration: 0.16, ease: EASE_OUT });
      controls.then(() => {
        element.style.transform = '';
      });
    };
  });
}

function initFrontMotion() {
  if (prefersReducedMotion()) return;

  initHeroMotion();
  initStatCounters();
  initScrollReveals();
  initTactilePress();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initFrontMotion, { once: true });
} else {
  initFrontMotion();
}
