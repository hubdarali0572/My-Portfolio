<script setup>
import { Link } from "@inertiajs/vue3";
import { computed } from "vue";
import PublicIcon from "@/Components/PublicSite/PublicIcon.vue";
import { navItems, profile, socialLinks } from "@/portfolio";

const year = computed(() => new Date().getFullYear());

const explore = navItems.filter((item) =>
    ["about", "skills", "projects", "experience"].includes(item.id),
);

const emailHref = computed(
    () =>
        `https://mail.google.com/mail/?view=cm&fs=1&to=${profile.email}`,
);
</script>

<template>
    <footer class="ps-footer pf-footer">
        <span class="pf-glow pf-glow-a" aria-hidden="true" />
        <span class="pf-glow pf-glow-b" aria-hidden="true" />

        <div class="ps-container pf-shell">
            <div class="pf-grid">
                <!-- Profile / brand -->
                <div class="pf-brand">
                    <Link
                        :href="route('publicSite.home')"
                        class="pf-profile"
                    >
                        <span class="pf-avatar">
                            <span class="pf-avatar-ring" aria-hidden="true" />
                            <img
                                src="/hubadrali.jpg"
                                :alt="profile.name"
                                class="pf-avatar-img"
                            />
                        </span>
                        <span class="pf-profile-text">
                            <strong>{{ profile.name }}</strong>
                            <small>{{ profile.role }}</small>
                        </span>
                    </Link>

                    <p class="pf-note">
                        {{ profile.role }} with 3+ years of experience building
                        digital banking apps, multi-tenant SaaS platforms,
                        REST APIs, and AWS deployments.
                    </p>

                    <span class="pf-status">
                        <span class="pf-status-dot" aria-hidden="true">
                            <span class="pf-status-ping"></span>
                            <span class="pf-status-core"></span>
                        </span>
                        Available for Full-time Roles
                    </span>

                    <div class="pf-social">
                        <a
                            v-for="social in socialLinks"
                            :key="social.name"
                            :href="social.href"
                            class="pf-social-link"
                            :aria-label="social.name"
                            :target="social.href.startsWith('http') ? '_blank' : null"
                            :rel="social.href.startsWith('http') ? 'noopener noreferrer' : null"
                        >
                            <PublicIcon :name="social.icon" />
                        </a>
                    </div>
                </div>

                <!-- Explore -->
                <div class="pf-col">
                    <h3>Explore</h3>
                    <ul class="ps-footer-list pf-list">
                        <li v-for="item in explore" :key="item.id">
                            <a :href="item.href">{{ item.label }}</a>
                        </li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="pf-col">
                    <h3>Contact</h3>
                    <ul class="ps-footer-list pf-list pf-contact">
                        <li>
                            <span class="pf-contact-icon" aria-hidden="true">
                                <PublicIcon name="pin" />
                            </span>
                            <span>{{ profile.location }}</span>
                        </li>
                        <li>
                            <a :href="`tel:${profile.phoneHref}`">
                                <span class="pf-contact-icon" aria-hidden="true">
                                    <PublicIcon name="phone" />
                                </span>
                                <span>{{ profile.phone }}</span>
                            </a>
                        </li>
                        <li>
                            <a
                                :href="emailHref"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <span class="pf-contact-icon" aria-hidden="true">
                                    <PublicIcon name="mail" />
                                </span>
                                <span class="pf-contact-mail">{{ profile.email }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="ps-footer-bottom pf-bottom">
                <p class="pf-copyright">
                    © {{ year }} {{ profile.name }}. All rights reserved.
                </p>
            </div>
        </div>
    </footer>
</template>

<style>
/* ===== Modern dark footer ===== */
.ps-footer.pf-footer {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    background-color: #0a0a0a;
    background-image:
        radial-gradient(38rem 24rem at 100% 0%, rgba(220, 38, 38, 0.16), transparent 70%),
        radial-gradient(34rem 22rem at 0% 100%, rgba(185, 28, 28, 0.18), transparent 70%),
        linear-gradient(rgba(255, 255, 255, 0.028) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.028) 1px, transparent 1px);
    background-size: auto, auto, 48px 48px, 48px 48px;
    padding: 0;
    color: #a3a3a3;
}

