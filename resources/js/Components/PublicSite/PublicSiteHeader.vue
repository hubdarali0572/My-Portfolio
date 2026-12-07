<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from "vue";
import PublicSiteNavLink from "@/Components/PublicSite/PublicSiteNavLink.vue";
import PublicIcon from "@/Components/PublicSite/PublicIcon.vue";
import { navItems, profile } from "@/portfolio";

const page = usePage();

const isMobileMenuOpen = ref(false);
const isDesktop = ref(false);
const activeSection = ref("home");
const isScrolled = ref(false);

const isHomePage = computed(() => route().current("publicSite.home"));
const contactHref = computed(() =>
    isHomePage.value ? "#contact" : `${route("publicSite.home")}#contact`,
);

const closeMobileMenu = () => {
    isMobileMenuOpen.value = false;
};

const handleMobileNavigate = (event) => {
    const href = event?.currentTarget?.getAttribute("href");

    if (!href || !href.startsWith("#")) {
        closeMobileMenu();
        return;
    }

    event.preventDefault();
    const target = document.querySelector(href);
    closeMobileMenu();

    nextTick(() => {
        window.requestAnimationFrame(() => {
            target?.scrollIntoView({ behavior: "smooth", block: "start" });
            window.history.pushState(null, "", href);
        });
    });
};

let mediaQuery = null;
let sectionObserver = null;
let scrollFrame = null;

const syncViewport = () => {
    isDesktop.value = mediaQuery ? mediaQuery.matches : false;
    if (isDesktop.value) {
        closeMobileMenu();
    }
};

const syncScrolled = () => {
    isScrolled.value = window.scrollY > 8;
};

const onScroll = () => {
    if (scrollFrame) return;

    scrollFrame = window.requestAnimationFrame(() => {
        syncScrolled();
        scrollFrame = null;
    });
};

const setupSectionObserver = () => {
    sectionObserver?.disconnect();

    if (!isHomePage.value || !("IntersectionObserver" in window)) return;

    const sections = navItems
        .map((item) => document.getElementById(item.id))
        .filter(Boolean);

    sectionObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    activeSection.value = entry.target.id;
                }
            });
        },
        { rootMargin: "-42% 0px -52% 0px", threshold: 0 },
    );

    sections.forEach((section) => sectionObserver.observe(section));
};

watch(
    () => page.url,
    () => {
        closeMobileMenu();
        nextTick(() => {
            activeSection.value = "home";
            setupSectionObserver();
        });
    },
);

onMounted(() => {
    mediaQuery = window.matchMedia("(min-width: 1024px)");
    syncViewport();
    mediaQuery.addEventListener("change", syncViewport);
    window.addEventListener("scroll", onScroll, { passive: true });
    syncScrolled();

    nextTick(() => setupSectionObserver());
});

onUnmounted(() => {
    mediaQuery?.removeEventListener("change", syncViewport);
    window.removeEventListener("scroll", onScroll);
    if (scrollFrame) window.cancelAnimationFrame(scrollFrame);
    sectionObserver?.disconnect();
});
</script>

