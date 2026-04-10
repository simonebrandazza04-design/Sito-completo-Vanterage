<?php
declare(strict_types=1);

$sourcePage = $_SERVER['REQUEST_URI'] ?? '/';
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Vanterage realizza siti web professionali per aziende e professionisti. Preventivo gratuito: ti richiamiamo noi entro 24 ore.">
  <title>Siti Web Personalizzati Torino | Vanterage</title>

  <meta property="og:title"       content="Siti Web Personalizzati Torino | Vanterage">
  <meta property="og:description" content="Realizziamo siti web professionali per aziende e professionisti. Preventivo gratuito, senza impegno.">
  <meta property="og:type"        content="website">
  <meta property="og:locale"      content="it_IT">

  <!-- Favicon -->
  <link rel="icon" href="/IMG/favicon/favicon.ico" sizes="any">
  <link rel="icon" type="image/svg+xml" href="IMG/favicon/favicon.svg">
  <link rel="icon" type="image/png" sizes="96x96" href="IMG/favicon/favicon-96x96.png">
  <link rel="apple-touch-icon" href="IMG/favicon/apple-touch-icon.png">
  <link rel="manifest" href="IMG/favicon/site.webmanifest">

  <!-- Preconnect for fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <!-- CSS: preload to start download immediately, then apply as stylesheet -->
  <link rel="preload" href="assets/styles.css" as="style">
  <link rel="preload" href="assets/_premium.css" as="style">
  <link rel="stylesheet" href="assets/styles.css">
  <link rel="stylesheet" href="assets/_premium.css">

  <!-- Google Fonts: non-blocking (text renders in system font, then swaps) -->
  <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet"></noscript>

  <script>document.documentElement.classList.add('js')</script>
