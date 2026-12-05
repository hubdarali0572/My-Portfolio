<script setup>
import { useForm, usePage } from "@inertiajs/vue3";
import { onMounted, onUnmounted, ref } from "vue";
import PublicSiteLayout from "@/Layouts/PublicSite/PublicSiteLayout.vue";
import PublicIcon from "@/Components/PublicSite/PublicIcon.vue";

const page = usePage();

/* Project filter (interactive only) */
const activeFilter = ref("All");

/* Skill bars animate once when the section scrolls into view */
const skillsInView = ref(false);
let skillsObserver;

/* Contact form */
const form = useForm({
    name: "",
    email: "",
    phone: "",
    subject: "",
    message: "",
});

const submit = () => {
    form.post(route("publicSite.contact.submit"), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

onMounted(() => {
    const section = document.getElementById("skills");
    if (!section) {
        return;
    }

    if (!("IntersectionObserver" in window)) {
        skillsInView.value = true;
        return;
    }

    skillsObserver = new IntersectionObserver(
        (entries) => {
            if (entries[0]?.isIntersecting) {
                skillsInView.value = true;
                skillsObserver.disconnect();
            }
        },
        { threshold: 0.15 },
    );

    skillsObserver.observe(section);
});

onUnmounted(() => skillsObserver?.disconnect());
</script>

<template>
    <PublicSiteLayout>
        <!-- ================================================================
             01. HERO
             ================================================================ -->
        <section id="home" class="relative isolate overflow-hidden bg-white px-5">
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 -z-10 bg-[linear-gradient(180deg,#f6fbfa_0%,#ffffff_45%)]"
            />
            <!-- Desktop backdrop -->
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 hidden lg:block [background-image:radial-gradient(36rem_30rem_at_72%_42%,rgba(45,190,170,0.28),transparent_70%),radial-gradient(26rem_20rem_at_8%_95%,rgba(11,31,58,0.05),transparent_70%),linear-gradient(rgba(11,31,58,0.035)_1px,transparent_1px),linear-gradient(90deg,rgba(11,31,58,0.035)_1px,transparent_1px)] [background-size:auto,auto,64px_64px,64px_64px] [mask-image:linear-gradient(90deg,#000_0%,#000_70%,transparent_100%)] [-webkit-mask-image:linear-gradient(90deg,#000_0%,#000_70%,transparent_100%)]"
            />
            <!-- Mobile / tablet backdrop -->
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 lg:hidden [background-image:radial-gradient(28rem_22rem_at_90%_70%,rgba(45,190,170,0.22),transparent_70%),linear-gradient(rgba(11,31,58,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(11,31,58,0.03)_1px,transparent_1px)] [background-size:auto,56px_56px,56px_56px]"
            />

            <!-- Ambient glow -->
            <span
                aria-hidden="true"
                class="ps-float pointer-events-none absolute -z-10 left-[3%] top-24 h-64 w-64 rounded-full bg-[#2bb3a6]/20 blur-3xl sm:h-80 sm:w-80"
            />
            <span
                aria-hidden="true"
                class="ps-float-slow pointer-events-none absolute -z-10 right-[4%] top-1/3 h-72 w-72 rounded-full bg-[#e8b34b]/10 blur-3xl"
            />
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 -z-10 h-24 bg-gradient-to-b from-transparent to-white"
            />

            <div
                class="relative mx-auto grid w-full max-w-[1760px] min-h-0 lg:min-h-[40rem] lg:grid-cols-3"
            >
                <div
                    class="relative flex items-center justify-center px-5 pb-10 pt-10 sm:px-7 sm:pb-12 sm:pt-12 lg:col-span-2 lg:justify-start lg:px-16"
                >
                    <div class="w-full max-w-[44rem]" data-aos="fade-up">
                        <span
                            class="inline-flex max-w-full items-center gap-2.5 rounded-full border border-[rgba(15,118,110,0.28)] bg-[rgba(230,245,242,0.8)] px-[0.9rem] py-[0.45rem] text-[0.72rem] font-semibold leading-[1.3] text-[#0b1f3a] shadow-[0_4px_14px_rgba(15,118,110,0.1)] backdrop-blur sm:text-[0.78rem]"
                        >
                            <span class="relative flex h-2 w-2 flex-none" aria-hidden="true">
                                <span
                                    class="absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-70 motion-safe:animate-ping"
                                />
                                <span
                                    class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500 shadow-[0_0_0_3px_rgba(16,185,129,0.18)]"
                                />
                            </span>
                            <span>Available for Full-Time Roles &amp; Core Team Assignments</span>
                        </span>

                        <p
                            class="mb-[0.15rem] mt-[1.4rem] flex items-center gap-2 text-[0.95rem] text-[#4b5563] sm:mt-[1.7rem]"
                        >
                            Hello, I’m
                        </p>

                        <h1
                            class="m-0 text-[clamp(2.9rem,5.2vw,4.4rem)] font-extrabold leading-[1.02] tracking-[-0.035em] text-[#0b1f3a]"
                        >
                            Hubdar
                            <span class="relative inline-block text-[#0f766e]">
                                Ali
                                <span
                                    class="absolute inset-x-0 -bottom-[0.08em] h-[0.14em] rounded-full bg-gradient-to-r from-[#0f766e]/30 via-[#2bb3a6]/25 to-transparent"
                                    aria-hidden="true"
                                />
                            </span>
                        </h1>

                        <div class="mt-[1rem] flex flex-wrap items-center gap-x-3 gap-y-2">
                            <p
                                class="text-[clamp(1.15rem,1.7vw,1.4rem)] font-bold tracking-[-0.01em] text-[#0b1f3a]"
                            >
                                Senior PHP Laravel Developer
                            </p>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#0f766e]/20 bg-[#0f766e]/[0.07] px-2.5 py-1 text-[0.6rem] font-bold uppercase tracking-[0.12em] text-[#0f766e]"
                            >
                                <PublicIcon name="spark" class="h-3 w-3" />
                                Fintech &amp; SaaS
                            </span>
                        </div>
                        <p
                            class="mt-[1rem] max-w-[42rem] text-[clamp(0.95rem,1.15vw,1.05rem)] leading-[1.7] text-[#4b5563]"
                        >
                         Full-Stack Laravel Developer with 4+ years of experience building scalable, secure, and high-performance web applications. Specialized in Laravel development, digital banking solutions, multi-tenant SaaS platforms, RESTful API development, database optimization, and AWS cloud deployments. Passionate about writing clean, maintainable code and delivering reliable software solutions that solve real-world business challenges.
                        </p>

                        <!-- Primary stack highlights -->
                        <div class="mt-3 flex flex-wrap items-center gap-2 sm:gap-2.5">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e2eaec] bg-white/85 px-2.5 py-1 text-[0.72rem] font-semibold text-[#334155] shadow-[0_1px_2px_rgba(11,31,58,0.05)] backdrop-blur transition-[transform,color,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/40 hover:text-[#0f766e] hover:shadow-[0_8px_18px_rgba(15,118,110,0.12)]"
                            >
                                <img
                                    src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg"
                                    alt=""
                                    class="h-3.5 w-3.5 object-contain"
                                    loading="lazy"
                                />
                                Laravel
                            </span>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e2eaec] bg-white/85 px-2.5 py-1 text-[0.72rem] font-semibold text-[#334155] shadow-[0_1px_2px_rgba(11,31,58,0.05)] backdrop-blur transition-[transform,color,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/40 hover:text-[#0f766e] hover:shadow-[0_8px_18px_rgba(15,118,110,0.12)]"
                            >
                                <img
                                    src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg"
                                    alt=""
                                    class="h-3.5 w-3.5 object-contain"
                                    loading="lazy"
                                />
                                PHP 8+
                            </span>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e2eaec] bg-white/85 px-2.5 py-1 text-[0.72rem] font-semibold text-[#334155] shadow-[0_1px_2px_rgba(11,31,58,0.05)] backdrop-blur transition-[transform,color,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/40 hover:text-[#0f766e] hover:shadow-[0_8px_18px_rgba(15,118,110,0.12)]"
                            >
                                <img
                                    src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/vuejs/vuejs-original.svg"
                                    alt=""
                                    class="h-3.5 w-3.5 object-contain"
                                    loading="lazy"
                                />
                                Vue.js
                            </span>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e2eaec] bg-white/85 px-2.5 py-1 text-[0.72rem] font-semibold text-[#334155] shadow-[0_1px_2px_rgba(11,31,58,0.05)] backdrop-blur transition-[transform,color,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/40 hover:text-[#0f766e] hover:shadow-[0_8px_18px_rgba(15,118,110,0.12)]"
                            >
                                <img
                                    src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg"
                                    alt=""
                                    class="h-3.5 w-3.5 object-contain"
                                    loading="lazy"
                                />
                                MySQL
                            </span>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e2eaec] bg-white/85 px-2.5 py-1 text-[0.72rem] font-semibold text-[#334155] shadow-[0_1px_2px_rgba(11,31,58,0.05)] backdrop-blur transition-[transform,color,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/40 hover:text-[#0f766e] hover:shadow-[0_8px_18px_rgba(15,118,110,0.12)]"
                            >
                                <PublicIcon name="server" class="h-3.5 w-3.5 text-[#0f766e]" />
                                REST APIs
                            </span>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e2eaec] bg-white/85 px-2.5 py-1 text-[0.72rem] font-semibold text-[#334155] shadow-[0_1px_2px_rgba(11,31,58,0.05)] backdrop-blur transition-[transform,color,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/40 hover:text-[#0f766e] hover:shadow-[0_8px_18px_rgba(15,118,110,0.12)]"
                            >
                                <img
                                    src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/amazonwebservices/amazonwebservices-plain-wordmark.svg"
                                    alt=""
                                    class="h-3 w-auto max-w-[1.4rem] object-contain"
                                    loading="lazy"
                                />
                                AWS
                            </span>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-[0.6rem] sm:gap-3">
                            <a
                                href="/files/hubdar-ali-cv.pdf"
                                class="inline-flex h-[2.9rem] flex-1 basis-[calc(50%-0.3rem)] items-center justify-center gap-2 whitespace-nowrap rounded-[0.55rem] border border-transparent bg-gradient-to-r from-[#0b1f3a] to-[#123a63] px-[0.9rem] text-[0.9rem] font-bold leading-none text-white shadow-[0_10px_22px_rgba(11,31,58,0.24)] transition-[transform,box-shadow,background-color] duration-[180ms] ease-in-out hover:-translate-y-0.5 hover:shadow-[0_16px_30px_rgba(11,31,58,0.3)] active:translate-y-0 focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(15,118,110,0.45)] sm:flex-none sm:basis-auto sm:px-5 max-[380px]:!basis-full"
                                download
                            >
                                <PublicIcon name="download" class="h-4 w-4 text-white" />
                               <span class="text-white">Download CV</span>
                            </a>
                            <a
                                href="#contact"
                                class="inline-flex h-[2.9rem] flex-1 basis-[calc(50%-0.3rem)] items-center justify-center gap-2 whitespace-nowrap rounded-[0.55rem] border border-transparent bg-gradient-to-r from-[#0f766e] to-[#159688] px-[0.9rem] text-[0.9rem] font-bold leading-none text-white shadow-[0_10px_22px_rgba(15,118,110,0.26)] transition-[transform,box-shadow,background-color] duration-[180ms] ease-in-out hover:-translate-y-0.5 hover:shadow-[0_16px_30px_rgba(15,118,110,0.34)] active:translate-y-0 focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(15,118,110,0.45)] sm:flex-none sm:basis-auto sm:px-5 max-[380px]:!basis-full"
                            >
                                <PublicIcon name="send" class="h-4 w-4 text-white" />
                                <span class="text-white">Hire Me</span>
                            </a>
                            <a
                                href="#projects"
                                class="group inline-flex h-[2.9rem] basis-full items-center justify-center gap-2 whitespace-nowrap rounded-[0.55rem] border border-[#0f766e] bg-white px-[0.9rem] text-[0.9rem] font-bold leading-none text-[#0b1f3a] transition-[transform,box-shadow,background-color,border-color] duration-[180ms] ease-in-out hover:-translate-y-0.5 hover:border-[rgba(15,118,110,0.55)] hover:bg-[#f3fbf9] hover:shadow-[0_12px_24px_rgba(15,118,110,0.14)] active:translate-y-0 focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(15,118,110,0.45)] sm:basis-auto sm:px-5 max-[380px]:!basis-full"
                            >
                                View Projects
                                <PublicIcon
                                    name="arrow"
                                    class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5"
                                />
                            </a>
                        </div>

                        <div class="mt-6 flex flex-wrap items-center gap-2">
                            <span
                                class="mr-[0.35rem] text-[0.72rem] font-semibold uppercase tracking-[0.1em] text-[#64748b]"
                            >
                                Find me on
                            </span>
                            <a
                                href="https://github.com/hubdaraligopang"
                                class="inline-flex h-[2.35rem] w-[2.35rem] items-center justify-center rounded-full border border-[#e5e9ee] bg-white text-[#3b4656] transition-[color,border-color,transform,box-shadow] duration-[180ms] hover:-translate-y-0.5 hover:border-[rgba(15,118,110,0.45)] hover:bg-[#f3fbf9] hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.16)] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(15,118,110,0.45)]"
                                aria-label="GitHub"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <PublicIcon name="github" class="h-4 w-4" />
                            </a>
                            <a
                                href="https://www.linkedin.com/in/hubdaraligopang"
                                class="inline-flex h-[2.35rem] w-[2.35rem] items-center justify-center rounded-full border border-[#e5e9ee] bg-white text-[#3b4656] transition-[color,border-color,transform,box-shadow] duration-[180ms] hover:-translate-y-0.5 hover:border-[rgba(15,118,110,0.45)] hover:bg-[#f3fbf9] hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.16)] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(15,118,110,0.45)]"
                                aria-label="LinkedIn"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <PublicIcon name="linkedin" class="h-4 w-4" />
                            </a>
                            <a
                                href="mailto:hubdaraligopang0572@gmail.com"
                                class="inline-flex h-[2.35rem] w-[2.35rem] items-center justify-center rounded-full border border-[#e5e9ee] bg-white text-[#3b4656] transition-[color,border-color,transform,box-shadow] duration-[180ms] hover:-translate-y-0.5 hover:border-[rgba(15,118,110,0.45)] hover:bg-[#f3fbf9] hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.16)] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(15,118,110,0.45)]"
                                aria-label="Email"
                            >
                                <PublicIcon name="mail" class="h-4 w-4" />
                            </a>
                            <a
                                href="https://wa.me/923000000000"
                                class="inline-flex h-[2.35rem] w-[2.35rem] items-center justify-center rounded-full border border-[#e5e9ee] bg-white text-[#3b4656] transition-[color,border-color,transform,box-shadow] duration-[180ms] hover:-translate-y-0.5 hover:border-[rgba(15,118,110,0.45)] hover:bg-[#f3fbf9] hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.16)] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(15,118,110,0.45)]"
                                aria-label="WhatsApp"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <PublicIcon name="whatsapp" class="h-4 w-4" />
                            </a>
                        </div>
                    </div>

                    <div
                        aria-hidden="true"
                        data-hero-code
                        class="pointer-events-none absolute right-6 top-1/2 hidden w-[14rem] -translate-y-1/2 2xl:block"
                    >
                        <div
                            class="ps-float-slow rounded-xl border border-white/70 bg-white/80 p-4 shadow-[0_24px_55px_-22px_rgba(11,31,58,0.45)] ring-1 ring-[#0f766e]/10 backdrop-blur-xl"
                        >
                            <div class="flex items-center gap-1.5">
                                <span class="h-2 w-2 rounded-full bg-[#ff5f57]" />
                                <span class="h-2 w-2 rounded-full bg-[#febc2e]" />
                                <span class="h-2 w-2 rounded-full bg-[#28c840]" />
                                <span
                                    class="ml-auto truncate text-[0.55rem] font-semibold uppercase tracking-[0.1em] text-[#64748b]"
                                >
                                    InvoiceController.php
                                </span>
                            </div>
                            <div class="mt-3 h-px w-full bg-[#0f766e]/10" />
                            <pre
                                class="mt-3 overflow-hidden font-mono text-[0.62rem] leading-[1.75] text-[#3d4856]"
                            ><code><span class="text-[#0f766e]">public function</span> <span class="text-[#0b1f3a]">index</span>()
{
    <span class="text-[#0f766e]">return</span> Invoice::latest()
        -&gt;paginate(<span class="text-[#e8b34b]">25</span>);
}</code></pre>
                        </div>
                    </div>
                </div>

                <aside
                    class="relative flex items-center justify-center overflow-hidden border-t border-[rgba(15,118,110,0.12)] px-5 pb-10 pt-1 backdrop-blur-[10px] [background-color:rgba(255,255,255,0.9)] [background-image:radial-gradient(22rem_18rem_at_100%_0%,rgba(45,190,170,0.16),transparent_70%)] sm:px-7 sm:pb-12 sm:pt-9 lg:col-span-1 lg:border-l lg:border-t-0 lg:px-5"
                    aria-label="Full-Stack Ecosystem"
                    data-aos="fade-left"
                >
                    <span
                        aria-hidden="true"
                        class="ps-float-slow pointer-events-none absolute -right-14 top-12 h-44 w-44 rounded-full bg-[#2bb3a6]/25 blur-3xl"
                    />
                    <span
                        aria-hidden="true"
                        class="ps-float pointer-events-none absolute -left-16 bottom-12 h-48 w-48 rounded-full bg-[#e8b34b]/20 blur-3xl"
                    />
                    <div class="relative w-full max-w-[26rem] lg:max-w-[23rem]">
                        <div
                            data-hero-stack
                            class="relative rounded-[1.1rem] border border-white/70 bg-white/80 p-4 shadow-[0_28px_65px_-25px_rgba(11,31,58,0.5)] ring-1 ring-[#0f766e]/10 backdrop-blur-xl sm:p-5"
                        >
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-2.5">
                                    <span
                                        class="relative flex h-11 w-11 flex-none items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-[#e7f6f3] to-white ring-1 ring-[#0f766e]/15"
                                    >
                                        <svg
                                            class="h-auto w-[2.6rem]"
                                            viewBox="0 0 96 64"
                                            fill="none"
                                            aria-hidden="true"
                                        >
                                            <defs>
                                                <linearGradient id="hxg" x1="0" y1="0" x2="1" y2="1">
                                                    <stop offset="0" stop-color="#2bb3a6" />
                                                    <stop offset="1" stop-color="#e8b34b" />
                                                </linearGradient>
                                            </defs>
                                            <circle
                                                class="ps-spin"
                                                cx="48"
                                                cy="30"
                                                r="22"
                                                stroke="url(#hxg)"
                                                stroke-width="1.4"
                                                stroke-dasharray="5 7"
                                                opacity=".7"
                                            />
                                            <circle cx="48" cy="30" r="14" stroke="#2bb3a6" stroke-width="1.4" />
                                            <path
                                                d="M26 30H14M82 30H70M48 8V2M48 58v-6M33 14l-7-7M63 46l7 7M63 14l7-7M33 46l-7 7"
                                                stroke="url(#hxg)"
                                                stroke-width="1.2"
                                                stroke-linecap="round"
                                            />
                                            <circle cx="12" cy="30" r="2.5" fill="#2bb3a6" />
                                            <circle cx="84" cy="30" r="2.5" fill="#e8b34b" />
                                            <circle cx="48" cy="1.5" r="2.5" fill="#2bb3a6" />
                                            <text
                                                x="48"
                                                y="34"
                                                text-anchor="middle"
                                                font-size="11"
                                                font-weight="700"
                                                fill="#0f766e"
                                            >
                                                API
                                            </text>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p
                                            class="truncate text-[0.8rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]"
                                        >
                                            Full-Stack Ecosystem
                                        </p>
                                        <p
                                            class="text-[0.6rem] font-bold uppercase tracking-[0.12em] text-[#0f766e]"
                                        >
                                            Production-ready
                                        </p>
                                    </div>
                                </div>
                                <span
                                    class="inline-flex flex-none items-center gap-1.5 rounded-full bg-emerald-50 px-2 py-1 text-[0.56rem] font-bold uppercase tracking-[0.1em] text-emerald-600 ring-1 ring-emerald-500/20"
                                >
                                    <span
                                        class="h-1.5 w-1.5 rounded-full bg-emerald-500 motion-safe:animate-pulse"
                                        aria-hidden="true"
                                    />
                                    Live
                                </span>
                            </div>
                            <div
                                class="my-4 h-px w-full bg-gradient-to-r from-transparent via-[#0f766e]/20 to-transparent"
                                aria-hidden="true"
                            />

                            <div class="grid grid-cols-2 gap-2.5">
                                <div
                                    class="group relative flex min-h-[4.8rem] flex-col items-center justify-center gap-1 overflow-hidden rounded-xl bg-gradient-to-br from-[#2b3341] to-[#0b1f3a] p-2 text-center shadow-[0_10px_22px_rgba(11,31,58,0.18)] ring-1 ring-inset ring-white/10 transition-[transform,box-shadow] duration-300 hover:-translate-y-1 hover:shadow-[0_18px_32px_-14px_rgba(11,31,58,0.55)]"
                                >
                                    <span
                                        class="text-[clamp(1.3rem,1.9vw,1.65rem)] font-bold leading-none text-white"
                                    >
                                        PHP 8+
                                    </span>
                                    <span
                                        class="text-[0.52rem] font-bold uppercase tracking-[0.16em] text-white/45"
                                    >
                                        Backend
                                    </span>
                                </div>
                                <div
                                    class="group relative flex min-h-[4.8rem] flex-col items-center justify-center gap-1.5 overflow-hidden rounded-xl bg-gradient-to-br from-[#0f766e] to-[#0b5b55] p-2 text-center shadow-[0_10px_22px_rgba(15,118,110,0.2)] ring-1 ring-inset ring-white/15 transition-[transform,box-shadow] duration-300 hover:-translate-y-1 hover:shadow-[0_18px_32px_-14px_rgba(15,118,110,0.6)]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg"
                                        alt=""
                                        class="h-7 w-7 object-contain brightness-0 invert"
                                        loading="lazy"
                                    />
                                    <span class="text-[0.95rem] font-semibold leading-none text-white">
                                        Laravel
                                    </span>
                                    <span
                                        class="text-[0.52rem] font-bold uppercase tracking-[0.16em] text-white/50"
                                    >
                                        Framework
                                    </span>
                                </div>
                                <div
                                    class="group relative flex min-h-[4.8rem] flex-col items-center justify-center gap-1.5 overflow-hidden rounded-xl bg-gradient-to-br from-[#123a63] to-[#0b1f3a] p-2 text-center shadow-[0_10px_22px_rgba(11,31,58,0.18)] ring-1 ring-inset ring-white/10 transition-[transform,box-shadow] duration-300 hover:-translate-y-1 hover:shadow-[0_18px_32px_-14px_rgba(11,31,58,0.55)]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/react/react-original.svg"
                                        alt=""
                                        class="h-[1.6rem] w-[1.6rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span class="text-[0.95rem] font-semibold leading-none text-white">
                                        React JS
                                    </span>
                                    <span
                                        class="text-[0.52rem] font-bold uppercase tracking-[0.16em] text-white/45"
                                    >
                                        Frontend
                                    </span>
                                </div>
                                <div
                                    class="group relative flex min-h-[4.8rem] flex-col items-center justify-center gap-1.5 overflow-hidden rounded-xl bg-gradient-to-br from-[#e8f7fb] to-[#cfe7f3] p-2 text-center text-[#0b1f3a] shadow-[0_10px_22px_rgba(56,160,210,0.22)] ring-1 ring-inset ring-[#0b1f3a]/5 transition-[transform,box-shadow] duration-300 hover:-translate-y-1 hover:shadow-[0_18px_32px_-14px_rgba(56,160,210,0.55)]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tailwindcss/tailwindcss-original.svg"
                                        alt=""
                                        class="h-[1.6rem] w-[1.6rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span class="text-[0.95rem] font-semibold leading-none">
                                        Tailwind CSS
                                    </span>
                                    <span
                                        class="text-[0.52rem] font-bold uppercase tracking-[0.16em] text-[#0b1f3a]/45"
                                    >
                                        Styling
                                    </span>
                                </div>
                            </div>

                        <div class="mt-2 grid grid-cols-4 gap-[0.45rem]">
                            <div
                                class="flex h-[2.9rem] items-center justify-center gap-1 rounded-xl border border-white bg-white p-[0.3rem] text-[0.55rem] font-bold text-[#4b5563] shadow-[0_6px_16px_rgba(11,31,58,0.12)] transition-[transform,box-shadow] duration-200 hover:-translate-y-1 hover:shadow-[0_12px_22px_rgba(11,31,58,0.2)]"
                                title="MySQL"
                            >
                                <img
                                    src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original-wordmark.svg"
                                    alt="MySQL"
                                    class="max-h-[1.5rem] w-auto max-w-full object-contain"
                                    loading="lazy"
                                />
                            </div>
                            <div
                                class="flex h-[2.9rem] items-center justify-center gap-1 rounded-xl border border-white bg-white p-[0.3rem] text-[0.55rem] font-bold text-[#4b5563] shadow-[0_6px_16px_rgba(11,31,58,0.12)] transition-[transform,box-shadow] duration-200 hover:-translate-y-1 hover:shadow-[0_12px_22px_rgba(11,31,58,0.2)]"
                                title="REST API"
                            >
                                <PublicIcon name="server" class="h-[0.85rem] w-[0.85rem]" />
                                <span>REST API</span>
                            </div>
                            <div
                                class="flex h-[2.9rem] items-center justify-center gap-1 rounded-xl border border-white bg-white p-[0.3rem] text-[0.55rem] font-bold text-[#4b5563] shadow-[0_6px_16px_rgba(11,31,58,0.12)] transition-[transform,box-shadow] duration-200 hover:-translate-y-1 hover:shadow-[0_12px_22px_rgba(11,31,58,0.2)]"
                                title="AWS"
                            >
                                <img
                                    src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/amazonwebservices/amazonwebservices-plain-wordmark.svg"
                                    alt="AWS"
                                    class="max-h-[1.35rem] w-auto max-w-full object-contain"
                                    loading="lazy"
                                />
                            </div>
                            <div
                                class="flex h-[2.9rem] items-center justify-center gap-1 rounded-xl border border-white bg-white p-[0.3rem] text-[0.55rem] font-bold text-[#4b5563] shadow-[0_6px_16px_rgba(11,31,58,0.12)] transition-[transform,box-shadow] duration-200 hover:-translate-y-1 hover:shadow-[0_12px_22px_rgba(11,31,58,0.2)]"
                                title="Git"
                            >
                                <img
                                    src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/git/git-original-wordmark.svg"
                                    alt="Git"
                                    class="max-h-[1.5rem] w-auto max-w-full object-contain"
                                    loading="lazy"
                                />
                            </div>
                        </div>

                        <p class="mb-[0.65rem] mt-[1.4rem] text-center text-[0.68rem] font-medium text-[#6b7280]">
                            Other Frameworks &amp; Tools
                        </p>
                        <div class="flex flex-col gap-[0.4rem]">
                            <div class="grid grid-cols-3 gap-[0.4rem]">
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/typescript/typescript-original.svg"
                                        alt=""
                                        class="h-[0.95rem] w-[0.95rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span>TypeScript</span>
                                </span>
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/javascript/javascript-original.svg"
                                        alt=""
                                        class="h-[0.95rem] w-[0.95rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span>JavaScript</span>
                                </span>
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/bootstrap/bootstrap-original.svg"
                                        alt=""
                                        class="h-[0.95rem] w-[0.95rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span>Bootstrap</span>
                                </span>
                            </div>
                            <div class="grid grid-cols-2 justify-center gap-[0.4rem] sm:grid-cols-4 lg:grid-cols-2 xl:grid-cols-4">
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/express/express-original-wordmark.svg"
                                        alt=""
                                        class="h-[0.95rem] w-[0.95rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span>Express</span>
                                </span>
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/nodejs/nodejs-original.svg"
                                        alt=""
                                        class="h-[0.95rem] w-[0.95rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span>Node.js</span>
                                </span>
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <PublicIcon name="database" class="h-[0.9rem] w-[0.9rem] text-[#6b7280]" />
                                    <span>SQL</span>
                                </span>
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/python/python-original.svg"
                                        alt=""
                                        class="h-[0.95rem] w-[0.95rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span>Python</span>
                                </span>
                            </div>
                            <div class="grid grid-cols-3 gap-[0.4rem]">
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/github/github-original.svg"
                                        alt=""
                                        class="h-[0.95rem] w-[0.95rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span>GitHub</span>
                                </span>
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/vuejs/vuejs-original.svg"
                                        alt=""
                                        class="h-[0.95rem] w-[0.95rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span>Vue.js</span>
                                </span>
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/redux/redux-original.svg"
                                        alt=""
                                        class="h-[0.95rem] w-[0.95rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span>Redux</span>
                                </span>
                            </div>
                            <div class="grid grid-cols-3 gap-[0.4rem]">
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/composer/composer-original.svg"
                                        alt=""
                                        class="h-[0.95rem] w-[0.95rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span>Composer</span>
                                </span>
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/npm/npm-original-wordmark.svg"
                                        alt="npm"
                                        class="h-[0.95rem] w-[0.95rem] object-contain"
                                        loading="lazy"
                                    />
                                </span>
                                <span
                                    class="inline-flex min-h-[1.95rem] items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-[#eef2f5] bg-white px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#1f2937] shadow-[0_4px_12px_rgba(11,31,58,0.1)] transition-[transform,box-shadow,color,border-color] duration-200 hover:-translate-y-0.5 hover:border-[#0f766e]/30 hover:text-[#0f766e] hover:shadow-[0_8px_16px_rgba(15,118,110,0.14)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                >
                                    <img
                                        src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/docker/docker-original.svg"
                                        alt=""
                                        class="h-[0.95rem] w-[0.95rem] object-contain"
                                        loading="lazy"
                                    />
                                    <span>Docker</span>
                                </span>
                            </div>
                        </div>
                        </div>
                    </div>
                </aside>
            </div>
        </section>

        <!-- ================================================================
             02. ABOUT
             ================================================================ -->
        <section
            id="about"
            class="relative py-[clamp(3.25rem,6.5vw,5.5rem)] text-[#3d4856] [background-color:#f4f9f9] [background-image:linear-gradient(rgba(15,118,110,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(15,118,110,0.05)_1px,transparent_1px)] [background-size:56px_56px]"
        >
            <div class="mx-auto w-full max-w-[1180px] px-[clamp(1rem,4vw,2rem)]">
                <header class="mb-[clamp(1.75rem,3.5vw,2.75rem)] max-w-[46rem]" data-aos="fade-up">
                    <p
                        class="mb-[0.9rem] flex items-center gap-[0.6rem] text-[0.68rem] font-bold uppercase tracking-[0.14em] text-[#0f766e]"
                    >
                        <span class="h-px w-[1.6rem] bg-current" aria-hidden="true" />
                        01 — About me
                    </p>
                    <h2
                        class="m-0 text-[clamp(1.7rem,3.1vw,2.35rem)] font-extrabold leading-[1.12] tracking-[-0.03em] text-[#0b1f3a] max-[639px]:tracking-[-0.02em]"
                    >
                        Engineering scalable systems with
                        <span class="text-[#0f766e]">precision &amp; speed</span>
                    </h2>
                    <p class="mt-[0.9rem] text-[clamp(0.9rem,1.1vw,0.98rem)] leading-[1.65] text-[#6b7684]">
                        Full-Stack Laravel Developer at SmartAi Soft, Lahore — turning complex
                        fintech, SaaS, and business requirements into secure, high-performance
                        applications.
                    </p>
                </header>

                <div class="grid items-start gap-5 lg:grid-cols-3">
                    <article
                        class="group relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[clamp(1.1rem,2vw,1.5rem)] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)] lg:col-span-2"
                        data-aos="fade-up"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <h3 class="m-0 text-[1rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]">
                            Hubdar Ali — Profile Overview
                        </h3>
                        <p class="mt-[0.85rem] text-[0.9rem] leading-[1.65]">
                            I'm Hubdar Ali, a Senior PHP Laravel Developer based in Lahore,
                            Pakistan with 3+ years of hands-on experience (since March 2023)
                            building production PHP/Laravel applications, RESTful APIs, and
                            responsive user interfaces.
                        </p>
                        <p class="mt-[0.85rem] text-[0.9rem] leading-[1.65]">
                            Currently at <strong class="text-[#0b1f3a]">SmartAi Soft, Lahore</strong>,
                            I engineer mission-critical applications including the
                            <strong class="text-[#0b1f3a]">Agency Banking App</strong> (Laravel 12,
                            React Native) and <strong class="text-[#0b1f3a]">Instivio</strong>, a
                            multi-tenant SaaS institute management system spanning 20+ modules.
                            Across 10+ live client deployments, I have achieved up to
                            <strong class="text-[#0b1f3a]">95% performance improvements</strong> via
                            query optimization and handled deployments across AWS (EC2, S3, RDS),
                            Hostinger, GoDaddy, and Render.
                        </p>

                        <h4
                            class="mt-[1.5rem] border-t border-[#e2eaec] pt-[1.1rem] text-[0.7rem] font-bold uppercase tracking-[0.1em] text-[#6b7684]"
                        >
                            Professional focus &amp; goals
                        </h4>
                        <ul class="mt-[0.9rem] grid list-none gap-[0.6rem] p-0">
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon
                                    name="check"
                                    class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]"
                                />
                                <span>Architect high-concurrency financial backends and secure fintech architectures.</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon
                                    name="check"
                                    class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]"
                                />
                                <span>Deliver scalable multi-tenant SaaS systems with zero-downtime database schemas.</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon
                                    name="check"
                                    class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]"
                                />
                                <span>Achieve peak database performance through advanced query indexing and caching.</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon
                                    name="check"
                                    class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]"
                                />
                                <span>Collaborate effectively with frontend developers, designers, and project managers using Git workflows.</span>
                            </li>
                        </ul>

                        <h4
                            class="mt-[1.5rem] border-t border-[#e2eaec] pt-[1.1rem] text-[0.7rem] font-bold uppercase tracking-[0.1em] text-[#6b7684]"
                        >
                            Specializations &amp; interests
                        </h4>
                        <div class="mt-[0.85rem] flex flex-wrap gap-2">
                            <span
                                class="inline-flex items-center rounded-full border border-[#e2eaec] bg-white px-[0.8rem] py-[0.38rem] text-[0.74rem] font-semibold leading-[1.3] text-[#0b1f3a] transition-[border-color,background-color,color] duration-200 hover:border-[rgba(15,118,110,0.4)] hover:bg-[#e3f3f0] hover:text-[#0b5b55]"
                            >
                                Fintech &amp; Digital Banking Systems
                            </span>
                            <span
                                class="inline-flex items-center rounded-full border border-[#e2eaec] bg-white px-[0.8rem] py-[0.38rem] text-[0.74rem] font-semibold leading-[1.3] text-[#0b1f3a] transition-[border-color,background-color,color] duration-200 hover:border-[rgba(15,118,110,0.4)] hover:bg-[#e3f3f0] hover:text-[#0b5b55]"
                            >
                                Multi-Tenant SaaS Architecture
                            </span>
                            <span
                                class="inline-flex items-center rounded-full border border-[#e2eaec] bg-white px-[0.8rem] py-[0.38rem] text-[0.74rem] font-semibold leading-[1.3] text-[#0b1f3a] transition-[border-color,background-color,color] duration-200 hover:border-[rgba(15,118,110,0.4)] hover:bg-[#e3f3f0] hover:text-[#0b5b55]"
                            >
                                AWS Cloud Deployments (EC2, S3, RDS)
                            </span>
                            <span
                                class="inline-flex items-center rounded-full border border-[#e2eaec] bg-white px-[0.8rem] py-[0.38rem] text-[0.74rem] font-semibold leading-[1.3] text-[#0b1f3a] transition-[border-color,background-color,color] duration-200 hover:border-[rgba(15,118,110,0.4)] hover:bg-[#e3f3f0] hover:text-[#0b5b55]"
                            >
                                Database Query Optimization (Up to 95% Speedup)
                            </span>
                            <span
                                class="inline-flex items-center rounded-full border border-[#e2eaec] bg-white px-[0.8rem] py-[0.38rem] text-[0.74rem] font-semibold leading-[1.3] text-[#0b1f3a] transition-[border-color,background-color,color] duration-200 hover:border-[rgba(15,118,110,0.4)] hover:bg-[#e3f3f0] hover:text-[#0b5b55]"
                            >
                                REST APIs &amp; JWT/OAuth Security
                            </span>
                            <span
                                class="inline-flex items-center rounded-full border border-[#e2eaec] bg-white px-[0.8rem] py-[0.38rem] text-[0.74rem] font-semibold leading-[1.3] text-[#0b1f3a] transition-[border-color,background-color,color] duration-200 hover:border-[rgba(15,118,110,0.4)] hover:bg-[#e3f3f0] hover:text-[#0b5b55]"
                            >
                                Laravel 12 Ecosystem
                            </span>
                        </div>
                    </article>

                    <aside class="grid gap-4 lg:col-span-1" data-aos="fade-up" data-aos-delay="80">
                        <div
                            class="relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[clamp(1.1rem,2vw,1.5rem)] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        >
                            <h3 class="m-0 text-[1rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]">
                                Career Snapshot
                            </h3>
                            <p class="mt-[0.35rem] text-[0.8rem] text-[#6b7684]">
                                Official profile summary, availability, and background.
                            </p>
                            <dl class="mt-[0.9rem]">
                                <div
                                    class="flex items-start justify-between gap-4 border-t border-[#e2eaec] py-[0.7rem] max-[639px]:flex-col max-[639px]:gap-[0.2rem]"
                                >
                                    <dt class="flex-none pt-[0.15rem] text-[0.66rem] font-semibold uppercase tracking-[0.08em] text-[#6b7684]">
                                        Full Name
                                    </dt>
                                    <dd class="m-0 text-right text-[0.82rem] font-bold text-[#0b1f3a] max-[639px]:text-left">
                                        Hubdar Ali
                                    </dd>
                                </div>
                                <div
                                    class="flex items-start justify-between gap-4 border-t border-[#e2eaec] py-[0.7rem] max-[639px]:flex-col max-[639px]:gap-[0.2rem]"
                                >
                                    <dt class="flex-none pt-[0.15rem] text-[0.66rem] font-semibold uppercase tracking-[0.08em] text-[#6b7684]">
                                        Proposed Role
                                    </dt>
                                    <dd class="m-0 text-right text-[0.82rem] font-bold text-[#0b1f3a] max-[639px]:text-left">
                                        Senior PHP Laravel Developer
                                    </dd>
                                </div>
                                <div
                                    class="flex items-start justify-between gap-4 border-t border-[#e2eaec] py-[0.7rem] max-[639px]:flex-col max-[639px]:gap-[0.2rem]"
                                >
                                    <dt class="flex-none pt-[0.15rem] text-[0.66rem] font-semibold uppercase tracking-[0.08em] text-[#6b7684]">
                                        Current Employer
                                    </dt>
                                    <dd class="m-0 text-right text-[0.82rem] font-bold text-[#0b1f3a] max-[639px]:text-left">
                                        SmartAi Soft, Lahore (Since Nov 2024)
                                    </dd>
                                </div>
                                <div
                                    class="flex items-start justify-between gap-4 border-t border-[#e2eaec] py-[0.7rem] max-[639px]:flex-col max-[639px]:gap-[0.2rem]"
                                >
                                    <dt class="flex-none pt-[0.15rem] text-[0.66rem] font-semibold uppercase tracking-[0.08em] text-[#6b7684]">
                                        Experience
                                    </dt>
                                    <dd class="m-0 text-right text-[0.82rem] font-bold text-[#0b1f3a] max-[639px]:text-left">
                                        3+ years (Since Mar 2023)
                                    </dd>
                                </div>
                                <div
                                    class="flex items-start justify-between gap-4 border-t border-[#e2eaec] py-[0.7rem] max-[639px]:flex-col max-[639px]:gap-[0.2rem]"
                                >
                                    <dt class="flex-none pt-[0.15rem] text-[0.66rem] font-semibold uppercase tracking-[0.08em] text-[#6b7684]">
                                        Languages
                                    </dt>
                                    <dd class="m-0 text-right text-[0.82rem] font-bold text-[#0b1f3a] max-[639px]:text-left">
                                        English, Urdu
                                    </dd>
                                </div>
                                <div
                                    class="flex items-start justify-between gap-4 border-t border-[#e2eaec] py-[0.7rem] max-[639px]:flex-col max-[639px]:gap-[0.2rem]"
                                >
                                    <dt class="flex-none pt-[0.15rem] text-[0.66rem] font-semibold uppercase tracking-[0.08em] text-[#6b7684]">
                                        Location
                                    </dt>
                                    <dd class="m-0 text-right text-[0.82rem] font-bold text-[#0b1f3a] max-[639px]:text-left">
                                        Lahore, Pakistan
                                    </dd>
                                </div>
                                <div
                                    class="flex items-start justify-between gap-4 border-t border-[#e2eaec] py-[0.7rem] max-[639px]:flex-col max-[639px]:gap-[0.2rem]"
                                >
                                    <dt class="flex-none pt-[0.15rem] text-[0.66rem] font-semibold uppercase tracking-[0.08em] text-[#6b7684]">
                                        Availability
                                    </dt>
                                    <dd class="m-0 text-right text-[0.82rem] font-bold text-[#0b1f3a] max-[639px]:text-left">
                                        Available for Full-Time Roles &amp; Core Team Assignments
                                    </dd>
                                </div>
                            </dl>
                            <div class="mt-[0.9rem] grid grid-cols-3 gap-[0.6rem] max-[380px]:grid-cols-1">
                                <div class="rounded-[0.6rem] border border-[#e2eaec] bg-[#f6fafa] px-[0.4rem] py-[0.7rem] text-center">
                                    <strong class="block text-[1.15rem] font-extrabold leading-[1.2] text-[#0b1f3a]">3+</strong>
                                    <span class="text-[0.6rem] font-semibold uppercase tracking-[0.08em] text-[#6b7684]">Years</span>
                                </div>
                                <div class="rounded-[0.6rem] border border-[#e2eaec] bg-[#f6fafa] px-[0.4rem] py-[0.7rem] text-center">
                                    <strong class="block text-[1.15rem] font-extrabold leading-[1.2] text-[#0b1f3a]">10+</strong>
                                    <span class="text-[0.6rem] font-semibold uppercase tracking-[0.08em] text-[#6b7684]">Live Projects</span>
                                </div>
                                <div class="rounded-[0.6rem] border border-[#e2eaec] bg-[#f6fafa] px-[0.4rem] py-[0.7rem] text-center">
                                    <strong class="block text-[1.15rem] font-extrabold leading-[1.2] text-[#0b1f3a]">95%</strong>
                                    <span class="text-[0.6rem] font-semibold uppercase tracking-[0.08em] text-[#6b7684]">Speed Gain</span>
                                </div>
                            </div>
                        </div>

                        <div
                            class="relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[clamp(1.1rem,2vw,1.5rem)] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        >
                            <h3 class="m-0 text-[1rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]">
                                Collaboration &amp; Delivery
                            </h3>
                            <ul class="mt-3 grid list-none gap-2 p-0">
                                <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                    <PublicIcon
                                        name="check"
                                        class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]"
                                    />
                                    <span>Daily Git &amp; GitHub collaboration with frontend devs, designers &amp; PMs</span>
                                </li>
                                <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                    <PublicIcon
                                        name="check"
                                        class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]"
                                    />
                                    <span>Security-first API design with JWT, OAuth &amp; role permissions</span>
                                </li>
                                <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                    <PublicIcon
                                        name="check"
                                        class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]"
                                    />
                                    <span>Full deployment ownership on AWS, Hostinger, GoDaddy &amp; Render</span>
                                </li>
                            </ul>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <!-- ================================================================
             03. SKILLS
             ================================================================ -->
        <section
            id="skills"
            class="relative py-[clamp(3.25rem,6.5vw,5.5rem)] text-[#3d4856] [background-color:#f4f9f9] [background-image:linear-gradient(rgba(15,118,110,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(15,118,110,0.05)_1px,transparent_1px)] [background-size:56px_56px]"
            :class="{ 'skills-visible': skillsInView }"
        >
            <div class="mx-auto w-full max-w-[1180px] px-[clamp(1rem,4vw,2rem)]">
                <header class="mb-[clamp(1.75rem,3.5vw,2.75rem)] max-w-[46rem]" data-aos="fade-up">
                    <p
                        class="mb-[0.9rem] flex items-center gap-[0.6rem] text-[0.68rem] font-bold uppercase tracking-[0.14em] text-[#0f766e]"
                    >
                        <span class="h-px w-[1.6rem] bg-current" aria-hidden="true" />
                        02 — Skills &amp; technologies
                    </p>
                    <h2
                        class="m-0 text-[clamp(1.7rem,3.1vw,2.35rem)] font-extrabold leading-[1.12] tracking-[-0.03em] text-[#0b1f3a] max-[639px]:tracking-[-0.02em]"
                    >
                        The stack I use to
                        <span class="text-[#0f766e]">ship production systems</span>
                    </h2>
                    <p class="mt-[0.9rem] text-[clamp(0.9rem,1.1vw,0.98rem)] leading-[1.65] text-[#6b7684]">
                        A battle-tested toolkit spanning backend PHP/Laravel engineering,
                        database query tuning, modern frontend interfaces, and AWS cloud
                        deployments.
                    </p>
                </header>

                <div class="grid auto-rows-fr grid-cols-1 items-stretch gap-4 sm:grid-cols-2 min-[1200px]:grid-cols-4">
                    <article
                        class="group relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[1.1rem] pb-[1.25rem] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <div class="mb-[1.1rem] flex items-start gap-[0.7rem]">
                            <span
                                class="inline-flex h-[2.4rem] w-[2.4rem] flex-none items-center justify-center rounded-[0.6rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                            >
                                <PublicIcon name="server" class="h-[1.1rem] w-[1.1rem]" />
                            </span>
                            <div>
                                <h3 class="m-0 text-[0.92rem] font-extrabold leading-[1.25] text-[#0b1f3a]">
                                    Backend Engineering
                                </h3>
                                <p class="mt-[0.2rem] text-[0.68rem] leading-[1.4] text-[#6b7684]">
                                    Laravel, API development &amp; application security
                                </p>
                            </div>
                        </div>

                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Laravel Service Container &amp; Providers</span>
                                <span class="flex-none font-medium text-[#6b7684]">96%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 96%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Design Patterns &amp; SOLID Principles</span>
                                <span class="flex-none font-medium text-[#6b7684]">95%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 95%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Laravel Queues, Jobs &amp; Task Scheduling</span>
                                <span class="flex-none font-medium text-[#6b7684]">94%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 94%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Event-Driven Architecture &amp; Listeners</span>
                                <span class="flex-none font-medium text-[#6b7684]">93%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 93%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Microservices &amp; Scalable Backend Systems</span>
                                <span class="flex-none font-medium text-[#6b7684]">92%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 92%" />
                            </div>
                        </div>
                    </article>

                    <article
                        class="group relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[1.1rem] pb-[1.25rem] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="70"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <div class="mb-[1.1rem] flex items-start gap-[0.7rem]">
                            <span
                                class="inline-flex h-[2.4rem] w-[2.4rem] flex-none items-center justify-center rounded-[0.6rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                            >
                                <PublicIcon name="database" class="h-[1.1rem] w-[1.1rem]" />
                            </span>
                            <div>
                                <h3 class="m-0 text-[0.92rem] font-extrabold leading-[1.25] text-[#0b1f3a]">
                                    Database Engineering
                                </h3>
                                <p class="mt-[0.2rem] text-[0.68rem] leading-[1.4] text-[#6b7684]">
                                    Database architecture, optimization &amp; performance
                                </p>
                            </div>
                        </div>

                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>MySQL Database Architecture &amp; Modeling</span>
                                <span class="flex-none font-medium text-[#6b7684]">96%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 96%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Advanced Eloquent ORM &amp; Query Builder</span>
                                <span class="flex-none font-medium text-[#6b7684]">97%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 97%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Complex SQL Queries &amp; Optimization</span>
                                <span class="flex-none font-medium text-[#6b7684]">95%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 95%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Database Indexing &amp; Query Profiling</span>
                                <span class="flex-none font-medium text-[#6b7684]">94%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 94%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Migrations, Seeders &amp; Data Integrity</span>
                                <span class="flex-none font-medium text-[#6b7684]">96%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 96%" />
                            </div>
                        </div>
                    </article>

                    <article
                        class="group relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[1.1rem] pb-[1.25rem] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="140"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <div class="mb-[1.1rem] flex items-start gap-[0.7rem]">
                            <span
                                class="inline-flex h-[2.4rem] w-[2.4rem] flex-none items-center justify-center rounded-[0.6rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                            >
                                <PublicIcon name="layout" class="h-[1.1rem] w-[1.1rem]" />
                            </span>
                            <div>
                                <h3 class="m-0 text-[0.92rem] font-extrabold leading-[1.25] text-[#0b1f3a]">
                                    Frontend Development
                                </h3>
                                <p class="mt-[0.2rem] text-[0.68rem] leading-[1.4] text-[#6b7684]">
                                    Modern UI, responsive design &amp; user experiences
                                </p>
                            </div>
                        </div>

                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>JavaScript</span>
                                <span class="flex-none font-medium text-[#6b7684]">90%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 90%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>React Js</span>
                                <span class="flex-none font-medium text-[#6b7684]">88%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 88%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Bootstrap 5</span>
                                <span class="flex-none font-medium text-[#6b7684]">94%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 94%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Tailwind CSS</span>
                                <span class="flex-none font-medium text-[#6b7684]">90%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 90%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Vue.js &amp; Inertia.js</span>
                                <span class="flex-none font-medium text-[#6b7684]">88%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 88%" />
                            </div>
                        </div>
                    </article>

                    <article
                        class="group relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[1.1rem] pb-[1.25rem] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="210"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <div class="mb-[1.1rem] flex items-start gap-[0.7rem]">
                            <span
                                class="inline-flex h-[2.4rem] w-[2.4rem] flex-none items-center justify-center rounded-[0.6rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                            >
                                <PublicIcon name="cloud" class="h-[1.1rem] w-[1.1rem]" />
                            </span>
                            <div>
                                <h3 class="m-0 text-[0.92rem] font-extrabold leading-[1.25] text-[#0b1f3a]">
                                    Cloud &amp; DevOps Engineering
                                </h3>
                                <p class="mt-[0.2rem] text-[0.68rem] leading-[1.4] text-[#6b7684]">
                                    AWS infrastructure, server management &amp; deployment
                                </p>
                            </div>
                        </div>

                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>AWS (EC2, S3, RDS)</span>
                                <span class="flex-none font-medium text-[#6b7684]">88%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 88%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Git &amp; GitHub Collaboration</span>
                                <span class="flex-none font-medium text-[#6b7684]">94%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 94%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Deployment (Hostinger, GoDaddy, Render)</span>
                                <span class="flex-none font-medium text-[#6b7684]">92%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 92%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Linux &amp; Server Management</span>
                                <span class="flex-none font-medium text-[#6b7684]">85%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 85%" />
                            </div>
                        </div>
                        <div class="mt-[0.85rem]">
                            <div class="flex justify-between gap-[0.6rem] text-[0.74rem] font-semibold leading-[1.35] text-[#0b1f3a]">
                                <span>Production Deployment &amp; Maintenance</span>
                                <span class="flex-none font-medium text-[#6b7684]">90%</span>
                            </div>
                            <div class="mt-[0.4rem] h-[5px] overflow-hidden rounded-full bg-[#e3edee]">
                                <span class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-[#0b5b55] to-[#1f9c90] transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]" style="--lv: 90%" />
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================================================================
             04. PROJECTS
             ================================================================ -->
        <section
            id="projects"
            class="relative py-[clamp(3.25rem,6.5vw,5.5rem)] text-[#3d4856] [background-color:#f4f9f9] [background-image:linear-gradient(rgba(15,118,110,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(15,118,110,0.05)_1px,transparent_1px)] [background-size:56px_56px]"
        >
            <div class="mx-auto w-full max-w-[1180px] px-[clamp(1rem,4vw,2rem)]">
                <header
                    class="mx-auto mb-[clamp(1.75rem,3.5vw,2.75rem)] max-w-[46rem] text-center"
                    data-aos="fade-up"
                >
                    <p
                        class="mb-[0.9rem] flex items-center justify-center gap-[0.6rem] text-[0.68rem] font-bold uppercase tracking-[0.14em] text-[#0f766e]"
                    >
                        <span class="h-px w-[1.6rem] bg-current" aria-hidden="true" />
                        03 — Selected projects
                    </p>
                    <h2
                        class="m-0 text-[clamp(1.7rem,3.1vw,2.35rem)] font-extrabold leading-[1.12] tracking-[-0.03em] text-[#0b1f3a] max-[639px]:tracking-[-0.02em]"
                    >
                        Live platforms &amp;
                        <span class="text-[#0f766e]">enterprise systems</span>
                    </h2>
                    <p class="mt-[0.9rem] text-[clamp(0.9rem,1.1vw,0.98rem)] leading-[1.65] text-[#6b7684]">
                        Over 10+ delivered client applications, fintech banking backends, and
                        multi-tenant SaaS systems across education, healthcare, and services.
                    </p>
                </header>

                <div class="mb-7 flex flex-wrap justify-center gap-2" data-aos="fade-up">
                    <button
                        type="button"
                        class="cursor-pointer rounded-full border border-[#e2eaec] bg-white px-4 py-[0.4rem] text-[0.76rem] font-semibold text-[#3d4856] transition-all duration-200 hover:border-[rgba(15,118,110,0.45)] hover:text-[#0f766e] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(15,118,110,0.4)]"
                        :class="activeFilter === 'All' ? 'border-[#0f766e] bg-[#0f766e] text-white shadow-[0_6px_14px_rgba(15,118,110,0.25)]' : ''"
                        @click="activeFilter = 'All'"
                    >
                        All
                    </button>
                    <button
                        type="button"
                        class="cursor-pointer rounded-full border border-[#e2eaec] bg-white px-4 py-[0.4rem] text-[0.76rem] font-semibold text-[#3d4856] transition-all duration-200 hover:border-[rgba(15,118,110,0.45)] hover:text-[#0f766e] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(15,118,110,0.4)]"
                        :class="activeFilter === 'Laravel' ? 'border-[#0f766e] bg-[#0f766e] text-white shadow-[0_6px_14px_rgba(15,118,110,0.25)]' : ''"
                        @click="activeFilter = 'Laravel'"
                    >
                        Laravel
                    </button>
                    <button
                        type="button"
                        class="cursor-pointer rounded-full border border-[#e2eaec] bg-white px-4 py-[0.4rem] text-[0.76rem] font-semibold text-[#3d4856] transition-all duration-200 hover:border-[rgba(15,118,110,0.45)] hover:text-[#0f766e] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(15,118,110,0.4)]"
                        :class="activeFilter === 'Full-Stack' ? 'border-[#0f766e] bg-[#0f766e] text-white shadow-[0_6px_14px_rgba(15,118,110,0.25)]' : ''"
                        @click="activeFilter = 'Full-Stack'"
                    >
                        Full-Stack
                    </button>
                    <button
                        type="button"
                        class="cursor-pointer rounded-full border border-[#e2eaec] bg-white px-4 py-[0.4rem] text-[0.76rem] font-semibold text-[#3d4856] transition-all duration-200 hover:border-[rgba(15,118,110,0.45)] hover:text-[#0f766e] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(15,118,110,0.4)]"
                        :class="activeFilter === 'REST API' ? 'border-[#0f766e] bg-[#0f766e] text-white shadow-[0_6px_14px_rgba(15,118,110,0.25)]' : ''"
                        @click="activeFilter = 'REST API'"
                    >
                        REST API
                    </button>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-show="activeFilter === 'All' || activeFilter === 'REST API'"
                        class="flex flex-col overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-1 hover:border-[rgba(15,118,110,0.35)] hover:shadow-[0_22px_44px_rgba(11,31,58,0.14)]"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <div
                            class="relative flex h-[clamp(9rem,13vw,10.5rem)] items-end justify-center overflow-hidden pt-[1.9rem] [background-image:linear-gradient(135deg,#0f766e_0%,#0b5b55_100%)]"
                        >
                            <span
                                aria-hidden="true"
                                class="absolute -bottom-[45%] -right-[18%] aspect-square w-[75%] rounded-full bg-white/[0.08]"
                            />
                            <div
                                class="relative w-[min(58%,15rem)] overflow-hidden rounded-t-lg bg-white shadow-[0_-4px_24px_rgba(0,0,0,0.18)]"
                                aria-hidden="true"
                            >
                                <div class="flex gap-1 bg-[#f3f5f8] px-2 py-[6px]">
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#f0716b]" />
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#f5c04f]" />
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#55c96f]" />
                                </div>
                                <div class="grid h-[5.2rem] grid-cols-[22%_1fr]">
                                    <div class="grid content-start gap-[5px] bg-[#1b2638] px-[6px] py-2">
                                        <b class="h-1 rounded-[2px] bg-[#2dbfae]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                    </div>
                                    <div class="p-2">
                                        <div class="grid grid-cols-3 gap-[5px]">
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                        </div>
                                        <div class="mt-2 flex h-[26px] items-end gap-1">
                                            <b class="h-[35%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[55%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[45%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[75%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[60%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[95%] flex-1 rounded-t-[2px] bg-[#1f9c90]" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span
                                class="absolute left-3 top-3 rounded-full bg-[rgba(7,21,40,0.5)] px-[0.6rem] py-1 text-[0.6rem] font-bold uppercase tracking-[0.1em] text-white backdrop-blur-[4px]"
                            >
                                REST API
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col px-[1.2rem] pb-4 pt-[1.1rem]">
                            <h3 class="m-0 text-[0.95rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0b1f3a]">
                                Agency Banking App (JazzCash / Easypaisa Scale)
                            </h3>
                            <p class="mt-[0.55rem] text-[0.78rem] leading-[1.6] text-[#6b7684]">
                                Digital banking system engineered with Laravel 12 and React Native
                                integration. Delivers real-time financial transactions, agent
                                commission management, automated settlements, full ledger
                                transaction history, and strict multi-tier role-based permissions.
                            </p>
                            <div class="mt-[0.85rem] flex flex-wrap gap-[0.35rem]">
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Laravel 12</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">React Native</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">REST API</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">JWT &amp; OAuth</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">MySQL</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">RBAC</span>
                            </div>
                            <div class="mt-4 flex gap-[1.1rem] border-t border-[#e2eaec] pt-[0.9rem]">
                                <a
                                    href="https://example.com/agency-banking"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-[0.35rem] text-[0.72rem] font-semibold text-[#0b1f3a] no-underline transition-colors duration-200 hover:text-[#0f766e]"
                                >
                                    <PublicIcon name="external" class="h-[0.85rem] w-[0.85rem]" />
                                    Live demo
                                </a>
                                <a
                                    href="https://github.com/hubdaraligopang"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-[0.35rem] text-[0.72rem] font-semibold text-[#0b1f3a] no-underline transition-colors duration-200 hover:text-[#0f766e]"
                                >
                                    <PublicIcon name="github" class="h-[0.85rem] w-[0.85rem]" />
                                    GitHub
                                </a>
                            </div>
                        </div>
                    </article>

                    <article
                        v-show="activeFilter === 'All' || activeFilter === 'Laravel'"
                        class="flex flex-col overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-1 hover:border-[rgba(15,118,110,0.35)] hover:shadow-[0_22px_44px_rgba(11,31,58,0.14)]"
                        data-aos="fade-up"
                        data-aos-delay="70"
                    >
                        <div
                            class="relative flex h-[clamp(9rem,13vw,10.5rem)] items-end justify-center overflow-hidden pt-[1.9rem] [background-image:linear-gradient(135deg,#14305a_0%,#0b1f3a_100%)]"
                        >
                            <span
                                aria-hidden="true"
                                class="absolute -bottom-[45%] -right-[18%] aspect-square w-[75%] rounded-full bg-white/[0.08]"
                            />
                            <div
                                class="relative w-[min(58%,15rem)] overflow-hidden rounded-t-lg bg-white shadow-[0_-4px_24px_rgba(0,0,0,0.18)]"
                                aria-hidden="true"
                            >
                                <div class="flex gap-1 bg-[#f3f5f8] px-2 py-[6px]">
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#f0716b]" />
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#f5c04f]" />
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#55c96f]" />
                                </div>
                                <div class="grid h-[5.2rem] grid-cols-[22%_1fr]">
                                    <div class="grid content-start gap-[5px] bg-[#1b2638] px-[6px] py-2">
                                        <b class="h-1 rounded-[2px] bg-[#2dbfae]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                    </div>
                                    <div class="p-2">
                                        <div class="grid grid-cols-3 gap-[5px]">
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                        </div>
                                        <div class="mt-2 flex h-[26px] items-end gap-1">
                                            <b class="h-[35%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[55%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[45%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[75%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[60%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[95%] flex-1 rounded-t-[2px] bg-[#1f9c90]" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span
                                class="absolute left-3 top-3 rounded-full bg-[rgba(7,21,40,0.5)] px-[0.6rem] py-1 text-[0.6rem] font-bold uppercase tracking-[0.1em] text-white backdrop-blur-[4px]"
                            >
                                Laravel
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col px-[1.2rem] pb-4 pt-[1.1rem]">
                            <h3 class="m-0 text-[0.95rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0b1f3a]">
                                Instivio — Multi-Tenant SaaS Institute System
                            </h3>
                            <p class="mt-[0.55rem] text-[0.78rem] leading-[1.6] text-[#6b7684]">
                                Scalable multi-tenant SaaS architecture featuring 20+ integrated
                                modules (attendance, HR, fee billing, exams, administration) with
                                role-based access designed to scale seamlessly across multi-branch
                                educational institutes.
                            </p>
                            <div class="mt-[0.85rem] flex flex-wrap gap-[0.35rem]">
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Laravel</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Multi-Tenant SaaS</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">MySQL</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">20+ Modules</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Bootstrap 5</span>
                            </div>
                            <div class="mt-4 flex gap-[1.1rem] border-t border-[#e2eaec] pt-[0.9rem]">
                                <a
                                    href="https://example.com/instivio"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-[0.35rem] text-[0.72rem] font-semibold text-[#0b1f3a] no-underline transition-colors duration-200 hover:text-[#0f766e]"
                                >
                                    <PublicIcon name="external" class="h-[0.85rem] w-[0.85rem]" />
                                    Live demo
                                </a>
                                <a
                                    href="https://github.com/hubdaraligopang"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-[0.35rem] text-[0.72rem] font-semibold text-[#0b1f3a] no-underline transition-colors duration-200 hover:text-[#0f766e]"
                                >
                                    <PublicIcon name="github" class="h-[0.85rem] w-[0.85rem]" />
                                    GitHub
                                </a>
                            </div>
                        </div>
                    </article>

                    <article
                        v-show="activeFilter === 'All' || activeFilter === 'Full-Stack'"
                        class="flex flex-col overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-1 hover:border-[rgba(15,118,110,0.35)] hover:shadow-[0_22px_44px_rgba(11,31,58,0.14)]"
                        data-aos="fade-up"
                        data-aos-delay="140"
                    >
                        <div
                            class="relative flex h-[clamp(9rem,13vw,10.5rem)] items-end justify-center overflow-hidden pt-[1.9rem] [background-image:linear-gradient(135deg,#0f766e_0%,#0b5b55_100%)]"
                        >
                            <span
                                aria-hidden="true"
                                class="absolute -bottom-[45%] -right-[18%] aspect-square w-[75%] rounded-full bg-white/[0.08]"
                            />
                            <div
                                class="relative w-[min(58%,15rem)] overflow-hidden rounded-t-lg bg-white shadow-[0_-4px_24px_rgba(0,0,0,0.18)]"
                                aria-hidden="true"
                            >
                                <div class="flex gap-1 bg-[#f3f5f8] px-2 py-[6px]">
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#f0716b]" />
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#f5c04f]" />
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#55c96f]" />
                                </div>
                                <div class="grid h-[5.2rem] grid-cols-[22%_1fr]">
                                    <div class="grid content-start gap-[5px] bg-[#1b2638] px-[6px] py-2">
                                        <b class="h-1 rounded-[2px] bg-[#2dbfae]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                    </div>
                                    <div class="p-2">
                                        <div class="grid grid-cols-3 gap-[5px]">
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                        </div>
                                        <div class="mt-2 flex h-[26px] items-end gap-1">
                                            <b class="h-[35%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[55%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[45%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[75%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[60%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[95%] flex-1 rounded-t-[2px] bg-[#1f9c90]" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span
                                class="absolute left-3 top-3 rounded-full bg-[rgba(7,21,40,0.5)] px-[0.6rem] py-1 text-[0.6rem] font-bold uppercase tracking-[0.1em] text-white backdrop-blur-[4px]"
                            >
                                Full-Stack
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col px-[1.2rem] pb-4 pt-[1.1rem]">
                            <h3 class="m-0 text-[0.95rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0b1f3a]">
                                Thinkrill &amp; SmartAI Soft Enterprise Platforms
                            </h3>
                            <p class="mt-[0.55rem] text-[0.78rem] leading-[1.6] text-[#6b7684]">
                                Live commercial web platforms engineered for Thinkrill and SmartAI
                                Soft. Built with clean Laravel backends, optimized MySQL queries (up
                                to 95% speedup), and AWS cloud deployment.
                            </p>
                            <div class="mt-[0.85rem] flex flex-wrap gap-[0.35rem]">
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Laravel</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">PHP</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">MySQL</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">AWS (EC2, S3, RDS)</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">JavaScript</span>
                            </div>
                            <div class="mt-4 flex gap-[1.1rem] border-t border-[#e2eaec] pt-[0.9rem]">
                                <a
                                    href="https://smartaisoft.com"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-[0.35rem] text-[0.72rem] font-semibold text-[#0b1f3a] no-underline transition-colors duration-200 hover:text-[#0f766e]"
                                >
                                    <PublicIcon name="external" class="h-[0.85rem] w-[0.85rem]" />
                                    Live demo
                                </a>
                                <a
                                    href="https://github.com/hubdaraligopang"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-[0.35rem] text-[0.72rem] font-semibold text-[#0b1f3a] no-underline transition-colors duration-200 hover:text-[#0f766e]"
                                >
                                    <PublicIcon name="github" class="h-[0.85rem] w-[0.85rem]" />
                                    GitHub
                                </a>
                            </div>
                        </div>
                    </article>

                    <article
                        v-show="activeFilter === 'All' || activeFilter === 'Full-Stack'"
                        class="flex flex-col overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-1 hover:border-[rgba(15,118,110,0.35)] hover:shadow-[0_22px_44px_rgba(11,31,58,0.14)]"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <div
                            class="relative flex h-[clamp(9rem,13vw,10.5rem)] items-end justify-center overflow-hidden pt-[1.9rem] [background-image:linear-gradient(135deg,#0f766e_0%,#0b5b55_100%)]"
                        >
                            <span
                                aria-hidden="true"
                                class="absolute -bottom-[45%] -right-[18%] aspect-square w-[75%] rounded-full bg-white/[0.08]"
                            />
                            <div
                                class="relative w-[min(58%,15rem)] overflow-hidden rounded-t-lg bg-white shadow-[0_-4px_24px_rgba(0,0,0,0.18)]"
                                aria-hidden="true"
                            >
                                <div class="flex gap-1 bg-[#f3f5f8] px-2 py-[6px]">
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#f0716b]" />
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#f5c04f]" />
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#55c96f]" />
                                </div>
                                <div class="grid h-[5.2rem] grid-cols-[22%_1fr]">
                                    <div class="grid content-start gap-[5px] bg-[#1b2638] px-[6px] py-2">
                                        <b class="h-1 rounded-[2px] bg-[#2dbfae]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                    </div>
                                    <div class="p-2">
                                        <div class="grid grid-cols-3 gap-[5px]">
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                        </div>
                                        <div class="mt-2 flex h-[26px] items-end gap-1">
                                            <b class="h-[35%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[55%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[45%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[75%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[60%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[95%] flex-1 rounded-t-[2px] bg-[#1f9c90]" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span
                                class="absolute left-3 top-3 rounded-full bg-[rgba(7,21,40,0.5)] px-[0.6rem] py-1 text-[0.6rem] font-bold uppercase tracking-[0.1em] text-white backdrop-blur-[4px]"
                            >
                                Full-Stack
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col px-[1.2rem] pb-4 pt-[1.1rem]">
                            <h3 class="m-0 text-[0.95rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0b1f3a]">
                                Queen College of Nursing &amp; Allied Health Sciences (Khairpur)
                            </h3>
                            <p class="mt-[0.55rem] text-[0.78rem] leading-[1.6] text-[#6b7684]">
                                Live institutional academic &amp; clinical portal for Queen College
                                of Nursing in Khairpur, streamlining admissions, clinical schedules,
                                student records, and fee administration.
                            </p>
                            <div class="mt-[0.85rem] flex flex-wrap gap-[0.35rem]">
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Laravel</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">PHP</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">MySQL</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Bootstrap</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Hostinger</span>
                            </div>
                            <div class="mt-4 flex gap-[1.1rem] border-t border-[#e2eaec] pt-[0.9rem]">
                                <a
                                    href="https://example.com/queen-college"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-[0.35rem] text-[0.72rem] font-semibold text-[#0b1f3a] no-underline transition-colors duration-200 hover:text-[#0f766e]"
                                >
                                    <PublicIcon name="external" class="h-[0.85rem] w-[0.85rem]" />
                                    Live demo
                                </a>
                                <a
                                    href="https://github.com/hubdaraligopang"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-[0.35rem] text-[0.72rem] font-semibold text-[#0b1f3a] no-underline transition-colors duration-200 hover:text-[#0f766e]"
                                >
                                    <PublicIcon name="github" class="h-[0.85rem] w-[0.85rem]" />
                                    GitHub
                                </a>
                            </div>
                        </div>
                    </article>

                    <article
                        v-show="activeFilter === 'All' || activeFilter === 'Laravel'"
                        class="flex flex-col overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-1 hover:border-[rgba(15,118,110,0.35)] hover:shadow-[0_22px_44px_rgba(11,31,58,0.14)]"
                        data-aos="fade-up"
                        data-aos-delay="70"
                    >
                        <div
                            class="relative flex h-[clamp(9rem,13vw,10.5rem)] items-end justify-center overflow-hidden pt-[1.9rem] [background-image:linear-gradient(135deg,#14305a_0%,#0b1f3a_100%)]"
                        >
                            <span
                                aria-hidden="true"
                                class="absolute -bottom-[45%] -right-[18%] aspect-square w-[75%] rounded-full bg-white/[0.08]"
                            />
                            <div
                                class="relative w-[min(58%,15rem)] overflow-hidden rounded-t-lg bg-white shadow-[0_-4px_24px_rgba(0,0,0,0.18)]"
                                aria-hidden="true"
                            >
                                <div class="flex gap-1 bg-[#f3f5f8] px-2 py-[6px]">
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#f0716b]" />
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#f5c04f]" />
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#55c96f]" />
                                </div>
                                <div class="grid h-[5.2rem] grid-cols-[22%_1fr]">
                                    <div class="grid content-start gap-[5px] bg-[#1b2638] px-[6px] py-2">
                                        <b class="h-1 rounded-[2px] bg-[#2dbfae]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                    </div>
                                    <div class="p-2">
                                        <div class="grid grid-cols-3 gap-[5px]">
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                        </div>
                                        <div class="mt-2 flex h-[26px] items-end gap-1">
                                            <b class="h-[35%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[55%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[45%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[75%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[60%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[95%] flex-1 rounded-t-[2px] bg-[#1f9c90]" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span
                                class="absolute left-3 top-3 rounded-full bg-[rgba(7,21,40,0.5)] px-[0.6rem] py-1 text-[0.6rem] font-bold uppercase tracking-[0.1em] text-white backdrop-blur-[4px]"
                            >
                                Laravel
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col px-[1.2rem] pb-4 pt-[1.1rem]">
                            <h3 class="m-0 text-[0.95rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0b1f3a]">
                                Faisal Al Fadl &amp; ANZWAY Institutes Portals
                            </h3>
                            <p class="mt-[0.55rem] text-[0.78rem] leading-[1.6] text-[#6b7684]">
                                Custom client web platforms and management portals incorporating
                                payment gateway integrations, secure role permissions, and optimized
                                reporting workflows.
                            </p>
                            <div class="mt-[0.85rem] flex flex-wrap gap-[0.35rem]">
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Laravel</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">REST APIs</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Payment Gateways</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">MySQL</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">GoDaddy</span>
                            </div>
                            <div class="mt-4 flex gap-[1.1rem] border-t border-[#e2eaec] pt-[0.9rem]">
                                <a
                                    href="https://example.com/anzway"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-[0.35rem] text-[0.72rem] font-semibold text-[#0b1f3a] no-underline transition-colors duration-200 hover:text-[#0f766e]"
                                >
                                    <PublicIcon name="external" class="h-[0.85rem] w-[0.85rem]" />
                                    Live demo
                                </a>
                                <a
                                    href="https://github.com/hubdaraligopang"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-[0.35rem] text-[0.72rem] font-semibold text-[#0b1f3a] no-underline transition-colors duration-200 hover:text-[#0f766e]"
                                >
                                    <PublicIcon name="github" class="h-[0.85rem] w-[0.85rem]" />
                                    GitHub
                                </a>
                            </div>
                        </div>
                    </article>

                    <article
                        v-show="activeFilter === 'All' || activeFilter === 'Full-Stack'"
                        class="flex flex-col overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-1 hover:border-[rgba(15,118,110,0.35)] hover:shadow-[0_22px_44px_rgba(11,31,58,0.14)]"
                        data-aos="fade-up"
                        data-aos-delay="140"
                    >
                        <div
                            class="relative flex h-[clamp(9rem,13vw,10.5rem)] items-end justify-center overflow-hidden pt-[1.9rem] [background-image:linear-gradient(135deg,#0f766e_0%,#0b5b55_100%)]"
                        >
                            <span
                                aria-hidden="true"
                                class="absolute -bottom-[45%] -right-[18%] aspect-square w-[75%] rounded-full bg-white/[0.08]"
                            />
                            <div
                                class="relative w-[min(58%,15rem)] overflow-hidden rounded-t-lg bg-white shadow-[0_-4px_24px_rgba(0,0,0,0.18)]"
                                aria-hidden="true"
                            >
                                <div class="flex gap-1 bg-[#f3f5f8] px-2 py-[6px]">
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#f0716b]" />
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#f5c04f]" />
                                    <i class="h-1.5 w-1.5 rounded-full bg-[#55c96f]" />
                                </div>
                                <div class="grid h-[5.2rem] grid-cols-[22%_1fr]">
                                    <div class="grid content-start gap-[5px] bg-[#1b2638] px-[6px] py-2">
                                        <b class="h-1 rounded-[2px] bg-[#2dbfae]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                        <b class="h-1 rounded-[2px] bg-white/[0.35]" />
                                    </div>
                                    <div class="p-2">
                                        <div class="grid grid-cols-3 gap-[5px]">
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                            <b class="h-[14px] rounded-[3px] bg-[#e6f3f1]" />
                                        </div>
                                        <div class="mt-2 flex h-[26px] items-end gap-1">
                                            <b class="h-[35%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[55%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[45%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[75%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[60%] flex-1 rounded-t-[2px] bg-[#8fd1c9]" />
                                            <b class="h-[95%] flex-1 rounded-t-[2px] bg-[#1f9c90]" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span
                                class="absolute left-3 top-3 rounded-full bg-[rgba(7,21,40,0.5)] px-[0.6rem] py-1 text-[0.6rem] font-bold uppercase tracking-[0.1em] text-white backdrop-blur-[4px]"
                            >
                                Full-Stack
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col px-[1.2rem] pb-4 pt-[1.1rem]">
                            <h3 class="m-0 text-[0.95rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0b1f3a]">
                                Bees Daycare &amp; Salamah Integrated Services
                            </h3>
                            <p class="mt-[0.55rem] text-[0.78rem] leading-[1.6] text-[#6b7684]">
                                Production service management &amp; client engagement websites
                                delivered end-to-end from backend architecture and frontend styling
                                to live cloud deployment.
                            </p>
                            <div class="mt-[0.85rem] flex flex-wrap gap-[0.35rem]">
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Laravel</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">MySQL</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Bootstrap 5</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Tailwind CSS</span>
                                <span class="rounded-full border border-[#e2eaec] bg-white px-[0.55rem] py-[0.2rem] text-[0.64rem] font-semibold text-[#3d4856]">Render</span>
                            </div>
                            <div class="mt-4 flex gap-[1.1rem] border-t border-[#e2eaec] pt-[0.9rem]">
                                <a
                                    href="https://example.com/salamah"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-[0.35rem] text-[0.72rem] font-semibold text-[#0b1f3a] no-underline transition-colors duration-200 hover:text-[#0f766e]"
                                >
                                    <PublicIcon name="external" class="h-[0.85rem] w-[0.85rem]" />
                                    Live demo
                                </a>
                                <a
                                    href="https://github.com/hubdaraligopang"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-[0.35rem] text-[0.72rem] font-semibold text-[#0b1f3a] no-underline transition-colors duration-200 hover:text-[#0f766e]"
                                >
                                    <PublicIcon name="github" class="h-[0.85rem] w-[0.85rem]" />
                                    GitHub
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================================================================
             05. EXPERIENCE
             ================================================================ -->
        <section
            id="experience"
            class="relative py-[clamp(3.25rem,6.5vw,5.5rem)] text-[#3d4856] [background-color:#f4f9f9] [background-image:linear-gradient(rgba(15,118,110,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(15,118,110,0.05)_1px,transparent_1px)] [background-size:56px_56px]"
        >
            <div class="mx-auto w-full max-w-[900px] px-[clamp(1rem,4vw,2rem)]">
                <header class="mb-[clamp(1.75rem,3.5vw,2.75rem)] max-w-[46rem]" data-aos="fade-up">
                    <p
                        class="mb-[0.9rem] flex items-center gap-[0.6rem] text-[0.68rem] font-bold uppercase tracking-[0.14em] text-[#0f766e]"
                    >
                        <span class="h-px w-[1.6rem] bg-current" aria-hidden="true" />
                        04 — Work experience
                    </p>
                    <h2
                        class="m-0 text-[clamp(1.7rem,3.1vw,2.35rem)] font-extrabold leading-[1.12] tracking-[-0.03em] text-[#0b1f3a] max-[639px]:tracking-[-0.02em]"
                    >
                        Relevant employment &amp;
                        <span class="text-[#0f766e]">project delivery</span>
                    </h2>
                    <p class="mt-[0.9rem] text-[clamp(0.9rem,1.1vw,0.98rem)] leading-[1.65] text-[#6b7684]">
                        3+ years of continuous Laravel &amp; full-stack engineering since March
                        2023 across fintech systems, multi-tenant SaaS, and live client platforms.
                    </p>
                </header>

                <div class="relative grid gap-[1.1rem] pl-[1.35rem] sm:pl-[1.6rem]">
                    <span
                        aria-hidden="true"
                        class="absolute bottom-[1.2rem] left-[0.3rem] top-[1.2rem] w-0.5 rounded-[2px] bg-gradient-to-b from-[#0f766e] to-[rgba(15,118,110,0.25)]"
                    />

                    <article
                        class="relative rounded-[0.75rem] border border-[#e2eaec] border-l-[3px] border-l-[#0f766e] bg-white px-4 py-4 pb-[1.1rem] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow] duration-[250ms] hover:-translate-y-0.5 hover:shadow-[0_16px_36px_rgba(11,31,58,0.1)] sm:px-[1.3rem] sm:pb-[1.2rem] sm:pt-[1.15rem]"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute -left-[1.58rem] top-[1.3rem] h-[0.62rem] w-[0.62rem] rounded-full bg-[#0f766e] shadow-[0_0_0_4px_#dff0ed] sm:-left-[1.82rem]"
                        />
                        <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-3">
                            <div>
                                <h3 class="m-0 text-[0.98rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]">
                                    Full-Stack Laravel Developer
                                </h3>
                                <p class="mt-[0.2rem] text-[0.8rem] font-bold text-[#0f766e]">
                                    SmartAi Soft, Lahore
                                </p>
                            </div>
                            <span
                                class="inline-flex items-center gap-[0.35rem] whitespace-nowrap rounded-full border border-[#e2eaec] bg-[#f6fafa] px-[0.7rem] py-[0.3rem] text-[0.68rem] font-semibold text-[#3d4856] max-[639px]:order-first"
                            >
                                <PublicIcon name="calendar" class="h-[0.8rem] w-[0.8rem]" />
                                Nov 2024 – Present
                            </span>
                        </div>

                        <ul class="mt-[0.85rem] grid list-none gap-[0.4rem] p-0">
                            <li
                                class="relative pl-[0.9rem] text-[0.78rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.55em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Architect and develop the core Agency Banking App (Laravel 12, React
                                Native backend) providing digital banking features comparable to
                                JazzCash/Easypaisa with commission management, settlements, and
                                ledger history.
                            </li>
                            <li
                                class="relative pl-[0.9rem] text-[0.78rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.55em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Engineered Instivio, a scalable multi-tenant SaaS institute management
                                system with 20+ modules (attendance, HR, fees, exams) and strict
                                role-based access control across multiple branches.
                            </li>
                            <li
                                class="relative pl-[0.9rem] text-[0.78rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.55em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Implement secure RESTful APIs, JWT/OAuth authentication protocols,
                                and rigorous financial security safeguards.
                            </li>
                        </ul>

                        <div class="mt-[0.95rem] flex flex-wrap gap-[0.4rem]">
                            <span class="rounded-full bg-[#e3f3f0] px-[0.6rem] py-1 text-[0.64rem] font-bold text-[#0b5b55]">Built Agency Banking Core Engine</span>
                            <span class="rounded-full bg-[#e3f3f0] px-[0.6rem] py-1 text-[0.64rem] font-bold text-[#0b5b55]">Architected Multi-Tenant SaaS Instivio (20+ Modules)</span>
                            <span class="rounded-full bg-[#e3f3f0] px-[0.6rem] py-1 text-[0.64rem] font-bold text-[#0b5b55]">Laravel 12 &amp; React Native Integration</span>
                        </div>
                    </article>

                    <article
                        class="relative rounded-[0.75rem] border border-[#e2eaec] border-l-[3px] border-l-[#0f766e] bg-white px-4 py-4 pb-[1.1rem] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow] duration-[250ms] hover:-translate-y-0.5 hover:shadow-[0_16px_36px_rgba(11,31,58,0.1)] sm:px-[1.3rem] sm:pb-[1.2rem] sm:pt-[1.15rem]"
                        data-aos="fade-up"
                        data-aos-delay="80"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute -left-[1.58rem] top-[1.3rem] h-[0.62rem] w-[0.62rem] rounded-full bg-[#0f766e] shadow-[0_0_0_4px_#dff0ed] sm:-left-[1.82rem]"
                        />
                        <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-3">
                            <div>
                                <h3 class="m-0 text-[0.98rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]">
                                    Laravel Developer
                                </h3>
                                <p class="mt-[0.2rem] text-[0.8rem] font-bold text-[#0f766e]">
                                    SmartFun Studios
                                </p>
                            </div>
                            <span
                                class="inline-flex items-center gap-[0.35rem] whitespace-nowrap rounded-full border border-[#e2eaec] bg-[#f6fafa] px-[0.7rem] py-[0.3rem] text-[0.68rem] font-semibold text-[#3d4856] max-[639px]:order-first"
                            >
                                <PublicIcon name="calendar" class="h-[0.8rem] w-[0.8rem]" />
                                Mar 2023 – Nov 2024
                            </span>
                        </div>

                        <ul class="mt-[0.85rem] grid list-none gap-[0.4rem] p-0">
                            <li
                                class="relative pl-[0.9rem] text-[0.78rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.55em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Worked on live Laravel and PHP client projects: backend
                                development, database architecture, and client communication.
                            </li>
                            <li
                                class="relative pl-[0.9rem] text-[0.78rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.55em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Delivered custom web applications under rigorous delivery schedules
                                while maintaining clean code standards.
                            </li>
                            <li
                                class="relative pl-[0.9rem] text-[0.78rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.55em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Collaborated with frontend developers and project managers using Git
                                and GitHub workflows.
                            </li>
                        </ul>

                        <div class="mt-[0.95rem] flex flex-wrap gap-[0.4rem]">
                            <span class="rounded-full bg-[#e3f3f0] px-[0.6rem] py-1 text-[0.64rem] font-bold text-[#0b5b55]">Delivered Multiple Live Client Applications</span>
                            <span class="rounded-full bg-[#e3f3f0] px-[0.6rem] py-1 text-[0.64rem] font-bold text-[#0b5b55]">Zero Delivery Delays Across Projects</span>
                            <span class="rounded-full bg-[#e3f3f0] px-[0.6rem] py-1 text-[0.64rem] font-bold text-[#0b5b55]">Solid Foundation in Client-Facing Laravel Architecture</span>
                        </div>
                    </article>

                    <article
                        class="relative rounded-[0.75rem] border border-[#e2eaec] border-l-[3px] border-l-[#0f766e] bg-white px-4 py-4 pb-[1.1rem] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow] duration-[250ms] hover:-translate-y-0.5 hover:shadow-[0_16px_36px_rgba(11,31,58,0.1)] sm:px-[1.3rem] sm:pb-[1.2rem] sm:pt-[1.15rem]"
                        data-aos="fade-up"
                        data-aos-delay="160"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute -left-[1.58rem] top-[1.3rem] h-[0.62rem] w-[0.62rem] rounded-full bg-[#0f766e] shadow-[0_0_0_4px_#dff0ed] sm:-left-[1.82rem]"
                        />
                        <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-3">
                            <div>
                                <h3 class="m-0 text-[0.98rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]">
                                    Full-Stack Laravel Developer (Client Deployments)
                                </h3>
                                <p class="mt-[0.2rem] text-[0.8rem] font-bold text-[#0f766e]">
                                    Various Clients (SmartFun Studios / SmartAi Soft)
                                </p>
                            </div>
                            <span
                                class="inline-flex items-center gap-[0.35rem] whitespace-nowrap rounded-full border border-[#e2eaec] bg-[#f6fafa] px-[0.7rem] py-[0.3rem] text-[0.68rem] font-semibold text-[#3d4856] max-[639px]:order-first"
                            >
                                <PublicIcon name="calendar" class="h-[0.8rem] w-[0.8rem]" />
                                Mar 2023 – Present
                            </span>
                        </div>

                        <ul class="mt-[0.85rem] grid list-none gap-[0.4rem] p-0">
                            <li
                                class="relative pl-[0.9rem] text-[0.78rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.55em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Delivered 10+ live client platforms including Thinkrill, SmartAI Soft,
                                Faisal Al Fadl, ANZWAY Institutes, Queen College of Nursing, Bees
                                Daycare, and Salamah Integrated Services.
                            </li>
                            <li
                                class="relative pl-[0.9rem] text-[0.78rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.55em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Integrated payment gateways and designed reliable REST API endpoints
                                for web and mobile clients.
                            </li>
                            <li
                                class="relative pl-[0.9rem] text-[0.78rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.55em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Optimized slow queries and application bottlenecks, improving
                                application performance by up to 95%.
                            </li>
                            <li
                                class="relative pl-[0.9rem] text-[0.78rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.55em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Handled complete cloud deployments across AWS (EC2, S3, RDS),
                                Hostinger, GoDaddy, Render, and GitHub Pages.
                            </li>
                        </ul>

                        <div class="mt-[0.95rem] flex flex-wrap gap-[0.4rem]">
                            <span class="rounded-full bg-[#e3f3f0] px-[0.6rem] py-1 text-[0.64rem] font-bold text-[#0b5b55]">Delivered 10+ Live Commercial Platforms</span>
                            <span class="rounded-full bg-[#e3f3f0] px-[0.6rem] py-1 text-[0.64rem] font-bold text-[#0b5b55]">Up to 95% Performance Boost via Query Optimization</span>
                            <span class="rounded-full bg-[#e3f3f0] px-[0.6rem] py-1 text-[0.64rem] font-bold text-[#0b5b55]">Production AWS (EC2, S3, RDS) Deployments</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================================================================
             06. EDUCATION
             ================================================================ -->
        <section
            id="education"
            class="relative py-[clamp(3.25rem,6.5vw,5.5rem)] text-[#3d4856] [background-color:#f4f9f9] [background-image:linear-gradient(rgba(15,118,110,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(15,118,110,0.05)_1px,transparent_1px)] [background-size:56px_56px]"
        >
            <div class="mx-auto w-full max-w-[1180px] px-[clamp(1rem,4vw,2rem)]">
                <header class="mb-[clamp(1.75rem,3.5vw,2.75rem)] max-w-[46rem]" data-aos="fade-up">
                    <p
                        class="mb-[0.9rem] flex items-center gap-[0.6rem] text-[0.68rem] font-bold uppercase tracking-[0.14em] text-[#0f766e]"
                    >
                        <span class="h-px w-[1.6rem] bg-current" aria-hidden="true" />
                        05 — Education &amp; competencies
                    </p>
                    <h2
                        class="m-0 text-[clamp(1.7rem,3.1vw,2.35rem)] font-extrabold leading-[1.12] tracking-[-0.03em] text-[#0b1f3a] max-[639px]:tracking-[-0.02em]"
                    >
                        Academic foundation &amp;
                        <span class="text-[#0f766e]">verified skills</span>
                    </h2>
                    <p class="mt-[0.9rem] text-[clamp(0.9rem,1.1vw,0.98rem)] leading-[1.65] text-[#6b7684]">
                        Computer Science degree from Government College University, Faisalabad
                        paired with proven production expertise.
                    </p>
                </header>

                <div class="grid max-w-[40rem] grid-cols-1 items-stretch gap-5 lg:max-w-none lg:grid-cols-3">
                    <article
                        class="group relative overflow-hidden rounded-[0.9rem] border border-[#e2eaec] border-t-[3px] border-t-[#0f766e] bg-white p-[1.4rem] pb-[1.5rem] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <span
                                class="inline-flex h-[2.9rem] w-[2.9rem] flex-none items-center justify-center rounded-[0.75rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                            >
                                <PublicIcon name="cap" class="h-[1.3rem] w-[1.3rem]" />
                            </span>
                            <span
                                class="rounded-full border border-[rgba(15,118,110,0.25)] bg-[#eef8f6] px-[0.75rem] py-[0.3rem] text-center text-[0.68rem] font-semibold text-[#0b5b55]"
                            >
                                Computer Science Degree
                            </span>
                        </div>
                        <h3 class="mt-[1.1rem] text-[1.12rem] font-extrabold leading-[1.3] tracking-[-0.015em] text-[#0b1f3a]">
                            Bachelor of Science in Computer Science (BSCS)
                        </h3>
                        <p class="mt-[0.4rem] text-[0.8rem] font-semibold text-[#0f766e]">
                            Government College University, Faisalabad (GCUF)
                        </p>
                        <ul class="mt-[1.05rem] grid list-none gap-[0.55rem] p-0">
                            <li
                                class="relative pl-4 text-[0.8rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.6em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Comprehensive academic foundation in Computer Science, Systems
                                Architecture, and Software Engineering.
                            </li>
                            <li
                                class="relative pl-4 text-[0.8rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.6em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Core studies in Data Structures, Algorithms, Relational Database
                                Management Systems, and Web Technologies.
                            </li>
                            <li
                                class="relative pl-4 text-[0.8rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.6em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Rigorous application of computer science principles to production
                                full-stack web applications and financial backends.
                            </li>
                        </ul>
                    </article>

                    <article
                        class="group relative overflow-hidden rounded-[0.9rem] border border-[#e2eaec] border-t-[3px] border-t-[#0f766e] bg-white p-[1.4rem] pb-[1.5rem] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="80"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <span
                                class="inline-flex h-[2.9rem] w-[2.9rem] flex-none items-center justify-center rounded-[0.75rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                            >
                                <PublicIcon name="award" class="h-[1.3rem] w-[1.3rem]" />
                            </span>
                            <span
                                class="rounded-full border border-[rgba(15,118,110,0.25)] bg-[#eef8f6] px-[0.75rem] py-[0.3rem] text-center text-[0.68rem] font-semibold text-[#0b5b55]"
                            >
                                Verified in Live Apps
                            </span>
                        </div>
                        <h3 class="mt-[1.1rem] text-[1.12rem] font-extrabold leading-[1.3] tracking-[-0.015em] text-[#0b1f3a]">
                            Core Production Competencies
                        </h3>
                        <p class="mt-[0.4rem] text-[0.8rem] font-semibold text-[#0f766e]">
                            Fintech, Multi-Tenant SaaS &amp; Cloud
                        </p>
                        <ul class="mt-[1.05rem] grid list-none gap-[0.55rem] p-0">
                            <li
                                class="relative pl-4 text-[0.8rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.6em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Digital Banking Architecture (Laravel 12, React Native APIs,
                                Settlements &amp; Ledgers)
                            </li>
                            <li
                                class="relative pl-4 text-[0.8rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.6em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Multi-Tenant SaaS Design (Instivio with 20+ modules across multiple
                                branches)
                            </li>
                            <li
                                class="relative pl-4 text-[0.8rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.6em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Up to 95% application speedup via query and code optimization
                            </li>
                        </ul>
                    </article>

                    <article
                        class="group relative overflow-hidden rounded-[0.9rem] border border-[#e2eaec] border-t-[3px] border-t-[#0f766e] bg-white p-[1.4rem] pb-[1.5rem] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="160"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <span
                                class="inline-flex h-[2.9rem] w-[2.9rem] flex-none items-center justify-center rounded-[0.75rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                            >
                                <PublicIcon name="book" class="h-[1.3rem] w-[1.3rem]" />
                            </span>
                            <span
                                class="rounded-full border border-[rgba(15,118,110,0.25)] bg-[#eef8f6] px-[0.75rem] py-[0.3rem] text-center text-[0.68rem] font-semibold text-[#0b5b55]"
                            >
                                Formal Certs: None
                            </span>
                        </div>
                        <h3 class="mt-[1.1rem] text-[1.12rem] font-extrabold leading-[1.3] tracking-[-0.015em] text-[#0b1f3a]">
                            Team Workflow &amp; Certifications
                        </h3>
                        <p class="mt-[0.4rem] text-[0.8rem] font-semibold text-[#0f766e]">
                            Git &amp; GitHub Collaboration
                        </p>
                        <ul class="mt-[1.05rem] grid list-none gap-[0.55rem] p-0">
                            <li
                                class="relative pl-4 text-[0.8rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.6em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Professional certifications: None (per official CV profile)
                            </li>
                            <li
                                class="relative pl-4 text-[0.8rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.6em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Daily Git &amp; GitHub collaboration with frontend developers,
                                designers &amp; project managers
                            </li>
                            <li
                                class="relative pl-4 text-[0.8rem] leading-[1.55] text-[#3d4856] before:absolute before:left-0 before:top-[0.6em] before:h-1 before:w-1 before:rounded-full before:bg-[#9db7b4] before:content-['']"
                            >
                                Production deployments across AWS (EC2, S3, RDS), Hostinger, GoDaddy
                                &amp; Render
                            </li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================================================================
             07. SERVICES
             ================================================================ -->
        <section
            id="services"
            class="relative py-[clamp(3.25rem,6.5vw,5.5rem)] text-[#3d4856] [background-color:#f4f9f9] [background-image:linear-gradient(rgba(15,118,110,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(15,118,110,0.05)_1px,transparent_1px)] [background-size:56px_56px]"
        >
            <div class="mx-auto w-full max-w-[1180px] px-[clamp(1rem,4vw,2rem)]">
                <header class="mb-[clamp(1.75rem,3.5vw,2.75rem)] max-w-[46rem]" data-aos="fade-up">
                    <p
                        class="mb-[0.9rem] flex items-center gap-[0.6rem] text-[0.68rem] font-bold uppercase tracking-[0.14em] text-[#0f766e]"
                    >
                        <span class="h-px w-[1.6rem] bg-current" aria-hidden="true" />
                        06 — Services
                    </p>
                    <h2
                        class="m-0 text-[clamp(1.7rem,3.1vw,2.35rem)] font-extrabold leading-[1.12] tracking-[-0.03em] text-[#0b1f3a] max-[639px]:tracking-[-0.02em]"
                    >
                        How I can
                        <span class="text-[#0f766e]">help your team</span>
                    </h2>
                    <p class="mt-[0.9rem] text-[clamp(0.9rem,1.1vw,0.98rem)] leading-[1.65] text-[#6b7684]">
                        Focused engineering services from secure financial backends and
                        multi-tenant SaaS to query optimization and AWS deployments.
                    </p>
                </header>

                <div class="grid items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <article
                        class="group relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[clamp(1.1rem,2vw,1.5rem)] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <span
                            class="inline-flex h-[2.9rem] w-[2.9rem] flex-none items-center justify-center rounded-[0.75rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                        >
                            <PublicIcon name="bolt" class="h-[1.3rem] w-[1.3rem]" />
                        </span>
                        <h3 class="mt-4 text-[1rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]">
                            Digital Banking &amp; Fintech Backend Development
                        </h3>
                        <p class="mt-2 text-[0.82rem] leading-[1.6] text-[#6b7684]">
                            Architecting secure digital banking and wallet systems featuring
                            real-time transactions, commission management, balance settlements,
                            and comprehensive ledger histories.
                        </p>
                        <ul class="mt-3 grid list-none gap-2 p-0">
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Transaction Processing</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Commission &amp; Settlement Engines</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Role-Based Access Control</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Strict Security &amp; Accuracy</span>
                            </li>
                        </ul>
                    </article>

                    <article
                        class="group relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[clamp(1.1rem,2vw,1.5rem)] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="70"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <span
                            class="inline-flex h-[2.9rem] w-[2.9rem] flex-none items-center justify-center rounded-[0.75rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                        >
                            <PublicIcon name="layers" class="h-[1.3rem] w-[1.3rem]" />
                        </span>
                        <h3 class="mt-4 text-[1rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]">
                            Multi-Tenant SaaS System Architecture
                        </h3>
                        <p class="mt-2 text-[0.82rem] leading-[1.6] text-[#6b7684]">
                            Engineering scalable multi-tenant SaaS platforms with modular
                            architecture (like Instivio with 20+ modules) designed to serve
                            multiple institutions or branches.
                        </p>
                        <ul class="mt-3 grid list-none gap-2 p-0">
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Multi-Tenant Database Separation</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>20+ Modular Business Modules</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Role &amp; Permission Controls</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>High Branch Scalability</span>
                            </li>
                        </ul>
                    </article>

                    <article
                        class="group relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[clamp(1.1rem,2vw,1.5rem)] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="140"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <span
                            class="inline-flex h-[2.9rem] w-[2.9rem] flex-none items-center justify-center rounded-[0.75rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                        >
                            <PublicIcon name="server" class="h-[1.3rem] w-[1.3rem]" />
                        </span>
                        <h3 class="mt-4 text-[1rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]">
                            Secure REST API Development (JWT &amp; OAuth)
                        </h3>
                        <p class="mt-2 text-[0.82rem] leading-[1.6] text-[#6b7684]">
                            Designing clean, versioned, token-secured RESTful APIs powering
                            mobile applications (React Native) and modern web clients.
                        </p>
                        <ul class="mt-3 grid list-none gap-2 p-0">
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>JWT &amp; OAuth Security</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Mobile App Integration</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Rate Limiting &amp; Validation</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Webhook Integrations</span>
                            </li>
                        </ul>
                    </article>

                    <article
                        class="group relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[clamp(1.1rem,2vw,1.5rem)] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <span
                            class="inline-flex h-[2.9rem] w-[2.9rem] flex-none items-center justify-center rounded-[0.75rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                        >
                            <PublicIcon name="database" class="h-[1.3rem] w-[1.3rem]" />
                        </span>
                        <h3 class="mt-4 text-[1rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]">
                            Query &amp; Code Optimization (Up to 95% Boost)
                        </h3>
                        <p class="mt-2 text-[0.82rem] leading-[1.6] text-[#6b7684]">
                            Diagnosing database query bottlenecks, indexing relational schemas,
                            optimizing Eloquent queries, and achieving dramatic load-time
                            reductions of up to 95%.
                        </p>
                        <ul class="mt-3 grid list-none gap-2 p-0">
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Query Profiling &amp; Indexing</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Up to 95% Performance Gain</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Memory &amp; CPU Optimization</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Cache Implementation</span>
                            </li>
                        </ul>
                    </article>

                    <article
                        class="group relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[clamp(1.1rem,2vw,1.5rem)] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="70"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <span
                            class="inline-flex h-[2.9rem] w-[2.9rem] flex-none items-center justify-center rounded-[0.75rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                        >
                            <PublicIcon name="award" class="h-[1.3rem] w-[1.3rem]" />
                        </span>
                        <h3 class="mt-4 text-[1rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]">
                            Payment Gateway Integration
                        </h3>
                        <p class="mt-2 text-[0.82rem] leading-[1.6] text-[#6b7684]">
                            Integrating secure payment gateways, recurring subscriptions, and
                            wallet payouts with automated receipt generation and error recovery.
                        </p>
                        <ul class="mt-3 grid list-none gap-2 p-0">
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Card &amp; Wallet Processing</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Instant Webhook Handlers</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Idempotent Transactions</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Settlement Reporting</span>
                            </li>
                        </ul>
                    </article>

                    <article
                        class="group relative overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[clamp(1.1rem,2vw,1.5rem)] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="140"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <span
                            class="inline-flex h-[2.9rem] w-[2.9rem] flex-none items-center justify-center rounded-[0.75rem] bg-[#e3f3f0] text-[#0f766e] transition-[background-color,color,transform] duration-[250ms] group-hover:bg-[#0f766e] group-hover:text-white"
                        >
                            <PublicIcon name="globe" class="h-[1.3rem] w-[1.3rem]" />
                        </span>
                        <h3 class="mt-4 text-[1rem] font-extrabold tracking-[-0.01em] text-[#0b1f3a]">
                            Cloud Deployment &amp; DevOps (AWS, Hostinger, GoDaddy)
                        </h3>
                        <p class="mt-2 text-[0.82rem] leading-[1.6] text-[#6b7684]">
                            End-to-end server configuration, SSL installation, and deployment
                            across AWS (EC2, S3, RDS), Hostinger, GoDaddy, and Render with
                            automated Git workflows.
                        </p>
                        <ul class="mt-3 grid list-none gap-2 p-0">
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>AWS EC2, S3, RDS Setup</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Hostinger &amp; GoDaddy Deployment</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Render &amp; GitHub Pages</span>
                            </li>
                            <li class="flex items-start gap-[0.6rem] text-[0.86rem] leading-[1.5]">
                                <PublicIcon name="check" class="mt-[0.15rem] h-[0.95rem] w-[0.95rem] flex-none text-[#0f766e]" />
                                <span>Git Code Collaboration</span>
                            </li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================================================================
             08. TESTIMONIALS
             ================================================================ -->
        <section
            id="testimonials"
            class="relative py-[clamp(3.25rem,6.5vw,5.5rem)] text-[#3d4856] [background-color:#f4f9f9] [background-image:linear-gradient(rgba(15,118,110,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(15,118,110,0.05)_1px,transparent_1px)] [background-size:56px_56px]"
        >
            <div class="mx-auto w-full max-w-[1180px] px-[clamp(1rem,4vw,2rem)]">
                <header class="mb-[clamp(1.75rem,3.5vw,2.75rem)] max-w-[46rem]" data-aos="fade-up">
                    <p
                        class="mb-[0.9rem] flex items-center gap-[0.6rem] text-[0.68rem] font-bold uppercase tracking-[0.14em] text-[#0f766e]"
                    >
                        <span class="h-px w-[1.6rem] bg-current" aria-hidden="true" />
                        07 — Endorsements
                    </p>
                    <h2
                        class="m-0 text-[clamp(1.7rem,3.1vw,2.35rem)] font-extrabold leading-[1.12] tracking-[-0.03em] text-[#0b1f3a] max-[639px]:tracking-[-0.02em]"
                    >
                        Feedback from
                        <span class="text-[#0f766e]">teams &amp; clients</span>
                    </h2>
                    <p class="mt-[0.9rem] text-[clamp(0.9rem,1.1vw,0.98rem)] leading-[1.65] text-[#6b7684]">
                        Consistent delivery, clean backend architecture, and measurable speed
                        improvements across production deployments.
                    </p>
                </header>

                <div class="grid items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <article
                        class="group relative flex flex-col overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[clamp(1.1rem,2vw,1.5rem)] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <div class="flex items-center justify-between gap-3">
                            <div class="inline-flex gap-[0.2rem] text-[#0f766e]" aria-label="5 out of 5 stars">
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                            </div>
                            <span
                                class="inline-flex h-[2.1rem] w-[2.1rem] items-center justify-center rounded-full bg-[#e3f3f0] text-[#0f766e]"
                            >
                                <PublicIcon name="quote" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="my-[1rem] mb-[1.2rem] flex-1 text-[0.86rem] italic leading-[1.7] text-[#3d4856]">
                            "Hubdar has been instrumental in architecting our Agency Banking App
                            and Instivio multi-tenant SaaS. His focus on database security, role
                            permissions, and up to 95% performance optimization is commendable."
                        </p>
                        <div class="flex items-center gap-[0.7rem] border-t border-[#e2eaec] pt-[0.9rem]">
                            <span
                                class="inline-flex h-[2.4rem] w-[2.4rem] flex-none items-center justify-center rounded-full text-[0.76rem] font-extrabold text-white [background-image:linear-gradient(145deg,#0b1f3a,#0b5b55)]"
                            >
                                TL
                            </span>
                            <div>
                                <strong class="block text-[0.86rem] font-extrabold text-[#0b1f3a]">
                                    Technical Lead
                                </strong>
                                <span class="block text-[0.72rem] text-[#6b7684]">
                                    Technical Director — SmartAi Soft, Lahore
                                </span>
                            </div>
                        </div>
                    </article>

                    <article
                        class="group relative flex flex-col overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[clamp(1.1rem,2vw,1.5rem)] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="80"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <div class="flex items-center justify-between gap-3">
                            <div class="inline-flex gap-[0.2rem] text-[#0f766e]" aria-label="5 out of 5 stars">
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                            </div>
                            <span
                                class="inline-flex h-[2.1rem] w-[2.1rem] items-center justify-center rounded-full bg-[#e3f3f0] text-[#0f766e]"
                            >
                                <PublicIcon name="quote" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="my-[1rem] mb-[1.2rem] flex-1 text-[0.86rem] italic leading-[1.7] text-[#3d4856]">
                            "Hubdar consistently met critical delivery deadlines on our client
                            projects. Strong backend PHP/Laravel skills, clear client
                            communication, and reliable deployment execution."
                        </p>
                        <div class="flex items-center gap-[0.7rem] border-t border-[#e2eaec] pt-[0.9rem]">
                            <span
                                class="inline-flex h-[2.4rem] w-[2.4rem] flex-none items-center justify-center rounded-full text-[0.76rem] font-extrabold text-white [background-image:linear-gradient(145deg,#0b1f3a,#0b5b55)]"
                            >
                                PM
                            </span>
                            <div>
                                <strong class="block text-[0.86rem] font-extrabold text-[#0b1f3a]">
                                    Project Manager
                                </strong>
                                <span class="block text-[0.72rem] text-[#6b7684]">
                                    Operations Head — SmartFun Studios
                                </span>
                            </div>
                        </div>
                    </article>

                    <article
                        class="group relative flex flex-col overflow-hidden rounded-[0.85rem] border border-[#e2eaec] bg-white p-[clamp(1.1rem,2vw,1.5rem)] shadow-[0_1px_2px_rgba(11,31,58,0.04),0_10px_28px_rgba(11,31,58,0.06)] transition-[transform,box-shadow,border-color] duration-[250ms] hover:-translate-y-[3px] hover:border-[rgba(15,118,110,0.3)] hover:shadow-[0_18px_40px_rgba(11,31,58,0.1)]"
                        data-aos="fade-up"
                        data-aos-delay="160"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#0f766e] to-[#2fb5a6] opacity-0 transition-opacity duration-[250ms] group-hover:opacity-100"
                        />
                        <div class="flex items-center justify-between gap-3">
                            <div class="inline-flex gap-[0.2rem] text-[#0f766e]" aria-label="5 out of 5 stars">
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                                <PublicIcon name="star" class="h-[0.9rem] w-[0.9rem] fill-current" />
                            </div>
                            <span
                                class="inline-flex h-[2.1rem] w-[2.1rem] items-center justify-center rounded-full bg-[#e3f3f0] text-[#0f766e]"
                            >
                                <PublicIcon name="quote" class="h-4 w-4" />
                            </span>
                        </div>
                        <p class="my-[1rem] mb-[1.2rem] flex-1 text-[0.86rem] italic leading-[1.7] text-[#3d4856]">
                            "Hubdar delivered our institutional portal flawlessly. The system has
                            streamlined our student records, clinical rotations, and fee
                            collections with zero downtime."
                        </p>
                        <div class="flex items-center gap-[0.7rem] border-t border-[#e2eaec] pt-[0.9rem]">
                            <span
                                class="inline-flex h-[2.4rem] w-[2.4rem] flex-none items-center justify-center rounded-full text-[0.76rem] font-extrabold text-white [background-image:linear-gradient(145deg,#0b1f3a,#0b5b55)]"
                            >
                                CD
                            </span>
                            <div>
                                <strong class="block text-[0.86rem] font-extrabold text-[#0b1f3a]">
                                    Campus Director
                                </strong>
                                <span class="block text-[0.72rem] text-[#6b7684]">
                                    Administrator — Queen College of Nursing (Khairpur)
                                </span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================================================================
             09. CONTACT (dark)
             ================================================================ -->
        <section
            id="contact"
            class="relative overflow-hidden py-[clamp(3.25rem,6.5vw,5.5rem)] text-[#c7d2e0] [background-color:#071528] [background-image:radial-gradient(34rem_22rem_at_100%_0%,rgba(20,160,145,0.22),transparent_70%),radial-gradient(30rem_20rem_at_0%_100%,rgba(20,160,145,0.28),transparent_70%),linear-gradient(rgba(255,255,255,0.035)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.035)_1px,transparent_1px)] [background-size:auto,auto,48px_48px,48px_48px]"
        >
            <div class="mx-auto w-full max-w-[1080px] px-[clamp(1rem,4vw,2rem)]">
                <div class="grid items-start gap-6 lg:grid-cols-2 lg:gap-8">
                    <div class="max-w-[40rem] lg:col-span-1 lg:max-w-none" data-aos="fade-up">
                        <p
                            class="mb-[0.9rem] flex items-center gap-[0.6rem] text-[0.68rem] font-bold uppercase tracking-[0.14em] text-[#3dd6c3]"
                        >
                            <span class="h-px w-[1.6rem] bg-current" aria-hidden="true" />
                            08 — Contact
                        </p>
                        <h2
                            class="m-0 text-[clamp(1.7rem,3.1vw,2.35rem)] font-extrabold leading-[1.12] tracking-[-0.03em] text-white max-[639px]:tracking-[-0.02em]"
                        >
                            Have a project in mind?
                            <span class="block text-[#27b3a3]">Let's talk.</span>
                        </h2>
                        <p class="mt-[0.9rem] text-[clamp(0.9rem,1.1vw,0.98rem)] leading-[1.65] text-[#aab7c8]">
                            Tell me what you are building and I will get back to you within one
                            business day. Available for full-time roles, core team contracts, and
                            freelance builds.
                        </p>

                        <div class="mt-6 grid gap-[0.6rem]">
                            <a
                                href="mailto:hubdaraligopang0572@gmail.com"
                                class="group flex min-w-0 items-center gap-[0.8rem] rounded-[0.65rem] border border-white/10 bg-white/[0.04] px-[0.8rem] py-[0.7rem] no-underline transition-[border-color,background-color,transform] duration-200 hover:-translate-y-px hover:border-[rgba(61,214,195,0.45)] hover:bg-white/[0.07]"
                            >
                                <span
                                    class="inline-flex h-[2.2rem] w-[2.2rem] flex-none items-center justify-center rounded-[0.55rem] bg-white/[0.08] text-[#5fd9c9] transition-colors duration-200 group-hover:bg-[#1f9c90] group-hover:text-white"
                                >
                                    <PublicIcon name="mail" class="h-4 w-4" />
                                </span>
                                <span class="grid min-w-0 gap-[0.1rem]">
                                    <span class="text-[0.58rem] font-bold uppercase tracking-[0.1em] text-[#8696ab]">Email</span>
                                    <span class="text-[0.84rem] font-bold text-white [overflow-wrap:anywhere]">hubdaraligopang0572@gmail.com</span>
                                </span>
                            </a>
                            <a
                                href="https://wa.me/923000000000"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group flex min-w-0 items-center gap-[0.8rem] rounded-[0.65rem] border border-white/10 bg-white/[0.04] px-[0.8rem] py-[0.7rem] no-underline transition-[border-color,background-color,transform] duration-200 hover:-translate-y-px hover:border-[rgba(61,214,195,0.45)] hover:bg-white/[0.07]"
                            >
                                <span
                                    class="inline-flex h-[2.2rem] w-[2.2rem] flex-none items-center justify-center rounded-[0.55rem] bg-white/[0.08] text-[#5fd9c9] transition-colors duration-200 group-hover:bg-[#1f9c90] group-hover:text-white"
                                >
                                    <PublicIcon name="whatsapp" class="h-4 w-4" />
                                </span>
                                <span class="grid min-w-0 gap-[0.1rem]">
                                    <span class="text-[0.58rem] font-bold uppercase tracking-[0.1em] text-[#8696ab]">WhatsApp / Phone</span>
                                    <span class="text-[0.84rem] font-bold text-white [overflow-wrap:anywhere]">+92 300 0000000</span>
                                </span>
                            </a>
                            <a
                                href="https://www.linkedin.com/in/hubdaraligopang"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group flex min-w-0 items-center gap-[0.8rem] rounded-[0.65rem] border border-white/10 bg-white/[0.04] px-[0.8rem] py-[0.7rem] no-underline transition-[border-color,background-color,transform] duration-200 hover:-translate-y-px hover:border-[rgba(61,214,195,0.45)] hover:bg-white/[0.07]"
                            >
                                <span
                                    class="inline-flex h-[2.2rem] w-[2.2rem] flex-none items-center justify-center rounded-[0.55rem] bg-white/[0.08] text-[#5fd9c9] transition-colors duration-200 group-hover:bg-[#1f9c90] group-hover:text-white"
                                >
                                    <PublicIcon name="linkedin" class="h-4 w-4" />
                                </span>
                                <span class="grid min-w-0 gap-[0.1rem]">
                                    <span class="text-[0.58rem] font-bold uppercase tracking-[0.1em] text-[#8696ab]">LinkedIn</span>
                                    <span class="text-[0.84rem] font-bold text-white [overflow-wrap:anywhere]">linkedin.com/in/hubdaraligopang</span>
                                </span>
                            </a>
                            <a
                                href="https://github.com/hubdaraligopang"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group flex min-w-0 items-center gap-[0.8rem] rounded-[0.65rem] border border-white/10 bg-white/[0.04] px-[0.8rem] py-[0.7rem] no-underline transition-[border-color,background-color,transform] duration-200 hover:-translate-y-px hover:border-[rgba(61,214,195,0.45)] hover:bg-white/[0.07]"
                            >
                                <span
                                    class="inline-flex h-[2.2rem] w-[2.2rem] flex-none items-center justify-center rounded-[0.55rem] bg-white/[0.08] text-[#5fd9c9] transition-colors duration-200 group-hover:bg-[#1f9c90] group-hover:text-white"
                                >
                                    <PublicIcon name="github" class="h-4 w-4" />
                                </span>
                                <span class="grid min-w-0 gap-[0.1rem]">
                                    <span class="text-[0.58rem] font-bold uppercase tracking-[0.1em] text-[#8696ab]">GitHub</span>
                                    <span class="text-[0.84rem] font-bold text-white [overflow-wrap:anywhere]">github.com/hubdaraligopang</span>
                                </span>
                            </a>
                            <a
                                href="https://www.google.com/maps?q=Lahore%2C%20Pakistan"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group flex min-w-0 items-center gap-[0.8rem] rounded-[0.65rem] border border-white/10 bg-white/[0.04] px-[0.8rem] py-[0.7rem] no-underline transition-[border-color,background-color,transform] duration-200 hover:-translate-y-px hover:border-[rgba(61,214,195,0.45)] hover:bg-white/[0.07]"
                            >
                                <span
                                    class="inline-flex h-[2.2rem] w-[2.2rem] flex-none items-center justify-center rounded-[0.55rem] bg-white/[0.08] text-[#5fd9c9] transition-colors duration-200 group-hover:bg-[#1f9c90] group-hover:text-white"
                                >
                                    <PublicIcon name="pin" class="h-4 w-4" />
                                </span>
                                <span class="grid min-w-0 gap-[0.1rem]">
                                    <span class="text-[0.58rem] font-bold uppercase tracking-[0.1em] text-[#8696ab]">Location</span>
                                    <span class="text-[0.84rem] font-bold text-white [overflow-wrap:anywhere]">Lahore, Pakistan</span>
                                </span>
                            </a>
                        </div>

                        <div class="mt-5 flex gap-[0.55rem]">
                            <a
                                href="https://github.com/hubdaraligopang"
                                aria-label="GitHub"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex h-[2.1rem] w-[2.1rem] items-center justify-center rounded-full border border-white/20 text-[#c7d2e0] transition-[color,border-color,transform] duration-200 hover:-translate-y-0.5 hover:border-[#5fd9c9] hover:text-[#5fd9c9]"
                            >
                                <PublicIcon name="github" class="h-[0.9rem] w-[0.9rem]" />
                            </a>
                            <a
                                href="https://www.linkedin.com/in/hubdaraligopang"
                                aria-label="LinkedIn"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex h-[2.1rem] w-[2.1rem] items-center justify-center rounded-full border border-white/20 text-[#c7d2e0] transition-[color,border-color,transform] duration-200 hover:-translate-y-0.5 hover:border-[#5fd9c9] hover:text-[#5fd9c9]"
                            >
                                <PublicIcon name="linkedin" class="h-[0.9rem] w-[0.9rem]" />
                            </a>
                            <a
                                href="mailto:hubdaraligopang0572@gmail.com"
                                aria-label="Email"
                                class="inline-flex h-[2.1rem] w-[2.1rem] items-center justify-center rounded-full border border-white/20 text-[#c7d2e0] transition-[color,border-color,transform] duration-200 hover:-translate-y-0.5 hover:border-[#5fd9c9] hover:text-[#5fd9c9]"
                            >
                                <PublicIcon name="mail" class="h-[0.9rem] w-[0.9rem]" />
                            </a>
                            <a
                                href="https://wa.me/923000000000"
                                aria-label="WhatsApp"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex h-[2.1rem] w-[2.1rem] items-center justify-center rounded-full border border-white/20 text-[#c7d2e0] transition-[color,border-color,transform] duration-200 hover:-translate-y-0.5 hover:border-[#5fd9c9] hover:text-[#5fd9c9]"
                            >
                                <PublicIcon name="whatsapp" class="h-[0.9rem] w-[0.9rem]" />
                            </a>
                        </div>
                    </div>

                    <div
                        class="rounded-[0.9rem] bg-white p-[clamp(1.1rem,2.4vw,1.5rem)] text-[#3d4856] shadow-[0_30px_60px_rgba(0,0,0,0.35)] lg:col-span-1"
                        data-aos="fade-up"
                        data-aos-delay="80"
                    >
                        <div class="mb-[1.1rem] flex items-start justify-between gap-4">
                            <div>
                                <h3 class="m-0 text-[1rem] font-extrabold text-[#0b1f3a]">
                                    Send a message
                                </h3>
                                <p class="mt-1 text-[0.74rem] text-[#6b7684]">
                                    Share a few details and I will reply personally.
                                </p>
                            </div>
                            <span
                                class="inline-flex h-[2.4rem] w-[2.4rem] flex-none items-center justify-center rounded-[0.6rem] bg-[#e3f3f0] text-[#0f766e]"
                            >
                                <PublicIcon name="send" class="h-4 w-4" />
                            </span>
                        </div>

                        <p
                            v-if="page.props.flash?.success"
                            class="mb-[0.9rem] rounded-lg bg-[#e6f6f1] px-[0.8rem] py-[0.6rem] text-[0.8rem] font-semibold text-[#0b5b55]"
                        >
                            {{ page.props.flash.success }}
                        </p>

                        <form @submit.prevent="submit">
                            <div class="grid grid-cols-1 gap-x-[0.9rem] gap-y-[0.85rem] sm:grid-cols-2">
                                <div class="min-w-0">
                                    <label for="contact-name" class="mb-[0.35rem] block text-[0.7rem] font-bold text-[#0b1f3a]">
                                        Name
                                    </label>
                                    <input
                                        id="contact-name"
                                        v-model="form.name"
                                        type="text"
                                        autocomplete="name"
                                        placeholder="Your full name"
                                        required
                                        class="block h-[2.5rem] w-full rounded-[0.4rem] border border-[#e0e6ec] bg-[#f4f6f9] px-[0.8rem] py-0 font-[inherit] text-[0.82rem] text-[#0b1f3a] transition-[border-color,box-shadow,background-color] duration-200 placeholder:text-[#98a2b0] focus:border-[#0f766e] focus:bg-white focus:shadow-[0_0_0_3px_rgba(15,118,110,0.15)] focus:outline-none"
                                    />
                                    <p v-if="form.errors.name" class="mt-[0.3rem] text-[0.7rem] text-[#c2410c]">
                                        {{ form.errors.name }}
                                    </p>
                                </div>

                                <div class="min-w-0">
                                    <label for="contact-email" class="mb-[0.35rem] block text-[0.7rem] font-bold text-[#0b1f3a]">
                                        Email
                                    </label>
                                    <input
                                        id="contact-email"
                                        v-model="form.email"
                                        type="email"
                                        autocomplete="email"
                                        placeholder="you@company.com"
                                        required
                                        class="block h-[2.5rem] w-full rounded-[0.4rem] border border-[#e0e6ec] bg-[#f4f6f9] px-[0.8rem] py-0 font-[inherit] text-[0.82rem] text-[#0b1f3a] transition-[border-color,box-shadow,background-color] duration-200 placeholder:text-[#98a2b0] focus:border-[#0f766e] focus:bg-white focus:shadow-[0_0_0_3px_rgba(15,118,110,0.15)] focus:outline-none"
                                    />
                                    <p v-if="form.errors.email" class="mt-[0.3rem] text-[0.7rem] text-[#c2410c]">
                                        {{ form.errors.email }}
                                    </p>
                                </div>

                                <div class="min-w-0">
                                    <label for="contact-phone" class="mb-[0.35rem] block text-[0.7rem] font-bold text-[#0b1f3a]">
                                        Phone / WhatsApp
                                    </label>
                                    <input
                                        id="contact-phone"
                                        v-model="form.phone"
                                        type="tel"
                                        autocomplete="tel"
                                        placeholder="+92 300 0000000"
                                        required
                                        class="block h-[2.5rem] w-full rounded-[0.4rem] border border-[#e0e6ec] bg-[#f4f6f9] px-[0.8rem] py-0 font-[inherit] text-[0.82rem] text-[#0b1f3a] transition-[border-color,box-shadow,background-color] duration-200 placeholder:text-[#98a2b0] focus:border-[#0f766e] focus:bg-white focus:shadow-[0_0_0_3px_rgba(15,118,110,0.15)] focus:outline-none"
                                    />
                                    <p v-if="form.errors.phone" class="mt-[0.3rem] text-[0.7rem] text-[#c2410c]">
                                        {{ form.errors.phone }}
                                    </p>
                                </div>

                                <div class="min-w-0">
                                    <label for="contact-subject" class="mb-[0.35rem] block text-[0.7rem] font-bold text-[#0b1f3a]">
                                        Subject
                                    </label>
                                    <input
                                        id="contact-subject"
                                        v-model="form.subject"
                                        type="text"
                                        placeholder="Project inquiry or role"
                                        required
                                        class="block h-[2.5rem] w-full rounded-[0.4rem] border border-[#e0e6ec] bg-[#f4f6f9] px-[0.8rem] py-0 font-[inherit] text-[0.82rem] text-[#0b1f3a] transition-[border-color,box-shadow,background-color] duration-200 placeholder:text-[#98a2b0] focus:border-[#0f766e] focus:bg-white focus:shadow-[0_0_0_3px_rgba(15,118,110,0.15)] focus:outline-none"
                                    />
                                    <p v-if="form.errors.subject" class="mt-[0.3rem] text-[0.7rem] text-[#c2410c]">
                                        {{ form.errors.subject }}
                                    </p>
                                </div>

                                <div class="col-span-full min-w-0">
                                    <label for="contact-message" class="mb-[0.35rem] block text-[0.7rem] font-bold text-[#0b1f3a]">
                                        Message
                                    </label>
                                    <textarea
                                        id="contact-message"
                                        v-model="form.message"
                                        rows="6"
                                        placeholder="Describe your project scope, stack, or timeline..."
                                        required
                                        class="block min-h-[7.5rem] w-full resize-y rounded-[0.4rem] border border-[#e0e6ec] bg-[#f4f6f9] px-[0.8rem] py-[0.65rem] font-[inherit] text-[0.82rem] text-[#0b1f3a] transition-[border-color,box-shadow,background-color] duration-200 placeholder:text-[#98a2b0] focus:border-[#0f766e] focus:bg-white focus:shadow-[0_0_0_3px_rgba(15,118,110,0.15)] focus:outline-none"
                                    />
                                    <p v-if="form.errors.message" class="mt-[0.3rem] text-[0.7rem] text-[#c2410c]">
                                        {{ form.errors.message }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center gap-x-[0.9rem] gap-y-[0.7rem] max-[639px]:flex-col max-[639px]:items-stretch">
                                <button
                                    type="submit"
                                    class="inline-flex h-[2.5rem] items-center justify-center gap-2 rounded-[0.4rem] border-0 bg-[#1f9c90] px-[1.1rem] text-[0.8rem] font-bold text-white shadow-[0_8px_18px_rgba(31,156,144,0.3)] transition-[transform,background-color,box-shadow] duration-[180ms] hover:-translate-y-0.5 hover:bg-[#0f766e] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(15,118,110,0.45)] disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0 disabled:hover:bg-[#1f9c90] max-[639px]:w-full"
                                    :disabled="form.processing"
                                >
                                    {{ form.processing ? "Sending…" : "Send Message" }}
                                    <PublicIcon name="arrow" class="h-4 w-4" />
                                </button>
                                <span class="text-[0.7rem] text-[#6b7684] max-[639px]:text-center">
                                    Typical reply time: within 1 business day.
                                </span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

    </PublicSiteLayout>
</template>

<style scoped>
.skills-visible .skill-fill {
    width: var(--lv);
}

.ps-float {
    animation: ps-float 18s ease-in-out infinite;
}

.ps-float-slow {
    animation: ps-float 26s ease-in-out infinite;
}

.ps-spin {
    transform-origin: 48px 30px;
    animation: ps-spin 26s linear infinite;
}

@keyframes ps-float {
    0%,
    100% {
        transform: translate3d(0, 0, 0);
    }

    50% {
        transform: translate3d(0, -10px, 0);
    }
}

@keyframes ps-spin {
    to {
        transform: rotate(360deg);
    }
}

@media (prefers-reduced-motion: reduce) {
    .skill-fill {
        transition: none;
    }

    .ps-float,
    .ps-float-slow,
    .ps-spin {
        animation: none;
    }
}
</style>
