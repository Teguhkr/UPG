/**
 * UPG KKP — GSAP + ScrollTrigger + Lenis Smooth Scroll (Tuned: Crisp & Responsive)
 * Reuses the same data-motion* HTML hooks so switching between GSAP and Motion stays modular.
 */
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

gsap.registerPlugin(ScrollTrigger);

function prefersReducedMotion() {
  return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function isBelowFold(el) {
  const rect = el.getBoundingClientRect();
  return rect.top > window.innerHeight * 0.94;
}

function initLenis() {
  // Snappy lerp (0.135) avoids floaty/sluggish inertia while keeping desktop wheel silky smooth
  const lenis = new Lenis({
    lerp: 0.135,
    wheelMultiplier: 1.05,
    smoothWheel: true,
    syncTouch: false,
    autoRaf: false
  });

  lenis.on('scroll', ScrollTrigger.update);

  gsap.ticker.add(time => {
    lenis.raf(time * 1000);
  });
  gsap.ticker.lagSmoothing(0);

  // Pause Lenis while Bootstrap modals or mobile navigation drawer are open
  document.addEventListener('show.bs.modal', () => lenis.stop());
  document.addEventListener('hidden.bs.modal', () => lenis.start());

  const mobileNav = document.getElementById('navbarSupportedContent');
  if (mobileNav) {
    mobileNav.addEventListener('show.bs.collapse', () => {
      if (window.innerWidth < 992) lenis.stop();
    });
    mobileNav.addEventListener('hidden.bs.collapse', () => lenis.start());
  }

  // Smooth, brisk in-page anchor navigation
  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', event => {
      const targetId = link.getAttribute('href');
      if (!targetId || targetId === '#') return;
      const targetEl = document.querySelector(targetId);
      if (!targetEl) return;

      event.preventDefault();
      lenis.scrollTo(targetEl, { offset: -92, duration: 0.65 });
    });
  });

  return lenis;
}

function initHeroMotion() {
  const heroItems = document.querySelectorAll('[data-motion="hero-item"]');
  if (heroItems.length) {
    gsap.from(heroItems, {
      y: 12,
      duration: 0.42,
      stagger: 0.045,
      ease: 'power2.out',
      clearProps: 'transform'
    });
  }

  const heroCard = document.querySelector('[data-motion="hero-card"]');
  if (heroCard) {
    gsap.from(heroCard, {
      opacity: 0.9,
      y: 14,
      scale: 0.988,
      duration: 0.46,
      delay: 0.04,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });
  }

  // Subtle GPU-only ocean wave parallax synced smoothly with scroll
  const heroSection = document.getElementById('landingHero');
  const wavePaths = document.querySelectorAll('.upg-hero-wave svg path');
  if (heroSection && wavePaths.length >= 2) {
    gsap.to(wavePaths[0], {
      y: 18,
      ease: 'none',
      scrollTrigger: {
        trigger: heroSection,
        start: 'top top',
        end: 'bottom top',
        scrub: 0.4
      }
    });
    gsap.to(wavePaths[1], {
      y: 10,
      ease: 'none',
      scrollTrigger: {
        trigger: heroSection,
        start: 'top top',
        end: 'bottom top',
        scrub: 0.4
      }
    });
  }
}

function initStatCounters() {
  const counters = document.querySelectorAll('[data-motion-count]');
  if (!counters.length) return;

  const formatter = new Intl.NumberFormat('en-US');

  counters.forEach(el => {
    const target = parseInt(el.getAttribute('data-motion-count') || '0', 10);
    if (!Number.isFinite(target) || target <= 0) return;

    const state = { value: 0 };
    gsap.to(state, {
      value: target,
      duration: 0.78,
      ease: 'power2.out',
      scrollTrigger: {
        trigger: el,
        start: 'top 92%',
        once: true
      },
      onUpdate: () => {
        el.textContent = formatter.format(Math.round(state.value));
      },
      onComplete: () => {
        el.textContent = formatter.format(target);
      }
    });
  });
}

function initScrollReveals() {
  // Single section headings — early trigger & snappy ease so fast scrolling never waits
  document.querySelectorAll('[data-motion="reveal"]').forEach(el => {
    if (!isBelowFold(el)) return;

    gsap.set(el, { opacity: 0, y: 12 });
    gsap.to(el, {
      opacity: 1,
      y: 0,
      duration: 0.36,
      ease: 'power2.out',
      clearProps: 'transform,opacity,willChange',
      scrollTrigger: {
        trigger: el,
        start: 'top 94%',
        once: true
      }
    });
  });

  // Card grids via ScrollTrigger.batch — crisp per-row stagger
  document.querySelectorAll('[data-motion-stagger]').forEach(group => {
    const items = Array.from(group.querySelectorAll('[data-motion-item]')).filter(isBelowFold);
    if (!items.length) return;

    gsap.set(items, { opacity: 0, y: 14 });

    ScrollTrigger.batch(items, {
      start: 'top 94%',
      once: true,
      onEnter: batch => {
        gsap.to(batch, {
          opacity: 1,
          y: 0,
          duration: 0.36,
          stagger: 0.045,
          ease: 'power2.out',
          overwrite: 'auto',
          clearProps: 'transform,opacity,willChange'
        });
      }
    });
  });
}

function initTactilePress() {
  const buttons = document.querySelectorAll('.upg-btn-gol, .upg-btn-teal-outline, #landingHero .btn-primary');
  if (!buttons.length) return;

  buttons.forEach(btn => {
    const down = () => gsap.to(btn, { scale: 0.975, duration: 0.09, ease: 'power2.out', overwrite: 'auto' });
    const up = () =>
      gsap.to(btn, {
        scale: 1,
        duration: 0.14,
        ease: 'power2.out',
        overwrite: 'auto',
        clearProps: 'transform'
      });

    btn.addEventListener('pointerdown', down, { passive: true });
    btn.addEventListener('pointerup', up, { passive: true });
    btn.addEventListener('pointercancel', up, { passive: true });
    btn.addEventListener('pointerleave', up, { passive: true });
  });
}

function initFrontGsap() {
  if (prefersReducedMotion()) return;

  initLenis();
  initHeroMotion();
  initStatCounters();
  initScrollReveals();
  initTactilePress();

  // Refresh ScrollTrigger once images/fonts settle
  window.addEventListener('load', () => ScrollTrigger.refresh(), { once: true });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initFrontGsap, { once: true });
} else {
  initFrontGsap();
}
