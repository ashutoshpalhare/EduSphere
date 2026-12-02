/**
 * Trimurti Pawan Pratishthan — front-end interactions.
 * Vanilla JS replacement for the original React behaviours:
 *   - Header scroll shadow + mobile menu open/close
 *   - Smooth-scroll for in-page anchor links
 *   - Scroll-reveal animations (IntersectionObserver)
 *   - Count-up animation for the Stats section
 *   - Testimonials slider (autoplay, dots, arrows, pause on hover)
 *   - Facilities lightbox (prev/next/keyboard/escape)
 *   - Gallery lightbox (prev/next/keyboard/escape)
 *   - FAQ accordion
 */
(function () {
  'use strict';

  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.addEventListener('DOMContentLoaded', function () {
    // Keep each feature isolated: a defect in one initializer must not
    // prevent unrelated page interactions from being registered.
    [
      initHeader,
      initMobileMenu,
      initSmoothScroll,
      initReveal,
      initCountUp,
      initTestimonials,
      function () { initLightbox('facilities-lightbox', '.facility-tile'); },
      function () { initLightbox('gallery-lightbox', '.gallery-tile'); },
      initFaq
    ].forEach(function (initialize) {
      try {
        initialize();
      } catch (error) {
        console.error('[Trimurti] Interaction initialization failed:', error);
      }
    });
  });

  /* ---------------- Header scroll state ---------------- */
  function initHeader() {
    var header = document.querySelector('.site-header');
    if (!header) return;
    var onScroll = function () {
      if (window.scrollY > 24) {
        header.classList.add('is-scrolled');
      } else {
        header.classList.remove('is-scrolled');
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ---------------- Mobile menu ---------------- */
  function initMobileMenu() {
    var toggle = document.querySelector('.mobile-menu-toggle');
    var menu = document.querySelector('.mobile-menu');
    var closeBtn = document.querySelector('.mobile-menu__close');
    var overlay = document.querySelector('.mobile-menu__overlay');
    if (!toggle || !menu) return;

    var isOpen = false;
    var focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

    function getFocusable() {
      return Array.prototype.slice.call(menu.querySelectorAll(focusableSelector)).filter(function (el) {
        return el.getAttribute('aria-hidden') !== 'true' && el.getClientRects().length;
      });
    }

    function open() {
      if (isOpen) return;
      isOpen = true;
      menu.classList.add('is-open');
      menu.setAttribute('aria-hidden', 'false');
      toggle.setAttribute('aria-expanded', 'true');
      document.body.classList.add('mobile-menu-open');
      if (closeBtn) closeBtn.focus();
    }

    function close(restoreFocus) {
      if (!isOpen) return;
      isOpen = false;
      menu.classList.remove('is-open');
      menu.setAttribute('aria-hidden', 'true');
      toggle.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('mobile-menu-open');
      if (restoreFocus !== false) toggle.focus();
    }

    menu.setAttribute('aria-hidden', 'true');
    toggle.addEventListener('click', open);
    if (closeBtn) closeBtn.addEventListener('click', function () { close(true); });
    if (overlay) overlay.addEventListener('click', function () { close(true); });

    menu.querySelectorAll('a, button').forEach(function (el) {
      el.addEventListener('click', function () {
        close(false);
      });
    });

    document.addEventListener('keydown', function (e) {
      if (!isOpen) return;
      if (e.key === 'Escape') {
        e.preventDefault();
        close(true);
        return;
      }
      if (e.key !== 'Tab') return;

      var focusable = getFocusable();
      if (!focusable.length) {
        e.preventDefault();
        if (closeBtn) closeBtn.focus();
        return;
      }

      var first = focusable[0];
      var last = focusable[focusable.length - 1];
      if (e.shiftKey && (document.activeElement === first || !menu.contains(document.activeElement))) {
        e.preventDefault();
        last.focus();
      } else if (!e.shiftKey && (document.activeElement === last || !menu.contains(document.activeElement))) {
        e.preventDefault();
        first.focus();
      }
    });
  }

  /* ---------------- Smooth scroll for in-page anchors ---------------- */
  function initSmoothScroll() {
    document.addEventListener('click', function (e) {
      var link = e.target.closest('a[href^="#"]');
      if (!link) return;
      var hash = link.getAttribute('href');
      if (!hash || hash === '#') return;
      var target = document.querySelector(hash);
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
    });
  }

  /* ---------------- Scroll reveal ---------------- */
  function initReveal() {
    var items = document.querySelectorAll('.reveal');
    if (!items.length) return;

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      items.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -60px 0px' });

    items.forEach(function (el) { observer.observe(el); });
  }

  /* ---------------- Count-up stats ---------------- */
  function initCountUp() {
    var cards = document.querySelectorAll('.stat-card[data-count-end]');
    if (!cards.length) return;

    function animate(card) {
      var end = parseFloat(card.getAttribute('data-count-end')) || 0;
      var duration = 2000;
      var numberEl = card.querySelector('.stat-number-value');
      if (!numberEl) return;

      if (prefersReducedMotion) {
        numberEl.textContent = end;
        return;
      }

      var startTime = null;
      function step(timestamp) {
        if (startTime === null) startTime = timestamp;
        var progress = Math.min((timestamp - startTime) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        numberEl.textContent = Math.floor(end * eased);
        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          numberEl.textContent = end;
        }
      }
      requestAnimationFrame(step);
    }

    if (!('IntersectionObserver' in window)) {
      cards.forEach(animate);
      return;
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          animate(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.3 });

    cards.forEach(function (card) { observer.observe(card); });
  }

  /* ---------------- Testimonials slider ---------------- */
  function initTestimonials() {
    var section = document.querySelector('.testimonials-section');
    if (!section) return;

    var slides = section.querySelectorAll('.testimonial-slide');
    var dotsWrap = section.querySelector('.testimonial-dots');
    var prevBtn = section.querySelector('.testimonial-arrow--prev');
    var nextBtn = section.querySelector('.testimonial-arrow--next');
    if (!slides.length) return;

    var active = 0;
    var timer = null;
    var paused = false;
    var userPaused = false;
    var userResumed = false;
    var autoplayToggle = section.querySelector('.testimonial-autoplay-toggle');
    var announcement = section.querySelector('.testimonial-announcement');

    function render() {
      slides.forEach(function (slide, i) {
        var isActive = i === active;
        slide.style.display = isActive ? '' : 'none';
        slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
      });
      if (dotsWrap) {
        dotsWrap.querySelectorAll('.testimonial-dot').forEach(function (dot, i) {
          var isActive = i === active;
          dot.classList.toggle('is-active', isActive);
          if (isActive) {
            dot.setAttribute('aria-current', 'true');
          } else {
            dot.removeAttribute('aria-current');
          }
        });
      }
    }

    function announceActiveSlide() {
      if (!announcement) return;
      var name = slides[active].querySelector('.testimonial-name');
      announcement.textContent = 'Testimonial ' + (active + 1) + ' of ' + slides.length +
        (name ? ': ' + name.textContent.trim() : '');
    }

    function go(delta, announce) {
      active = (active + delta + slides.length) % slides.length;
      render();
      if (announce) announceActiveSlide();
    }

    function goTo(index) {
      active = index;
      render();
      announceActiveSlide();
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { go(-1, true); });
    if (nextBtn) nextBtn.addEventListener('click', function () { go(1, true); });
    if (dotsWrap) {
      dotsWrap.querySelectorAll('.testimonial-dot').forEach(function (dot, i) {
        dot.addEventListener('click', function () { goTo(i); });
      });
    }

    function startAutoplay() {
      if (prefersReducedMotion || slides.length < 2) return;
      timer = setInterval(function () {
        if (!paused && !userPaused) go(1, false);
      }, 7000);
    }

    function updatePausedState() {
      paused = section.matches(':hover') ||
        (section.contains(document.activeElement) && !userResumed) ||
        document.hidden;
    }

    if (autoplayToggle) {
      autoplayToggle.addEventListener('click', function () {
        userPaused = !userPaused;
        userResumed = !userPaused;
        autoplayToggle.setAttribute('aria-pressed', userPaused ? 'true' : 'false');
        autoplayToggle.textContent = userPaused ? 'Resume autoplay' : 'Pause autoplay';
        updatePausedState();
      });
    }

    section.addEventListener('mouseenter', updatePausedState);
    section.addEventListener('mouseleave', updatePausedState);
    section.addEventListener('focusin', updatePausedState);
    section.addEventListener('focusout', function (event) {
      if (!event.relatedTarget || !section.contains(event.relatedTarget)) {
        userResumed = false;
        updatePausedState();
      }
    });
    document.addEventListener('visibilitychange', updatePausedState);

    updatePausedState();
    render();
    startAutoplay();
  }

  /* ---------------- Lightbox (shared by Facilities & Gallery) ---------------- */
  function initLightbox(lightboxId, triggerSelector) {
    var lightbox = document.getElementById(lightboxId);
    var triggers = document.querySelectorAll(triggerSelector);
    if (!lightbox || !triggers.length) return;

    var imageEl = lightbox.querySelector('.lightbox__image');
    var categoryEl = lightbox.querySelector('.lightbox__caption .cat');
    var captionEl = lightbox.querySelector('.lightbox__caption .title');
    var descEl = lightbox.querySelector('.lightbox__caption .desc');
    var closeBtn = lightbox.querySelector('.lightbox__close');
    var prevBtn = lightbox.querySelector('.lightbox__prev');
    var nextBtn = lightbox.querySelector('.lightbox__next');
    var items = [];

    triggers.forEach(function (trigger) {
      var image = trigger.querySelector('img');
      var src = trigger.getAttribute('data-full') || (image ? image.getAttribute('src') : '');
      if (!src) return;
      items.push({
        trigger: trigger,
        src: src,
        alt: trigger.getAttribute('data-alt') || (image ? image.getAttribute('alt') : ''),
        category: trigger.getAttribute('data-category') || '',
        caption: trigger.getAttribute('data-caption') || '',
        description: trigger.getAttribute('data-description') || ''
      });
    });

    if (!items.length) return;

    var current = 0;
    var opener = null;
    var previousBodyOverflow = '';
    var isOpen = false;
    var focusableSelector = 'button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

    function getFocusable() {
      return Array.prototype.slice.call(lightbox.querySelectorAll(focusableSelector)).filter(function (el) {
        return el.getAttribute('aria-hidden') !== 'true' && el.getClientRects().length;
      });
    }

    function show(index) {
      current = (index + items.length) % items.length;
      var item = items[current];
      if (imageEl) {
        imageEl.setAttribute('src', item.src);
        imageEl.setAttribute('alt', item.alt);
      }
      if (categoryEl) categoryEl.textContent = item.category;
      if (captionEl) captionEl.textContent = item.caption;
      if (descEl) descEl.textContent = item.description;
    }

    function open(index, trigger) {
      opener = trigger || document.activeElement;
      previousBodyOverflow = document.body.style.overflow;
      show(index);
      isOpen = true;
      lightbox.classList.add('is-open');
      lightbox.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      if (closeBtn) closeBtn.focus();
    }

    function close() {
      if (!isOpen) return;
      isOpen = false;
      lightbox.classList.remove('is-open');
      lightbox.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = previousBodyOverflow;
      if (opener && typeof opener.focus === 'function') opener.focus();
      opener = null;
    }

    lightbox.setAttribute('aria-hidden', 'true');
    items.forEach(function (item, i) {
      item.trigger.addEventListener('click', function (e) {
        e.preventDefault();
        open(i, item.trigger);
      });
    });

    if (closeBtn) closeBtn.addEventListener('click', close);
    if (prevBtn) prevBtn.addEventListener('click', function () { show(current - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { show(current + 1); });

    var backdrop = lightbox.querySelector('.lightbox__backdrop');
    if (backdrop) backdrop.addEventListener('click', close);

    document.addEventListener('keydown', function (e) {
      if (!isOpen) return;
      if (e.key === 'Escape') {
        e.preventDefault();
        close();
        return;
      }
      if (e.key === 'ArrowLeft') {
        e.preventDefault();
        show(current - 1);
      } else if (e.key === 'ArrowRight') {
        e.preventDefault();
        show(current + 1);
      } else if (e.key === 'Tab') {
        var focusable = getFocusable();
        if (!focusable.length) {
          e.preventDefault();
          return;
        }
        var first = focusable[0];
        var last = focusable[focusable.length - 1];
        if (e.shiftKey && (document.activeElement === first || !lightbox.contains(document.activeElement))) {
          e.preventDefault();
          last.focus();
        } else if (!e.shiftKey && (document.activeElement === last || !lightbox.contains(document.activeElement))) {
          e.preventDefault();
          first.focus();
        }
      }
    });
  }

  /* ---------------- FAQ accordion ---------------- */
  function initFaq() {
    var items = document.querySelectorAll('.faq-item');
    if (!items.length) return;

    items.forEach(function (item, i) {
      var question = item.querySelector('.faq-question');
      if (!question) return;
      question.addEventListener('click', function () {
        var isOpen = item.classList.contains('is-open');
        items.forEach(function (other) {
          other.classList.remove('is-open');
          var q = other.querySelector('.faq-question');
          if (q) {
            q.setAttribute('aria-expanded', 'false');
            var panelId = q.getAttribute('aria-controls');
            var panel = panelId ? document.getElementById(panelId) : null;
            if (panel) panel.setAttribute('aria-hidden', 'true');
          }
        });
        if (!isOpen) {
          item.classList.add('is-open');
          question.setAttribute('aria-expanded', 'true');
          var panelId = question.getAttribute('aria-controls');
          var panel = panelId ? document.getElementById(panelId) : null;
          if (panel) panel.setAttribute('aria-hidden', 'false');
        }
      });
      // First item open by default, matching the original design.
      if (i === 0) {
        item.classList.add('is-open');
        question.setAttribute('aria-expanded', 'true');
      }
    });
  }
})();
