/* ============================================================
   ಕನ್ನಡ PLANET — KannadaPlanet.com
   Interactions: theme, drawer, search, ticker date, reveal,
   reading progress, tabs, share, back-to-top
   ============================================================ */
(function () {
  "use strict";

  /* ---------- Theme ---------- */
  var root = document.documentElement;
  var THEME_KEY = "kp-theme";
  function applyTheme(t) {
    root.setAttribute("data-theme", t);
    document.querySelectorAll("[data-theme-toggle]").forEach(function (b) {
      var ico = b.querySelector(".material-symbols-outlined");
      if (ico) ico.textContent = t === "dark" ? "light_mode" : "dark_mode";
      b.setAttribute("aria-pressed", t === "dark");
    });
  }
  var saved = null;
  try { saved = localStorage.getItem(THEME_KEY); } catch (e) {}
  if (!saved) {
    saved = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
  }
  applyTheme(saved);
  document.addEventListener("click", function (e) {
    var t = e.target.closest("[data-theme-toggle]");
    if (!t) return;
    var next = root.getAttribute("data-theme") === "dark" ? "light" : "dark";
    applyTheme(next);
    try { localStorage.setItem(THEME_KEY, next); } catch (err) {}
  });

  /* ---------- Kannada date in topbar ---------- */
  var dateEl = document.getElementById("tbDate");
  if (dateEl) {
    var knDays = ["ಭಾನುವಾರ", "ಸೋಮವಾರ", "ಮಂಗಳವಾರ", "ಬುಧವಾರ", "ಗುರುವಾರ", "ಶುಕ್ರವಾರ", "ಶನಿವಾರ"];
    var knMonths = ["ಜನವರಿ", "ಫೆಬ್ರವರಿ", "ಮಾರ್ಚ್", "ಏಪ್ರಿಲ್", "ಮೇ", "ಜೂನ್", "ಜುಲೈ", "ಆಗಸ್ಟ್", "ಸೆಪ್ಟೆಂಬರ್", "ಅಕ್ಟೋಬರ್", "ನವೆಂಬರ್", "ಡಿಸೆಂಬರ್"];
    var d = new Date();
    dateEl.textContent = knDays[d.getDay()] + ", " + d.getDate() + " " + knMonths[d.getMonth()] + " " + d.getFullYear();
  }

  /* ---------- Mobile drawer ---------- */
  var drawer = document.getElementById("drawer");
  function setDrawer(open) {
    if (!drawer) return;
    drawer.classList.toggle("open", open);
    document.body.style.overflow = open ? "hidden" : "";
  }
  document.addEventListener("click", function (e) {
    if (e.target.closest("[data-open-drawer]")) setDrawer(true);
    if (e.target.closest("[data-close-drawer]") || e.target.classList.contains("drawer-scrim")) setDrawer(false);
  });
  document.addEventListener("keydown", function (e) { if (e.key === "Escape") setDrawer(false); });

  /* ---------- Search panel ---------- */
  var searchPanel = document.getElementById("searchPanel");
  document.addEventListener("click", function (e) {
    if (e.target.closest("[data-search-toggle]")) {
      if (!searchPanel) return;
      var isOpen = searchPanel.classList.toggle("open");
      if (isOpen) {
        var inp = searchPanel.querySelector("input");
        if (inp) setTimeout(function () { inp.focus(); }, 60);
      }
    }
  });

  /* ---------- Sidebar tabs ---------- */
  document.querySelectorAll("[data-tabs]").forEach(function (group) {
    var btns = group.querySelectorAll(".tab-btn");
    var panes = group.querySelectorAll(".tab-pane");
    btns.forEach(function (btn) {
      btn.addEventListener("click", function () {
        btns.forEach(function (b) { b.classList.remove("active"); });
        panes.forEach(function (p) { p.classList.remove("active"); });
        btn.classList.add("active");
        var pane = group.querySelector("#" + btn.dataset.tab);
        if (pane) pane.classList.add("active");
      });
    });
  });

  /* ---------- Reveal on scroll ---------- */
  var revealEls = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window && revealEls.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("in"); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add("in"); });
  }

  /* ---------- Reading progress (article) ---------- */
  var bar = document.getElementById("progressBar");
  var articleBody = document.querySelector(".article-body");
  if (bar && articleBody) {
    var onScroll = function () {
      var rect = articleBody.getBoundingClientRect();
      var total = rect.height - window.innerHeight;
      var passed = -rect.top;
      var pct = total > 0 ? Math.min(100, Math.max(0, (passed / total) * 100)) : 0;
      bar.style.width = pct + "%";
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  /* ---------- Back to top ---------- */
  var toTop = document.getElementById("toTop");
  if (toTop) {
    window.addEventListener("scroll", function () {
      toTop.classList.toggle("show", window.scrollY > 600);
    }, { passive: true });
    toTop.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });
  }

  /* ---------- Share / copy link ---------- */
  document.addEventListener("click", function (e) {
    var cp = e.target.closest("[data-copy]");
    if (cp) {
      var url = window.location.href;
      var done = function () {
        var ico = cp.querySelector(".material-symbols-outlined");
        var old = ico ? ico.textContent : "";
        if (ico) ico.textContent = "check";
        cp.classList.add("copied");
        setTimeout(function () { if (ico) ico.textContent = old; cp.classList.remove("copied"); }, 1600);
      };
      if (navigator.clipboard) { navigator.clipboard.writeText(url).then(done, done); } else { done(); }
    }
    var sh = e.target.closest("[data-share]");
    if (sh && navigator.share) {
      e.preventDefault();
      navigator.share({ title: document.title, url: window.location.href }).catch(function () {});
    }
  });

  /* ---------- Newsletter / search demo submit ---------- */
  document.querySelectorAll("form[data-demo]").forEach(function (f) {
    f.addEventListener("submit", function (e) {
      e.preventDefault();
      var msg = f.getAttribute("data-msg") || "ಧನ್ಯವಾದಗಳು! ನೀವು ಯಶಸ್ವಿಯಾಗಿ ಸೇರಿದ್ದೀರಿ.";
      var note = f.querySelector("[data-note]");
      if (note) { note.textContent = msg; note.style.display = "block"; }
      f.reset();
    });
  });

  /* ---------- Header shadow on scroll ---------- */
  var header = document.querySelector(".site-header");
  if (header) {
    window.addEventListener("scroll", function () {
      header.style.boxShadow = window.scrollY > 10 ? "var(--shadow-md)" : "none";
    }, { passive: true });
  }
})();