.ps-footer.pf-footer::before {
    content: "";
    position: absolute;
    inset: 0 0 auto;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(239, 68, 68, 0.75), transparent);
}

.pf-glow {
    position: absolute;
    z-index: -1;
    border-radius: 999px;
    filter: blur(70px);
    pointer-events: none;
}

.pf-glow-a {
    top: -8rem;
    right: -6rem;
    height: 22rem;
    width: 22rem;
    background: rgba(220, 38, 38, 0.2);
    animation: pf-drift 20s ease-in-out infinite;
}

.pf-glow-b {
    bottom: -10rem;
    left: -8rem;
    height: 24rem;
    width: 24rem;
    background: rgba(153, 27, 27, 0.22);
    animation: pf-drift 28s ease-in-out infinite reverse;
}

.pf-shell {
    padding-top: clamp(3rem, 6vw, 4.5rem);
    padding-bottom: clamp(1.5rem, 3vw, 2.25rem);
}

.pf-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(0, 0.75fr) minmax(0, 1.1fr);
    gap: clamp(2rem, 5vw, 4.5rem);
    align-items: start;
}

.pf-brand,
.pf-col {
    min-width: 0;
}

/* Profile block */
.pf-profile {
    display: inline-flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.25rem;
    text-decoration: none;
}

.ps-footer .pf-profile:hover {
    text-decoration: none;
}

.pf-avatar {
    position: relative;
    display: grid;
    flex: none;
    place-items: center;
    height: 5.5rem;
    width: 5.5rem;
}

.pf-avatar-ring {
    position: absolute;
    inset: -3px;
    border-radius: 999px;
    background: conic-gradient(
        from 0deg,
        #dc2626,
        #f87171,
        #7f1d1d,
        #dc2626
    );
    animation: pf-spin 8s linear infinite;
}

.pf-avatar::after {
    content: "";
    position: absolute;
    inset: -10px;
    z-index: -1;
    border-radius: 999px;
    background: radial-gradient(circle, rgba(220, 38, 38, 0.35), transparent 68%);
    opacity: 0.7;
    animation: pf-pulse 5.5s ease-in-out infinite;
}

.pf-avatar-img {
    position: relative;
    display: block;
    height: 5.5rem;
    width: 5.5rem;
    border-radius: 999px;
    border: 3px solid #0a0a0a;
    background: #111;
    object-fit: cover;
    transition: transform 0.35s ease, filter 0.35s ease;
}

.pf-profile:hover .pf-avatar-img {
    transform: scale(1.06) rotate(-2deg);
    filter: brightness(1.06);
}

.pf-profile:hover .pf-avatar-ring {
    animation-duration: 2.5s;
}

.pf-profile-text {
    display: flex;
    min-width: 0;
    flex-direction: column;
    gap: 0.15rem;
}

.pf-profile-text strong {
    color: #ffffff;
    font-size: 1.2rem;
    font-weight: 700;
    line-height: 1.25;
    letter-spacing: -0.01em;
}

.pf-profile-text small {
    color: #f87171;
    font-size: 0.85rem;
    font-weight: 600;
}

.pf-note {
    max-width: 34rem;
    margin: 0 0 1.15rem;
    color: #a3a3a3;
    font-size: 0.9rem;
    line-height: 1.7;
}

/* Availability badge */
.pf-status {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1.35rem;
    border: 1px solid rgba(52, 211, 153, 0.32);
    border-radius: 999px;
    background: rgba(16, 185, 129, 0.1);
    padding: 0.4rem 0.85rem;
    color: #6ee7b7;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.02em;
}

.pf-status-dot {
    position: relative;
    display: inline-flex;
    height: 0.5rem;
    width: 0.5rem;
    flex: none;
}

.pf-status-ping {
    position: absolute;
    inset: 0;
    border-radius: 999px;
    background: #34d399;
    opacity: 0.7;
    animation: pf-ping 1.8s cubic-bezier(0, 0, 0.2, 1) infinite;
}

.pf-status-core {
    position: relative;
    border-radius: 999px;
    height: 0.5rem;
    width: 0.5rem;
    background: #34d399;
    box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.18);
}