<template>
    <div class="ps-chrome">
        <header class="ps-header hdr" :class="{ 'is-scrolled': isScrolled }">
            <nav class="ps-container hdr-inner" aria-label="Primary">
                <Link
                    :href="route('publicSite.home')"
                    class="hdr-brand"
                    :aria-label="profile.name"
                    @click="closeMobileMenu"
                >
                    <img src="/logo.jfif" alt="Logo" />
                </Link>

                <div v-if="isDesktop" class="hdr-nav">
                    <PublicSiteNavLink
                        v-for="item in navItems"
                        :key="item.id"
                        :href="item.href"
                        :active="activeSection === item.id"
                        :class="['hdr-link', { 'is-current': activeSection === item.id }]"
                    >
                        {{ item.label }}
                    </PublicSiteNavLink>
                </div>

                <div class="hdr-actions">
                    <a v-if="isDesktop" :href="profile.cvUrl" class="hdr-cv" download>
                        <PublicIcon name="download" class="h-4 w-4" />
                        Download CV
                    </a>
                    <a :href="contactHref" class="hdr-cta">Hire Me</a>
                    <button
                        v-if="!isDesktop"
                        type="button"
                        class="hdr-burger"
                        :class="{ 'is-open': isMobileMenuOpen }"
                        :aria-expanded="isMobileMenuOpen"
                        aria-controls="public-mobile-menu"
                        :aria-label="isMobileMenuOpen ? 'Close menu' : 'Open menu'"
                        @click="isMobileMenuOpen = !isMobileMenuOpen"
                    >
                        <span></span><span></span><span></span>
                    </button>
                </div>
            </nav>

            <Transition name="drop">
                <div
                    v-if="!isDesktop && isMobileMenuOpen"
                    id="public-mobile-menu"
                    class="hdr-panel"
                >
                    <div class="ps-container hdr-panel-inner">
                        <PublicSiteNavLink
                            v-for="(item, index) in navItems"
                            :key="`m-${item.id}`"
                            :href="item.href"
                            :active="activeSection === item.id"
                            :class="['hdr-mlink', { 'is-current': activeSection === item.id }]"
                            :style="{ animationDelay: `${index * 50}ms` }"
                            mobile
                            @navigate="handleMobileNavigate"
                        >
                            {{ item.label }}
                        </PublicSiteNavLink>

                        <div class="hdr-panel-actions">
                            <a :href="profile.cvUrl" class="hdr-cv" download>
                                <PublicIcon name="download" class="h-4 w-4" />
                                Download CV
                            </a>
                            <a :href="contactHref" class="hdr-cta" @click="handleMobileNavigate">
                                Hire Me
                            </a>
                        </div>
                    </div>
                </div>
            </Transition>
        </header>
    </div>

    <div
        v-if="!isDesktop && isMobileMenuOpen"
        class="ps-overlay"
        aria-hidden="true"
        @click="closeMobileMenu"
    />
</template>