</head>
<body>

  <a class="skip" href="#contenuto">Vai al contenuto</a>

  <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• HEADER â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
  <header class="header" id="top">
    <div class="header__inner">

      <a class="brand" href="#top" aria-label="Vanterage - Home">
        <div class="brand__mark" aria-hidden="true">
          <img src="assets/image/logo definitivo.png" alt="" class="brand__logo-img" width="588" height="588" loading="lazy">
        </div>
        <div class="brand__text">
          <div class="brand__name">Vanterage</div>
        </div>
      </a>

      <nav class="nav" id="mainNav" aria-label="Navigazione principale">
        <a class="nav__link" href="#come-funziona">Come funziona</a>
        <a class="nav__link" href="#include">Cosa include</a>
        <a class="nav__link" href="#portfolio">Lavori</a>
        <a class="nav__link" href="#contatti">Contatti</a>
        <a class="nav__link" href="#faq">FAQ</a>
      </nav>

      <div class="header__actions">
        <a class="btn btn--primary btn--sm" href="#contatti">Consulenza gratuita</a>
      </div>

      <button
        class="hamburger"
        id="hamburger"
        type="button"
        aria-label="Apri menu di navigazione"
        aria-expanded="false"
        aria-controls="mobileNav"
      >
        <span class="hamburger__bar"></span>
        <span class="hamburger__bar"></span>
        <span class="hamburger__bar"></span>
      </button>

    </div>
  </header>

  <!-- Mobile Navigation -->
  <div class="mobile-nav" id="mobileNav" aria-hidden="true" role="dialog" aria-label="Menu di navigazione">
    <div class="mobile-nav__backdrop" id="mobileBackdrop"></div>
    <div class="mobile-nav__panel">
      <nav class="mobile-nav__links" aria-label="Navigazione mobile">
        <a class="mobile-nav__link" href="#come-funziona">Come funziona</a>
        <a class="mobile-nav__link" href="#include">Cosa include</a>
        <a class="mobile-nav__link" href="#portfolio">Lavori</a>
        <a class="mobile-nav__link" href="#contatti">Contatti</a>
        <a class="mobile-nav__link" href="#faq">FAQ</a>
      </nav>
      <div class="mobile-nav__footer">
        <a class="btn btn--primary btn--lg" href="#contatti">Consulenza gratuita</a>
        <p class="mobile-nav__meta">Gratuita &middot; Senza impegno &middot; Ti richiamiamo noi</p>
      </div>
    </div>
  </div>

  <main id="contenuto">

    <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• 1. HERO â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
    <section class="hero" id="hero" aria-label="Sezione principale">

      <div class="hero__video-bg" aria-hidden="true">
        <video class="hero__video" autoplay muted loop playsinline preload="none">
          <source src="assets/image/video sfondo landing.mp4" type="video/mp4">
        </video>
        <div class="hero__video-overlay"></div>
      </div>

      <div class="hero__particles" aria-hidden="true">
        <span class="hero__particle"></span>
        <span class="hero__particle"></span>
        <span class="hero__particle"></span>
        <span class="hero__particle"></span>
        <span class="hero__particle"></span>
        <span class="hero__particle"></span>
        <span class="hero__particle"></span>
        <span class="hero__particle"></span>
      </div>

      <div class="container hero__center">

        <div class="hero__text">
          <div class="badge reveal" data-delay="0">
            <span class="badge__dot" aria-hidden="true"></span>
            Design &amp; Sviluppo Web
          </div>

          <h1 class="hero__h1 reveal" data-delay="120">
            Realizziamo siti web<br>
            <em class="gradient-text">professionali</em><br>
            per aziende e professionisti.
          </h1>


          <div class="hero__actions reveal" data-delay="340">
            <a class="btn btn--primary btn--lg" href="#contatti">
              Consulenza gratuita
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path d="M3 8H13M8 3L13 8L8 13" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
            <a class="btn btn--ghost btn--lg" href="#portfolio">
              I nostri lavori
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path d="M3 8H13M8 3L13 8L8 13" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
          </div>

          <p class="hero__microcopy reveal" data-delay="430">
            <span>&#10003; Ti richiamiamo noi</span>
            <span aria-hidden="true">&middot;</span>
            <span>&#10003; Analisi iniziale gratuita</span>
            <span aria-hidden="true">&middot;</span>
            <span>&#10003; Preventivo senza impegno</span>
          </p>
        </div>

        <div class="hero__visual reveal" data-delay="180" aria-hidden="true">
          <div class="hero__glow-orb"></div>
          <img
            src="assets/image/logo definitivo.png"
            alt="Vanterage"
            class="hero__logo-img"
            draggable="false"
            fetchpriority="high"
            loading="eager"
            width="588"
            height="588"
          >
        </div>

      </div>

      <div class="hero__bottom-fade" aria-hidden="true"></div>

    </section>


    <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• 3. COME FUNZIONA â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
    <section class="section come-funziona-section section--alt" id="come-funziona">
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">Come funziona</div>
          <h2 class="reveal">Inizia in 3 passi.<br>Il resto lo facciamo noi.</h2>
        </div>

        <div class="cfsteps">

          <div class="cfstep reveal" data-delay="0">
            <div class="cfstep__num" aria-hidden="true">1</div>
            <h3>Compila il form</h3>
            <p>Raccontaci brevemente di cosa hai bisogno. Bastano 2 minuti, senza impegno e senza alcun pagamento anticipato.</p>
          </div>

          <div class="cfstep__arrow" aria-hidden="true">
            <svg width="32" height="20" viewBox="0 0 32 20" fill="none">
              <path d="M2 10H30M22 2L30 10L22 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>

          <div class="cfstep reveal" data-delay="120">
            <div class="cfstep__num" aria-hidden="true">2</div>
            <h3>Ti richiamiamo<br>entro 24 ore</h3>
            <p>Un membro del team ti contatta, capisce il progetto nel dettaglio e risponde a tutte le tue domande.</p>
          </div>

          <div class="cfstep__arrow" aria-hidden="true">
            <svg width="32" height="20" viewBox="0 0 32 20" fill="none">
              <path d="M2 10H30M22 2L30 10L22 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>

          <div class="cfstep reveal" data-delay="240">
            <div class="cfstep__num" aria-hidden="true">3</div>
            <h3>Ricevi il preventivo<br>personalizzato</h3>
            <p>Ti inviamo una proposta dettagliata e trasparente. Prezzi chiari, tempi definiti, nessuna sorpresa.</p>
          </div>

        </div>

        <div class="cfsteps__cta reveal" data-delay="320">
          <a class="btn btn--primary btn--lg" href="#contatti">
            Consulenza gratuita
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
              <path d="M3 8H13M8 3L13 8L8 13" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
          <p style="margin-top:14px;font-size:13px;color:var(--muted)">Gratuita &middot; Senza impegno &middot; Ti richiamiamo noi</p>
        </div>

      </div>
    </section>

    <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• 4. COSA INCLUDE â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
    <section class="section section--blue-deep" id="include">
      <div class="section__glow-bg" aria-hidden="true"></div>
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">Cosa include il servizio</div>
          <h2 class="reveal">Tutto quello che serve.<br>Niente di superfluo.</h2>
        </div>

        <div class="pricing-grid">

          <div class="pricing-card reveal" data-delay="0">
            <div class="pricing-card__label">Landing Page</div>
            <div class="pricing-card__price-note">a partire da</div>
            <div class="pricing-card__price">
              <span class="pricing-card__price-main">&euro;500</span>
            </div>
            <div class="pricing-card__vs">In agenzia tradizionale: <s>&euro;1.500 &ndash; 3.000</s></div>
            <p class="pricing-card__desc">Una pagina ad alto impatto per presentare la tua attivit&agrave;, raccogliere contatti e convertire visitatori in richieste concrete.</p>
            <ul class="pricing-card__list">
              <li>Design su misura</li>
              <li>Hero, servizi, form contatti</li>
              <li>Responsive su tutti i dispositivi</li>
              <li>SEO tecnica di base</li>
              <li>Consegna in circa 1 settimana</li>
            </ul>
          </div>

          <div class="pricing-card pricing-card--featured reveal" data-delay="120">
            <div class="pricing-card__top-badge">Pi&ugrave; richiesto</div>
            <div class="pricing-card__label">Sito Completo</div>
            <div class="pricing-card__price-note">prezzo indicativo</div>
            <div class="pricing-card__price">
              <span class="pricing-card__price-main">&euro;1.000</span>
              <span class="pricing-card__price-range">&ndash; 1.500</span>
            </div>
            <div class="pricing-card__vs">In agenzia tradizionale: <s>&euro;3.000 &ndash; 6.000</s></div>
            <p class="pricing-card__desc">Sito multi-pagina per presentare la tua azienda a 360&deg;: struttura completa, identit&agrave; visiva curata e contenuti ottimizzati per Google.</p>
            <ul class="pricing-card__list">
              <li>Design su misura multipagina</li>
              <li>WordPress o sviluppo custom</li>
              <li>SEO ottimizzata per Google</li>
              <li>Form, galleria, sezioni dedicate</li>
              <li>Consegna in 1&ndash;2 settimane</li>
            </ul>
          </div>

          <div class="pricing-card reveal" data-delay="240">
            <div class="pricing-card__label">Sito Custom</div>
            <div class="pricing-card__price-note">prezzo indicativo</div>
            <div class="pricing-card__price">
              <span class="pricing-card__price-main">&euro;2.000</span>
              <span class="pricing-card__price-range">&ndash; 3.000</span>
            </div>
            <div class="pricing-card__vs">In agenzia tradizionale: <s>&euro;5.000 &ndash; 15.000</s></div>
            <p class="pricing-card__desc">Per progetti che richiedono massima libert&agrave;, performance elevate e uno sviluppo completamente su misura.</p>
            <ul class="pricing-card__list">
              <li>HTML, CSS, JavaScript puro</li>
              <li>Nessun WordPress o CMS</li>
              <li>Performance e caricamento massimo</li>
              <li>Codice proprietario e manutenibile</li>
            </ul>
          </div>

        </div>

        <p style="text-align:center;margin-top:28px;font-size:13px;color:var(--muted)" class="reveal" data-delay="300">
          I prezzi sono indicativi e variano in base a complessit&agrave;, contenuti e funzionalit&agrave; richieste. Preventivo gratuito e senza impegno.
        </p>

        <div style="text-align:center;margin-top:32px" class="reveal" data-delay="380">
          <a class="btn btn--primary btn--lg" href="#contatti">
            Consulenza gratuita
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
              <path d="M3 8H13M8 3L13 8L8 13" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
          <p style="margin-top:12px;font-size:13px;color:var(--muted)">Preventivo gratuito &middot; Senza impegno &middot; Risposta entro 24h</p>
        </div>

      </div>
    </section>

    <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• 5. ALCUNI LAVORI â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
    <section class="section" id="portfolio">
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">Alcuni lavori</div>
          <h2 class="reveal">Siti costruiti<br>per portare risultati.</h2>
        </div>

        <div class="portfolio-grid">

          <article
            class="portfolio-card portfolio-card--clickable reveal"
            data-delay="0"
            data-project-title="Lavori internazionali"
            data-project-tag="Progetto Corporate"
            data-project-desc="Sito corporate pensato per presentare servizi e attivit&agrave; su scala internazionale. Struttura chiara, immagine autorevole e contenuti organizzati per facilitare il contatto commerciale."
            data-project-pdf="IMG/DKS.pdf"
            data-project-color="blue"
            tabindex="0"
            role="button"
            aria-label="Vedi dettaglio: Lavori internazionali"
          >
            <div class="portfolio-card__visual portfolio-card__visual--blue">
              <div class="portfolio-card__mockup" aria-hidden="true">
                <div class="mockup__chrome">
                  <span class="mockup__dot"></span><span class="mockup__dot"></span><span class="mockup__dot"></span>
                  <div class="mockup__bar"></div>
                </div>
                <div class="mockup__screen">
                  <div class="mockup__nav-strip"></div>
                  <div class="mockup__hero-strip"></div>
                  <div class="mockup__row"><span></span><span></span><span></span></div>
                </div>
              </div>
              <iframe
                class="portfolio-card__pdf-frame"
                src="IMG/DKS.pdf#toolbar=0&navpanes=0&scrollbar=0"
                tabindex="-1"
                title="Preview Lavori internazionali"
                aria-hidden="true"
                loading="lazy"
              ></iframe>
              <div class="portfolio-card__overlay" aria-hidden="true"></div>
              <span class="portfolio-card__tag">Progetto Corporate</span>
              <div class="portfolio-card__view-hint" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                Apri progetto
              </div>
            </div>
            <div class="portfolio-card__body">
              <h3>Lavori internazionali</h3>
              <p>Sito corporate dal taglio istituzionale, pensato per comunicare affidabilit&agrave;, servizi e opportunit&agrave; di contatto in modo immediato.</p>
            </div>
          </article>

          <article
            class="portfolio-card portfolio-card--clickable reveal"
            data-delay="120"
            data-project-title="AI per imprese"
            data-project-tag="AI per Imprese"
            data-project-desc="Sito dedicato all'implementazione di soluzioni AI per imprese, con un copy chiaro, struttura professionale e focus sui benefici concreti per l'azienda."
            data-project-pdf="IMG/Atendar.pdf"
            data-project-color="dark"
            tabindex="0"
            role="button"
            aria-label="Vedi dettaglio: AI per imprese"
          >
            <div class="portfolio-card__visual portfolio-card__visual--dark">
              <div class="portfolio-card__mockup" aria-hidden="true">
                <div class="mockup__chrome">
                  <span class="mockup__dot"></span><span class="mockup__dot"></span><span class="mockup__dot"></span>
                  <div class="mockup__bar"></div>
                </div>
                <div class="mockup__screen">
                  <div class="mockup__nav-strip"></div>
                  <div class="mockup__hero-strip"></div>
                  <div class="mockup__row"><span></span><span></span><span></span></div>
                </div>
              </div>
              <iframe
                class="portfolio-card__pdf-frame"
                src="IMG/Atendar.pdf#toolbar=0&navpanes=0&scrollbar=0"
                tabindex="-1"
                title="Preview AI per imprese"
                aria-hidden="true"
                loading="lazy"
              ></iframe>
              <div class="portfolio-card__overlay" aria-hidden="true"></div>
              <span class="portfolio-card__tag">AI per Imprese</span>
              <div class="portfolio-card__view-hint" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                Apri progetto
              </div>
            </div>
            <div class="portfolio-card__body">
              <h3>AI per imprese</h3>
              <p>Sito per l'implementazione dell'AI nelle imprese, con contenuti chiari, tono professionale e focus sul valore del servizio.</p>
            </div>
          </article>

          <article
            class="portfolio-card portfolio-card--clickable reveal"
            data-delay="240"
            data-project-title="Sito per vetrofania"
            data-project-tag="Presentazione Prodotto"
            data-project-desc="Landing page pensata per valorizzare un servizio di vetrofania con un'impostazione visiva d'impatto, sezioni essenziali e contenuti chiari orientati alla richiesta di informazioni."
            data-project-pdf="IMG/sito papa andre.pdf"
            data-project-color="dark"
            tabindex="0"
            role="button"
            aria-label="Vedi dettaglio: Sito per vetrofania"
          >
            <div class="portfolio-card__visual portfolio-card__visual--dark">
              <div class="portfolio-card__mockup" aria-hidden="true">
                <div class="mockup__chrome">
                  <span class="mockup__dot"></span><span class="mockup__dot"></span><span class="mockup__dot"></span>
                  <div class="mockup__bar"></div>
                </div>
                <div class="mockup__screen">
                  <div class="mockup__nav-strip"></div>
                  <div class="mockup__hero-strip"></div>
                  <div class="mockup__row"><span></span><span></span><span></span></div>
                </div>
              </div>
              <iframe
                class="portfolio-card__pdf-frame"
                src="IMG/sito papa andre.pdf#toolbar=0&navpanes=0&scrollbar=0"
                tabindex="-1"
                title="Preview Sito per vetrofania"
                aria-hidden="true"
                loading="lazy"
              ></iframe>
              <div class="portfolio-card__overlay" aria-hidden="true"></div>
              <span class="portfolio-card__tag">Presentazione Prodotto</span>
              <div class="portfolio-card__view-hint" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                Apri progetto
              </div>
            </div>
            <div class="portfolio-card__body">
              <h3>Sito per vetrofania</h3>
              <p>Progetto pensato per presentare il servizio in modo chiaro, con una grafica riconoscibile, messaggi diretti e navigazione fluida su ogni dispositivo.</p>
            </div>
          </article>

          <article
            class="portfolio-card portfolio-card--clickable reveal"
            data-delay="360"
            data-project-title="Piattaforma eventi"
            data-project-tag="Piattaforma Eventi"
            data-project-desc="Sito pensato per una piattaforma eventi, con struttura chiara, navigazione immediata e contenuti organizzati per presentare eventi, servizi e opportunit&agrave; di partecipazione."
            data-project-pdf="IMG/Gjamefullpage.pdf"
            data-project-color="blue"
            tabindex="0"
            role="button"
            aria-label="Vedi dettaglio: Piattaforma eventi"
          >
            <div class="portfolio-card__visual portfolio-card__visual--blue">
              <div class="portfolio-card__mockup" aria-hidden="true">
                <div class="mockup__chrome">
                  <span class="mockup__dot"></span><span class="mockup__dot"></span><span class="mockup__dot"></span>
                  <div class="mockup__bar"></div>
                </div>
                <div class="mockup__screen">
                  <div class="mockup__nav-strip"></div>
                  <div class="mockup__hero-strip"></div>
                  <div class="mockup__row"><span></span><span></span><span></span></div>
                </div>
              </div>
              <iframe
                class="portfolio-card__pdf-frame"
                src="IMG/Gjamefullpage.pdf#toolbar=0&navpanes=0&scrollbar=0"
                tabindex="-1"
                title="Preview Piattaforma eventi"
                aria-hidden="true"
                loading="lazy"
              ></iframe>
              <div class="portfolio-card__overlay" aria-hidden="true"></div>
              <span class="portfolio-card__tag">Piattaforma Eventi</span>
              <div class="portfolio-card__view-hint" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                Apri progetto
              </div>
            </div>
            <div class="portfolio-card__body">
              <h3>Piattaforma eventi</h3>
              <p>Sito per piattaforma eventi, progettato per presentare appuntamenti, informazioni utili e call to action in modo semplice e ordinato.</p>
            </div>
          </article>

          <article
            class="portfolio-card portfolio-card--clickable reveal"
            data-delay="480"
            data-project-title="Marketing e social"
            data-project-tag="Agenzia Marketing"
            data-project-desc="Sito realizzato per un'agenzia marketing e gestione social, con una struttura chiara per raccontare servizi, metodo di lavoro e opportunit&agrave; di contatto."
            data-project-pdf="IMG/Gjavoxfullpage.pdf"
            data-project-color="violet"
            tabindex="0"
            role="button"
            aria-label="Vedi dettaglio: Marketing e social"
          >
            <div class="portfolio-card__visual portfolio-card__visual--violet">
              <div class="portfolio-card__mockup" aria-hidden="true">
                <div class="mockup__chrome">
                  <span class="mockup__dot"></span><span class="mockup__dot"></span><span class="mockup__dot"></span>
                  <div class="mockup__bar"></div>
                </div>
                <div class="mockup__screen">
                  <div class="mockup__nav-strip"></div>
                  <div class="mockup__hero-strip"></div>
                  <div class="mockup__row"><span></span><span></span><span></span></div>
                </div>
              </div>
              <iframe
                class="portfolio-card__pdf-frame"
                src="IMG/Gjavoxfullpage.pdf#toolbar=0&navpanes=0&scrollbar=0"
                tabindex="-1"
                title="Preview Marketing e social"
                aria-hidden="true"
                loading="lazy"
              ></iframe>
              <div class="portfolio-card__overlay" aria-hidden="true"></div>
              <span class="portfolio-card__tag">Agenzia Marketing</span>
              <div class="portfolio-card__view-hint" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                Apri progetto
              </div>
            </div>
            <div class="portfolio-card__body">
              <h3>Marketing e social</h3>
              <p>Sito per agenzia marketing e gestione social, con sezioni essenziali, messaggi chiari e focus sui servizi offerti.</p>
            </div>
          </article>

          <article
            class="portfolio-card portfolio-card--clickable reveal"
            data-delay="600"
            data-project-title="Alta accessibilit&agrave;"
            data-project-tag="Accessibilit&agrave; Web"
            data-project-desc="Progetto web ad alta accessibilit&agrave;, pensato per utenti con disabilit&agrave; visive. Navigazione ottimizzata per screen reader, contrasti elevati e architettura semplificata per un'esperienza davvero inclusiva."
            data-project-pdf="IMG/sito non vedenti.pdf"
            data-project-color="violet"
            tabindex="0"
            role="button"
            aria-label="Vedi dettaglio: Alta accessibilit&agrave;"
          >
            <div class="portfolio-card__visual portfolio-card__visual--violet">
              <div class="portfolio-card__mockup" aria-hidden="true">
                <div class="mockup__chrome">
                  <span class="mockup__dot"></span><span class="mockup__dot"></span><span class="mockup__dot"></span>
                  <div class="mockup__bar"></div>
                </div>
                <div class="mockup__screen">
                  <div class="mockup__nav-strip"></div>
                  <div class="mockup__hero-strip"></div>
                  <div class="mockup__row"><span></span><span></span><span></span></div>
                </div>
              </div>
              <iframe
                class="portfolio-card__pdf-frame"
                src="IMG/sito non vedenti.pdf#toolbar=0&navpanes=0&scrollbar=0"
                tabindex="-1"
                title="Preview Alta accessibilit&agrave;"
                aria-hidden="true"
                loading="lazy"
              ></iframe>
              <div class="portfolio-card__overlay" aria-hidden="true"></div>
              <span class="portfolio-card__tag">Accessibilit&agrave; Web</span>
              <div class="portfolio-card__view-hint" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                Apri progetto
              </div>
            </div>
            <div class="portfolio-card__body">
              <h3>Alta accessibilit&agrave;</h3>
              <p>Sito progettato con attenzione all'accessibilit&agrave;, con navigazione compatibile con screen reader, contrasti elevati e struttura chiara.</p>
            </div>
          </article>

        </div>

      </div>
    </section>


    <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• 7. CONTATTI â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
    <section class="section section--blue" id="contatti">
      <div class="container">
        <div class="contact-wrap">

          <div class="contact-info reveal" data-delay="0">
            <div class="kicker">Contattaci</div>
            <h2>Richiedi consulenza gratuita</h2>
            <p>Compila il form in 2 minuti: ti richiamiamo noi. Non serve avere tutto definito in anticipo; analizziamo insieme il progetto e ti prepariamo una proposta chiara, gratuita e senza impegno.</p>

            <div class="contact-next">
              <div class="contact-next__title">Cosa succede dopo l'invio</div>
              <ol class="contact-next__steps">
                <li>Ti richiamiamo entro 24 ore lavorative</li>
                <li>Capiamo insieme il progetto e le tue esigenze</li>
                <li>Ricevi un preventivo personalizzato e dettagliato</li>
              </ol>
            </div>
          </div>

          <div class="contact-form-wrap reveal" data-delay="140">
            <form class="contact-form" id="contactForm" method="post" action="contact.php" novalidate>
              <input type="hidden" name="source_page" value="<?= htmlspecialchars((string) $sourcePage, ENT_QUOTES, 'UTF-8') ?>">
              <div class="form-hp" aria-hidden="true">
                <label class="form-label" for="cf-website">Website</label>
                <input class="form-input" type="text" id="cf-website" name="website" tabindex="-1" autocomplete="off">
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label class="form-label" for="cf-nome">Nome *</label>
                  <input class="form-input" type="text" id="cf-nome" name="nome" placeholder="Mario Rossi" required autocomplete="name">
                </div>
                <div class="form-group">
                  <label class="form-label" for="cf-email">Email *</label>
                  <input class="form-input" type="email" id="cf-email" name="email" placeholder="mario@azienda.it" required autocomplete="email">
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label class="form-label" for="cf-azienda">Azienda</label>
                  <input class="form-input" type="text" id="cf-azienda" name="azienda" placeholder="Nome azienda" autocomplete="organization">
                </div>
                <div class="form-group">
                  <label class="form-label" for="cf-telefono">Telefono</label>
                  <input class="form-input" type="tel" id="cf-telefono" name="telefono" placeholder="+39 333 000 0000" autocomplete="tel">
                </div>
              </div>
              <div class="form-group">
                <label class="form-label" for="cf-messaggio">Descrivici il tuo progetto *</label>
                <textarea class="form-textarea" id="cf-messaggio" name="messaggio" placeholder="Che tipo di sito ti serve? Hai gi&agrave; un sito? Hai riferimenti o preferenze di design?" required></textarea>
              </div>
              <div id="formSuccess" class="form-success">Messaggio inviato! Ti richiameremo entro 24 ore lavorative.</div>
              <div id="formError" class="form-error">Si &egrave; verificato un errore. Riprova.</div>
              <button class="btn btn--primary btn--lg form-submit" type="submit">
                Invia richiesta
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                  <path d="M3 8H13M8 3L13 8L8 13" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </button>
              <p class="form-note">* campi obbligatori &middot; Nessuno spam &middot; Ti richiamiamo noi</p>
            </form>
          </div>

        </div>
      </div>
    </section>

    <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• 8. FAQ â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
    <section class="section" id="faq">
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">FAQ</div>
          <h2 class="reveal">Domande frequenti</h2>
          <p class="reveal">Le risposte alle domande pi&ugrave; comuni. Non trovi quello che cerchi? Richiedi una consulenza e ti risponderemo di persona, senza impegno.</p>
        </div>

        <div class="faq">
          <details class="faq__item reveal">
            <summary>Quanto costa un sito web professionale?</summary>
            <div class="faq__body">
              Il costo dipende dalle esigenze del progetto: numero di pagine, funzionalit&agrave; richieste e livello di personalizzazione. Dopo una breve analisi ti inviamo un preventivo gratuito e dettagliato, senza impegno.
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>In quanto tempo viene realizzato il sito?</summary>
            <div class="faq__body">
              Un sito aziendale standard viene consegnato in 1-2 settimane dalla raccolta dei materiali. Definiamo sempre una timeline precisa prima di iniziare, cos&igrave; sai esattamente quando aspettarti il risultato.
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Lavorate su WordPress o con sviluppo personalizzato?</summary>
            <div class="faq__body">
              Lavoriamo sia con WordPress, per chi vuole gestire i contenuti in autonomia, sia con sviluppo custom per chi ha bisogno di performance e personalizzazione massime. Valutiamo insieme la soluzione pi&ugrave; adatta.
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Il sito sar&agrave; ottimizzato per Google?</summary>
            <div class="faq__body">
              S&igrave;. Ogni sito include SEO tecnica di base: struttura semantica, meta tag, velocit&agrave; di caricamento, sitemap e markup ottimizzato. Per strategie SEO avanzate possiamo strutturare un piano dedicato.
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Dominio e hosting sono inclusi?</summary>
            <div class="faq__body">
              Non sono inclusi di default, ma ti supportiamo nella scelta e nella configurazione. Possiamo gestire tutto per te oppure lavorare con i provider che utilizzi gi&agrave;.
            </div>
          </details>
        </div>

        <div style="text-align:center;margin-top:52px" class="reveal" data-delay="200">
          <p style="font-size:16px;color:var(--muted2);margin-bottom:24px;line-height:1.65">Hai altre domande o vuoi capire subito quanto potrebbe costare il tuo sito?</p>
          <a class="btn btn--primary btn--lg" href="#contatti">
            Consulenza gratuita
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
              <path d="M3 8H13M8 3L13 8L8 13" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
          <p style="margin-top:12px;font-size:13px;color:var(--muted)">Senza impegno &middot; Ti richiamiamo noi &middot; Preventivo gratuito</p>
        </div>

      </div>
    </section>

  </main>

  <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• FOOTER â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
  <footer class="footer">
    <div class="container footer__inner">
      <div>
        <div class="footer__brand">Vanterage</div>
        <div class="footer__meta">Realizzazione siti web professionali</div>
      </div>
      <div class="footer__right">
        <a class="link" href="#top">Torna su &uarr;</a>
        <div class="footer__meta">&copy; <span id="year"></span> Vanterage. Tutti i diritti riservati.</div>
        <div class="footer__meta">P.IVA 13234890013</div>
      </div>
    </div>
  </footer>

  <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• PORTFOLIO MODAL â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
  <div
    id="portfolioModal"
    class="pmodal"
    role="dialog"
    aria-modal="true"
    aria-label="Dettaglio progetto"
    aria-hidden="true"
  >
    <div class="pmodal__backdrop" id="pmodalBackdrop"></div>
    <div class="pmodal__container" id="pmodalContainer">
      <button class="pmodal__close" id="pmodalClose" aria-label="Chiudi progetto">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
      <div class="pmodal__inner" id="pmodalInner">
        <div class="pmodal__img-wrap" id="pmodalImgWrap">
          <iframe
            id="pmodalPdfFrame"
            class="pmodal__pdf-iframe"
            src=""
            title="Anteprima progetto"
            allowfullscreen
          ></iframe>
          <div class="pmodal__img-fallback" id="pmodalFallback" aria-hidden="true"></div>
        </div>
        <div class="pmodal__body">
          <span class="pmodal__tag" id="pmodalTag"></span>
          <h2 class="pmodal__title" id="pmodalTitle"></h2>
          <p class="pmodal__desc" id="pmodalDesc"></p>
          <div class="pmodal__actions">
            <a class="btn btn--primary" href="#contatti" id="pmodalCtaBtn">
              Vuoi un sito come questo?
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path d="M3 8H13M8 3L13 8L8 13" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="assets/app.js" defer></script>
</body>
</html>

