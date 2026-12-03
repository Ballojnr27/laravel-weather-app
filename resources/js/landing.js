/**
 * Weather landing page interactions.
 * Vanilla JS so the marketing page stays independent of the Vue app bundle.
 */

(function () {
    "use strict";

    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const onReady = (fn) => {
        if (document.readyState !== "loading") fn();
        else document.addEventListener("DOMContentLoaded", fn);
    };

    /* ------------------------------------------------------------------
       Sticky header + scroll progress
       ------------------------------------------------------------------ */
    function initScrollUI() {
        const header = document.querySelector("[data-header]");
        const progress = document.querySelector("[data-scroll-progress]");

        const update = () => {
            const y = window.scrollY || document.documentElement.scrollTop;
            if (header) header.classList.toggle("is-scrolled", y > 24);

            if (progress) {
                const max = document.documentElement.scrollHeight - window.innerHeight;
                const ratio = max > 0 ? Math.min(y / max, 1) : 0;
                progress.style.transform = "scaleX(" + ratio + ")";
            }
        };

        update();
        window.addEventListener("scroll", update, { passive: true });
        window.addEventListener("resize", update, { passive: true });
    }

    /* ------------------------------------------------------------------
       Mobile menu
       ------------------------------------------------------------------ */
    function initMobileMenu() {
        const toggle = document.querySelector("[data-menu-toggle]");
        const menu = document.querySelector("[data-mobile-menu]");
        if (!toggle || !menu) return;

        const setOpen = (open) => {
            menu.classList.toggle("is-open", open);
            toggle.setAttribute("aria-expanded", String(open));
        };

        toggle.addEventListener("click", () => {
            setOpen(!menu.classList.contains("is-open"));
        });

        menu.querySelectorAll("a").forEach((link) => {
            link.addEventListener("click", () => setOpen(false));
        });
    }

    /* ------------------------------------------------------------------
       Scroll reveal
       ------------------------------------------------------------------ */
    function initReveal() {
        const items = Array.from(document.querySelectorAll(".reveal"));
        if (!items.length) return;

        if (reduceMotion || !("IntersectionObserver" in window)) {
            items.forEach((el) => el.classList.add("is-visible"));
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.15, rootMargin: "0px 0px -60px 0px" }
        );

        items.forEach((el) => observer.observe(el));
    }

    /* ------------------------------------------------------------------
       Animated counters
       ------------------------------------------------------------------ */
    function initCounters() {
        const counters = Array.from(document.querySelectorAll("[data-count]"));
        if (!counters.length) return;

        const run = (el) => {
            const target = parseFloat(el.getAttribute("data-count") || "0");
            const suffix = el.getAttribute("data-suffix") || "";
            const decimals = parseInt(el.getAttribute("data-decimals") || "0", 10);
            const duration = reduceMotion ? 0 : 1600;
            const start = performance.now();

            const frame = (now) => {
                const progress = duration === 0 ? 1 : Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const value = target * eased;
                el.textContent =
                    value.toLocaleString(undefined, {
                        minimumFractionDigits: decimals,
                        maximumFractionDigits: decimals,
                    }) + suffix;

                if (progress < 1) requestAnimationFrame(frame);
            };

            requestAnimationFrame(frame);
        };

        if (!("IntersectionObserver" in window)) {
            counters.forEach(run);
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    run(entry.target);
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.4 }
        );

        counters.forEach((el) => observer.observe(el));
    }

    /* ------------------------------------------------------------------
       City weather switcher
       ------------------------------------------------------------------ */
    const CITIES = {
        lagos: {
            name: "Lagos, Nigeria",
            temp: 31,
            condition: "Sunny intervals",
            feels: 34,
            humidity: 72,
            wind: 14,
            uv: 8,
            localTime: "14:20",
            sunrise: "06:42",
            sunset: "18:55",
        },
        london: {
            name: "London, United Kingdom",
            temp: 14,
            condition: "Light rain showers",
            feels: 12,
            humidity: 81,
            wind: 22,
            uv: 2,
            localTime: "13:20",
            sunrise: "07:58",
            sunset: "15:54",
        },
        tokyo: {
            name: "Tokyo, Japan",
            temp: 19,
            condition: "Partly cloudy",
            feels: 18,
            humidity: 58,
            wind: 11,
            uv: 4,
            localTime: "22:20",
            sunrise: "06:36",
            sunset: "16:32",
        },
    };

    function initCitySwitcher() {
        const card = document.querySelector("[data-weather-card]");
        if (!card) return;

        const tabs = Array.from(card.querySelectorAll("[data-city]"));
        const fields = {
            city: card.querySelector("[data-field='city']"),
            temp: card.querySelector("[data-field='temp']"),
            condition: card.querySelector("[data-field='condition']"),
            feels: card.querySelector("[data-field='feels']"),
            humidity: card.querySelector("[data-field='humidity']"),
            wind: card.querySelector("[data-field='wind']"),
            uv: card.querySelector("[data-field='uv']"),
            time: card.querySelector("[data-field='time']"),
            sunrise: card.querySelector("[data-field='sunrise']"),
            sunset: card.querySelector("[data-field='sunset']"),
        };

        let current = "lagos";

        const render = (key) => {
            const data = CITIES[key];
            if (!data) return;
            current = key;

            tabs.forEach((tab) => {
                const active = tab.getAttribute("data-city") === key;
                tab.classList.toggle("is-active", active);
                tab.setAttribute("aria-selected", String(active));
            });

            if (fields.city) fields.city.textContent = data.name;
            if (fields.temp) fields.temp.textContent = data.temp + "°";
            if (fields.condition) fields.condition.textContent = data.condition;
            if (fields.feels) fields.feels.textContent = data.feels + "°";
            if (fields.humidity) fields.humidity.textContent = data.humidity + "%";
            if (fields.wind) fields.wind.textContent = data.wind + " km/h";
            if (fields.uv) fields.uv.textContent = data.uv;
            if (fields.time) fields.time.textContent = data.localTime;
            if (fields.sunrise) fields.sunrise.textContent = data.sunrise;
            if (fields.sunset) fields.sunset.textContent = data.sunset;

            const inner = card.querySelector("[data-weather-inner]");
            if (inner && !reduceMotion) {
                inner.classList.remove("weather-fade");
                // Force reflow so the animation can restart.
                void inner.offsetWidth;
                inner.classList.add("weather-fade");
            }
        };

        tabs.forEach((tab) => {
            tab.addEventListener("click", () => {
                const key = tab.getAttribute("data-city");
                if (key && key !== current) render(key);
            });
        });
    }

    /* ------------------------------------------------------------------
       Pointer tilt on the weather card
       ------------------------------------------------------------------ */
    function initTilt() {
        if (reduceMotion) return;
        if (!window.matchMedia("(hover: hover) and (pointer: fine)").matches) return;

        const cards = Array.from(document.querySelectorAll("[data-tilt]"));
        cards.forEach((card) => {
            let frame = null;

            const move = (event) => {
                if (frame) cancelAnimationFrame(frame);
                frame = requestAnimationFrame(() => {
                    const rect = card.getBoundingClientRect();
                    const px = (event.clientX - rect.left) / rect.width - 0.5;
                    const py = (event.clientY - rect.top) / rect.height - 0.5;
                    card.style.transform =
                        "perspective(1100px) rotateY(" + (px * 9).toFixed(2) + "deg) rotateX(" +
                        (-py * 9).toFixed(2) + "deg) translateY(-4px)";
                });
            };

            const reset = () => {
                if (frame) cancelAnimationFrame(frame);
                card.style.transform = "";
            };

            card.addEventListener("pointermove", move);
            card.addEventListener("pointerleave", reset);
        });
    }

    /* ------------------------------------------------------------------
       Feature spotlight: gently cycle a highlight through the cards
       ------------------------------------------------------------------ */
    function initFeatureSpotlight() {
        const cards = Array.from(document.querySelectorAll("[data-feature]"));
        if (cards.length < 2 || reduceMotion) return;

        let index = 0;
        const cycle = () => {
            cards.forEach((card) => card.classList.remove("is-spotlit"));
            cards[index].classList.add("is-spotlit");
            index = (index + 1) % cards.length;
        };

        cycle();
        setInterval(cycle, 2800);
    }

    /* ------------------------------------------------------------------
       Current year
       ------------------------------------------------------------------ */
    function initYear() {
        document.querySelectorAll("[data-year]").forEach((el) => {
            el.textContent = String(new Date().getFullYear());
        });
    }

    onReady(() => {
        initScrollUI();
        initMobileMenu();
        initReveal();
        initCounters();
        initCitySwitcher();
        initTilt();
        initFeatureSpotlight();
        initYear();
    });
})();
