/* Progressive enhancement â€” runs before DOMContentLoaded */
document.documentElement.classList.add('js');

document.addEventListener('DOMContentLoaded', () => {

  /* â”€â”€ Anno footer â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
  const yearEl = document.getElementById('year');
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());

  /* â”€â”€ Smooth scroll â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const href = a.getAttribute('href') || '';
      if (href.length <= 1) return;
      if (href === '#top') {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
      }
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  /* â”€â”€ Counter animation â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
  const animateCounter = el => {
    const target   = parseFloat(el.dataset.target ?? '0');
    const prefix   = el.dataset.prefix  ?? '';
    const suffix   = el.dataset.suffix  ?? '';
    const decimals = parseInt(el.dataset.decimals ?? '0', 10);
    const duration = 2000;
    const startTs  = performance.now();
    const easeOut  = t => 1 - Math.pow(1 - t, 3);

    const tick = now => {
      const progress = Math.min((now - startTs) / duration, 1);
      const value    = easeOut(progress) * target;
      el.textContent = prefix + value.toFixed(decimals) + suffix;
      if (progress < 1) requestAnimationFrame(tick);
      else el.textContent = prefix + target.toFixed(decimals) + suffix;
    };
    requestAnimationFrame(tick);
  };

  /* â”€â”€ Reveal â€” IntersectionObserver â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
  const io = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el    = entry.target;
      const delay = parseInt(el.dataset.delay ?? '0', 10);

      setTimeout(() => {
        el.classList.add('revealed');
        el.querySelectorAll('.counter').forEach(animateCounter);
        el.querySelectorAll('.hpanel__kpi-fill').forEach((bar, i) => {
          setTimeout(() => { bar.style.transform = 'scaleX(1)'; }, 500 + i * 160);
        });
      }, delay);

      io.unobserve(el);
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  /* â”€â”€ Active nav link on scroll â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
  const navLinks   = document.querySelectorAll('.nav__link');
  const sectionIds = [...navLinks].map(a => a.getAttribute('href')?.slice(1)).filter(Boolean);
  const sections   = sectionIds.map(id => document.getElementById(id)).filter(Boolean);

  const navObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const id = entry.target.id;
      navLinks.forEach(a => {
        a.classList.toggle('is-active', a.getAttribute('href') === `#${id}`);
      });
    });
  }, { rootMargin: '-30% 0px -60% 0px', threshold: 0 });

  sections.forEach(s => navObserver.observe(s));

  /* â”€â”€ Hamburger / Mobile nav â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
  const hamburger = document.getElementById('hamburger');
  const mobileNav = document.getElementById('mobileNav');
  const backdrop  = document.getElementById('mobileBackdrop');

  if (hamburger && mobileNav) {
    const setMenuState = open => {
      hamburger.classList.toggle('is-open', open);
      hamburger.setAttribute('aria-expanded', String(open));
      mobileNav.classList.toggle('is-open', open);
      mobileNav.setAttribute('aria-hidden', String(!open));
      document.body.style.overflow = open ? 'hidden' : '';
    };

    hamburger.addEventListener('click', () => {
      setMenuState(!hamburger.classList.contains('is-open'));
    });

    if (backdrop) backdrop.addEventListener('click', () => setMenuState(false));

    document.querySelectorAll('.mobile-nav__link').forEach(link => {
      link.addEventListener('click', () => setMenuState(false));
    });

    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && mobileNav.classList.contains('is-open')) {
        setMenuState(false);
        hamburger.focus();
      }
    });
  }

  /* â”€â”€ Header scroll state â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
  const header = document.querySelector('.header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('header--scrolled', window.scrollY > 40);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    /* Defer initial read — avoids forced layout during DOMContentLoaded */
    requestAnimationFrame(onScroll);
  }

  /* â”€â”€ Contact Form (AJAX) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', async e => {
      e.preventDefault();

      const btn = contactForm.querySelector('.form-submit');
      const success = document.getElementById('formSuccess');
      const error = document.getElementById('formError');
      const originalBtnHtml = btn.innerHTML;

      btn.disabled = true;
      btn.setAttribute('aria-busy', 'true');
      btn.innerHTML = 'Invio in corso…';
      success.style.display = 'none';
      error.style.display = 'none';

      try {
        const response = await fetch('contact.php', {
          method: 'POST',
          body: new FormData(contactForm),
          headers: {
            Accept: 'application/json',
          },
        });

        const raw = await response.text();
        let data;

        try {
          data = JSON.parse(raw);
        } catch {
          throw new Error('Risposta non valida dal server.');
        }

        if (!response.ok || !data.ok) {
          throw new Error(data.message || 'Invio non riuscito. Riprova.');
        }

        success.textContent = data.message || 'Richiesta inviata con successo. Ti ricontatteremo entro 24 ore lavorative.';
        success.style.display = 'block';
        contactForm.reset();
      } catch (err) {
        error.textContent = err instanceof Error ? err.message : 'Errore di rete. Riprova più tardi.';
        error.style.display = 'block';
      } finally {
        btn.disabled = false;
        btn.removeAttribute('aria-busy');
        btn.innerHTML = originalBtnHtml;
      }
    });
  }

  /* â”€â”€ Hero parallax â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
  const heroEl     = document.querySelector('.hero');
  const heroVisual = document.querySelector('.hero__visual');

  if (heroEl && heroVisual && window.matchMedia('(pointer: fine)').matches) {
    /* Lazy-read rect: first mousemove reads it, resize invalidates — no forced layout at init */
    let heroRect = null;
    window.addEventListener('resize', () => { heroRect = null; }, { passive: true });

    heroEl.addEventListener('mousemove', e => {
      if (!heroRect) heroRect = heroEl.getBoundingClientRect();
      const cx = heroRect.left + heroRect.width  / 2;
      const cy = heroRect.top  + heroRect.height / 2;
      const dx = (e.clientX - cx) / (heroRect.width  / 2);
      const dy = (e.clientY - cy) / (heroRect.height / 2);
      heroVisual.style.transform = `translate(${-dx * 12}px, ${-dy * 12}px)`;
    }, { passive: true });

    heroEl.addEventListener('mouseleave', () => {
      heroVisual.style.transform = '';
    });
  }

  /* â”€â”€ Portfolio Modal â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
  const modal           = document.getElementById('portfolioModal');
  const modalBackdrop   = document.getElementById('pmodalBackdrop');
  const modalClose      = document.getElementById('pmodalClose');
  const modalFallback   = document.getElementById('pmodalFallback');
  const modalTag        = document.getElementById('pmodalTag');
  const modalTitle      = document.getElementById('pmodalTitle');
  const modalDesc       = document.getElementById('pmodalDesc');
  const modalInner      = document.getElementById('pmodalInner');
  const modalPdfFrame   = document.getElementById('pmodalPdfFrame');

  let lastFocused = null;

  const openModal = card => {
    if (!modal) return;

    lastFocused = document.activeElement;

    const title = card.dataset.projectTitle || '';
    const tag   = card.dataset.projectTag   || '';
    const desc  = card.dataset.projectDesc  || '';
    const pdf   = card.dataset.projectPdf   || '';

    modalTag.textContent   = tag;
    modalTitle.textContent = title;
    modalDesc.textContent  = desc;

    /* Load PDF into iframe */
    if (modalFallback) modalFallback.style.opacity = '0';
    if (modalPdfFrame) {
      if (pdf) {
        modalPdfFrame.src = pdf + '#toolbar=0&navpanes=0';
        modalPdfFrame.classList.add('is-active');
      } else {
        modalPdfFrame.src = '';
        modalPdfFrame.classList.remove('is-active');
        if (modalFallback) modalFallback.style.opacity = '1';
      }
    }

    /* Reset scroll */
    if (modalInner) modalInner.scrollTop = 0;

    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';

    /* Focus the close button */
    setTimeout(() => { if (modalClose) modalClose.focus(); }, 50);
  };

  const closeModal = () => {
    if (!modal) return;
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    /* Clear PDF iframe after animation ends to free resources */
    setTimeout(() => {
      if (modalPdfFrame) { modalPdfFrame.src = ''; modalPdfFrame.classList.remove('is-active'); }
    }, 420);
    if (lastFocused) lastFocused.focus();
  };

  /* Fade in PDF iframes in cards when loaded */
  document.querySelectorAll('.portfolio-card__pdf-frame').forEach(frame => {
    frame.addEventListener('load', () => {
      setTimeout(() => frame.classList.add('pdf-loaded'), 100);
    });
  });

  /* Open on card click / Enter / Space */
  document.querySelectorAll('.portfolio-card--clickable').forEach(card => {
    card.addEventListener('click', () => openModal(card));
    card.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        openModal(card);
      }
    });
  });

  /* Close triggers */
  if (modalClose)    modalClose.addEventListener('click', closeModal);
  if (modalBackdrop) modalBackdrop.addEventListener('click', closeModal);

  /* CTA inside modal â€” close modal then scroll to contacts */
  const pmodalCtaBtn = document.getElementById('pmodalCtaBtn');
  if (pmodalCtaBtn) {
    pmodalCtaBtn.addEventListener('click', () => {
      closeModal();
    });
  }

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && modal && modal.getAttribute('aria-hidden') === 'false') {
      closeModal();
    }
  });

}); /* end DOMContentLoaded */
