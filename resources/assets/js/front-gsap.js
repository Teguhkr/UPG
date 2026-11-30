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

  const heroCards = document.querySelectorAll('[data-motion="hero-card"]');
  if (heroCards.length) {
    gsap.from(heroCards, {
      opacity: 0.9,
      y: 14,
      scale: 0.988,
      duration: 0.46,
      delay: 0.04,
      stagger: 0.07,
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

function initContactMascot() {
  const mascot = document.querySelector('[data-mascot-character]');
  const bubble = document.querySelector('[data-mascot-bubble]');
  const bubbleText = document.querySelector('[data-mascot-text]');
  const form = document.querySelector('[data-contact-form]');

  if (mascot) {
    const figure = mascot.closest('.upg-mascot-figure') || mascot;
    // Calm entrance + gentle independent vertical float on wrapper
    gsap.from(mascot, {
      y: 16,
      scale: 0.96,
      opacity: 0.85,
      duration: 0.52,
      ease: 'power2.out',
      clearProps: 'transform,opacity',
      onComplete: () => {
        gsap.to(figure, {
          y: -5,
          duration: 2.8,
          repeat: -1,
          yoyo: true,
          ease: 'sine.inOut'
        });
      }
    });
  }

  const updateBubble = text => {
    if (!bubble || !bubbleText || !text || bubbleText.textContent === text) return;
    gsap.to(bubble, {
      opacity: 0.35,
      y: -3,
      duration: 0.14,
      ease: 'power2.in',
      onComplete: () => {
        bubbleText.textContent = text;
        gsap.to(bubble, {
          opacity: 1,
          y: 0,
          duration: 0.24,
          ease: 'power2.out',
          clearProps: 'transform,opacity'
        });
      }
    });
    if (mascot) {
      gsap.fromTo(
        mascot,
        { rotation: -2, scale: 1.015 },
        { rotation: 0, scale: 1, duration: 0.36, ease: 'power2.out', overwrite: 'auto', clearProps: 'transform' }
      );
    }
  };

  if (form) {
    // Contextual mascot tips on input/textarea focus only (never on hover)
    form.querySelectorAll('input[data-mascot-tip], textarea[data-mascot-tip], select[data-mascot-tip]').forEach(field => {
      const tip = field.getAttribute('data-mascot-tip');
      field.addEventListener('focus', () => updateBubble(tip));
    });

    // Trigger submit button bubble only on click / submit
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
      submitBtn.addEventListener('click', () => {
        if (!form.checkValidity()) {
          updateBubble('Masih ada kolom wajib (*) yang belum diisi. Lengkapi terlebih dahulu agar konsultasi bisa dikirim.');
        } else {
          const submitTip = submitBtn.getAttribute('data-mascot-tip') || 'Mengirim konsultasi Anda... Tim UPG KKP akan segera menelaahnya.';
          updateBubble(submitTip);
        }
      });
    }

    // Quick-topic chips populate subject with tactile pop
    const subjectInput = form.querySelector('#subject');
    const chips = form.querySelectorAll('[data-topic-chip]');
    chips.forEach(chip => {
      chip.addEventListener('click', () => {
        const topic = chip.getAttribute('data-topic-chip') || '';
        chips.forEach(c => c.classList.remove('is-active'));
        chip.classList.add('is-active');

        if (subjectInput) {
          subjectInput.value = topic;
          subjectInput.focus();
          gsap.fromTo(
            subjectInput,
            { scale: 0.99 },
            { scale: 1, duration: 0.22, ease: 'power2.out', clearProps: 'transform' }
          );
        }
        updateBubble(`Topik "${topic}" dipilih! Silakan jelaskan detail pertanyaan Anda di kolom pesan.`);
      });
    });

    // Live character counter on message textarea
    const messageEl = form.querySelector('#message');
    const counterEl = form.querySelector('[data-char-count]');
    if (messageEl && counterEl) {
      const syncCount = () => {
        const len = messageEl.value.trim().length;
        counterEl.textContent = `${len} karakter`;
      };
      messageEl.addEventListener('input', syncCount, { passive: true });
      syncCount();
    }
  }
}

function initUtilityActions() {
  // Copy-link button on article detail & static pages
  document.querySelectorAll('[data-copy-url]').forEach(btn => {
    btn.addEventListener('click', async () => {
      const url = btn.getAttribute('data-copy-url') || window.location.href;
      const labelEl = btn.querySelector('[data-copy-label]');
      const original = labelEl ? labelEl.textContent : 'Salin Tautan';

      try {
        if (navigator.clipboard && navigator.clipboard.writeText) {
          await navigator.clipboard.writeText(url);
        }
        if (labelEl) labelEl.textContent = 'Tautan Disalin!';
        setTimeout(() => {
          if (labelEl) labelEl.textContent = original;
        }, 2000);
      } catch (_) {
        // Fallback silently if clipboard permission unavailable
      }
    });
  });
}

function initFrontGsap() {
  initUtilityActions();

  if (prefersReducedMotion()) {
    // Still enable non-animated quick-topic chips and character counter when reduced motion is on
    const form = document.querySelector('[data-contact-form]');
    if (form) {
      const subjectInput = form.querySelector('#subject');
      const chips = form.querySelectorAll('[data-topic-chip]');
      chips.forEach(chip => {
        chip.addEventListener('click', () => {
          chips.forEach(c => c.classList.remove('is-active'));
          chip.classList.add('is-active');
          if (subjectInput) {
            subjectInput.value = chip.getAttribute('data-topic-chip') || '';
            subjectInput.focus();
          }
        });
      });
      const messageEl = form.querySelector('#message');
      const counterEl = form.querySelector('[data-char-count]');
      if (messageEl && counterEl) {
        const syncCount = () => {
          counterEl.textContent = `${messageEl.value.trim().length} karakter`;
        };
        messageEl.addEventListener('input', syncCount, { passive: true });
        syncCount();
      }
    }
    return;
  }

  initLenis();
  initHeroMotion();
  initStatCounters();
  initScrollReveals();
  initTactilePress();
  initContactMascot();

  // Refresh ScrollTrigger once images/fonts settle
  window.addEventListener('load', () => ScrollTrigger.refresh(), { once: true });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initFrontGsap, { once: true });
} else {
  initFrontGsap();
}
