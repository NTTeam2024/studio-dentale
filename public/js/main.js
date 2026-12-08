/* =========================================================
   Studio Dentale — Global JS
   One file, shared by every page.
   - Loads shared header/subnav/footer partials (data-include)
     so the markup only ever lives in one place. In the Laravel
     version this whole mechanism is replaced by
     @include('partials.header') etc. — see README.
   - Mobile nav drawer
   - Sticky sub-nav active-link tracking
   - Treatments tab switcher (data-driven, reusable on any page
     that renders the .treatments block)
   - Basic client-side form validation for the enquiry form
   ========================================================= */

(function () {
  "use strict";

  /* ---- 1. Partial includes ---- */
  // Any element like <div data-include="partials/header.html"></div>
  // gets replaced with the fetched markup. Runs before other
  // init steps so listeners can bind to the injected DOM.
  async function loadIncludes() {
    const nodes = document.querySelectorAll("[data-include]");
    await Promise.all(
      Array.from(nodes).map(async (node) => {
        const rawUrl = node.getAttribute("data-include");
        if (!rawUrl) return;
        const relativeUrl = rawUrl.startsWith("/") ? rawUrl.slice(1) : rawUrl;
        const absoluteUrl = rawUrl.startsWith("/") ? rawUrl : "/" + rawUrl;

        try {
          // Try relative URL first (best for Live Server & subfolder deploys), fallback to absolute
          let res = await fetch(relativeUrl);
          if (!res.ok) {
            res = await fetch(absoluteUrl);
          }
          if (!res.ok) throw new Error("Failed to load partial: " + rawUrl);
          node.outerHTML = await res.text();
        } catch (err) {
          console.error(err);
        }
      })
    );
  }

  /* ---- 2. Mobile nav drawer ---- */
  function initMobileNav() {
    const toggle = document.querySelector("[data-nav-toggle]");
    const menu = document.querySelector("[data-mobile-menu]");
    const close = document.querySelector("[data-mobile-menu-close]");
    if (!toggle || !menu) return;

    toggle.addEventListener("click", () => menu.classList.add("open"));
    close && close.addEventListener("click", () => menu.classList.remove("open"));
    menu.addEventListener("click", (e) => {
      if (e.target === menu) menu.classList.remove("open");
    });
    menu.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => menu.classList.remove("open"));
    });
  }

  /* ---- 2b. Click-only navigation dropdowns & hamburger menu ---- */
  function initDropdowns() {
    const dropdowns = document.querySelectorAll(".nav-dropdown");
    dropdowns.forEach((dd) => {
      const trigger = dd.querySelector(".nav-link, [data-more-toggle]");
      const panel = dd.querySelector(".dropdown-panel");
      if (!trigger || !panel) return;

      trigger.addEventListener("click", (e) => {
        // If clicking a direct link without caret/dropdown intent, allow navigation
        const href = trigger.getAttribute("href");
        if (href && !href.startsWith("#") && !trigger.querySelector(".caret")) {
          return;
        }

        e.preventDefault();
        e.stopPropagation();

        const isOpen = panel.classList.contains("is-open");

        // Close all dropdown panels across header
        document.querySelectorAll(".dropdown-panel").forEach((p) => {
          if (p !== panel) p.classList.remove("is-open");
        });
        document.querySelectorAll(".nav-dropdown").forEach((d) => {
          if (d !== dd) d.classList.remove("is-open");
        });
        document.querySelectorAll("[data-more-toggle]").forEach((t) => {
          if (t !== trigger) t.classList.remove("is-open");
        });

        // Toggle current panel and trigger button
        panel.classList.toggle("is-open", !isOpen);
        dd.classList.toggle("is-open", !isOpen);
        if (trigger.matches("[data-more-toggle]")) {
          trigger.classList.toggle("is-open", !isOpen);
        }
      });
    });

    // Close all open dropdowns when clicking outside
    document.addEventListener("click", (e) => {
      if (!e.target.closest(".nav-dropdown")) {
        document.querySelectorAll(".dropdown-panel, .nav-dropdown, [data-more-toggle]").forEach((el) => {
          el.classList.remove("is-open");
        });
      }
    });
  }

  /* ---- 2c. Sticky sub-nav offset ----
     .subnav sticks directly below .site-header, but the header's real
     height varies by breakpoint (topbar wraps/shrinks, nav row height
     changes) and by content (long phone numbers, etc), so a fixed
     top offset drifts and ends up hiding the first row of subnav
     items under the header. Measure the header's actual rendered
     height instead and feed it to CSS as a custom property.
  */
  function initStickyHeaderOffset() {
    const header = document.querySelector(".site-header");
    const subnav = document.querySelector(".subnav");
    if (!header || !subnav) return;

    const setOffset = () => {
      document.documentElement.style.setProperty(
        "--sticky-header-height",
        header.getBoundingClientRect().height + "px"
      );
    };

    setOffset();
    window.addEventListener("resize", setOffset);
    window.addEventListener("orientationchange", setOffset);
    if (window.ResizeObserver) {
      new ResizeObserver(setOffset).observe(header);
    }
  }

  /* ---- 3. Sub-nav active link tracking ---- */
  function initSubnavScrollSpy() {
    const links = document.querySelectorAll(".subnav a[href^='#']");
    if (!links.length) return;
    const sections = Array.from(links)
      .map((a) => document.querySelector(a.getAttribute("href")))
      .filter(Boolean);
    if (!sections.length) return;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          links.forEach((l) => l.classList.remove("is-active"));
          const match = document.querySelector(
            `.subnav a[href="#${entry.target.id}"]`
          );
          match && match.classList.add("is-active");
        });
      },
      { rootMargin: "-40% 0px -50% 0px" }
    );
    sections.forEach((s) => observer.observe(s));
  }

  /* ---- 4. Treatments tab switcher ----
     Markup contract:
       <button class="treatment-tab" data-treatment="cosmetic">...</button>
       <div class="treatment-detail" data-treatment-panel="cosmetic">...</div>
     Only one tab / panel pair is shown at a time. Works for any
     number of treatments defined in the HTML — nothing here is
     hard-coded, so this section can be reused on the treatments
     landing page as-is.
  */
  function initTreatmentTabs() {
    const tabs = document.querySelectorAll("[data-treatment]");
    const panels = document.querySelectorAll("[data-treatment-panel]");
    if (!tabs.length || !panels.length) return;

    tabs.forEach((tab) => {
      tab.addEventListener("click", (e) => {
        if (e) e.preventDefault();
        const key = tab.getAttribute("data-treatment");

        tabs.forEach((t) => t.classList.remove("is-active"));
        tab.classList.add("is-active");

        panels.forEach((panel) => {
          panel.classList.toggle(
            "hidden",
            panel.getAttribute("data-treatment-panel") !== key
          );
        });
      });
    });
  }

  /* ---- 4b. Sub-nav pill -> treatment tab bridge ---- */
  function initSubnavTreatmentJump() {
    const jumpLinks = document.querySelectorAll("[data-treatment-jump]");
    if (!jumpLinks.length) return;

    jumpLinks.forEach((link) => {
      link.addEventListener("click", () => {
        const key = link.getAttribute("data-treatment-jump");
        const tab = document.querySelector(`[data-treatment="${key}"]`);
        if (tab) tab.click();
      });
    });
  }

  /* ---- 4c. Gallery strip prev/next controls ----
     Reusable on any page with .gallery-strip + [data-gallery-prev/next].
     Scrolls by one card width so it works regardless of how many
     images are in the strip. */
  function initGalleryStrips() {
    document.querySelectorAll("[data-gallery-strip]").forEach((strip) => {
      const wrapper = strip.closest("section") || document;
      const prevBtn = wrapper.querySelector("[data-gallery-prev]");
      const nextBtn = wrapper.querySelector("[data-gallery-next]");
      const firstCard = strip.querySelector("img, .gallery-card");
      const step = firstCard ? firstCard.getBoundingClientRect().width + 24 : 320;

      prevBtn && prevBtn.addEventListener("click", () => {
        strip.scrollBy({ left: -step, behavior: "smooth" });
      });
      nextBtn && nextBtn.addEventListener("click", () => {
        strip.scrollBy({ left: step, behavior: "smooth" });
      });
    });
  }

  /* ---- 4c-1b. Category filter + "View more" reveal ----
     Static-site galleries (Before & After grid on smile-gallery.html, clinic
     grid on practice-gallery.html): a [data-filter-group] of pill buttons
     filters sibling cards inside [data-filter-grid] by data-category, and
     [data-view-more] reveals another data-reveal-step cards at a time. */
  function initFilterReveal() {
    document.querySelectorAll("[data-filter-grid]").forEach((grid) => {
      const section = grid.closest("section") || document;
      const group = section.querySelector("[data-filter-group]");
      const viewMoreBtn = section.querySelector("[data-view-more]");
      if (!group) return;

      const buttons = Array.from(group.querySelectorAll("[data-filter]"));
      const items = Array.from(grid.children);
      const step = parseInt(grid.getAttribute("data-reveal-step"), 10) || items.length;
      let activeFilter = "all";
      let visibleCount = step;

      function apply() {
        const matches = items.filter(
          (item) => activeFilter === "all" || item.getAttribute("data-category") === activeFilter
        );
        items.forEach((item) => item.classList.add("hidden"));
        matches.slice(0, visibleCount).forEach((item) => item.classList.remove("hidden"));
        if (viewMoreBtn) {
          viewMoreBtn.parentElement.classList.toggle("hidden", visibleCount >= matches.length);
        }
      }

      buttons.forEach((btn) => {
        btn.addEventListener("click", () => {
          buttons.forEach((b) => b.classList.toggle("is-active", b === btn));
          activeFilter = btn.getAttribute("data-filter");
          visibleCount = step;
          apply();
        });
      });

      viewMoreBtn &&
        viewMoreBtn.addEventListener("click", () => {
          visibleCount += step;
          apply();
        });

      apply();
    });
  }

  /* ---- 4c-1c. Static blog listing: category filter + client-side pagination ----
     blogs.html has no backend — [data-blog-static-grid] holds every article
     up front. Filtering hides non-matching [data-category] cards and paging
     slices the remaining matches into data-page-size chunks, rendering the
     Prev/number/Next controls into [data-blog-static-pagination] to match
     the real page count instead of the static markup's placeholder links. */
  function initStaticBlogFilters() {
    const grid = document.querySelector("[data-blog-static-grid]");
    const filterGroup = document.querySelector("[data-blog-static-filters]");
    const pagination = document.querySelector("[data-blog-static-pagination]");
    if (!grid || !pagination) return;

    const pageSize = parseInt(grid.getAttribute("data-page-size"), 10) || 6;
    const cards = Array.from(grid.children);
    const buttons = filterGroup ? Array.from(filterGroup.querySelectorAll("[data-filter]")) : [];
    let activeFilter = "all";
    let currentPage = 1;

    function matchingCards() {
      return cards.filter(
        (card) => activeFilter === "all" || card.getAttribute("data-category") === activeFilter
      );
    }

    function renderPagination(totalPages) {
      pagination.innerHTML = "";

      const prev = document.createElement("a");
      prev.href = "#";
      prev.className = "is-prevnext";
      prev.textContent = "Prev";
      if (currentPage <= 1) prev.setAttribute("aria-disabled", "true");
      prev.addEventListener("click", (e) => {
        e.preventDefault();
        if (currentPage > 1) {
          currentPage -= 1;
          render();
        }
      });
      pagination.appendChild(prev);

      for (let page = 1; page <= totalPages; page += 1) {
        const el = document.createElement(page === currentPage ? "span" : "a");
        if (page === currentPage) {
          el.className = "is-current";
        } else {
          el.href = "#";
          el.addEventListener("click", (e) => {
            e.preventDefault();
            currentPage = page;
            render();
          });
        }
        el.textContent = String(page).padStart(2, "0");
        pagination.appendChild(el);
      }

      const next = document.createElement("a");
      next.href = "#";
      next.className = "is-prevnext";
      next.textContent = "Next";
      if (currentPage >= totalPages) next.setAttribute("aria-disabled", "true");
      next.addEventListener("click", (e) => {
        e.preventDefault();
        if (currentPage < totalPages) {
          currentPage += 1;
          render();
        }
      });
      pagination.appendChild(next);
    }

    function render() {
      const matches = matchingCards();
      const totalPages = Math.max(1, Math.ceil(matches.length / pageSize));
      currentPage = Math.min(currentPage, totalPages);
      const start = (currentPage - 1) * pageSize;
      const pageItems = matches.slice(start, start + pageSize);

      cards.forEach((card) => card.classList.add("hidden"));
      pageItems.forEach((card) => card.classList.remove("hidden"));

      let emptyMsg = grid.querySelector(".blog-grid-empty");
      if (matches.length === 0) {
        if (!emptyMsg) {
          emptyMsg = document.createElement("p");
          emptyMsg.className = "blog-grid-empty";
          emptyMsg.textContent = "No articles in this category yet.";
          grid.appendChild(emptyMsg);
        }
      } else if (emptyMsg) {
        emptyMsg.remove();
      }

      pagination.classList.toggle("hidden", matches.length === 0);
      renderPagination(totalPages);
    }

    buttons.forEach((btn) => {
      btn.addEventListener("click", () => {
        buttons.forEach((b) => b.classList.toggle("is-active", b === btn));
        activeFilter = btn.getAttribute("data-filter");
        currentPage = 1;
        render();
      });
    });

    render();
  }

  /* ---- 4c-2. Blog listing: AJAX category filter + pagination ----
     Only active on the Laravel "/blog" page (frontend/blog.blade.php),
     which renders [data-blog-listing] with a data-blog-endpoint URL. No-op
     on the static site's blogs.html, which doesn't have that attribute.
     Keeps the address bar on "/blog" — filtering/paging swaps the grid's
     HTML via fetch() instead of navigating. */
  function initBlogListing() {
    const section = document.querySelector("[data-blog-listing]");
    if (!section) return;

    const endpoint = section.getAttribute("data-blog-endpoint");
    const results = section.querySelector("[data-blog-results]");
    const filterButtons = section.querySelectorAll("[data-blog-filter]");
    if (!endpoint || !results) return;

    let currentCategory = "all";
    filterButtons.forEach((btn) => {
      if (btn.classList.contains("is-active")) {
        currentCategory = btn.getAttribute("data-blog-filter");
      }
    });

    function load(category, page) {
      results.style.opacity = "0.5";
      const url = new URL(endpoint, window.location.origin);
      if (category && category !== "all") url.searchParams.set("category", category);
      url.searchParams.set("page", page || 1);

      fetch(url.toString(), { headers: { "X-Requested-With": "XMLHttpRequest" } })
        .then((res) => res.text())
        .then((html) => {
          results.innerHTML = html;
          results.style.opacity = "1";
          bindPaginationLinks(category);
          results.scrollIntoView({ behavior: "smooth", block: "start" });
        })
        .catch(() => {
          results.style.opacity = "1";
        });
    }

    function bindPaginationLinks(category) {
      results.querySelectorAll("[data-blog-page]").forEach((link) => {
        link.addEventListener("click", (e) => {
          e.preventDefault();
          load(category, link.getAttribute("data-blog-page"));
        });
      });
    }

    filterButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const category = btn.getAttribute("data-blog-filter");
        currentCategory = category;
        filterButtons.forEach((b) => b.classList.toggle("is-active", b === btn));
        load(category, 1);
      });
    });

    bindPaginationLinks(currentCategory);
  }

  /* ---- 4d. FAQ accordion ----
     Reusable wherever .faq-item / .faq-question / .faq-answer markup
     appears (blog articles, treatment template, FAQs page). */
  function initFaqAccordions() {
    document.querySelectorAll(".faq-question").forEach((btn) => {
      btn.addEventListener("click", () => {
        const item = btn.closest(".faq-item");
        if (!item) return;
        const wasOpen = item.classList.contains("is-open");
        const group = item.parentElement;
        group
          .querySelectorAll(".faq-item.is-open")
          .forEach((openItem) => openItem.classList.remove("is-open"));
        item.classList.toggle("is-open", !wasOpen);
      });
    });
  }

  /* ---- 5. Enquiry form validation ----
     Client-side validation always runs. Forms with a real `action`
     attribute (the Laravel views' `<form action="{{ route('lead.store') }}">`)
     also get submitted via fetch() to that endpoint; the static
     site's forms (no `action` attribute) keep the old client-only
     "Thank you" behavior since there's nothing to POST to. Both paths
     redirect to /thank-you on success instead of showing an inline message.
  */
  function initEnquiryForm() {
    const form = document.querySelector("[data-enquiry-form]");
    if (!form) return;

    const hasBackend = form.hasAttribute("action");

    // Where to anchor a field's error message: right after the phone's
    // wrapping `.phone-input` row (so the message sits below the whole
    // prefix+input control, not squeezed between them), otherwise right
    // after the field itself.
    function errorAnchor(field) {
      return field.closest(".phone-input") || field;
    }

    function fieldErrorMessage(field, opts) {
      const touched = !opts || opts.touched !== false;
      const type = field.type;
      const name = field.name || "";
      const empty = !field.value || !field.value.trim();

      if (name === "g-recaptcha-response") return "Please confirm you're not a robot.";
      if (name === "full_name") {
        if (empty) return touched ? "Full name is required." : "";
        if (!/^[A-Za-z ]+$/.test(field.value)) return "Only letters and spaces are allowed.";
        return "";
      }
      if (type === "email") {
        if (empty) return touched ? "Email address is required." : "";
        if (!/^\S+@\S+\.\S+$/.test(field.value)) return "Enter a valid email address (e.g. name@example.com).";
        return "";
      }
      if (type === "tel" || name === "phone") {
        if (empty) return touched && field.required ? "Phone number is required." : "";
        if (!/^\d+$/.test(field.value)) return "Digits only, please.";
        if (field.value.length < 10) return "Phone number must be at least 10 digits.";
        if (field.value.length > 15) return "Phone number cannot exceed 15 digits.";
        return "";
      }
      if (type === "date") {
        if (empty) return touched ? "Please select a preferred date." : "";
        const selectedDate = new Date(field.value + "T00:00:00");
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        if (selectedDate < today) return "The appointment date must be today or a future date.";
        return "";
      }
      if (type === "time") return empty && touched ? "Please select a preferred time." : "";
      if (field.tagName === "SELECT") return empty && touched ? "Please select an option." : "";
      if (empty) return touched ? "This field is required." : "";
      return "";
    }

    function showFieldError(field, message) {
      field.classList.add("field-error");
      const anchor = errorAnchor(field);
      let msgEl = anchor.nextElementSibling;
      if (!msgEl || !msgEl.classList.contains("field-error-msg")) {
        msgEl = document.createElement("p");
        msgEl.className = "field-error-msg";
        anchor.insertAdjacentElement("afterend", msgEl);
      }
      msgEl.textContent = message;
    }

    function clearFieldError(field) {
      field.classList.remove("field-error");
      const anchor = errorAnchor(field);
      const msgEl = anchor.nextElementSibling;
      if (msgEl && msgEl.classList.contains("field-error-msg")) msgEl.remove();
    }

    // Full name / phone: block disallowed characters as the visitor types
    // instead of just complaining after the fact.
    form.querySelectorAll('input[name="full_name"]').forEach((field) => {
      field.addEventListener("input", () => {
        const cleaned = field.value.replace(/[^A-Za-z ]/g, "");
        if (cleaned !== field.value) field.value = cleaned;
      });
    });
    form.querySelectorAll('input[type="tel"], input[name="phone"]').forEach((field) => {
      field.addEventListener("input", () => {
        let cleaned = field.value.replace(/\D/g, "");
        if (cleaned.length > 15) cleaned = cleaned.substring(0, 15);
        if (cleaned !== field.value) field.value = cleaned;
      });
    });

    // Live format feedback: show/clear a field's error as the visitor types,
    // once they've actually put something in it — an empty required field
    // doesn't nag until they've left it (blur) or tried to submit.
    form.querySelectorAll("input, select, textarea").forEach((field) => {
      field.addEventListener("input", () => {
        const hasContent = field.value && field.value.trim();
        const message = fieldErrorMessage(field, { touched: !!hasContent });
        if (message) showFieldError(field, message);
        else clearFieldError(field);
      });
      field.addEventListener("change", () => {
        const message = fieldErrorMessage(field, { touched: true });
        if (message) showFieldError(field, message);
        else clearFieldError(field);
      });
      field.addEventListener("blur", () => {
        const message = fieldErrorMessage(field, { touched: true });
        if (message) showFieldError(field, message);
        else clearFieldError(field);
      });
    });

    function setFeedback(feedback, text, isError) {
      if (!feedback) return;
      feedback.textContent = text;
      feedback.classList.remove("hidden", "form-error-msg", "form-success-msg");
      feedback.classList.add(isError ? "form-error-msg" : "form-success-msg");
    }

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      let valid = true;
      let firstInvalidField = null;

      form.querySelectorAll("[required]").forEach((field) => {
        const message = fieldErrorMessage(field);
        if (message) {
          showFieldError(field, message);
          valid = false;
          if (!firstInvalidField) firstInvalidField = field;
        } else {
          clearFieldError(field);
        }
      });

      const recaptchaBox = form.querySelector(".g-recaptcha");
      const recaptchaSolved = !recaptchaBox
        || (window.grecaptcha && grecaptcha.getResponse().length > 0);
      if (!recaptchaSolved) valid = false;

      const feedback = form.querySelector("[data-form-feedback]");
      if (!valid) {
        setFeedback(
          feedback,
          recaptchaSolved
            ? "Please fix the highlighted fields below."
            : "Please confirm you're not a robot.",
          true
        );
        // Bring the visitor straight to the problem instead of leaving them
        // to hunt for it: the banner first (so they see *why*), then focus
        // lands on the first invalid field itself.
        if (feedback) feedback.scrollIntoView({ behavior: "smooth", block: "center" });
        if (firstInvalidField) {
          window.setTimeout(() => {
            firstInvalidField.focus({ preventScroll: true });
            firstInvalidField.scrollIntoView({ behavior: "smooth", block: "center" });
          }, 300);
        } else if (!recaptchaSolved && recaptchaBox) {
          recaptchaBox.scrollIntoView({ behavior: "smooth", block: "center" });
        }
        return;
      }

      if (!hasBackend) {
        if (recaptchaBox && window.grecaptcha) grecaptcha.reset();
        form.reset();
        window.location.href = "/thank-you.html";
        return;
      }

      const submitBtn = form.querySelector('button[type="submit"]');
      let originalBtnHtml = "";
      if (submitBtn) {
        originalBtnHtml = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.classList.add("is-loading");
        submitBtn.innerHTML = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" style="animation: SDspin 0.8s linear infinite; margin-right: 8px; vertical-align: middle; display: inline-block;"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2.5" stroke-dasharray="36" stroke-linecap="round" opacity="0.85"></circle></svg> Submitting...';
      }

      fetch(form.getAttribute("action"), {
        method: "POST",
        headers: { Accept: "application/json" },
        body: new FormData(form),
      })
        .then((res) => res.json().then((data) => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
          if (ok && data.success) {
            if (recaptchaBox && window.grecaptcha) grecaptcha.reset();
            form.reset();
            window.location.href = "/thank-you";
            return;
          }
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.classList.remove("is-loading");
            if (originalBtnHtml) submitBtn.innerHTML = originalBtnHtml;
          }
          setFeedback(feedback, data.message || "Something went wrong. Please try again.", true);
        })
        .catch(() => {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.classList.remove("is-loading");
            if (originalBtnHtml) submitBtn.innerHTML = originalBtnHtml;
          }
          setFeedback(feedback, "Something went wrong. Please try again.", true);
        });
    });
  }

  /* ---- 5b. Video popup ----
     Any element with [data-video-id="<youtube-id>"] opens a modal (from
     partials/footer.html) with a YouTube embed. Closes on backdrop click,
     the close button, or Escape — and clears the iframe src on close so
     playback actually stops instead of continuing off-screen. */
  function initVideoModal() {
    const modal = document.querySelector("[data-video-modal]");
    if (!modal) return;

    const frame = modal.querySelector("[data-video-modal-frame]");

    function open(videoId) {
      frame.innerHTML = `<iframe src="https://www.youtube.com/embed/${videoId}?autoplay=1" title="Video" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>`;
      modal.classList.add("is-open");
      modal.setAttribute("aria-hidden", "false");
      document.body.style.overflow = "hidden";
    }

    function close() {
      modal.classList.remove("is-open");
      modal.setAttribute("aria-hidden", "true");
      frame.innerHTML = "";
      document.body.style.overflow = "";
    }

    document.querySelectorAll("[data-video-id]").forEach((trigger) => {
      trigger.addEventListener("click", (e) => {
        e.preventDefault();
        open(trigger.getAttribute("data-video-id"));
      });
    });

    modal.querySelectorAll("[data-video-modal-close]").forEach((el) => {
      el.addEventListener("click", close);
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && modal.classList.contains("is-open")) close();
    });
  }

  /* ---- 5c. Scroll reveal ----
     Any element with class="reveal-up" fades and slides up into place
     the first time it enters the viewport (see .reveal-up in style.css). */
  function initScrollReveal() {
    const items = document.querySelectorAll(".reveal-up");
    if (!items.length) return;

    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add("is-visible");
          obs.unobserve(entry.target);
        });
      },
      { threshold: 0.2, rootMargin: "0px 0px -10% 0px" }
    );
    items.forEach((item) => observer.observe(item));
  }

  function initMinDateInputs() {
    const today = new Date().toISOString().split("T")[0];
    document.querySelectorAll('input[type="date"]').forEach((input) => {
      input.setAttribute("min", today);
    });
  }

  /* ---- 6. Boot ---- */
  document.addEventListener("DOMContentLoaded", async () => {
    await loadIncludes();
    initMinDateInputs();
    initMobileNav();
    initDropdowns();
    initStickyHeaderOffset();
    initSubnavScrollSpy();
    initTreatmentTabs();
    initSubnavTreatmentJump();
    initGalleryStrips();
    initFilterReveal();
    initStaticBlogFilters();
    initBlogListing();
    initFaqAccordions();
    initEnquiryForm();
    initVideoModal();
    initScrollReveal();
  });
})();