<style scoped>
.ps-header.hdr {
    --red: #e50914;
    --red-dark: #7a0006;
    background: linear-gradient(110deg, #000 0%, #140002 55%, #4a0005 100%);
    color: #fff;
    border: 0;
    transition: box-shadow 0.3s ease;
}
.ps-header.hdr.is-scrolled {
    box-shadow: 0 10px 30px rgba(122, 0, 6, 0.4);
}
/* moving red-white line under the header */
.hdr::after {
    content: "";
    position: absolute;
    inset: auto 0 0;
    height: 2px;
    background: linear-gradient(90deg, #000, #e50914, #fff, #e50914, #000);
    background-size: 200% 100%;
    animation: flow 6s linear infinite;
}
.hdr-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    height: 84px;
    transition: height 0.3s ease;
}
.is-scrolled .hdr-inner {
    height: 70px;
}

/* logo with gradient ring */
.hdr-brand {
    flex-shrink: 0;
    padding: 2px;
    border-radius: 50%;
    background: linear-gradient(135deg, #e50914, #fff, #000);
    transition: transform 0.4s ease;
}
.hdr-brand img {
    display: block;
    width: 54px;
    height: 54px;
    border-radius: 50%;
    object-fit: cover;
}
.hdr-brand:hover {
    transform: rotate(-8deg) scale(1.06);
}

/* desktop links */
.hdr-nav {
    display: flex;
    gap: 0.25rem;
    padding: 0.35rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
}
.hdr-nav .hdr-link {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    padding: 0.55rem 1rem;
    border-radius: 999px;
    background: transparent;
    color: rgba(255, 255, 255, 0.8);
    font-weight: 600;
    font-size: 0.92rem;
    transition: color 0.3s ease, transform 0.3s ease;
}
/* red fill slides up on hover */
.hdr-nav .hdr-link::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    background: linear-gradient(135deg, var(--red), var(--red-dark));
    transform: translateY(101%);
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
}
/* white underline grows from centre */
.hdr-nav .hdr-link::after {
    content: "";
    position: absolute;
    left: 50%;
    bottom: 5px;
    width: 0;
    height: 2px;
    border-radius: 2px;
    background: #fff;
    transform: translateX(-50%);
    transition: width 0.3s ease;
}
.hdr-nav .hdr-link:hover,
.hdr-nav .hdr-link.is-current {
    color: #fff;
}
.hdr-nav .hdr-link:hover {
    transform: translateY(-2px);
}
.hdr-nav .hdr-link:hover::before,
.hdr-nav .hdr-link.is-current::before {
    transform: translateY(0);
}
.hdr-nav .hdr-link:hover::after,
.hdr-nav .hdr-link.is-current::after {
    width: 18px;
}

/* buttons */
.hdr-actions,
.hdr-panel-actions {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.hdr-cv {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: #fff;
    font-weight: 600;
    font-size: 0.9rem;
    transition: color 0.2s ease;
}
.hdr-cv:hover {
    color: #ff5a62;
}
.hdr-cta {
    position: relative;
    overflow: hidden;
    padding: 0.65rem 1.35rem;
    border-radius: 999px;
    background: linear-gradient(135deg, #ff1f2b, #8d0007);
    color: #fff;
    font-weight: 700;
    font-size: 0.9rem;
    white-space: nowrap;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.hdr-cta::after {
    content: "";
    position: absolute;
    top: 0;
    left: -75%;
    width: 50%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.55), transparent);
    transform: skewX(-20deg);
    transition: left 0.6s ease;
}
.hdr-cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(229, 9, 20, 0.5);
}
.hdr-cta:hover::after {
    left: 130%;
}

/* hamburger to X */
.hdr-burger {
    display: grid;
    place-content: center;
    gap: 5px;
    width: 42px;
    height: 42px;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}
.hdr-burger span {
    width: 20px;
    height: 2px;
    background: #fff;
    transition: transform 0.3s ease, opacity 0.2s ease;
}
.hdr-burger.is-open span:nth-child(1) {
    transform: translateY(7px) rotate(45deg);
}
.hdr-burger.is-open span:nth-child(2) {
    opacity: 0;
}
.hdr-burger.is-open span:nth-child(3) {
    transform: translateY(-7px) rotate(-45deg);
}

/* mobile menu */
.hdr-panel {
    background: linear-gradient(160deg, #000, #3d0004);
}
.hdr-panel-inner {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
    padding-top: 0.75rem;
    padding-bottom: 1.25rem;
}
.hdr-panel-inner .hdr-mlink {
    display: block;
    padding: 0.8rem 1rem;
    border-radius: 12px;
    border-left: 3px solid transparent;
    color: #fff;
    font-weight: 600;
    animation: slide-in 0.35s ease backwards;
    transition: background 0.25s ease, padding 0.25s ease;
}
.hdr-panel-inner .hdr-mlink:hover,
.hdr-panel-inner .hdr-mlink.is-current {
    padding-left: 1.4rem;
    border-left-color: #fff;
    background: linear-gradient(90deg, rgba(229, 9, 20, 0.85), transparent);
}
.hdr-panel-actions {
    justify-content: space-between;
    margin-top: 0.75rem;
}

.drop-enter-active,
.drop-leave-active {
    transition: opacity 0.25s ease, transform 0.25s ease;
}
.drop-enter-from,
.drop-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}

a:focus-visible,
button:focus-visible {
    outline: 2px solid #fff;
    outline-offset: 3px;
}

@keyframes flow {
    to { background-position: -200% 0; }
}
@keyframes slide-in {
    from { opacity: 0; transform: translateX(-16px); }
}
@media (max-width: 380px) {
    .hdr-actions .hdr-cta { display: none; }
}
@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>