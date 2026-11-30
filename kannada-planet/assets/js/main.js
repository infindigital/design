/* ============================================================
   Kannada Planet — theme interactions
   (content is rendered by PHP; this handles UI behaviour only)
   ============================================================ */
(function () {
  "use strict";
  var $ = function (s, r) { return (r || document).querySelector(s); };

  /* ---------- Date in utility bar ---------- */
  function setDate() {
    var node = $("#todayDate");
    if (node) {
      var loc = (node.getAttribute("data-locale") || "en-IN");
      try {
        node.textContent = new Date().toLocaleDateString(loc, {
          weekday: "long", year: "numeric", month: "long", day: "numeric"
        });
      } catch (e) {
        node.textContent = new Date().toDateString();
      }
    }
    var yr = $("#year");
    if (yr) yr.textContent = new Date().getFullYear();
  }

  /* ---------- Theme toggle (persisted) ---------- */
  function initTheme() {
    var btn = $("#themeToggle");
    var icon = btn && btn.querySelector(".material-symbols-outlined");
    var root = document.documentElement;
    var stored = null;
    try { stored = localStorage.getItem("kp-theme"); } catch (e) {}
    var prefersDark = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches;
    var apply = function (mode) {
      root.setAttribute("data-theme", mode);
      if (icon) icon.textContent = mode === "dark" ? "light_mode" : "dark_mode";
      if (btn) btn.setAttribute("aria-pressed", mode === "dark");
    };
    apply(stored || (prefersDark ? "dark" : "light"));
    if (btn) btn.addEventListener("click", function () {
      var next = root.getAttribute("data-theme") === "dark" ? "light" : "dark";
      apply(next);
      try { localStorage.setItem("kp-theme", next); } catch (e) {}
    });
  }

  /* ---------- Mobile nav ---------- */
  function initMenu() {
    var btn = $("#menuToggle");
    var nav = $("#mainNav");
    if (!btn || !nav) return;
    btn.addEventListener("click", function () {
      var open = nav.classList.toggle("open");
      btn.setAttribute("aria-expanded", open ? "true" : "false");
    });
    nav.querySelectorAll("a").forEach(function (a) {
      a.addEventListener("click", function () {
        nav.classList.remove("open");
        btn.setAttribute("aria-expanded", "false");
      });
    });
  }

  /* ---------- Search drawer ---------- */
  function initSearch() {
    var btn = $("#searchToggle");
    var drawer = $("#searchDrawer");
    if (!btn || !drawer) return;
    btn.addEventListener("click", function () {
      drawer.hidden = !drawer.hidden;
      if (!drawer.hidden) { var i = drawer.querySelector("input"); if (i) i.focus(); }
    });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") drawer.hidden = true; });
  }

  /* ---------- Rotating ticker (reads lines already in the DOM) ---------- */
  function initTicker() {
    var track = $("#tickerTrack");
    if (!track) return;
    var lines = Array.prototype.map.call(track.querySelectorAll("[data-line]"), function (n) { return n.textContent; });
    if (!lines.length) {
      var only = track.querySelector("span");
      if (only) lines = [only.textContent];
    }
    track.innerHTML = '<span></span>';
    var span = track.querySelector("span");
    span.style.transition = "opacity .3s";
    var i = 0;
    span.textContent = lines[0] || "";
    if (lines.length < 2) return;
    setInterval(function () {
      i = (i + 1) % lines.length;
      span.style.opacity = "0";
      setTimeout(function () { span.textContent = lines[i]; span.style.opacity = "1"; }, 300);
    }, 4500);
  }

  /* ---------- Newsletter forms (front-end demo, no backend) ---------- */
  function initNewsletter() {
    document.querySelectorAll(".news-form").forEach(function (form) {
      var msg = form.parentElement.querySelector(".news-msg");
      form.addEventListener("submit", function (e) {
        e.preventDefault();
        var input = form.querySelector("input");
        var val = (input.value || "").trim();
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
          if (msg) { msg.style.color = "#ff8a80"; msg.textContent = form.getAttribute("data-err") || "Please enter a valid email."; }
          return;
        }
        if (msg) { msg.style.color = "#7dd87d"; msg.textContent = form.getAttribute("data-ok") || "Subscribed. Thank you!"; }
        form.reset();
      });
    });
  }

  /* ---------- Article: reading progress bar ---------- */
  function initReadingProgress() {
    var bar = $("#readingProgress");
    var article = $(".article");
    if (!bar || !article) return;
    var update = function () {
      var start = article.offsetTop;
      var total = article.offsetHeight - window.innerHeight;
      var seen = window.scrollY - start;
      var pct = Math.max(0, Math.min(1, seen / Math.max(1, total)));
      bar.style.width = (pct * 100).toFixed(1) + "%";
    };
    window.addEventListener("scroll", update, { passive: true });
    window.addEventListener("resize", update);
    update();
  }

  /* ---------- Article: share + copy link ---------- */
  function initShare() {
    var url = window.location.href;
    var title = document.title;
    var intents = {
      x: "https://twitter.com/intent/tweet?url=" + encodeURIComponent(url) + "&text=" + encodeURIComponent(title),
      fb: "https://www.facebook.com/sharer/sharer.php?u=" + encodeURIComponent(url),
      wa: "https://wa.me/?text=" + encodeURIComponent(title + " " + url)
    };
    document.querySelectorAll("[data-share]").forEach(function (a) {
      var k = a.getAttribute("data-share");
      if (intents[k]) { a.href = intents[k]; a.target = "_blank"; a.rel = "noopener"; }
    });
    var copy = $("#copyLink");
    if (copy) copy.addEventListener("click", function () {
      var done = function () {
        copy.classList.add("copied");
        var ic = copy.querySelector(".material-symbols-outlined");
        if (ic) ic.textContent = "check";
        setTimeout(function () { copy.classList.remove("copied"); if (ic) ic.textContent = "link"; }, 1500);
      };
      if (navigator.clipboard) { navigator.clipboard.writeText(url).then(done, done); } else { done(); }
    });
  }

  /* ---------- Scroll reveal + back-to-top ---------- */
  function initScroll() {
    var toTop = $("#toTop");
    var reveals = document.querySelectorAll(".reveal");
    if ("IntersectionObserver" in window) {
      var io = new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add("in"); obs.unobserve(en.target); } });
      }, { threshold: 0.12 });
      reveals.forEach(function (r) { io.observe(r); });
    } else {
      reveals.forEach(function (r) { r.classList.add("in"); });
    }
    if (toTop) {
      toTop.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });
      window.addEventListener("scroll", function () { toTop.classList.toggle("show", window.scrollY > 600); }, { passive: true });
    }
  }

  document.addEventListener("DOMContentLoaded", function () {
    setDate(); initTheme(); initMenu(); initSearch(); initTicker();
    initNewsletter(); initReadingProgress(); initShare(); initScroll();
  });
})();
