/* ============================================================
   KannadaPlanet theme — interactions
   Content comes from WordPress; this file only adds behaviour.
   ============================================================ */
(function () {
  "use strict";
  const KP = window.kpTheme || {};
  const tickerLines = Array.isArray(KP.ticker) && KP.ticker.length ? KP.ticker : [];

  /* ---------- Helpers ---------- */
  const $ = (sel, root = document) => root.querySelector(sel);
  const el = (tag, cls, html) => {
    const n = document.createElement(tag);
    if (cls) n.className = cls;
    if (html != null) n.innerHTML = html;
    return n;
  };
  const esc = (s) => String(s).replace(/[&<>"]/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]));

  /* ---------- Date in utility bar ---------- */
  function setDate() {
    const node = $("#todayDate");
    if (!node) return;
    node.textContent = new Date().toLocaleDateString(undefined, {
      weekday: "long", year: "numeric", month: "long", day: "numeric",
    });
    const yr = $("#year");
    if (yr) yr.textContent = new Date().getFullYear();
  }

  /* ---------- Theme toggle (persisted) ---------- */
  function initTheme() {
    const btn = $("#themeToggle");
    const icon = btn && btn.querySelector(".material-symbols-outlined");
    const root = document.documentElement;
    let stored = null;
    try { stored = localStorage.getItem("tc-theme"); } catch (e) {}
    const prefersDark = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches;
    const apply = (mode) => {
      root.setAttribute("data-theme", mode);
      if (icon) icon.textContent = mode === "dark" ? "light_mode" : "dark_mode";
    };
    apply(stored || (prefersDark ? "dark" : "light"));
    if (btn) btn.addEventListener("click", () => {
      const next = root.getAttribute("data-theme") === "dark" ? "light" : "dark";
      apply(next);
      try { localStorage.setItem("tc-theme", next); } catch (e) {}
    });
  }

  /* ---------- Mobile nav ---------- */
  function initMenu() {
    const btn = $("#menuToggle");
    const nav = $("#mainNav");
    if (!btn || !nav) return;
    btn.addEventListener("click", () => {
      const open = nav.classList.toggle("open");
      btn.setAttribute("aria-expanded", open ? "true" : "false");
    });
    nav.querySelectorAll("a").forEach((a) =>
      a.addEventListener("click", () => {
        nav.classList.remove("open");
        btn.setAttribute("aria-expanded", "false");
      })
    );
  }

  /* ---------- Search drawer ---------- */
  function initSearch() {
    const btn = $("#searchToggle");
    const drawer = $("#searchDrawer");
    if (!btn || !drawer) return;
    btn.addEventListener("click", () => {
      drawer.hidden = !drawer.hidden;
      if (!drawer.hidden) {
        const input = drawer.querySelector("input");
        if (input) input.focus();
      }
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") drawer.hidden = true;
    });
  }

  /* ---------- Rotating ticker ---------- */
  function initTicker() {
    const track = $("#tickerTrack");
    if (!track) return;
    let i = 0;
    track.firstElementChild
      ? (track.firstElementChild.textContent = tickerLines[0])
      : (track.innerHTML = `<span>${esc(tickerLines[0])}</span>`);
    const span = track.querySelector("span");
    setInterval(() => {
      i = (i + 1) % tickerLines.length;
      span.style.opacity = "0";
      setTimeout(() => {
        span.textContent = tickerLines[i];
        span.style.opacity = "1";
      }, 300);
    }, 4000);
    span.style.transition = "opacity .3s";
  }

  /* ---------- Newsletter forms (any .news-form) ---------- */
  function initNewsletter() {
    document.querySelectorAll(".news-form:not([data-live])").forEach((form) => {
      const msg = form.parentElement.querySelector(".news-msg");
      form.addEventListener("submit", (e) => {
        e.preventDefault();
        const input = form.querySelector("input");
        const val = (input.value || "").trim();
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
          if (msg) { msg.style.color = "#ff8a80"; msg.textContent = "Please enter a valid email address."; }
          return;
        }
        if (msg) { msg.style.color = "#7dd87d"; msg.textContent = "" + (KP.newsletterThanks || "Thank you for subscribing!") + ""; }
        form.reset();
      });
    });
  }

  /* ---------- Article: reading progress bar ---------- */
  function initReadingProgress() {
    const bar = $("#readingProgress");
    const article = $(".article");
    if (!bar || !article) return;
    const update = () => {
      const start = article.offsetTop;
      const total = article.offsetHeight - window.innerHeight;
      const seen = window.scrollY - start;
      const pct = Math.max(0, Math.min(1, seen / Math.max(1, total)));
      bar.style.width = (pct * 100).toFixed(1) + "%";
    };
    window.addEventListener("scroll", update, { passive: true });
    window.addEventListener("resize", update);
    update();
  }

  /* ---------- Article: share + copy link ---------- */
  function initShare() {
    const url = window.location.href;
    const title = document.title;
    const intents = {
      x: "https://twitter.com/intent/tweet?url=" + encodeURIComponent(url) + "&text=" + encodeURIComponent(title),
      fb: "https://www.facebook.com/sharer/sharer.php?u=" + encodeURIComponent(url),
      wa: "https://wa.me/?text=" + encodeURIComponent(title + " " + url),
    };
    document.querySelectorAll("[data-share]").forEach((a) => {
      const k = a.getAttribute("data-share");
      if (intents[k]) { a.href = intents[k]; a.target = "_blank"; a.rel = "noopener"; }
    });
    const copy = $("#copyLink");
    if (copy) {
      copy.addEventListener("click", async () => {
        try {
          await navigator.clipboard.writeText(url);
        } catch (e) {
          const t = document.createElement("textarea");
          t.value = url; document.body.appendChild(t); t.select();
          try { document.execCommand("copy"); } catch (_) {}
          document.body.removeChild(t);
        }
        copy.classList.add("copied");
        copy.querySelector(".material-symbols-outlined").textContent = "check";
        setTimeout(() => {
          copy.classList.remove("copied");
          copy.querySelector(".material-symbols-outlined").textContent = "link";
        }, 1500);
      });
    }
  }

  /* ---------- Scroll reveal + back-to-top + sticky shadow ---------- */
  function initScroll() {
    const toTop = $("#toTop");
    const reveals = document.querySelectorAll(".reveal");

    if ("IntersectionObserver" in window) {
      const io = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((en) => {
            if (en.isIntersecting) {
              en.target.classList.add("in");
              obs.unobserve(en.target);
            }
          });
        },
        { threshold: 0.12 }
      );
      reveals.forEach((r) => io.observe(r));
    } else {
      reveals.forEach((r) => r.classList.add("in"));
    }

    if (toTop) {
      toTop.addEventListener("click", () =>
        window.scrollTo({ top: 0, behavior: "smooth" })
      );
      window.addEventListener(
        "scroll",
        () => { toTop.classList.toggle("show", window.scrollY > 600); },
        { passive: true }
      );
    }
  }

  /* ---------- Archive: sort select navigates ---------- */
  function initSort() {
    const sel = $("#sortSelect");
    if (!sel) return;
    sel.addEventListener("change", () => {
      const u = new URL(window.location.href);
      u.searchParams.set("kp_sort", sel.value);
      u.pathname = u.pathname.replace(/\/page\/\d+\/?$/, "/");
      window.location.href = u.toString();
    });
  }

  /* ---------- Boot ---------- */
  document.addEventListener("DOMContentLoaded", () => {
    setDate();
    initTheme();
    initMenu();
    initSearch();
    if (tickerLines.length > 1) initTicker();
    initNewsletter();
    initReadingProgress();
    initShare();
    initSort();
    initScroll();
  });
})();
