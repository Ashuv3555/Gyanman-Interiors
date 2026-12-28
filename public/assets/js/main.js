/* ==========================================================================
   Gyanman Interiors — Shared interactivity (vanilla JS, no dependencies)
   ========================================================================== */

(function () {
  "use strict";

  const WHATSAPP_NUMBER = "919670309308";
  const WHATSAPP_URL = "https://wa.me/" + WHATSAPP_NUMBER;
  const DEFAULT_TEXT = "Hi Gyanman Interiors, I would like to book a consultation.";

  function waUrl(text) {
    return WHATSAPP_URL + "?text=" + encodeURIComponent(text);
  }

  /* ---------- Navbar scroll effect ---------- */
  const nav = document.getElementById("siteNav");
  if (nav) {
    window.addEventListener("scroll", function () {
      nav.classList.toggle("scrolled", window.scrollY > 20);
    }, { passive: true });
  }

  /* ---------- Mobile menu toggle ---------- */
  const toggle = document.getElementById("mobileToggle");
  const mobileMenu = document.getElementById("mobileMenu");
  if (toggle && mobileMenu) {
    toggle.addEventListener("click", function () {
      const open = mobileMenu.classList.toggle("open");
      toggle.setAttribute("aria-expanded", open);
    });
    mobileMenu.querySelectorAll("a").forEach(function (a) {
      a.addEventListener("click", function () {
        mobileMenu.classList.remove("open");
        toggle.setAttribute("aria-expanded", "false");
      });
    });
  }

  /* ---------- Active nav link by path ---------- */
  const path = window.location.pathname;
  document.querySelectorAll(".nav-menu a, .mobile-menu a, .footer-col a").forEach(function (a) {
    const href = a.getAttribute("href");
    if (href === path || (path === "/" && href === "/") || href === path.replace(/^\//, "")) {
      a.classList.add("active");
    }
  });

  /* ---------- Smooth scroll for hash links ---------- */
  document.querySelectorAll('a[href^="#"]').forEach(function (a) {
    a.addEventListener("click", function (e) {
      const id = a.getAttribute("href").slice(1);
      if (!id) return;
      const target = document.getElementById(id);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: "smooth", block: "start" });
      }
    });
  });

  /* ---------- Scroll-reveal (IntersectionObserver) ---------- */
  const reveals = document.querySelectorAll(".reveal");
  if (reveals.length && "IntersectionObserver" in window) {
    window.revealObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("visible");
            window.revealObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1 }
    );
    reveals.forEach(function (el) { window.revealObserver.observe(el); });
  }

  /* ---------- Animated counters ---------- */
  const counters = document.querySelectorAll("[data-count]");
  if (counters.length && "IntersectionObserver" in window) {
    const cio = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          const el = entry.target;
          const target = parseFloat(el.getAttribute("data-count")) || parseInt(el.textContent, 10);
          const suffix = el.getAttribute("data-suffix") || "";
          const duration = 1400;
          const startTime = performance.now();
          function frame(now) {
            const t = Math.min((now - startTime) / duration, 1);
            const val = Math.floor(t * target);
            el.textContent = val + suffix;
            if (t < 1) requestAnimationFrame(frame);
          }
          requestAnimationFrame(frame);
          cio.unobserve(el);
        });
      },
      { threshold: 0.5 }
    );
    counters.forEach(function (el) { cio.observe(el); });
  }

  /* ---------- Before / After slider ---------- */
  const sliders = document.querySelectorAll(".ba-slider");
  sliders.forEach(function (slider) {
    const before = slider.querySelector(".ba-before");
    const handle = slider.querySelector(".ba-handle");
    if (!before || !handle) return;

    function setPosition(pct) {
      pct = Math.max(0, Math.min(100, pct));
      before.style.clipPath = "polygon(0 0, " + pct + "% 0, " + pct + "% 100%, 0% 100%)";
      before.style.width = pct + "%";
      handle.style.left = pct + "%";
    }
    setPosition(50);

    function update(e) {
      const rect = slider.getBoundingClientRect();
      let x = e.clientX || (e.touches && e.touches[0].clientX);
      if (x == null) return;
      let pct = ((x - rect.left) / rect.width) * 100;
      setPosition(pct);
    }
    let active = false;
    slider.addEventListener("mousedown", function () { active = true; });
    window.addEventListener("mouseup", function () { active = false; });
    window.addEventListener("mousemove", function (e) { if (active) update(e); });
    slider.addEventListener("touchstart", function () { active = true; }, { passive: true });
    window.addEventListener("touchend", function () { active = false; });
    window.addEventListener("touchmove", function (e) { if (active) update(e); }, { passive: true });
  });

  /* ---------- FAQ accordion ---------- */
  document.querySelectorAll(".faq-btn").forEach(function (btn) {
    btn.addEventListener("click", function () {
      const open = btn.classList.toggle("open");
      const panel = btn.nextElementSibling;
      if (panel && panel.classList.contains("faq-panel")) {
        panel.classList.toggle("open", open);
      }
      const group = btn.closest(".faq-group");
      if (group) {
        group.querySelectorAll(".faq-btn").forEach(function (b) {
          if (b !== btn) {
            b.classList.remove("open");
            const p = b.nextElementSibling;
            if (p && p.classList.contains("faq-panel")) p.classList.remove("open");
          }
        });
      }
    });
  });

  /* ---------- WhatsApp service buttons ---------- */
  document.querySelectorAll("[data-wa-service]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      const service = btn.getAttribute("data-wa-service");
      window.location.href = waUrl("Hi Gyanman Interiors, I am interested in your " + service + " service. Please share details and pricing.");
    });
  });

  /* ---------- Contact form -> WhatsApp ---------- */
  const form = document.getElementById("consultationForm");
  if (form) {
    const fields = [
      { key: "name", label: "Full Name", required: true },
      { key: "phone", label: "Phone Number", required: true },
      { key: "city", label: "City", required: true },
      { key: "propertyType", label: "Property Type", required: true },
      { key: "budget", label: "Approx. Budget", required: true },
      { key: "timeline", label: "Preferred Timeline", required: true },
      { key: "notes", label: "Project Notes", required: false },
    ];

    function showError(key, msg) {
      let err = document.getElementById("err-" + key);
      if (!err) {
        err = document.createElement("span");
        err.id = "err-" + key;
        err.className = "form-error";
        const input = form.elements[key];
        if (input) input.parentNode.appendChild(err);
      }
      err.textContent = msg;
      const input = form.elements[key];
      if (input) input.classList.add("error");
    }
    function clearError(key) {
      const err = document.getElementById("err-" + key);
      if (err) err.textContent = "";
      const input = form.elements[key];
      if (input) input.classList.remove("error");
    }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      let ok = true;
      fields.forEach(function (f) {
        const input = form.elements[f.key];
        let val = input ? input.value.trim() : "";
        if (f.key === "phone") val = val.replace(/\D/g, "");
        clearError(f.key);
        if (f.required && !val) {
          showError(f.key, f.label + " is required");
          ok = false;
        }
        if (f.key === "phone" && val && val.length < 10) {
          showError(f.key, "Please enter a valid phone number");
          ok = false;
        }
      });
      if (!ok) return;

      const data = {};
      fields.forEach(function (f) { data[f.key] = form.elements[f.key].value; });

      const lines = [
        "Hello Gyanman Interiors,",
        "I would like to book a free interior design consultation.",
        "",
        "*Name:* " + data.name,
        "*Phone:* " + data.phone,
        "*City:* " + data.city,
        "*Property Type:* " + data.propertyType,
        "*Approx. Budget:* " + data.budget,
        "*Preferred Timeline:* " + data.timeline,
        data.notes ? "*Project Notes:* " + data.notes : null,
        "",
        "Source: Website Contact Form",
      ].filter(Boolean);

      window.location.href = waUrl(lines.join("\n"));
    });
  }

  /* ---------- Year ---------- */
  const yearEl = document.getElementById("year");
  if (yearEl) yearEl.textContent = new Date().getFullYear();
})();
