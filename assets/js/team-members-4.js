document.addEventListener("DOMContentLoaded", function () {
  var grids = document.querySelectorAll(".team-masonry-grid");

  // Per-grid layout state (throttle + coalesce)
  var stateMap = new WeakMap();

   let moreBtns = document.querySelectorAll('.showMoreContent');

  moreBtns.forEach((item) => {
      item.addEventListener('click', function (e) {
        e.preventDefault();
        let btn = event.target;
        let parentBioPart = btn.parentElement.classList.toggle("hide_content_text");
      });
  });

  grids.forEach(function (gridEl) {
    var gap = parseInt(
      getComputedStyle(gridEl).getPropertyValue("--gap") || "24",
      10
    );

    var msnry = new Masonry(gridEl, {
      itemSelector: ".masonry-item",
      percentPosition: true,
      gutter: gap,
      transitionDuration: "0.32s",
    });
    gridEl._msnry = msnry;

    // init state
    stateMap.set(gridEl, {
      rafId: null,
      tId: null,
      cooldownId: null,
      cooldownUntil: 0,
      queued: false,
    });

    // One initial layout
    scheduleLayout(msnry, gridEl);

    // Image loads -> single debounced layout (coalesced)
    gridEl.querySelectorAll("img").forEach(function (img) {
      if (!img.complete) {
        var handler = function () {
          scheduleLayout(msnry, gridEl);
        };
        img.addEventListener("load", handler, { once: true });
        img.addEventListener("error", handler, { once: true });
      }
    });

    // Accordion toggle
    gridEl.addEventListener("click", function (e) {
      var btn = e.target.closest(".accordion-toggle");
      if (!btn) return;
      e.preventDefault();

      var panelId = btn.getAttribute("aria-controls");
      var panel = document.getElementById(panelId);
      if (!panel) return;

      var isOpen = btn.getAttribute("aria-expanded") === "true";
      btn.setAttribute("aria-expanded", String(!isOpen));

      var icon = btn.querySelector(".accordion-icon");
      if (icon) icon.textContent = isOpen ? "+" : "–";

      if (!isOpen) {
        // OPEN
        panel.setAttribute("aria-hidden", "false");
        panel.style.maxHeight = panel.scrollHeight + "px";

        onTransitionEndOnce(panel, "max-height", function () {
        //   panel.style.maxHeight = "none";
          scheduleLayout(msnry, gridEl); // one layout (throttled)
        });

        if (prefersReducedMotion()) {
          panel.style.maxHeight = "none";
          scheduleLayout(msnry, gridEl);
        }
      } else {
        // CLOSE
        if (panel.style.maxHeight === "" || panel.style.maxHeight === "none") {
          panel.style.maxHeight = panel.scrollHeight + "px";
          panel.getBoundingClientRect();
        }
        panel.style.maxHeight = "0px";

        onTransitionEndOnce(panel, "max-height", function () {
          panel.setAttribute("aria-hidden", "true");
          scheduleLayout(msnry, gridEl);
        });

        if (prefersReducedMotion()) {
          panel.setAttribute("aria-hidden", "true");
          scheduleLayout(msnry, gridEl);
        }
      }
    });
  });

  /* ===== Helpers (final) ===== */

  function prefersReducedMotion() {
    return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  }

  // Fire callback exactly once; ignore bubbled transitions from children
  function onTransitionEndOnce(el, prop, cb) {
    var fired = false;
    var fallbackId = null;

    var handler = function (ev) {
      if (fired) return;
      if (ev.target !== el) return; // <<< ignore bubbling
      if (ev.propertyName !== prop) return;
      fired = true;
      el.removeEventListener("transitionend", handler);
      if (fallbackId) {
        clearTimeout(fallbackId);
        fallbackId = null;
      }
      cb();
    };
    el.addEventListener("transitionend", handler);

    // Fallback if no transitionend fires
    fallbackId = setTimeout(function () {
      if (fired) return;
      fired = true;
      el.removeEventListener("transitionend", handler);
      cb();
    }, 450); // > CSS 320ms
  }

  // Debounced + throttled (per-grid) layout:
  // - coalesces bursts into ONE layout
  // - enforces a short cooldown to ignore late image loads right after open/close
  function scheduleLayout(msnry, gridEl) {
    var s = stateMap.get(gridEl);
    var now = Date.now();

    // If we are in cooldown, just mark queued and re-run once at cooldown end
    if (now < s.cooldownUntil) {
      s.queued = true;
      return;
    }

    // cancel pending
    if (s.rafId) cancelAnimationFrame(s.rafId);
    if (s.tId) clearTimeout(s.tId);

    s.rafId = requestAnimationFrame(function () {
      s.rafId = null;
      s.tId = setTimeout(function () {
        s.tId = null;

        msnry.layout();

        // start cooldown window (prevents double layout: transitionend + late image load)
        var COOLDOWN_MS = 180; // tune if needed
        s.cooldownUntil = Date.now() + COOLDOWN_MS;

        // ensure we run once more if anything queued during cooldown
        if (s.cooldownId) clearTimeout(s.cooldownId);
        s.cooldownId = setTimeout(function () {
          s.cooldownId = null;
          if (s.queued) {
            s.queued = false;
            scheduleLayout(msnry, gridEl); // runs once more after cooldown
          }
        }, COOLDOWN_MS + 4);
      }, 16); // ~1 frame
    });
  }
});
