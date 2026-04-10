(() => {
  const year = document.getElementById("year");
  if (year) year.textContent = String(new Date().getFullYear());

  // Smooth scroll for in-page anchors
  document.querySelectorAll('a[href^="#"]').forEach((a) => {
    a.addEventListener("click", (e) => {
      const href = a.getAttribute("href") || "";
      if (href.length <= 1) return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: "smooth", block: "start" });
    });
  });

  const wappBtn = document.getElementById("wappFloating");
  const url = window.__WHATSAPP_URL__ || "";

  const openWhatsApp = () => {
    if (!url) {
      alert("Link WhatsApp non impostato. Appena mi dai il numero lo inseriamo (formato: https://wa.me/39XXXXXXXXXX).");
      return;
    }
    window.open(url, "_blank", "noopener,noreferrer");
  };

  if (wappBtn) wappBtn.addEventListener("click", openWhatsApp);

  // Also intercept disabled CTA anchors (href '#') to show the same prompt.
  document.querySelectorAll('a[data-disabled="true"]').forEach((a) => {
    a.addEventListener("click", (e) => {
      e.preventDefault();
      openWhatsApp();
    });
  });
})();