/* Social icons */
.pf-social {
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem;
}

.ps-footer .pf-social-link {
    display: inline-flex;
    height: 2.4rem;
    width: 2.4rem;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.04);
    color: #e5e5e5;
    transition: transform 0.25s ease, background 0.25s ease,
        border-color 0.25s ease, color 0.25s ease;
}

.ps-footer .pf-social-link svg {
    height: 1rem;
    width: 1rem;
}

.ps-footer .pf-social-link:hover {
    transform: translateY(-2px);
    border-color: #dc2626;
    background: #dc2626;
    color: #ffffff;
    text-decoration: none;
}

/* Link columns */
.pf-col h3 {
    position: relative;
    margin: 0 0 1.1rem;
    padding-bottom: 0.65rem;
    color: #ffffff;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}

.pf-col h3::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    height: 2px;
    width: 1.75rem;
    border-radius: 2px;
    background: linear-gradient(90deg, #dc2626, rgba(239, 68, 68, 0));
}

.pf-list {
    gap: 0.6rem;
}

.ps-footer .pf-list li,
.ps-footer .pf-list a {
    color: #a3a3a3;
    font-size: 0.9rem;
    line-height: 1.5;
}

.ps-footer .pf-list a {
    display: inline-flex;
    align-items: center;
    transition: color 0.2s ease, transform 0.2s ease;
}

.ps-footer .pf-list a:hover {
    color: #f87171;
    transform: translateX(2px);
    text-decoration: none;
}

/* Contact rows */
.ps-footer .pf-contact li {
    display: flex;
    align-items: flex-start;
    gap: 0.55rem;
    min-width: 0;
}

.ps-footer .pf-contact a {
    align-items: flex-start;
    gap: 0.55rem;
    min-width: 0;
}

.pf-contact-icon {
    display: inline-flex;
    flex: none;
    height: 1.6rem;
    width: 1.6rem;
    align-items: center;
    justify-content: center;
    margin-top: 0.05rem;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 0.5rem;
    background: rgba(255, 255, 255, 0.04);
    color: #f87171;
}

.pf-contact-icon svg {
    height: 0.85rem;
    width: 0.85rem;
}

.pf-contact-mail {
    overflow-wrap: anywhere;
}

/* Bottom bar */
.ps-footer .pf-bottom {
    display: block;
    margin-top: clamp(2rem, 4vw, 3rem);
    padding: 1.25rem 0 0;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    text-align: center;
    font-size: 0.8rem;
}

.pf-copyright {
    margin: 0;
    color: #737373;
}

/* Responsive */
@media (max-width: 900px) {
    .pf-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 2.25rem;
    }

    .pf-col h3 {
        margin-bottom: 0.9rem;
    }
}

@media (max-width: 480px) {
    .pf-avatar,
    .pf-avatar-img {
        height: 4.75rem;
        width: 4.75rem;
    }

    .pf-profile {
        gap: 0.85rem;
    }

    .pf-profile-text strong {
        font-size: 1.08rem;
    }

    .pf-status {
        font-size: 0.68rem;
    }
}

/* Motion */
@keyframes pf-spin {
    to {
        transform: rotate(360deg);
    }
}

@keyframes pf-pulse {
    0%,
    100% {
        opacity: 0.55;
        transform: scale(0.96);
    }
    50% {
        opacity: 0.9;
        transform: scale(1.04);
    }
}

@keyframes pf-drift {
    0%,
    100% {
        transform: translate3d(0, 0, 0);
    }
    50% {
        transform: translate3d(-14px, 12px, 0);
    }
}

@keyframes pf-ping {
    75%,
    100% {
        transform: scale(2);
        opacity: 0;
    }
}

@media (prefers-reduced-motion: reduce) {
    .pf-avatar-ring,
    .pf-avatar::after,
    .pf-glow,
    .pf-status-ping {
        animation: none;
    }

    .pf-avatar-img,
    .pf-social-link,
    .pf-list a {
        transition: none;
    }

    .pf-profile:hover .pf-avatar-img,
    .ps-footer .pf-social-link:hover,
    .ps-footer .pf-list a:hover {
        transform: none;
    }
}
</style>
