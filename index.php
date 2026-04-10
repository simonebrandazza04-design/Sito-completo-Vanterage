<?php
declare(strict_types=1);

// TODO: inserisci qui il link WhatsApp quando hai il numero (formato consigliato: https://wa.me/39XXXXXXXXXX)
$whatsappUrl = '';

$whatsappHref = $whatsappUrl !== '' ? $whatsappUrl : '#';
$whatsappDisabled = $whatsappUrl === '';
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Vanterage: sistemi di comunicazione, marketing e automazione aziendale per aumentare visibilità, lead, vendite ed efficienza. Team di 6 specialisti laureati in ICT e nuove tecnologie.">
  <title>Vanterage — Crescita (Marketing & Vendite) + Automazione Aziendale</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <a class="skip" href="#contenuto">Vai al contenuto</a>

  <header class="header" id="top">
    <div class="container header__inner">
      <div class="brand" aria-label="Vanterage">
        <div class="brand__mark" aria-hidden="true">V</div>
        <div class="brand__text">
          <div class="brand__name">Vanterage</div>
          <div class="brand__tag">Comunicazione • Marketing • Automazione • Processi</div>
        </div>
      </div>

      <nav class="nav" aria-label="Navigazione principale">
        <a href="#benefici">sbout</a>
        <a href="#risultati">Risultati</a>
        <a href="#servizi">Servizi</a>
        <a href="#metodo">Metodo</a>
        <a href="#per-chi">Per chi</a>
        <a href="#portfolio">Lavori</a>
        <a href="#testimonianze">Recensioni</a>
        <a href="#team">Team</a>
        <a href="#faq">FAQ</a>
      </nav>

      <div class="header__cta">
        <a class="btn btn--ghost" href="#portfolio">Vedi lavori</a>
        <a
          class="btn btn--primary"
          href="<?= htmlspecialchars($whatsappHref, ENT_QUOTES, 'UTF-8') ?>"
          <?= $whatsappDisabled ? 'aria-disabled="true" data-disabled="true"' : 'target="_blank" rel="noopener noreferrer"' ?>
        >
          Prenota call gratuita
        </a>
      </div>
    </div>
  </header>

  <main id="contenuto">
    <section class="hero">
      <div class="container hero__grid">
        <div class="hero__copy">
          <p class="badge reveal">Team di 6 specialisti • Laureati in ICT, Innovazione Sociale e Nuove Tecnologie</p>
          <h1 class="reveal">Aumenta fatturato e visibilità con un sistema che unisce comunicazione, marketing e automazioni.</h1>
          <p class="lead reveal">
            Non facciamo “campagne a caso”: progettiamo <strong>strategie</strong>, <strong>contenuti</strong> e <strong>flussi</strong> che trasformano contatti in clienti.
            Risultato: più lead qualificati, più chiusure, meno tempo sprecato.
          </p>

          <div class="stats reveal" aria-label="Obiettivi che miglioriamo">
            <div class="stat">
              <div class="stat__k">Fatturato</div>
              <div class="stat__v">↑</div>
              <div class="stat__d">più opportunità e conversioni</div>
            </div>
            <div class="stat">
              <div class="stat__k">Visibilità</div>
              <div class="stat__v">↑</div>
              <div class="stat__d">messaggi chiari + contenuti</div>
            </div>
            <div class="stat">
              <div class="stat__k">Efficienza</div>
              <div class="stat__v">↑</div>
              <div class="stat__d">meno manualità, più processi</div>
            </div>
            <div class="stat">
              <div class="stat__k">Numeri</div>
              <div class="stat__v">KPI</div>
              <div class="stat__d">dashboard e misurazione</div>
            </div>
          </div>

          <ul class="checks reveal" role="list">
            <li><strong>Comunicazione e contenuti</strong> che fanno capire il valore (e fanno agire)</li>
            <li><strong>Funnel + CRM</strong> per non perdere lead e migliorare i follow-up</li>
            <li><strong>Automazioni operative</strong> per ridurre errori e tempi morti</li>
          </ul>

          <div class="hero__cta">
            <a
              class="btn btn--primary btn--lg"
              href="<?= htmlspecialchars($whatsappHref, ENT_QUOTES, 'UTF-8') ?>"
              <?= $whatsappDisabled ? 'aria-disabled="true" data-disabled="true"' : 'target="_blank" rel="noopener noreferrer"' ?>
            >
              Prenota su WhatsApp (gratis)
            </a>
            <a class="btn btn--ghost btn--lg" href="#risultati">Vedi cosa miglioriamo</a>
          </div>

          <p class="micro">
            Consulenza gratuita e senza impegno: 20–30 minuti. Ti diciamo cosa blocca la crescita e quali 2–3 azioni hanno impatto reale.
          </p>

          <div class="logos reveal" aria-label="Spazio loghi clienti (placeholder)">
            <div class="logos__label">Spazio loghi clienti</div>
            <div class="logos__row">
              <span class="logo">Cliente A</span>
              <span class="logo">Cliente B</span>
              <span class="logo">Cliente C</span>
              <span class="logo">Cliente D</span>
            </div>
          </div>
        </div>

        <div class="hero__panel" aria-label="Risultati che costruiamo">
          <div class="panel reveal">
            <div class="panel__title">Cosa cambia quando “mettiamo sistema”</div>
            <div class="panel__grid">
              <div class="kpi">
                <div class="kpi__label">Marketing</div>
                <div class="kpi__value">Più lead</div>
                <div class="kpi__desc">Messaggio + contenuti + funnel: più richieste in target.</div>
              </div>
              <div class="kpi">
                <div class="kpi__label">Vendite</div>
                <div class="kpi__value">Più chiusure</div>
                <div class="kpi__desc">Pipeline e follow-up: meno opportunità perse.</div>
              </div>
              <div class="kpi">
                <div class="kpi__label">Operatività</div>
                <div class="kpi__value">Più tempo</div>
                <div class="kpi__desc">Automazioni e SOP: meno manualità ed errori.</div>
              </div>
              <div class="kpi">
                <div class="kpi__label">Decisioni</div>
                <div class="kpi__value">Data‑driven</div>
                <div class="kpi__desc">Dashboard e KPI per sapere cosa funziona davvero.</div>
              </div>
            </div>

            <div class="panel__trust">
              <div class="trust">
                <div class="trust__item">
                  <span class="trust__dot" aria-hidden="true"></span>
                  Approccio <strong>strategico + tecnico</strong>: contenuti, sistemi e numeri.
                </div>
                <div class="trust__item">
                  <span class="trust__dot" aria-hidden="true"></span>
                  Roadmap e deliverable <strong>chiari</strong>
                </div>
                <div class="trust__item">
                  <span class="trust__dot" aria-hidden="true"></span>
                  Priorità: <strong>ROI</strong>, efficienza, velocità di esecuzione.
                </div>
              </div>
            </div>
          </div>
          <div class="glow" aria-hidden="true"></div>
        </div>
      </div>
    </section>

    <section class="section" id="benefici">
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">Benefici</div>
          <h2 class="reveal">Più fatturato, più numeri sotto controllo, meno caos operativo.</h2>
          <p class="reveal">Costruiamo un sistema: comunicazione + marketing/vendite + automazioni. Così crescita e operatività si rinforzano a vicenda.</p>
        </div>

        <div class="cards">
          <article class="card reveal">
            <h3>Crescita misurabile</h3>
            <p>KPI chiari (lead, conversioni, costi, pipeline): sai cosa porta risultati e dove intervenire.</p>
          </article>
          <article class="card reveal">
            <h3>Più lead qualificati</h3>
            <p>Posizionamento + contenuti + funnel: attiri le persone giuste e aumenti le richieste in target.</p>
          </article>
          <article class="card reveal">
            <h3>Più conversioni in vendita</h3>
            <p>CRM e follow-up: riduci i “non risponde più” e migliori il tasso di chiusura.</p>
          </article>
          <article class="card reveal">
            <h3>Più efficienza operativa</h3>
            <p>Automazioni e SOP: tagli attività ripetitive, riduci errori, aumenti velocità di esecuzione.</p>
          </article>
          <article class="card reveal">
            <h3>Comunicazione più credibile</h3>
            <p>Contenuti e strategia: fai percepire qualità e differenza, in modo professionale.</p>
          </article>
          <article class="card reveal">
            <h3>Un’unica regia</h3>
            <p>6 specialisti: strategia, marketing, contenuti, automazioni, processi e analytics. Coordinati.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section section--alt" id="risultati">
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">Risultati / KPI</div>
          <h2 class="reveal">Cosa miglioriamo (in numeri) quando lavoriamo insieme</h2>
          <p class="reveal">Ogni progetto parte da un audit e finisce con KPI e dashboard. Qui trovi le aree che tipicamente crescono.</p>
        </div>

        <div class="metrics">
          <div class="metric reveal">
            <div class="metric__top">
              <div class="metric__icon" aria-hidden="true">↗</div>
              <div class="metric__title">Lead & richieste</div>
            </div>
            <p class="metric__desc">Più contatti in target grazie a messaggio, contenuti e funnel ben strutturati.</p>
          </div>
          <div class="metric reveal">
            <div class="metric__top">
              <div class="metric__icon" aria-hidden="true">◎</div>
              <div class="metric__title">Conversioni</div>
            </div>
            <p class="metric__desc">CTA e follow‑up più efficaci: meno opportunità perse, più chiusure.</p>
          </div>
          <div class="metric reveal">
            <div class="metric__top">
              <div class="metric__icon" aria-hidden="true">⏱</div>
              <div class="metric__title">Tempo risparmiato</div>
            </div>
            <p class="metric__desc">Automazioni su attività ripetitive: task, reminder, report, notifiche.</p>
          </div>
          <div class="metric reveal">
            <div class="metric__top">
              <div class="metric__icon" aria-hidden="true">▦</div>
              <div class="metric__title">Efficienza operativa</div>
            </div>
            <p class="metric__desc">Processi e SOP: meno errori, onboarding più veloce, qualità più stabile.</p>
          </div>
          <div class="metric reveal">
            <div class="metric__top">
              <div class="metric__icon" aria-hidden="true">◷</div>
              <div class="metric__title">Velocità di risposta</div>
            </div>
            <p class="metric__desc">Routing e follow‑up: i lead non “raffreddano” e tu non rincorri.</p>
          </div>
          <div class="metric reveal">
            <div class="metric__top">
              <div class="metric__icon" aria-hidden="true">▣</div>
              <div class="metric__title">Controllo</div>
            </div>
            <p class="metric__desc">Dashboard e KPI: sai cosa sta performando e cosa ottimizzare.</p>
          </div>
        </div>

        <div class="cta-band reveal">
          <div class="cta-band__copy">
            <h3>Vuoi una diagnosi rapida del tuo sistema?</h3>
            <p>In call individuiamo colli di bottiglia e opportunità: marketing, vendite e operatività.</p>
          </div>
          <a
            class="btn btn--primary"
            href="<?= htmlspecialchars($whatsappHref, ENT_QUOTES, 'UTF-8') ?>"
            <?= $whatsappDisabled ? 'aria-disabled="true" data-disabled="true"' : 'target="_blank" rel="noopener noreferrer"' ?>
          >
            Prenota su WhatsApp
          </a>
        </div>
      </div>
    </section>

    <section class="section section--alt" id="servizi">
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">Servizi</div>
          <h2 class="reveal">Strategie, contenuti e sistemi: tutto collegato</h2>
          <p class="reveal">Interventi modulari: partiamo da ciò che sblocca risultati subito e costruiamo un sistema che regge nel tempo.</p>
        </div>

        <div class="grid-2">
          <div class="stack reveal">
            <div class="pill">Comunicazione • Contenuti • Strategia</div>
            <h3>Il cliente capisce subito “perché voi”</h3>
            <p>Posizionamento, messaggi e contenuti che aumentano fiducia e desiderio (senza urlare). Coerenza su tutti i canali.</p>
            <ul class="bullets" role="list">
              <li>Proposta di valore + tone of voice</li>
              <li>Landing/sito conversion‑oriented</li>
              <li>Content strategy + piano editoriale</li>
            </ul>
          </div>
          <div class="stack reveal">
            <div class="pill">Marketing • Vendite • Funnel</div>
            <h3>Più richieste e più chiusure</h3>
            <p>Non “campagne a caso”: funnel, tracciamento, CRM e follow‑up. Ogni step è misurabile e ottimizzabile.</p>
            <ul class="bullets" role="list">
              <li>Funnel, lead magnet, nurturing</li>
              <li>Setup CRM e pipeline</li>
              <li>KPI e dashboard</li>
            </ul>
          </div>
          <div class="stack reveal">
            <div class="pill">Automazione • Processi • Operatività</div>
            <h3>Meno lavoro manuale, più velocità</h3>
            <p>Automazioni utili e mantenibili: collegamenti tra strumenti, routing, notifiche, report e task. Tutto documentato.</p>
            <ul class="bullets" role="list">
              <li>Automazioni e integrazioni tra tool</li>
              <li>Flussi operativi (SOP) e ruoli</li>
              <li>Alert, report, quality check</li>
            </ul>
          </div>
          <div class="stack reveal">
            <div class="pill">Audit • Roadmap • Implementazione</div>
            <h3>Chiarezza, poi esecuzione</h3>
            <p>Audit dei colli di bottiglia e piano esecutivo: cosa fare, in che ordine, con quali KPI e responsabilità.</p>
            <ul class="bullets" role="list">
              <li>Audit processi + customer journey</li>
              <li>Roadmap 30/60/90 giorni</li>
              <li>Deliverable e responsabilità</li>
            </ul>
          </div>
        </div>

        <div class="tools reveal" aria-label="Integriamo con i tuoi strumenti">
          <div class="tools__title">Integriamo con il tuo stack (senza stravolgere)</div>
          <div class="chips">
            <span class="chip">CRM</span>
            <span class="chip">Email marketing</span>
            <span class="chip">Calendari & booking</span>
            <span class="chip">Analytics & dashboard</span>
            <span class="chip">Automazioni</span>
            <span class="chip">Gestione task</span>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="metodo">
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">Metodo</div>
          <h2 class="reveal">Un processo chiaro per crescere: strategia → implementazione → KPI</h2>
          <p class="reveal">Ogni intervento segue una sequenza: riduce rischi, aumenta velocità e rende replicabili i risultati.</p>
        </div>

        <ol class="steps">
          <li class="step reveal">
            <div class="step__n">1</div>
            <div>
              <h3>Diagnosi</h3>
              <p>Capire cosa blocca risultati: messaggi, canali, funnel, CRM, flussi operativi e dati.</p>
            </div>
          </li>
          <li class="step reveal">
            <div class="step__n">2</div>
            <div>
              <h3>Roadmap</h3>
              <p>Priorità e quick‑win: cosa implementare subito e cosa costruire per scalare.</p>
            </div>
          </li>
          <li class="step reveal">
            <div class="step__n">3</div>
            <div>
              <h3>Implementazione</h3>
              <p>Setup strumenti, contenuti, automazioni e tracciamento. Consegne testate e documentate.</p>
            </div>
          </li>
          <li class="step reveal">
            <div class="step__n">4</div>
            <div>
              <h3>Ottimizzazione</h3>
              <p>Misuriamo e miglioriamo: campagne, conversioni, follow‑up, processi e qualità operativa.</p>
            </div>
          </li>
        </ol>

        <div class="cta-band reveal">
          <div class="cta-band__copy">
            <h3>Vuoi aumentare numeri senza aumentare caos?</h3>
            <p>In call identifichiamo colli di bottiglia e opportunità e ti diamo una direzione chiara (con KPI).</p>
          </div>
          <a
            class="btn btn--primary"
            href="<?= htmlspecialchars($whatsappHref, ENT_QUOTES, 'UTF-8') ?>"
            <?= $whatsappDisabled ? 'aria-disabled="true" data-disabled="true"' : 'target="_blank" rel="noopener noreferrer"' ?>
          >
            Prenota su WhatsApp
          </a>
        </div>
      </div>
    </section>

    <section class="section" id="per-chi">
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">Per chi</div>
          <h2 class="reveal">Se vuoi crescere, ma oggi tutto dipende da “cose fatte a mano”</h2>
          <p class="reveal">Siamo perfetti se vuoi più numeri e più controllo, senza aumentare il caos operativo.</p>
        </div>

        <div class="who">
          <div class="who__card reveal">
            <h3>PMI e aziende di servizi</h3>
            <p>Hai richieste, ma mancano processo e follow‑up. Mettiamo struttura e KPI.</p>
          </div>
          <div class="who__card reveal">
            <h3>Studi e professionisti</h3>
            <p>Vuoi più autorevolezza e un flusso costante di richieste in target.</p>
          </div>
          <div class="who__card reveal">
            <h3>Team commerciali</h3>
            <p>Pipeline confusa? CRM e automazioni per non perdere opportunità e chiudere di più.</p>
          </div>
          <div class="who__card reveal">
            <h3>Aziende in crescita</h3>
            <p>Con più clienti cresce anche il caos: standardizziamo processi e operatività.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--alt" id="portfolio">
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">Portfolio</div>
          <h2 class="reveal">Esempi di lavori svolti (placeholder)</h2>
          <p class="reveal">Sostituiamo questi esempi con i tuoi casi reali: settore, obiettivo, attività e risultati.</p>
        </div>

        <div class="portfolio">
          <article class="work reveal">
            <div class="work__meta">
              <div class="work__tag">Marketing & Vendite</div>
              <h3>Funnel + CRM + follow‑up automatici</h3>
              <p>Struttura completa da “lead” a “cliente”: tracciamento, pipeline e follow‑up per aumentare conversioni.</p>
            </div>
            <ul class="work__list" role="list">
              <li><strong>Obiettivo</strong>: più richieste in target + più chiusure</li>
              <li><strong>Cosa abbiamo fatto</strong>: funnel, CRM, pipeline, automazioni e KPI</li>
            </ul>
          </article>
          <article class="work reveal">
            <div class="work__meta">
              <div class="work__tag">Processi</div>
              <h3>Flussi operativi & SOP</h3>
              <p>Standardizzazione e responsabilità: processi chiari, checklist e dashboard operative per aumentare efficienza.</p>
            </div>
            <ul class="work__list" role="list">
              <li><strong>Obiettivo</strong>: ridurre errori e tempi morti</li>
              <li><strong>Cosa abbiamo fatto</strong>: SOP, checklist, ruoli, dashboard</li>
            </ul>
          </article>
          <article class="work reveal">
            <div class="work__meta">
              <div class="work__tag">Comunicazione</div>
              <h3>Comunicazione + contenuti</h3>
              <p>Strategia contenuti e messaggi: più fiducia, più autorevolezza, migliore percezione del valore.</p>
            </div>
            <ul class="work__list" role="list">
              <li><strong>Obiettivo</strong>: aumentare visibilità e richieste</li>
              <li><strong>Cosa abbiamo fatto</strong>: value proposition, contenuti, CTA, struttura</li>
            </ul>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="testimonianze">
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">Recensioni</div>
          <h2 class="reveal">Cosa dicono i clienti (placeholder)</h2>
          <p class="reveal">Quando vuoi, inseriamo recensioni reali con nome/azienda e link.</p>
        </div>

        <div class="testimonials">
          <figure class="quote reveal">
            <blockquote>“Finalmente abbiamo un processo: lead tracciati, follow‑up chiari e numeri sotto controllo.”</blockquote>
            <figcaption>— Nome Cognome, Ruolo (Azienda)</figcaption>
          </figure>
          <figure class="quote reveal">
            <blockquote>“In poche settimane abbiamo eliminato attività manuali e reso l’operatività molto più fluida.”</blockquote>
            <figcaption>— Nome Cognome, Ruolo (Azienda)</figcaption>
          </figure>
          <figure class="quote reveal">
            <blockquote>“Comunicazione e contenuti più coerenti: ora si capisce subito il valore e arrivano richieste migliori.”</blockquote>
            <figcaption>— Nome Cognome, Ruolo (Azienda)</figcaption>
          </figure>
        </div>
      </div>
    </section>

    <section class="section" id="team">
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">Team</div>
          <h2 class="reveal">Siamo Vanterage</h2>
          <p class="reveal">
            Siamo un team di <strong>6 specialisti</strong>. Background universitario in <strong>ICT, Innovazione Sociale e Nuove Tecnologie</strong>.
            Uniamo strategia e capacità tecnica per costruire sistemi che funzionano davvero.
          </p>
        </div>

        <div class="team">
          <div class="team__card reveal">
            <h3>Approccio</h3>
            <p>Professionale, pragmatico e orientato ai risultati. Prima chiarezza, poi esecuzione veloce e misurabile.</p>
          </div>
          <div class="team__card reveal">
            <h3>Competenze</h3>
            <p>Strategia, comunicazione, contenuti, marketing performance, automazioni, processi, analytics.</p>
          </div>
          <div class="team__card reveal">
            <h3>Promessa</h3>
            <p>Ti lasciamo un sistema: processi, strumenti, contenuti e KPI. Non “consigli”, ma implementazioni.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--alt" id="faq">
      <div class="container">
        <div class="section__head">
          <div class="kicker reveal">FAQ</div>
          <h2 class="reveal">Domande frequenti</h2>
          <p class="reveal">Risposte rapide per capire come lavoriamo.</p>
        </div>

        <div class="faq">
          <details class="faq__item reveal">
            <summary>La consulenza è davvero gratuita e senza impegno?</summary>
            <div class="faq__body">
              Sì. È una call breve (20–30 minuti) in cui facciamo un audit e ti diamo una direzione chiara. Se ha senso lavorare insieme, te lo diciamo; altrimenti ti lasciamo indicazioni utili.
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Fate anche contenuti e strategie di comunicazione?</summary>
            <div class="faq__body">
              Sì. Lavoriamo su posizionamento, messaggi, piano contenuti e coerenza cross‑canale (sito, social, ads). L’obiettivo è far capire il valore e aumentare richieste in target.
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Serve già un CRM o strumenti specifici?</summary>
            <div class="faq__body">
              No. Partiamo dalla situazione attuale e scegliamo strumenti adatti. Se hai già un ecosistema, lo ottimizziamo e lo rendiamo più integrato.
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>In quanto tempo si vedono risultati?</summary>
            <div class="faq__body">
              Dipende dal punto di partenza. In genere puntiamo a quick‑win nelle prime settimane (ordine nei flussi, tracciamento, follow‑up), e poi consolidiamo con una roadmap 30/60/90 giorni.
            </div>
          </details>
        </div>

        <div class="final-cta reveal">
          <h3>Se vuoi più numeri e meno caos, iniziamo da una chat.</h3>
          <p>Scrivici su WhatsApp: ti proponiamo un orario e facciamo una consulenza gratuita e senza impegno.</p>
          <a
            class="btn btn--primary btn--lg"
            href="<?= htmlspecialchars($whatsappHref, ENT_QUOTES, 'UTF-8') ?>"
            <?= $whatsappDisabled ? 'aria-disabled="true" data-disabled="true"' : 'target="_blank" rel="noopener noreferrer"' ?>
          >
            Prenota ora su WhatsApp
          </a>
          <p class="micro">Quando mi dai il numero, inserisco il link `wa.me` e sei pronto.</p>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer__inner">
      <div>
        <div class="footer__brand">Vanterage</div>
        <div class="footer__meta">Comunicazione • Marketing • Automazione Aziendale</div>
      </div>
      <div class="footer__right">
        <a class="link" href="#top">Torna su</a>
        <div class="footer__meta">© <span id="year"></span> Vanterage. Tutti i diritti riservati.</div>
      </div>
    </div>
  </footer>

  <button class="wapp" type="button" id="wappFloating" aria-label="Chat WhatsApp">
    <span class="wapp__icon" aria-hidden="true">WA</span>
    <span class="wapp__text">Chat WhatsApp</span>
  </button>

  <script>
    window.__WHATSAPP_URL__ = <?= json_encode($whatsappUrl, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
  </script>
  <script src="assets/app.js" defer></script>
</body>
</html>


