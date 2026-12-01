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
    if (scrollFrame) {
        return;
    }

    scrollFrame = window.requestAnimationFrame(() => {
        syncScrolled();
        scrollFrame = null;
    });
};

const setupSectionObserver = () => {
    if (!isHomePage.value) {
        return;
    }

    const sections = navItems
        .map((item) => document.getElementById(item.id))
        .filter(Boolean);

    if (!sections.length) {
        return;
    }

    if (!("IntersectionObserver" in window)) {
        return;
    }

    sectionObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    activeSection.value = entry.target.id;
                }
            });
        },
        {
            rootMargin: "-42% 0px -52% 0px",
            threshold: 0,
        },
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
    if (mediaQuery) {
        mediaQuery.removeEventListener("change", syncViewport);
    }
    window.removeEventListener("scroll", onScroll);
    if (scrollFrame) {
        window.cancelAnimationFrame(scrollFrame);
    }
    sectionObserver?.disconnect();
});
</script>

<template>
    <div class="ps-chrome">
        <header class="ps-header" :class="{ 'is-scrolled': isScrolled }">
            <nav class="ps-container ps-header-inner" aria-label="Primary">
                <Link
                    :href="route('publicSite.home')"
                    class="ps-brand pf-brand"
                    :aria-label="profile.name"
                    @click="closeMobileMenu"
                >
                    <span class="pf-brand-mark">{{ profile.initials }}</span>
                    <span class="pf-brand-text">
                        <span class="pf-brand-name">{{ profile.name }}</span>
                        <span class="pf-brand-role">{{ profile.role }}</span>
                    </span>
                </Link>

                <div v-if="isDesktop" class="ps-nav">
                    <PublicSiteNavLink
                        v-for="item in navItems"
                        :key="item.id"
                        :href="item.href"
                        :active="activeSection === item.id"
                    >
                        {{ item.label }}
                    </PublicSiteNavLink>
                </div>

                <div class="ps-header-actions">
                    <a
                        v-if="isDesktop"
                        :href="profile.cvUrl"
                        class="ps-util-link"
                        download
                    >
                        Download CV
                    </a>
                    <a
                        :href="isHomePage ? '#contact' : `${route('publicSite.home')}#contact`"
                        class="ps-btn ps-btn-primary pf-header-cta"
                    >
                        Hire Me
                    </a>
                    <button
                        v-if="!isDesktop"
                        type="button"
                        class="ps-menu-btn"
                        :aria-expanded="isMobileMenuOpen"
                        aria-controls="public-mobile-menu"
                        :aria-label="
                            isMobileMenuOpen ? 'Close menu' : 'Open menu'
                        "
                        @click="isMobileMenuOpen = !isMobileMenuOpen"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                :d="
                                    isMobileMenuOpen
                                        ? 'M6 18L18 6M6 6l12 12'
                                        : 'M4 6h16M4 12h16M4 18h16'
                                "
                            />
                        </svg>
                    </button>
                </div>
            </nav>

            <div
                v-if="!isDesktop && isMobileMenuOpen"
                id="public-mobile-menu"
                class="ps-mobile-panel"
            >
                <div
                    class="ps-container"
                    style="padding-top: 0.5rem; padding-bottom: 1.25rem"
                >
                    <PublicSiteNavLink
                        v-for="item in navItems"
                        :key="`m-${item.id}`"
                        :href="item.href"
                        :active="activeSection === item.id"
                        mobile
                        @navigate="handleMobileNavigate"
                    >
                        {{ item.label }}
                    </PublicSiteNavLink>
                    <div class="pf-mobile-actions">
                        <a
                            :href="profile.cvUrl"
                            class="ps-btn ps-btn-ghost"
                            download
                        >
                            <PublicIcon name="download" class="h-4 w-4" />
                            Download CV
                        </a>
                        <a
                            :href="isHomePage ? '#contact' : `${route('publicSite.home')}#contact`"
                            class="ps-btn ps-btn-primary"
                            @click="handleMobileNavigate"
                        >
                            Hire Me
                            <PublicIcon name="arrow" class="h-4 w-4" />
                        </a>
                    </div>
                </div>
            </div>
        </header>
    </div>

    <div
        v-if="!isDesktop && isMobileMenuOpen"
        class="ps-overlay"
        aria-hidden="true"
        @click="closeMobileMenu"
    />
</template>
