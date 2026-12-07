<script setup>
import { Link } from "@inertiajs/vue3";
import { ref } from "vue";
import PublicIcon from "@/Components/PublicSite/PublicIcon.vue";
import { navItems, profile, socialLinks } from "@/portfolio";

const year = new Date().getFullYear();

const explore = navItems.filter((item) =>
    ["about", "skills", "projects", "experience"].includes(item.id),
);

// Show initials if the photo fails to load
const imgFailed = ref(false);
const initials = (profile.name || "")
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0].toUpperCase())
    .join("");

const isExternal = (href) => href.startsWith("http");

function scrollToTop() {
    window.scrollTo({ top: 0, behavior: "smooth" });
}
</script>

<template>
    <footer class="ft">
        <div class="ps-container">
            <div class="ft-grid">
                <div class="ft-about">
                    <Link :href="route('publicSite.home')" class="ft-profile">
                        <span class="ft-avatar">
                            <span v-if="imgFailed">{{ initials }}</span>
                            <img
                                v-else
                                src="/hubdar.jpeg"
                                :alt="profile.name"
                                loading="lazy"
                                @error="imgFailed = true"
                            />
                        </span>
                        <span>
                            <strong>{{ profile.name }}</strong>
                            <small>{{ profile.role }}</small>
                        </span>
                    </Link>

                    <p>
                        {{ profile.role }} with 3+ years of experience building
                        digital banking apps, multi-tenant SaaS platforms,
                        REST APIs, and AWS deployments.
                    </p>

                    <div class="ft-social">
                        <a
                            v-for="social in socialLinks"
                            :key="social.name"
                            :href="social.href"
                            :aria-label="social.name"
                            :target="isExternal(social.href) ? '_blank' : null"
                            :rel="isExternal(social.href) ? 'noopener noreferrer' : null"
                        >
                            <PublicIcon :name="social.icon" />
                        </a>
                    </div>
                </div>

                <nav aria-label="Footer">
                    <h3>Explore</h3>
                    <ul>
                        <li v-for="item in explore" :key="item.id">
                            <a :href="item.href" class="ft-link">{{ item.label }}</a>
                        </li>
                    </ul>
                </nav>

                <div>
                    <h3>Contact</h3>
                    <ul>
                        <li>{{ profile.location }}</li>
                        <li>
                            <a :href="`tel:${profile.phoneHref}`" class="ft-link">
                                {{ profile.phone }}
                            </a>
                        </li>
                        <li>
                            <a
                                :href="`https://mail.google.com/mail/?view=cm&fs=1&to=${profile.email}`"
                                class="ft-link"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                {{ profile.email }}
                            </a>
                        </li>
                        <li class="ft-status">{{ profile.availability }}</li>
                    </ul>
                </div>
            </div>

            <div class="ft-bottom">
                <p>© {{ year }} {{ profile.name }}. All rights reserved.</p>
                <button type="button" class="ft-top" aria-label="Back to top" @click="scrollToTop">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m-6 6l6-6 6 6" />
                    </svg>
                </button>
            </div>
        </div>
    </footer>
</template>

<style scoped>
.ft {
    position: relative;
    padding-top: 4.5rem;
    background: linear-gradient(110deg, #000 0%, #140002 55%, #4a0005 100%);
    color: rgba(255, 255, 255, 0.75);
}
.ft::before {
    content: "";
    position: absolute;
    inset: 0 0 auto;
    height: 2px;
    background: linear-gradient(90deg, #000, #e50914, #fff, #e50914, #000);
    background-size: 200% 100%;
    animation: ft-flow 6s linear infinite;
}
.ft-grid {
    display: grid;
    grid-template-columns: 1.7fr 1fr 1.3fr;
    gap: 3.5rem;
}

.ft-profile {
    display: inline-flex;
    align-items: center;
    gap: 1rem;
}
.ft-avatar {
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 76px;
    height: 76px;
    padding: 3px;
    border-radius: 50%;
    background: linear-gradient(135deg, #e50914, #fff, #7a0006);
    color: #000;
    font-weight: 700;
    transition: transform 0.35s ease;
}
.ft-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    object-position: center top;
}
.ft-profile:hover .ft-avatar {
    transform: scale(1.06);
}
.ft-profile strong {
    display: block;
    color: #fff;
    font-size: 1.3rem;
}
.ft-profile small {
    color: #ff5a62;
    font-size: 0.9rem;
}
.ft-about p {
    max-width: 26rem;
    margin: 1.25rem 0 1.5rem;
    line-height: 1.75;
}

.ft-social {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}
.ft-social a,
.ft-top {
    display: grid;
    place-items: center;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.18);
    background: rgba(255, 255, 255, 0.06);
    color: #fff;
    transition: transform 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
}
.ft-social a:hover,
.ft-top:hover {
    transform: translateY(-4px);
    background-color: #e50914;
    box-shadow: 0 8px 22px rgba(229, 9, 20, 0.45);
}
.ft-social :deep(svg),
.ft-top svg {
    width: 20px;
    height: 20px;
}

.ft h3 {
    margin: 0 0 1.5rem;
    color: #fff;
    font-size: 1.05rem;
    font-weight: 700;
}
.ft h3::after {
    content: "";
    display: block;
    width: 32px;
    height: 2px;
    margin-top: 0.6rem;
    background: linear-gradient(90deg, #e50914, #fff);
}
.ft ul {
    display: grid;
    gap: 0.85rem;
    margin: 0;
    padding: 0;
    list-style: none;
}
.ft-link {
    display: inline-block;
    overflow-wrap: anywhere;
    background: linear-gradient(90deg, #e50914, #fff) left bottom / 0 2px no-repeat;
    padding-bottom: 3px;
    transition: color 0.25s ease, background-size 0.35s ease, transform 0.35s ease;
}
.ft-link:hover {
    color: #fff;
    background-size: 100% 2px;
    transform: translateX(5px);
}
.ft-status {
    display: flex;
    align-items: center;
    gap: 0.6rem;
}
.ft-status::before {
    content: "";
    flex-shrink: 0;
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.2);
}

.ft-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    margin-top: 3.5rem;
    padding: 1.5rem 0;
    border-top: 1px solid rgba(255, 255, 255, 0.14);
    font-size: 0.9rem;
}

.ft a:focus-visible,
.ft button:focus-visible {
    outline: 2px solid #fff;
    outline-offset: 3px;
}

@keyframes ft-flow {
    to { background-position: -200% 0; }
}
@media (max-width: 1024px) {
    .ft-grid { grid-template-columns: 1fr 1fr; gap: 2.75rem; }
    .ft-about { grid-column: 1 / -1; }
}
@media (max-width: 640px) {
    .ft { padding-top: 3.5rem; }
    .ft-grid { grid-template-columns: 1fr; }
    .ft-bottom { flex-direction: column; text-align: center; margin-top: 2.5rem; }
}
@media (prefers-reduced-motion: reduce) {
    .ft::before { animation: none; }
    .ft * { transition: none !important; }
}
</style>