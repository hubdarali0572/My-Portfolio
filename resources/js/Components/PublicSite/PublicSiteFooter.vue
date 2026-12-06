<script setup>
import { Link } from "@inertiajs/vue3";
import { computed } from "vue";
import PublicIcon from "@/Components/PublicSite/PublicIcon.vue";
import { navItems, profile, socialLinks } from "@/portfolio";

const year = computed(() => new Date().getFullYear());

const services = [
    "Digital Banking & Fintech APIs",
    "Multi-Tenant SaaS Systems",
    "REST APIs (JWT & OAuth)",
    "Query Optimization (95% Boost)",
    "AWS & Cloud Deployments",
];

const explore = navItems.filter((item) =>
    ["about", "skills", "projects", "experience"].includes(item.id),
);
</script>

<template>
    <footer class="ps-footer">
        <div class="ps-container">
            <div class="ps-footer-grid">
                <div>
                   <Link
                        :href="route('publicSite.home')"
                        class="pf-footer-brand"
                    >
                        <img
                             src="/logo.jfif"
                            alt="Logo"
                           class="pf-footer-logo w-[110px] h-[110px]"
                        />
                    </Link>
                    <p class="pf-footer-note">
                        {{ profile.role }} with 3+ years of experience building
                        digital banking apps, multi-tenant SaaS platforms,
                        REST APIs, and AWS deployments.
                    </p>
                    <div class="pf-contact-social">
                        <a
                            v-for="social in socialLinks"
                            :key="social.name"
                            :href="social.href"
                            class="pf-contact-social-link"
                            :aria-label="social.name"
                            :target="
                                social.href.startsWith('http') ? '_blank' : null
                            "
                            :rel="
                                social.href.startsWith('http')
                                    ? 'noopener noreferrer'
                                    : null
                            "
                        >
                            <PublicIcon :name="social.icon" />
                        </a>
                    </div>
                </div>

                <div>
                    <h3>Explore</h3>
                    <ul class="ps-footer-list">
                        <li v-for="item in explore" :key="item.id">
                            <a :href="item.href">{{ item.label }}</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3>Services</h3>
                    <ul class="ps-footer-list">
                        <li v-for="service in services" :key="service">
                            <a href="#services">{{ service }}</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3>Contact</h3>
                    <ul class="ps-footer-list">
                        <li>{{ profile.location }}</li>
                        <li>
                            <a
                                :href="`tel:${profile.phoneHref}`"
                                >{{ profile.phone }}</a
                            >
                        </li>
                        <li>
                            <a :href="`mailto:${profile.email}`">{{
                                profile.email
                            }}</a>
                        </li>
                        <li>{{ profile.availability }}</li>
                    </ul>
                </div>
            </div>

            <div class="ps-footer-bottom">
                <p class="ps-mb-0">
                    © {{ year }} {{ profile.name }}. All rights reserved.
                </p>
                <div class="ps-row">
                    <span>Built with Laravel &amp; Vue.js</span>
                    <a href="#home" class="pf-to-top">
                        Back to top
                        <PublicIcon name="arrow-up" />
                    </a>
                </div>
            </div>
        </div>
    </footer>
</template>
