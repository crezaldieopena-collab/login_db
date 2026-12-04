(() => {
    "use strict";

    const $ = (selector, parent = document) => parent.querySelector(selector);
    const $$ = (selector, parent = document) => [...parent.querySelectorAll(selector)];

    const toast = $("#toast");
    let toastTimer;

    function showToast(message) {
        if (!toast) return;

        window.clearTimeout(toastTimer);
        toast.textContent = message;
        toast.classList.add("is-visible");
        toastTimer = window.setTimeout(() => {
            toast.classList.remove("is-visible");
        }, 2600);
    }

    // Mobile navigation
    const mobileMenuToggle = $("#mobileMenuToggle");
    const primaryNav = $("#primaryNav");

    mobileMenuToggle?.addEventListener("click", () => {
        const isOpen = primaryNav.classList.toggle("is-open");
        mobileMenuToggle.setAttribute("aria-expanded", String(isOpen));
        mobileMenuToggle.setAttribute("aria-label", isOpen ? "Close navigation" : "Open navigation");
    });

    $$("#primaryNav a").forEach((link) => {
        link.addEventListener("click", () => {
            primaryNav.classList.remove("is-open");
            mobileMenuToggle?.setAttribute("aria-expanded", "false");
            mobileMenuToggle?.setAttribute("aria-label", "Open navigation");
        });
    });

    // Account popover
    const accountButton = $("#accountButton");
    const accountPopover = $("#accountPopover");

    accountButton?.addEventListener("click", (event) => {
    if (!accountPopover) return;

    event.stopPropagation();
    const isOpen = accountPopover.classList.toggle("is-open");
    accountButton.setAttribute("aria-expanded", String(isOpen));
});

    accountPopover?.addEventListener("click", (event) => event.stopPropagation());

    document.addEventListener("click", () => {
        accountPopover?.classList.remove("is-open");
        accountButton?.setAttribute("aria-expanded", "false");
    });

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;
        accountPopover?.classList.remove("is-open");
        accountButton?.setAttribute("aria-expanded", "false");
        primaryNav?.classList.remove("is-open");
        mobileMenuToggle?.setAttribute("aria-expanded", "false");
    });

    // Search feedback
    const searchForm = $("#searchForm");
    const searchInput = $("#searchInput");
    const searchCategory = $("#searchCategory");

    searchForm?.addEventListener("submit", (event) => {
        event.preventDefault();
        const query = searchInput.value.trim();
        const category = searchCategory.value;

        if (!query) {
            showToast(`Try searching in ${category.toLowerCase()} for a product or idea.`);
            searchInput.focus();
            return;
        }

        showToast(`Searching ${category === "All" ? "Amazon" : category} for “${query}”`);
        $("#deals")?.scrollIntoView({ behavior: "smooth", block: "start" });
    });

    // Hero carousel
    const slides = $$(".hero-slide");
    const dots = $$(".hero-dot");
    const hero = $("#heroSlider");
    let currentSlide = 0;
    let slideTimer;

    function showSlide(index) {
        if (!slides.length) return;
        currentSlide = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
            slide.classList.toggle("is-active", slideIndex === currentSlide);
        });
        dots.forEach((dot, dotIndex) => {
            dot.classList.toggle("is-active", dotIndex === currentSlide);
            dot.setAttribute("aria-current", dotIndex === currentSlide ? "true" : "false");
        });
    }

    function startCarousel() {
        window.clearInterval(slideTimer);
        slideTimer = window.setInterval(() => showSlide(currentSlide + 1), 6200);
    }

    $("#prevSlide")?.addEventListener("click", () => {
        showSlide(currentSlide - 1);
        startCarousel();
    });

    $("#nextSlide")?.addEventListener("click", () => {
        showSlide(currentSlide + 1);
        startCarousel();
    });

    dots.forEach((dot) => {
        dot.addEventListener("click", () => {
            showSlide(Number(dot.dataset.slide));
            startCarousel();
        });
    });

    hero?.addEventListener("mouseenter", () => window.clearInterval(slideTimer));
    hero?.addEventListener("mouseleave", startCarousel);
    hero?.addEventListener("focusin", () => window.clearInterval(slideTimer));
    hero?.addEventListener("focusout", startCarousel);
    document.addEventListener("visibilitychange", () => {
        if (document.hidden) window.clearInterval(slideTimer);
        else startCarousel();
    });
    showSlide(0);
    startCarousel();

    // Cart demo interactions
    let cartCount = 0;
    const cartCountLabel = $("#cartCount");
    const cartButton = $("#cartButton");

    function updateCart() {
        if (cartCountLabel) cartCountLabel.textContent = String(cartCount);
        cartButton?.setAttribute("aria-label", `Cart, ${cartCount} ${cartCount === 1 ? "item" : "items"}`);
    }

    $$(".add-button").forEach((button) => {
        button.addEventListener("click", () => {
            cartCount += 1;
            updateCart();
            button.classList.add("is-added");
            button.textContent = "Added ✓";
            showToast(`${button.dataset.product} added to your cart.`);

            window.setTimeout(() => {
                button.classList.remove("is-added");
                button.textContent = "Add to cart";
            }, 1700);
        });
    });

    cartButton?.addEventListener("click", () => {
        showToast(cartCount ? `Your cart has ${cartCount} item${cartCount === 1 ? "" : "s"}.` : "Your cart is empty.");
    });

    const headerLogout = $("#headerLogout");
    headerLogout?.addEventListener("click", () => {
        showToast("Logging out…");
        window.setTimeout(() => {
      window.location.href = "logout.php";
        }, 180);
    });

    // Small UI feedback hooks used by navigation and category links.
    $$('[data-toast]').forEach((element) => {
        element.addEventListener("click", (event) => {
            const message = element.dataset.toast;
            if (!message) return;
            if (element.tagName === "A" && element.getAttribute("href") === "#") event.preventDefault();
            showToast(message);
        });
    });

    $("#backToTop")?.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });

    updateCart();
})();
