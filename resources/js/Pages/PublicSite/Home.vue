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

/* Hide the floating contact rails while the contact section is visible */
const contactInView = ref(false);
let contactObserver;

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
    const contact = document.getElementById("contact");
    if (contact && "IntersectionObserver" in window) {
        contactObserver = new IntersectionObserver(
            (entries) => {
                contactInView.value = entries[0]?.isIntersecting ?? false;
            },
            { threshold: 0.02 },
        );
        contactObserver.observe(contact);
    }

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

onUnmounted(() => {
    skillsObserver?.disconnect();
    contactObserver?.disconnect();
});
</script>

<template>
    <PublicSiteLayout>
        <!-- Floating contact rail (desktop) -->
        <nav
            class="fixed right-4 top-1/2 z-40 hidden -translate-y-1/2 flex-col items-end gap-3 transition-all duration-500 xl:flex motion-reduce:transition-none"
            :class="
                contactInView
                    ? 'pointer-events-none translate-x-8 opacity-0'
                    : 'pointer-events-auto translate-x-0 opacity-100'
            "
            aria-label="Quick contact links"
        >
            <a
                href="https://github.com/hubdaraligopang"
                class="group relative inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#e5e5e5] bg-white/95 text-[#262626] shadow-[0_8px_20px_rgba(0,0,0,0.12)] backdrop-blur-md transition-[transform,background-color,color,border-color,box-shadow] duration-300 hover:-translate-x-1 hover:scale-105 hover:border-transparent hover:text-white focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none motion-reduce:hover:translate-x-0 motion-reduce:hover:scale-100 hover:bg-[#0a0a0a] hover:shadow-[0_14px_28px_rgba(0,0,0,0.28)]"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="GitHub"
            >
                <PublicIcon
                    name="github"
                    class="h-[1.05rem] w-[1.05rem] group-hover:text-white"
                />
                <span
                    class="pointer-events-none absolute right-full mr-3 whitespace-nowrap rounded-md bg-[#0a0a0a] px-2.5 py-1.5 text-[0.68rem] font-semibold uppercase tracking-[0.08em] text-white opacity-0 shadow-[0_10px_24px_rgba(0,0,0,0.28)] transition-[opacity,transform] duration-200 group-hover:-translate-x-1 group-hover:opacity-100 group-focus-visible:opacity-100 motion-reduce:transition-none"
                    >GitHub</span
                >
            </a>
            <a
                href="https://www.linkedin.com/in/hubdaraligopang"
                class="group relative inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#e5e5e5] bg-white/95 text-[#262626] shadow-[0_8px_20px_rgba(0,0,0,0.12)] backdrop-blur-md transition-[transform,background-color,color,border-color,box-shadow] duration-300 hover:-translate-x-1 hover:scale-105 hover:border-transparent hover:text-white focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none motion-reduce:hover:translate-x-0 motion-reduce:hover:scale-100 hover:bg-[#dc2626] hover:shadow-[0_14px_28px_rgba(220,38,38,0.34)]"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="LinkedIn"
            >
                <PublicIcon
                    name="linkedin"
                    class="h-[1.05rem] w-[1.05rem] group-hover:text-white"
                />
                <span
                    class="pointer-events-none absolute right-full mr-3 whitespace-nowrap rounded-md bg-[#0a0a0a] px-2.5 py-1.5 text-[0.68rem] font-semibold uppercase tracking-[0.08em] text-white opacity-0 shadow-[0_10px_24px_rgba(0,0,0,0.28)] transition-[opacity,transform] duration-200 group-hover:-translate-x-1 group-hover:opacity-100 group-focus-visible:opacity-100 motion-reduce:transition-none"
                    >LinkedIn</span
                >
            </a>
            <a
                href="https://wa.me/923000000000"
                class="group relative inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#e5e5e5] bg-white/95 text-[#262626] shadow-[0_8px_20px_rgba(0,0,0,0.12)] backdrop-blur-md transition-[transform,background-color,color,border-color,box-shadow] duration-300 hover:-translate-x-1 hover:scale-105 hover:border-transparent hover:text-white focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none motion-reduce:hover:translate-x-0 motion-reduce:hover:scale-100 hover:bg-[#dc2626] hover:shadow-[0_14px_28px_rgba(220,38,38,0.34)]"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="WhatsApp"
            >
                <PublicIcon
                    name="whatsapp"
                    class="h-[1.05rem] w-[1.05rem] group-hover:text-white"
                />
                <span
                    class="pointer-events-none absolute right-full mr-3 whitespace-nowrap rounded-md bg-[#0a0a0a] px-2.5 py-1.5 text-[0.68rem] font-semibold uppercase tracking-[0.08em] text-white opacity-0 shadow-[0_10px_24px_rgba(0,0,0,0.28)] transition-[opacity,transform] duration-200 group-hover:-translate-x-1 group-hover:opacity-100 group-focus-visible:opacity-100 motion-reduce:transition-none"
                    >WhatsApp</span
                >
            </a>
            <a
                href="mailto:hubdaraligopang0572@gmail.com"
                class="group relative inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#e5e5e5] bg-white/95 text-[#262626] shadow-[0_8px_20px_rgba(0,0,0,0.12)] backdrop-blur-md transition-[transform,background-color,color,border-color,box-shadow] duration-300 hover:-translate-x-1 hover:scale-105 hover:border-transparent hover:text-white focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none motion-reduce:hover:translate-x-0 motion-reduce:hover:scale-100 hover:bg-[#dc2626] hover:shadow-[0_14px_28px_rgba(220,38,38,0.34)]"
                aria-label="Email"
            >
                <PublicIcon
                    name="mail"
                    class="h-[1.05rem] w-[1.05rem] group-hover:text-white"
                />
                <span
                    class="pointer-events-none absolute right-full mr-3 whitespace-nowrap rounded-md bg-[#0a0a0a] px-2.5 py-1.5 text-[0.68rem] font-semibold uppercase tracking-[0.08em] text-white opacity-0 shadow-[0_10px_24px_rgba(0,0,0,0.28)] transition-[opacity,transform] duration-200 group-hover:-translate-x-1 group-hover:opacity-100 group-focus-visible:opacity-100 motion-reduce:transition-none"
                    >Email</span
                >
            </a>
        </nav>

        <!-- Floating contact rail (compact / mobile) -->
        <nav
            class="fixed bottom-4 right-4 z-40 flex flex-col gap-2.5 transition-all duration-300 xl:hidden motion-reduce:transition-none"
            :class="
                contactInView
                    ? 'pointer-events-none translate-x-6 opacity-0'
                    : 'translate-x-0 opacity-100'
            "
            aria-label="Quick contact links"
        >
            <a
                href="https://wa.me/923000000000"
                class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#fecaca] bg-white/95 text-[#dc2626] shadow-[0_10px_24px_rgba(220,38,38,0.22)] backdrop-blur-md transition-transform duration-200 active:scale-95 focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transform-none"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="WhatsApp"
            >
                <PublicIcon name="whatsapp" class="h-[1.15rem] w-[1.15rem]" />
            </a>
            <a
                href="mailto:hubdaraligopang0572@gmail.com"
                class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#e5e5e5] bg-white/95 text-[#0a0a0a] shadow-[0_10px_24px_rgba(0,0,0,0.16)] backdrop-blur-md transition-transform duration-200 active:scale-95 focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transform-none"
                aria-label="Email"
            >
                <PublicIcon name="mail" class="h-[1.15rem] w-[1.15rem]" />
            </a>
        </nav>

        <!-- ================================================================
             01. HERO
             ================================================================ -->
        <section
            id="home"
            class="relative isolate overflow-hidden bg-white px-5"
        >
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 -z-10 bg-[linear-gradient(180deg,#f5f5f5_0%,#ffffff_55%)]"
            />

            <!-- Desktop backdrop -->
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 hidden lg:block [background-image:radial-gradient(40rem_34rem_at_72%_42%,rgba(220,38,38,0.28),transparent_70%),radial-gradient(26rem_20rem_at_8%_95%,rgba(0,0,0,0.10),transparent_70%),linear-gradient(rgba(0,0,0,0.08)_1px,transparent_1px),linear-gradient(90deg,rgba(0,0,0,0.08)_1px,transparent_1px)] [background-size:auto,auto,64px_64px,64px_64px] [mask-image:linear-gradient(90deg,#000_0%,#000_80%,transparent_100%)] [-webkit-mask-image:linear-gradient(90deg,#000_0%,#000_80%,transparent_100%)]"
            />

            <!-- Mobile / tablet backdrop -->
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 lg:hidden [background-image:radial-gradient(30rem_26rem_at_85%_60%,rgba(220,38,38,0.26),transparent_70%),linear-gradient(rgba(0,0,0,0.07)_1px,transparent_1px),linear-gradient(90deg,rgba(0,0,0,0.07)_1px,transparent_1px)] [background-size:auto,56px_56px,56px_56px]"
            />

            <!-- Ambient glow -->
            <span
                aria-hidden="true"
                class="ps-float pointer-events-none absolute -z-10 left-[3%] top-24 h-64 w-64 rounded-full bg-[#dc2626]/25 blur-3xl sm:h-80 sm:w-80"
            />
            <span
                aria-hidden="true"
                class="ps-float-slow pointer-events-none absolute -z-10 right-[4%] top-1/3 h-72 w-72 rounded-full bg-black/10 blur-3xl"
            />
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 -z-10 h-16 bg-gradient-to-b from-transparent to-white"
            />
            <div
                class="relative mx-auto grid w-full max-w-[1300px] min-h-0 lg:min-h-[40rem] lg:grid-cols-3"
            >
                <div
                    class="relative flex items-center justify-center px-5 pb-10 pt-10 sm:px-7 sm:pb-12 sm:pt-12 lg:col-span-2 lg:justify-start lg:px-16"
                >
                    <div class="w-full max-w-[44rem]" data-aos="fade-up">
                        <span
                            class="inline-flex max-w-full items-center gap-2.5 rounded-full border border-[rgba(220,38,38,0.28)] bg-[rgba(254,242,242,0.9)] px-[0.9rem] py-[0.45rem] text-[0.72rem] font-semibold leading-[1.3] text-[#0a0a0a] shadow-[0_4px_14px_rgba(220,38,38,0.1)] backdrop-blur sm:text-[0.78rem]"
                        >
                            <span
                                class="relative flex h-2 w-2 flex-none"
                                aria-hidden="true"
                            >
                                <span
                                    class="absolute inline-flex h-full w-full rounded-full bg-[#ef4444] opacity-70 motion-safe:animate-ping"
                                />
                                <span
                                    class="relative inline-flex h-2 w-2 rounded-full bg-[#dc2626] shadow-[0_0_0_3px_rgba(220,38,38,0.18)]"
                                />
                            </span>
                            <span
                                >Available for Full-Time Roles &amp; Exciting
                                Career Opportunities</span
                            >
                        </span>

                        <p
                            class="mb-[0.15rem] mt-[1.4rem] flex items-center gap-2 text-[0.95rem] text-[#525252] sm:mt-[1.7rem]"
                        >
                            Hello, I’m
                        </p>

                        <h1
                            class="m-0 text-[clamp(2.9rem,5.2vw,4.4rem)] font-extrabold leading-[1.02] tracking-[-0.035em] text-[#0a0a0a]"
                        >
                            Hubdar
                            <span class="relative inline-block text-[#dc2626]">
                                Ali
                                <span
                                    class="absolute inset-x-0 -bottom-[0.08em] h-[0.14em] rounded-full bg-gradient-to-r from-[#dc2626]/35 via-[#ef4444]/25 to-transparent"
                                    aria-hidden="true"
                                />
                            </span>
                        </h1>

                        <div
                            class="mt-[1rem] flex flex-wrap items-center gap-x-3 gap-y-2"
                        >
                            <p
                                class="text-[clamp(1.15rem,1.7vw,1.4rem)] font-bold tracking-[-0.01em] text-[#0a0a0a]"
                            >
                                Full-Stack Laravel Developer
                            </p>
                        </div>
                        <p
                            class="mt-[1rem] max-w-[42rem] text-[clamp(0.95rem,1.15vw,1.05rem)] leading-[1.7] text-[#404040]"
                        >
                            Full-Stack Laravel Developer with 4 years of
                            experience building scalable, secure, and
                            high-performance web applications. Specialized in
                            Laravel development, digital banking solutions,
                            multi-tenant SaaS platforms, RESTful API
                            development, database optimization, and AWS cloud
                            deployments. Passionate about writing clean,
                            maintainable code and delivering reliable software
                            solutions that solve real-world business challenges.
                        </p>

                        <!-- Primary stack highlights -->
                        <div
                            class="mt-3 flex flex-wrap items-center gap-2 sm:gap-2.5"
                        >
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e5e5e5] bg-white/90 px-2.5 py-1 text-[0.72rem] font-semibold text-[#262626] shadow-[0_1px_2px_rgba(0,0,0,0.05)] backdrop-blur transition-[transform,color,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[#dc2626]/40 hover:text-[#dc2626] hover:shadow-[0_8px_18px_rgba(220,38,38,0.12)]"
                            >
                                <i
                                    class="devicon-laravel-original text-[0.95rem] leading-none text-[#dc2626]"
                                    aria-hidden="true"
                                ></i>
                                Laravel
                            </span>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e5e5e5] bg-white/90 px-2.5 py-1 text-[0.72rem] font-semibold text-[#262626] shadow-[0_1px_2px_rgba(0,0,0,0.05)] backdrop-blur transition-[transform,color,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[#dc2626]/40 hover:text-[#dc2626] hover:shadow-[0_8px_18px_rgba(220,38,38,0.12)]"
                            >
                                <i
                                    class="devicon-php-plain text-[0.95rem] leading-none text-[#dc2626]"
                                    aria-hidden="true"
                                ></i>
                                PHP 8+
                            </span>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e5e5e5] bg-white/90 px-2.5 py-1 text-[0.72rem] font-semibold text-[#262626] shadow-[0_1px_2px_rgba(0,0,0,0.05)] backdrop-blur transition-[transform,color,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[#dc2626]/40 hover:text-[#dc2626] hover:shadow-[0_8px_18px_rgba(220,38,38,0.12)]"
                            >
                                <i
                                    class="devicon-vuejs-plain text-[0.95rem] leading-none text-[#dc2626]"
                                    aria-hidden="true"
                                ></i>
                                Vue.js
                            </span>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e5e5e5] bg-white/90 px-2.5 py-1 text-[0.72rem] font-semibold text-[#262626] shadow-[0_1px_2px_rgba(0,0,0,0.05)] backdrop-blur transition-[transform,color,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[#dc2626]/40 hover:text-[#dc2626] hover:shadow-[0_8px_18px_rgba(220,38,38,0.12)]"
                            >
                                <i
                                    class="devicon-mysql-original text-[0.95rem] leading-none text-[#dc2626]"
                                    aria-hidden="true"
                                ></i>
                                MySQL
                            </span>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e5e5e5] bg-white/90 px-2.5 py-1 text-[0.72rem] font-semibold text-[#262626] shadow-[0_1px_2px_rgba(0,0,0,0.05)] backdrop-blur transition-[transform,color,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[#dc2626]/40 hover:text-[#dc2626] hover:shadow-[0_8px_18px_rgba(220,38,38,0.12)]"
                            >
                                <svg
                                    class="h-3.5 w-3.5 text-[#dc2626]"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <rect
                                        x="2"
                                        y="3"
                                        width="20"
                                        height="8"
                                        rx="2"
                                    />
                                    <rect
                                        x="2"
                                        y="13"
                                        width="20"
                                        height="8"
                                        rx="2"
                                    />
                                    <line x1="6" y1="7" x2="6.01" y2="7" />
                                    <line x1="6" y1="17" x2="6.01" y2="17" />
                                </svg>
                                REST APIs
                            </span>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#e5e5e5] bg-white/90 px-2.5 py-1 text-[0.72rem] font-semibold text-[#262626] shadow-[0_1px_2px_rgba(0,0,0,0.05)] backdrop-blur transition-[transform,color,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[#dc2626]/40 hover:text-[#dc2626] hover:shadow-[0_8px_18px_rgba(220,38,38,0.12)]"
                            >
                                <i
                                    class="devicon-amazonwebservices-plain-wordmark text-[1.2rem] leading-none text-[#dc2626]"
                                    aria-hidden="true"
                                ></i>
                                AWS
                            </span>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-[0.6rem] sm:gap-3">
                            <!-- Download CV -->
                            <a
                                href="/files/hubdar-ali-cv.pdf"
                                download
                                class="group relative rounded-full inline-flex h-[2.9rem] flex-1 basis-[calc(50%-0.3rem)] select-none items-center justify-center gap-2 overflow-hidden whitespace-nowrap border border-white/10 bg-gradient-to-b from-[#232323] to-[#0a0a0a] px-[0.9rem] text-[0.9rem] font-semibold leading-none tracking-wide text-white shadow-[0_10px_22px_rgba(0,0,0,0.25),inset_0_1px_0_rgba(255,255,255,0.14)] transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-0.5 hover:border-[#dc2626]/60 hover:shadow-[0_18px_34px_rgba(0,0,0,0.32),0_0_0_1px_rgba(220,38,38,0.35)] active:translate-y-0 active:scale-[0.97] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none sm:flex-none sm:basis-auto sm:px-5 max-[380px]:!basis-full"
                            >
                                <!-- shine sweep -->
                                <span
                                    aria-hidden="true"
                                    class="pointer-events-none absolute inset-y-0 -left-1/2 w-1/3 -skew-x-12 bg-gradient-to-r from-transparent via-white/25 to-transparent opacity-0 transition-all duration-700 ease-out group-hover:left-[130%] group-hover:opacity-100"
                                />
                                <PublicIcon
                                    name="download"
                                    class="relative h-4 w-4 text-white transition-transform duration-300 group-hover:translate-y-0.5"
                                />
                                <span class="relative text-white"
                                    >Download CV</span
                                >
                            </a>

                            <!-- Hire Me -->
                            <a
                                href="#contact"
                                class="group relative inline-flex rounded-full h-[2.9rem] flex-1 basis-[calc(50%-0.3rem)] select-none items-center justify-center gap-2 overflow-hidden whitespace-nowrap border border-white/15 bg-gradient-to-b from-[#ef4444] to-[#b91c1c] px-[0.9rem] text-[0.9rem] font-semibold leading-none tracking-wide text-white shadow-[0_10px_24px_rgba(220,38,38,0.35),inset_0_1px_0_rgba(255,255,255,0.28)] transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-0.5 hover:shadow-[0_18px_38px_rgba(220,38,38,0.5),inset_0_1px_0_rgba(255,255,255,0.35)] active:translate-y-0 active:scale-[0.97] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none sm:flex-none sm:basis-auto sm:px-5 max-[380px]:!basis-full"
                            >
                                <!-- shine sweep -->
                                <span
                                    aria-hidden="true"
                                    class="pointer-events-none absolute inset-y-0 -left-1/2 w-1/3 -skew-x-12 bg-gradient-to-r from-transparent via-white/40 to-transparent opacity-0 transition-all duration-700 ease-out group-hover:left-[130%] group-hover:opacity-100"
                                />
                                <PublicIcon
                                    name="send"
                                    class="relative h-4 w-4 text-white transition-transform duration-300 ease-out group-hover:-translate-y-0.5 group-hover:translate-x-1 group-hover:rotate-12"
                                />
                                <span class="relative text-white">Hire Me</span>
                            </a>

                            <!-- View Projects -->
                            <a
                                href="#projects"
                                class="group relative inline-flex rounded-full h-[2.9rem] basis-full select-none items-center justify-center gap-2 overflow-hidden whitespace-nowrap border border-[#d4d4d4] bg-white px-[0.9rem] text-[0.9rem] font-semibold leading-none tracking-wide text-[#0a0a0a] shadow-[0_2px_6px_rgba(0,0,0,0.05)] transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-0.5 hover:border-[#dc2626] hover:shadow-[0_14px_28px_rgba(220,38,38,0.25)] active:translate-y-0 active:scale-[0.97] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none sm:basis-auto sm:px-5 max-[380px]:!basis-full"
                            >
                                <!-- slide fill -->
                                <span
                                    aria-hidden="true"
                                    class="absolute inset-0 -translate-x-full bg-gradient-to-r from-[#dc2626] to-[#b91c1c] transition-transform duration-300 ease-out group-hover:translate-x-0"
                                />
                                <span class="relative group-hover:text-white"
                                    >View Projects</span
                                >
                                <PublicIcon
                                    name="arrow"
                                    class="relative h-4 w-4 group-hover:text-white transition-transform duration-300 ease-out group-hover:translate-x-1.5"
                                />
                            </a>
                        </div>
                    </div>
                </div>

                <aside
                    class="relative flex items-center justify-center overflow-hidden border-t border-black/10 px-5 pb-10 pt-1 backdrop-blur-[10px] [background-color:rgba(255,255,255,0.92)] [background-image:radial-gradient(22rem_18rem_at_100%_0%,rgba(220,38,38,0.08),transparent_70%)] sm:px-7 sm:pb-12 sm:pt-9 lg:col-span-1 lg:border-l lg:border-t-0 lg:px-5"
                    aria-label="Full-Stack Ecosystem"
                    data-aos="fade-left"
                >
                    <span
                        aria-hidden="true"
                        class="ps-float-slow pointer-events-none absolute -right-14 top-12 h-44 w-44 rounded-full bg-[#dc2626]/14 blur-3xl"
                    />
                    <span
                        aria-hidden="true"
                        class="ps-float pointer-events-none absolute -left-16 bottom-12 h-48 w-48 rounded-full bg-black/[0.06] blur-3xl"
                    />
                    <div class="relative w-full max-w-[26rem] lg:max-w-[23rem]">
                        <div
                            data-hero-stack
                            class="relative rounded-[1.1rem] border border-white/80 bg-white/90 p-4 shadow-[0_28px_65px_-25px_rgba(0,0,0,0.35)] ring-1 ring-black/10 backdrop-blur-xl sm:p-5"
                        >
                            <div
                                class="flex items-center justify-between gap-3"
                            >
                                <div class="flex min-w-0 items-center gap-2.5">
                                    <span
                                        class="relative flex h-11 w-11 flex-none items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-[#fef2f2] to-white ring-1 ring-[#dc2626]/20"
                                    >
                                        <svg
                                            class="h-auto w-[2.6rem]"
                                            viewBox="0 0 96 64"
                                            fill="none"
                                            aria-hidden="true"
                                        >
                                            <defs>
                                                <linearGradient
                                                    id="hxg"
                                                    x1="0"
                                                    y1="0"
                                                    x2="1"
                                                    y2="1"
                                                >
                                                    <stop
                                                        offset="0"
                                                        stop-color="#dc2626"
                                                    />
                                                    <stop
                                                        offset="1"
                                                        stop-color="#991b1b"
                                                    />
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
                                            <circle
                                                cx="48"
                                                cy="30"
                                                r="14"
                                                stroke="#dc2626"
                                                stroke-width="1.4"
                                            />
                                            <path
                                                d="M26 30H14M82 30H70M48 8V2M48 58v-6M33 14l-7-7M63 46l7 7M63 14l7-7M33 46l-7 7"
                                                stroke="url(#hxg)"
                                                stroke-width="1.2"
                                                stroke-linecap="round"
                                            />
                                            <circle
                                                cx="12"
                                                cy="30"
                                                r="2.5"
                                                fill="#dc2626"
                                            />
                                            <circle
                                                cx="84"
                                                cy="30"
                                                r="2.5"
                                                fill="#991b1b"
                                            />
                                            <circle
                                                cx="48"
                                                cy="1.5"
                                                r="2.5"
                                                fill="#ef4444"
                                            />
                                            <text
                                                x="48"
                                                y="34"
                                                text-anchor="middle"
                                                font-size="11"
                                                font-weight="700"
                                                fill="#dc2626"
                                            >
                                                API
                                            </text>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p
                                            class="truncate text-[0.8rem] font-extrabold tracking-[-0.01em] text-[#0a0a0a]"
                                        >
                                            BACKEND · FRONTEND · DEVOPS
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="my-4 h-px w-full bg-gradient-to-r from-transparent via-[#dc2626]/20 to-transparent"
                                aria-hidden="true"
                            />

                            <div class="grid grid-cols-2 gap-2.5">
                                <div
                                    class="group relative flex min-h-[4.8rem] flex-col items-center justify-center gap-1 overflow-hidden rounded-xl bg-gradient-to-br from-[#262626] to-[#0a0a0a] p-2 text-center shadow-[0_10px_22px_rgba(0,0,0,0.18)] ring-1 ring-inset ring-white/10 transition-[transform,box-shadow] duration-300 hover:-translate-y-1 hover:shadow-[0_18px_32px_-14px_rgba(0,0,0,0.5)]"
                                >
                                    <span
                                        class="text-[clamp(1.3rem,1.9vw,1.65rem)] font-bold leading-none text-white"
                                    >
                                        PHP 8+
                                    </span>
                                    <span
                                        class="text-[0.52rem] font-bold uppercase tracking-[0.16em] text-white/50"
                                    >
                                        Backend
                                    </span>
                                </div>
                                <!-- Laravel (red card, white icon) -->
                                <div
                                    class="group relative flex min-h-[4.8rem] flex-col items-center justify-center gap-1.5 overflow-hidden rounded-xl bg-gradient-to-br from-[#dc2626] to-[#991b1b] p-2 text-center shadow-[0_10px_22px_rgba(220,38,38,0.24)] ring-1 ring-inset ring-white/15 transition-[transform,box-shadow] duration-300 hover:-translate-y-1 hover:shadow-[0_18px_32px_-14px_rgba(220,38,38,0.55)]"
                                >
                                    <i
                                        class="devicon-laravel-original text-[1.75rem] leading-none text-white"
                                        aria-hidden="true"
                                    ></i>
                                    <span
                                        class="text-[0.95rem] font-semibold leading-none text-white"
                                    >
                                        Laravel
                                    </span>
                                    <span
                                        class="text-[0.52rem] font-bold uppercase tracking-[0.16em] text-white/60"
                                    >
                                        Framework
                                    </span>
                                </div>

                                <!-- React JS (black card, white icon) -->
                                <div
                                    class="group relative flex min-h-[4.8rem] flex-col items-center justify-center gap-1.5 overflow-hidden rounded-xl bg-gradient-to-br from-[#171717] to-[#050505] p-2 text-center shadow-[0_10px_22px_rgba(0,0,0,0.2)] ring-1 ring-inset ring-white/10 transition-[transform,box-shadow] duration-300 hover:-translate-y-1 hover:shadow-[0_18px_32px_-14px_rgba(0,0,0,0.55)]"
                                >
                                    <i
                                        class="devicon-react-original text-[1.6rem] leading-none text-white"
                                        aria-hidden="true"
                                    ></i>
                                    <span
                                        class="text-[0.95rem] font-semibold leading-none text-white"
                                    >
                                        React JS
                                    </span>
                                    <span
                                        class="text-[0.52rem] font-bold uppercase tracking-[0.16em] text-white/50"
                                    >
                                        Frontend
                                    </span>
                                </div>

                                <!-- Tailwind CSS (white card, dark icon) -->
                                <div
                                    class="group relative flex min-h-[4.8rem] flex-col items-center justify-center gap-1.5 overflow-hidden rounded-xl bg-gradient-to-br from-[#ffffff] to-[#f5f5f5] p-2 text-center text-[#0a0a0a] shadow-[0_10px_22px_rgba(0,0,0,0.08)] ring-1 ring-inset ring-black/10 transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1 hover:ring-[#dc2626]/35 hover:shadow-[0_18px_32px_-14px_rgba(220,38,38,0.25)]"
                                >
                                    <i
                                        class="devicon-tailwindcss-original text-[1.6rem] leading-none text-[#0a0a0a]"
                                        aria-hidden="true"
                                    ></i>
                                    <span
                                        class="text-[0.95rem] font-semibold leading-none"
                                    >
                                        Tailwind CSS
                                    </span>
                                    <span
                                        class="text-[0.52rem] font-bold uppercase tracking-[0.16em] text-[#525252]"
                                    >
                                        Styling
                                    </span>
                                </div>
                            </div>

                            <p
                                class="mb-[0.65rem] mt-[1.4rem] text-center text-[0.68rem] font-medium text-[#666666]"
                            >
                                Other Frameworks &amp; Tools
                            </p>
                            <div class="flex flex-col gap-[0.4rem]">
                                <!-- Row 1 -->
                                <div class="grid grid-cols-3 gap-[0.4rem]">
                                    <span
                                        class="group inline-flex min-h-[1.95rem] min-w-0 items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-transparent [background:linear-gradient(#fff,#fff)_padding-box,linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#171717] shadow-[0_4px_12px_rgba(0,0,0,0.1)] transition-[transform,box-shadow,color] duration-200 hover:-translate-y-0.5 hover:text-white hover:[background:linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] hover:shadow-[0_8px_16px_rgba(220,38,38,0.28)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                    >
                                        <i
                                            class="devicon-bootstrap-plain shrink-0 text-[0.95rem] leading-none text-[#dc2626] transition-colors duration-200 group-hover:text-white"
                                            aria-hidden="true"
                                        ></i>
                                        <span class="min-w-0 truncate"
                                            >Bootstrap 5</span
                                        >
                                    </span>

                                    <span
                                        class="group inline-flex min-h-[1.95rem] min-w-0 items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-transparent [background:linear-gradient(#fff,#fff)_padding-box,linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#171717] shadow-[0_4px_12px_rgba(0,0,0,0.1)] transition-[transform,box-shadow,color] duration-200 hover:-translate-y-0.5 hover:text-white hover:[background:linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] hover:shadow-[0_8px_16px_rgba(220,38,38,0.28)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                    >
                                        <i
                                            class="devicon-javascript-plain shrink-0 text-[0.95rem] leading-none text-[#dc2626] transition-colors duration-200 group-hover:text-white"
                                            aria-hidden="true"
                                        ></i>
                                        <span class="min-w-0 truncate"
                                            >JavaScript</span
                                        >
                                    </span>

                                    <span
                                        class="group inline-flex min-h-[1.95rem] min-w-0 items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-transparent [background:linear-gradient(#fff,#fff)_padding-box,linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#171717] shadow-[0_4px_12px_rgba(0,0,0,0.1)] transition-[transform,box-shadow,color] duration-200 hover:-translate-y-0.5 hover:text-white hover:[background:linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] hover:shadow-[0_8px_16px_rgba(220,38,38,0.28)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                    >
                                        <i
                                            class="devicon-jquery-plain shrink-0 text-[0.95rem] leading-none text-[#dc2626] transition-colors duration-200 group-hover:text-white"
                                            aria-hidden="true"
                                        ></i>
                                        <span class="min-w-0 truncate"
                                            >jQuery</span
                                        >
                                    </span>
                                </div>

                                <!-- Row 2 -->
                                <div class="grid grid-cols-2 gap-[0.4rem]">
                                    <span
                                        class="group inline-flex min-h-[1.95rem] min-w-0 items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-transparent [background:linear-gradient(#fff,#fff)_padding-box,linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#171717] shadow-[0_4px_12px_rgba(0,0,0,0.1)] transition-[transform,box-shadow,color] duration-200 hover:-translate-y-0.5 hover:text-white hover:[background:linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] hover:shadow-[0_8px_16px_rgba(220,38,38,0.28)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                    >
                                        <i
                                            class="devicon-github-original shrink-0 text-[0.95rem] leading-none text-[#dc2626] transition-colors duration-200 group-hover:text-white"
                                            aria-hidden="true"
                                        ></i>
                                        <span class="min-w-0 truncate"
                                            >GitHub</span
                                        >
                                    </span>

                                    <span
                                        class="group inline-flex min-h-[1.95rem] min-w-0 items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-transparent [background:linear-gradient(#fff,#fff)_padding-box,linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#171717] shadow-[0_4px_12px_rgba(0,0,0,0.1)] transition-[transform,box-shadow,color] duration-200 hover:-translate-y-0.5 hover:text-white hover:[background:linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] hover:shadow-[0_8px_16px_rgba(220,38,38,0.28)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                    >
                                        <i
                                            class="devicon-docker-plain shrink-0 text-[0.95rem] leading-none text-[#dc2626] transition-colors duration-200 group-hover:text-white"
                                            aria-hidden="true"
                                        ></i>
                                        <span class="min-w-0 truncate"
                                            >Docker</span
                                        >
                                    </span>

                                    <span
                                        class="group inline-flex min-h-[1.95rem] min-w-0 items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-transparent [background:linear-gradient(#fff,#fff)_padding-box,linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#171717] shadow-[0_4px_12px_rgba(0,0,0,0.1)] transition-[transform,box-shadow,color] duration-200 hover:-translate-y-0.5 hover:text-white hover:[background:linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] hover:shadow-[0_8px_16px_rgba(220,38,38,0.28)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                    >
                                        <i
                                            class="devicon-postman-plain shrink-0 text-[0.95rem] leading-none text-[#dc2626] transition-colors duration-200 group-hover:text-white"
                                            aria-hidden="true"
                                        ></i>
                                        <span class="min-w-0 truncate"
                                            >Postman</span
                                        >
                                    </span>

                                    <span
                                        class="group inline-flex min-h-[1.95rem] min-w-0 items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-transparent [background:linear-gradient(#fff,#fff)_padding-box,linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#171717] shadow-[0_4px_12px_rgba(0,0,0,0.1)] transition-[transform,box-shadow,color] duration-200 hover:-translate-y-0.5 hover:text-white hover:[background:linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] hover:shadow-[0_8px_16px_rgba(220,38,38,0.28)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                    >
                                        <i
                                            class="devicon-google-plain shrink-0 text-[0.95rem] leading-none text-[#dc2626] transition-colors duration-200 group-hover:text-white"
                                            aria-hidden="true"
                                        ></i>
                                        <span class="min-w-0 truncate"
                                            >Google APIs</span
                                        >
                                    </span>
                                </div>

                                <!-- Row 3 -->
                                <div class="grid grid-cols-2 gap-[0.4rem]">
                                    <span
                                        class="group inline-flex min-h-[1.95rem] min-w-0 items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-transparent [background:linear-gradient(#fff,#fff)_padding-box,linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#171717] shadow-[0_4px_12px_rgba(0,0,0,0.1)] transition-[transform,box-shadow,color] duration-200 hover:-translate-y-0.5 hover:text-white hover:[background:linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] hover:shadow-[0_8px_16px_rgba(220,38,38,0.28)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                    >
                                        <svg
                                            class="h-[0.95rem] w-[0.95rem] shrink-0 text-[#dc2626] transition-colors duration-200 group-hover:text-white"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <rect
                                                x="3"
                                                y="11"
                                                width="18"
                                                height="11"
                                                rx="2"
                                            />
                                            <path
                                                d="M7 11V7a5 5 0 0 1 10 0v4"
                                            />
                                        </svg>
                                        <span class="min-w-0 truncate"
                                            >JWT &amp; OAuth</span
                                        >
                                    </span>

                                    <span
                                        class="group inline-flex min-h-[1.95rem] min-w-0 items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-transparent [background:linear-gradient(#fff,#fff)_padding-box,linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#171717] shadow-[0_4px_12px_rgba(0,0,0,0.1)] transition-[transform,box-shadow,color] duration-200 hover:-translate-y-0.5 hover:text-white hover:[background:linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] hover:shadow-[0_8px_16px_rgba(220,38,38,0.28)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                    >
                                        <svg
                                            class="h-[0.95rem] w-[0.95rem] shrink-0 text-[#dc2626] transition-colors duration-200 group-hover:text-white"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <rect
                                                x="2"
                                                y="5"
                                                width="20"
                                                height="14"
                                                rx="2"
                                            />
                                            <line
                                                x1="2"
                                                y1="10"
                                                x2="22"
                                                y2="10"
                                            />
                                        </svg>
                                        <span class="min-w-0 truncate"
                                            >Payment Gateways</span
                                        >
                                    </span>
                                </div>

                                <!-- Row 4 -->
                                <div class="grid grid-cols-1 gap-[0.4rem]">
                                    <span
                                        class="group inline-flex min-h-[1.95rem] min-w-0 items-center justify-center gap-[0.4rem] whitespace-nowrap rounded-full border border-transparent [background:linear-gradient(#fff,#fff)_padding-box,linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] px-[0.55rem] py-1 text-[0.7rem] font-medium text-[#171717] shadow-[0_4px_12px_rgba(0,0,0,0.1)] transition-[transform,box-shadow,color] duration-200 hover:-translate-y-0.5 hover:text-white hover:[background:linear-gradient(90deg,#0a0a0a,#dc2626)_border-box] hover:shadow-[0_8px_16px_rgba(220,38,38,0.28)] max-[380px]:px-[0.45rem] max-[380px]:text-[0.66rem]"
                                    >
                                        <svg
                                            class="h-[0.95rem] w-[0.95rem] shrink-0 text-[#dc2626] transition-colors duration-200 group-hover:text-white"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <rect
                                                x="2"
                                                y="3"
                                                width="20"
                                                height="8"
                                                rx="2"
                                            />
                                            <rect
                                                x="2"
                                                y="13"
                                                width="20"
                                                height="8"
                                                rx="2"
                                            />
                                            <line
                                                x1="6"
                                                y1="7"
                                                x2="6.01"
                                                y2="7"
                                            />
                                            <line
                                                x1="6"
                                                y1="17"
                                                x2="6.01"
                                                y2="17"
                                            />
                                        </svg>
                                        <span class="min-w-0 truncate"
                                            >cPanel (Hostinger, GoDaddy)</span
                                        >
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
            class="relative isolate overflow-hidden py-[clamp(3.5rem,7vw,6rem)] text-[#262626] [background-color:#fafafa] [background-image:linear-gradient(rgba(0,0,0,0.035)_1px,transparent_1px),linear-gradient(90deg,rgba(0,0,0,0.035)_1px,transparent_1px)] [background-size:56px_56px]"
        >
            <span
                aria-hidden="true"
                class="ps-float-slow pointer-events-none absolute -right-24 top-16 -z-10 h-72 w-72 rounded-full bg-[#dc2626]/20 blur-3xl"
            />
            <span
                aria-hidden="true"
                class="ps-float pointer-events-none absolute -left-20 bottom-8 -z-10 h-64 w-64 rounded-full bg-black/10 blur-3xl"
            />
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[2px] bg-gradient-to-r from-transparent via-[#dc2626]/70 to-transparent"
            />

            <!-- Decorative orbit in the header free space -->
            <div
                aria-hidden="true"
                class="pointer-events-none absolute right-[7%] top-[7.5rem] -z-10 hidden lg:block"
            >
                <div class="relative h-44 w-44">
                    <span
                        class="ps-orbit absolute inset-0 rounded-full border border-dashed border-[#dc2626]/50"
                    />
                    <span
                        class="absolute inset-6 rounded-full border border-black/20"
                    />
                    <span
                        class="ps-float absolute left-1/2 top-0 h-3 w-3 -translate-x-1/2 rounded-full bg-[#dc2626] shadow-[0_0_0_6px_rgba(220,38,38,0.2)]"
                    />
                    <span
                        class="ps-float-slow absolute bottom-2 right-4 h-2.5 w-2.5 rounded-full bg-[#0a0a0a] shadow-[0_0_0_5px_rgba(0,0,0,0.12)]"
                    />
                    <span
                        class="absolute bottom-9 left-4 h-2 w-2 rounded-full bg-[#ef4444]/70"
                    />
                </div>
            </div>
            <div
                class="relative mx-auto w-full max-w-[1300px] px-[clamp(1rem,4vw,2rem)]"
            >
                <header
                    class="mb-[clamp(2rem,4vw,3rem)] max-w-[46rem]"
                    data-aos="fade-up"
                >
                    <h2
                        class="m-0 text-[clamp(1.75rem,3.2vw,2.5rem)] font-extrabold leading-[1.1] tracking-[-0.03em] text-[#0a0a0a] max-[639px]:tracking-[-0.02em]"
                    >
                        Building Scalable Solutions with
                        <span class="text-[#dc2626]"
                            >Innovation &amp; Excellence</span
                        >
                    </h2>
                    <p
                        class="mt-[0.95rem] text-[clamp(0.9rem,1.1vw,1rem)] leading-[1.65] text-[#525252]"
                    >
                        I'm a Full-Stack Laravel Developer at
                        <strong class="text-[#dc2626]"
                            >SmartAi Soft, Lahore,</strong
                        >
                        with <strong class="text-[#dc2626]">4 years</strong>of
                        experience building secure, scalable, and
                        high-performance web applications. I specialize in
                        Laravel, PHP, API development, multi-tenant SaaS
                        platforms, and Financial Technology Solutions,
                        transforming complex business requirements into reliable
                        software.
                    </p>
                </header>

                <div class="grid items-stretch gap-5 lg:grid-cols-3 lg:gap-6">
                    <!-- ===================== Profile overview ===================== -->
                    <article
                        class="relative flex flex-col overflow-hidden rounded-md border border-neutral-200 bg-white shadow-[0_1px_2px_rgba(0,0,0,0.04),0_20px_44px_-24px_rgba(0,0,0,0.18)] lg:col-span-2"
                        data-aos="fade-up"
                    >
                        <!-- Header -->
                        <header
                            class="relative border-b border-neutral-100 bg-gradient-to-b from-red-50/70 to-white px-6 pb-5 pt-6 sm:px-8"
                        >
                            <span
                                aria-hidden="true"
                                class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-red-600 via-red-500 to-neutral-900"
                            ></span>

                            <div class="flex flex-wrap items-center gap-4">
                                <span
                                    class="relative inline-flex h-14 w-14 flex-none items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-800 text-lg font-extrabold tracking-tight text-white shadow-lg shadow-red-600/25 ring-4 ring-white"
                                >
                                    HA
                                    <span
                                        class="absolute -bottom-1.5 -right-1.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-white text-red-600 shadow ring-1 ring-neutral-200"
                                    >
                                        <svg
                                            class="h-3 w-3"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </span>
                                </span>

                                <div class="min-w-0 flex-1">
                                    <h3
                                        class="m-0 text-xl font-extrabold tracking-tight text-neutral-950"
                                    >
                                        Hubdar Ali
                                    </h3>
                                    <p
                                        class="m-0 mt-0.5 text-sm text-neutral-600"
                                    >
                                        Full-Stack Laravel Developer
                                        <span class="mx-1.5 text-neutral-300"
                                            >/</span
                                        >
                                        SmartAi Soft, Lahore
                                    </p>
                                </div>

                                <span
                                    class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700"
                                >
                                    <span class="relative flex h-2 w-2">
                                        <span
                                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-500 opacity-60 motion-reduce:animate-none"
                                        ></span>
                                        <span
                                            class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"
                                        ></span>
                                    </span>
                                    Open to work
                                </span>
                            </div>
                        </header>

                        <!-- Body -->
                        <div class="flex-1 space-y-7 px-6 py-6 sm:px-8">
                            <!-- Bio -->
                            <div class="space-y-3">
                                <p
                                    class="m-0 max-w-[68ch] border-l-4 border-red-600 pl-4 text-base font-medium leading-relaxed text-neutral-900"
                                >
                                    I'm Hubdar Ali, a Full-Stack Laravel
                                    Developer based in Lahore, Pakistan, with 4
                                    years of experience building scalable web
                                    applications, secure REST APIs, and dynamic
                                    business solutions. I specialize in Laravel
                                    development, backend architecture, database
                                    optimization, and modern frontend
                                    integration.
                                </p>
                                <p
                                    class="m-0 max-w-[68ch] text-sm leading-7 text-neutral-600"
                                >
                                    Currently at
                                    <strong
                                        class="font-semibold text-neutral-950"
                                        >SmartAi Soft, Lahore</strong
                                    >, I engineer mission-critical applications
                                    including the
                                    <strong
                                        class="font-semibold text-neutral-950"
                                        >Agency Banking App</strong
                                    >
                                    (Laravel 12, React Native) and
                                    <strong
                                        class="font-semibold text-neutral-950"
                                        >Instivio</strong
                                    >, a multi-tenant SaaS institute management
                                    system spanning 20+ modules. Across 12+ live
                                    client deployments, I have achieved up to
                                    <strong
                                        class="font-semibold text-neutral-950"
                                        >95% performance improvements</strong
                                    >
                                    via query optimization and handled
                                    deployments across AWS (EC2, S3, RDS),
                                    Hostinger, GoDaddy, and Render.
                                </p>
                            </div>

                            <!-- Live websites -->
                            <section>
                                <div
                                    class="flex flex-wrap items-end justify-between gap-2"
                                >
                                    <div>
                                        <h4
                                            class="m-0 flex items-center gap-2 text-sm font-bold text-neutral-950"
                                        >
                                            <span
                                                class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-red-50 text-red-600"
                                            >
                                                <svg
                                                    class="h-3.5 w-3.5"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    aria-hidden="true"
                                                >
                                                    <circle
                                                        cx="12"
                                                        cy="12"
                                                        r="10"
                                                    />
                                                    <path d="M2 12h20" />
                                                    <path
                                                        d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"
                                                    />
                                                </svg>
                                            </span>
                                            Live websites delivered
                                            <span
                                                class="rounded-full bg-red-600 px-2 py-0.5 text-[0.68rem] font-bold leading-none text-white"
                                                >12</span
                                            >
                                        </h4>
                                        <p
                                            class="m-0 mt-1 text-xs text-neutral-500"
                                        >
                                            Select a project to open the live
                                            site in a new tab.
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="mt-3 grid gap-2.5 sm:grid-cols-2 xl:grid-cols-3"
                                >
                                    <!-- 1. Instivio -->
                                    <a
                                        href="https://instivio.com/"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Instivio (opens in a new tab)"
                                        class="group/site flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-3 no-underline shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:shadow-md focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-red-600/45 motion-reduce:transition-none"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-800 text-sm font-extrabold text-white shadow-sm"
                                            >IN</span
                                        >
                                        <span class="min-w-0 flex-1"
                                            ><span
                                                class="block truncate text-sm font-semibold text-neutral-950"
                                                >Instivio</span
                                            ><span
                                                class="block truncate text-xs text-neutral-500"
                                                >instivio.com</span
                                            ></span
                                        >
                                        <svg
                                            class="h-4 w-4 flex-none text-neutral-300 transition duration-200 group-hover/site:-translate-y-0.5 group-hover/site:translate-x-0.5 group-hover/site:text-red-600"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                    <!-- 2. SmartAiSoft -->
                                    <a
                                        href="https://smartaisoft.com"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="SmartAiSoft (opens in a new tab)"
                                        class="group/site flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-3 no-underline shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:shadow-md focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-red-600/45 motion-reduce:transition-none"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-full bg-gradient-to-br from-neutral-700 to-neutral-950 text-sm font-extrabold text-white shadow-sm"
                                            >SA</span
                                        >
                                        <span class="min-w-0 flex-1"
                                            ><span
                                                class="block truncate text-sm font-semibold text-neutral-950"
                                                >SmartAiSoft</span
                                            ><span
                                                class="block truncate text-xs text-neutral-500"
                                                >smartaisoft.com</span
                                            ></span
                                        >
                                        <svg
                                            class="h-4 w-4 flex-none text-neutral-300 transition duration-200 group-hover/site:-translate-y-0.5 group-hover/site:translate-x-0.5 group-hover/site:text-red-600"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                    <!-- 3. ZK Agency App -->
                                    <a
                                        href="https://zkagencyapp.com"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="ZK Agency App (opens in a new tab)"
                                        class="group/site flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-3 no-underline shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:shadow-md focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-red-600/45 motion-reduce:transition-none"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-800 text-sm font-extrabold text-white shadow-sm"
                                            >ZA</span
                                        >
                                        <span class="min-w-0 flex-1"
                                            ><span
                                                class="block truncate text-sm font-semibold text-neutral-950"
                                                >ZK Agency App</span
                                            ><span
                                                class="block truncate text-xs text-neutral-500"
                                                >zkagencyapp.com</span
                                            ></span
                                        >
                                        <svg
                                            class="h-4 w-4 flex-none text-neutral-300 transition duration-200 group-hover/site:-translate-y-0.5 group-hover/site:translate-x-0.5 group-hover/site:text-red-600"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                    <!-- 4. Salamah Services -->
                                    <a
                                        href="https://salamahservices.sa"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Salamah Services (opens in a new tab)"
                                        class="group/site flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-3 no-underline shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:shadow-md focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-red-600/45 motion-reduce:transition-none"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-full bg-gradient-to-br from-neutral-700 to-neutral-950 text-sm font-extrabold text-white shadow-sm"
                                            >SS</span
                                        >
                                        <span class="min-w-0 flex-1"
                                            ><span
                                                class="block truncate text-sm font-semibold text-neutral-950"
                                                >Salamah Services</span
                                            ><span
                                                class="block truncate text-xs text-neutral-500"
                                                >salamahservices.sa</span
                                            ></span
                                        >
                                        <svg
                                            class="h-4 w-4 flex-none text-neutral-300 transition duration-200 group-hover/site:-translate-y-0.5 group-hover/site:translate-x-0.5 group-hover/site:text-red-600"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                    <!-- 5. Bees Daycare -->
                                    <a
                                        href="https://beesdaycare.com"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Bees Daycare (opens in a new tab)"
                                        class="group/site flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-3 no-underline shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:shadow-md focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-red-600/45 motion-reduce:transition-none"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-800 text-sm font-extrabold text-white shadow-sm"
                                            >BD</span
                                        >
                                        <span class="min-w-0 flex-1"
                                            ><span
                                                class="block truncate text-sm font-semibold text-neutral-950"
                                                >Bees Daycare</span
                                            ><span
                                                class="block truncate text-xs text-neutral-500"
                                                >beesdaycare.com</span
                                            ></span
                                        >
                                        <svg
                                            class="h-4 w-4 flex-none text-neutral-300 transition duration-200 group-hover/site:-translate-y-0.5 group-hover/site:translate-x-0.5 group-hover/site:text-red-600"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                    <!-- 6. ANZWAY -->
                                    <a
                                        href="https://anzway.com"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="ANZWAY Institutes (opens in a new tab)"
                                        class="group/site flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-3 no-underline shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:shadow-md focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-red-600/45 motion-reduce:transition-none"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-full bg-gradient-to-br from-neutral-700 to-neutral-950 text-sm font-extrabold text-white shadow-sm"
                                            >AZ</span
                                        >
                                        <span class="min-w-0 flex-1"
                                            ><span
                                                class="block truncate text-sm font-semibold text-neutral-950"
                                                >ANZWAY Institutes</span
                                            ><span
                                                class="block truncate text-xs text-neutral-500"
                                                >anzway.com</span
                                            ></span
                                        >
                                        <svg
                                            class="h-4 w-4 flex-none text-neutral-300 transition duration-200 group-hover/site:-translate-y-0.5 group-hover/site:translate-x-0.5 group-hover/site:text-red-600"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                    <!-- 7. Al-Wahidi Institute -->
                                    <a
                                        href="https://alwahidinstitute.com/"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Al-Wahidi Institute (opens in a new tab)"
                                        class="group/site flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-3 no-underline shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:shadow-md focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-red-600/45 motion-reduce:transition-none"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-800 text-sm font-extrabold text-white shadow-sm"
                                            >AW</span
                                        >
                                        <span class="min-w-0 flex-1"
                                            ><span
                                                class="block truncate text-sm font-semibold text-neutral-950"
                                                >Al-Wahidi Institute</span
                                            ><span
                                                class="block truncate text-xs text-neutral-500"
                                                >alwahidinstitute.com</span
                                            ></span
                                        >
                                        <svg
                                            class="h-4 w-4 flex-none text-neutral-300 transition duration-200 group-hover/site:-translate-y-0.5 group-hover/site:translate-x-0.5 group-hover/site:text-red-600"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                    <!-- 8. Queen's College -->
                                    <a
                                        href="https://qcnkhp.com/"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Queen's College of Nursing &amp; Allied Health Sciences (opens in a new tab)"
                                        class="group/site flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-3 no-underline shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:shadow-md focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-red-600/45 motion-reduce:transition-none"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-full bg-gradient-to-br from-neutral-700 to-neutral-950 text-sm font-extrabold text-white shadow-sm"
                                            >QC</span
                                        >
                                        <span class="min-w-0 flex-1"
                                            ><span
                                                class="block truncate text-sm font-semibold text-neutral-950"
                                                >Queen's College of
                                                Nursing</span
                                            ><span
                                                class="block truncate text-xs text-neutral-500"
                                                >qcnkhp.com</span
                                            ></span
                                        >
                                        <svg
                                            class="h-4 w-4 flex-none text-neutral-300 transition duration-200 group-hover/site:-translate-y-0.5 group-hover/site:translate-x-0.5 group-hover/site:text-red-600"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                    <!-- 9. Mehrwebsoft -->
                                    <a
                                        href="http://mehrwebsoft.com"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Mehrwebsoft (opens in a new tab)"
                                        class="group/site flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-3 no-underline shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:shadow-md focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-red-600/45 motion-reduce:transition-none"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-800 text-sm font-extrabold text-white shadow-sm"
                                            >MS</span
                                        >
                                        <span class="min-w-0 flex-1"
                                            ><span
                                                class="block truncate text-sm font-semibold text-neutral-950"
                                                >Mehrwebsoft</span
                                            ><span
                                                class="block truncate text-xs text-neutral-500"
                                                >mehrwebsoft.com</span
                                            ></span
                                        >
                                        <svg
                                            class="h-4 w-4 flex-none text-neutral-300 transition duration-200 group-hover/site:-translate-y-0.5 group-hover/site:translate-x-0.5 group-hover/site:text-red-600"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                    <!-- 10. Faisal Al Fadl -->
                                    <a
                                        href="https://faisalalfadl.sa"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Faisal Al Fadl (opens in a new tab)"
                                        class="group/site flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-3 no-underline shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:shadow-md focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-red-600/45 motion-reduce:transition-none"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-full bg-gradient-to-br from-neutral-700 to-neutral-950 text-sm font-extrabold text-white shadow-sm"
                                            >FF</span
                                        >
                                        <span class="min-w-0 flex-1"
                                            ><span
                                                class="block truncate text-sm font-semibold text-neutral-950"
                                                >Faisal Al Fadl</span
                                            ><span
                                                class="block truncate text-xs text-neutral-500"
                                                >faisalalfadl.sa</span
                                            ></span
                                        >
                                        <svg
                                            class="h-4 w-4 flex-none text-neutral-300 transition duration-200 group-hover/site:-translate-y-0.5 group-hover/site:translate-x-0.5 group-hover/site:text-red-600"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>

                                    <!-- 11. Thinkrill -->
                                    <a
                                        href="https://thinkrill.com"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Thinkrill (opens in a new tab)"
                                        class="group/site flex items-center gap-3 rounded-xl border border-neutral-200 bg-white p-3 no-underline shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:shadow-md focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-red-600/45 motion-reduce:transition-none"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-800 text-sm font-extrabold text-white shadow-sm"
                                            >TH</span
                                        >
                                        <span class="min-w-0 flex-1"
                                            ><span
                                                class="block truncate text-sm font-semibold text-neutral-950"
                                                >Thinkrill</span
                                            ><span
                                                class="block truncate text-xs text-neutral-500"
                                                >thinkrill.com</span
                                            ></span
                                        >
                                        <svg
                                            class="h-4 w-4 flex-none text-neutral-300 transition duration-200 group-hover/site:-translate-y-0.5 group-hover/site:translate-x-0.5 group-hover/site:text-red-600"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                    </a>
                                </div>
                            </section>
                        </div>
                    </article>

                    <!-- ===================== Sidebar ===================== -->
                    <aside
                        class="flex flex-col gap-4 lg:col-span-1"
                        data-aos="fade-up"
                        data-aos-delay="100"
                    >
                        <!-- Career snapshot -->
                        <section
                            class="rounded-md border border-neutral-200 bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04),0_20px_44px_-24px_rgba(0,0,0,0.18)]"
                        >
                            <header class="flex items-center gap-3">
                                <span
                                    class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-xl bg-red-50 text-red-600 ring-1 ring-red-100"
                                >
                                    <svg
                                        class="h-[1.1rem] w-[1.1rem]"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"
                                        />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <h3
                                        class="m-0 text-base font-extrabold tracking-tight text-neutral-950"
                                    >
                                        Career snapshot
                                    </h3>
                                    <p
                                        class="m-0 text-xs leading-5 text-neutral-500"
                                    >
                                        Summary, availability and background.
                                    </p>
                                </div>
                            </header>

                            <dl
                                class="m-0 mt-4 divide-y divide-neutral-100 border-t border-neutral-100"
                            >
                                <div
                                    class="grid grid-cols-[6.5rem_1fr] items-baseline gap-3 py-2.5 max-[639px]:grid-cols-1 max-[639px]:gap-0.5"
                                >
                                    <dt
                                        class="text-xs font-medium text-neutral-500"
                                    >
                                        Full name
                                    </dt>
                                    <dd
                                        class="m-0 text-[0.82rem] font-semibold leading-5 text-neutral-900"
                                    >
                                        Hubdar Ali
                                    </dd>
                                </div>
                                <div
                                    class="grid grid-cols-[6.5rem_1fr] items-baseline gap-3 py-2.5 max-[639px]:grid-cols-1 max-[639px]:gap-0.5"
                                >
                                    <dt
                                        class="text-xs font-medium text-neutral-500"
                                    >
                                        Role
                                    </dt>
                                    <dd
                                        class="m-0 text-[0.82rem] font-semibold leading-5 text-neutral-900"
                                    >
                                        <strong class="text-[#dc2626]"
                                            >Full-Stack Laravel
                                            Developer</strong
                                        >
                                    </dd>
                                </div>
                                <div
                                    class="grid grid-cols-[6.5rem_1fr] items-baseline gap-3 py-2.5 max-[639px]:grid-cols-1 max-[639px]:gap-0.5"
                                >
                                    <dt
                                        class="text-xs font-medium text-neutral-500"
                                    >
                                        Employer
                                    </dt>
                                    <dd
                                        class="m-0 text-[0.82rem] font-semibold leading-5 text-neutral-900"
                                    >
                                        <strong class="text-[#dc2626]"
                                            >SmartAi Soft, Lahore</strong
                                        >
                                    </dd>
                                </div>
                                <div
                                    class="grid grid-cols-[6.5rem_1fr] items-baseline gap-3 py-2.5 max-[639px]:grid-cols-1 max-[639px]:gap-0.5"
                                >
                                    <dt
                                        class="text-xs font-medium text-neutral-500"
                                    >
                                        Experience
                                    </dt>
                                    <dd
                                        class="m-0 text-[0.82rem] font-semibold leading-5 text-neutral-900"
                                    >
                                        4 years
                                    </dd>
                                </div>
                                <div
                                    class="grid grid-cols-[6.5rem_1fr] items-baseline gap-3 py-2.5 max-[639px]:grid-cols-1 max-[639px]:gap-0.5"
                                >
                                    <dt
                                        class="text-xs font-medium text-neutral-500"
                                    >
                                        Languages
                                    </dt>
                                    <dd
                                        class="m-0 text-[0.82rem] font-semibold leading-5 text-neutral-900"
                                    >
                                        English, Urdu
                                    </dd>
                                </div>
                                <div
                                    class="grid grid-cols-[6.5rem_1fr] items-baseline gap-3 py-2.5 max-[639px]:grid-cols-1 max-[639px]:gap-0.5"
                                >
                                    <dt
                                        class="text-xs font-medium text-neutral-500"
                                    >
                                        Location
                                    </dt>
                                    <dd
                                        class="m-0 text-[0.82rem] font-semibold leading-5 text-neutral-900"
                                    >
                                        Lahore, Pakistan
                                    </dd>
                                </div>
                                <div
                                    class="grid grid-cols-[6.5rem_1fr] items-baseline gap-3 py-2.5 max-[639px]:grid-cols-1 max-[639px]:gap-0.5"
                                >
                                    <dt
                                        class="text-xs font-medium text-neutral-500"
                                    >
                                        Availability
                                    </dt>
                                    <dd
                                        class="m-0 text-[0.82rem] font-semibold leading-5 text-neutral-900"
                                    >
                                        <strong class="text-[#dc2626]"
                                            >Full-time Role</strong
                                        >
                                    </dd>
                                </div>
                            </dl>
                        </section>

                        <!-- Collaboration -->
                        <section
                            class="rounded-md border border-neutral-200 bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04),0_20px_44px_-24px_rgba(0,0,0,0.18)]"
                        >
                            <header class="flex items-center gap-3">
                                <span
                                    class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-xl bg-red-50 text-red-600 ring-1 ring-red-100"
                                >
                                    <svg
                                        class="h-[1.1rem] w-[1.1rem]"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"
                                        />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <h3
                                        class="m-0 text-base font-extrabold tracking-tight text-neutral-950"
                                    >
                                        Engineering &amp; delivery
                                    </h3>
                                    <p
                                        class="m-0 text-xs leading-5 text-neutral-500"
                                    >
                                        Security, performance, architecture and
                                        deployment.
                                    </p>
                                </div>
                            </header>

                            <ul class="m-0 mt-10 grid list-none gap-3 p-0">
                                <li
                                    class="flex items-start gap-3 text-sm leading-6 text-neutral-700"
                                >
                                    <span
                                        class="mt-0.5 inline-flex h-5 w-5 flex-none items-center justify-center rounded-full bg-red-50 text-red-600 ring-1 ring-red-100"
                                    >
                                        <svg
                                            class="h-3 w-3"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </span>
                                    <span
                                        >Daily Git &amp; GitHub collaboration
                                        with frontend devs, designers &amp;
                                        PMs</span
                                    >
                                </li>
                                <li
                                    class="flex items-start gap-3 text-sm leading-6 text-neutral-700"
                                >
                                    <span
                                        class="mt-0.5 inline-flex h-5 w-5 flex-none items-center justify-center rounded-full bg-red-50 text-red-600 ring-1 ring-red-100"
                                    >
                                        <svg
                                            class="h-3 w-3"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </span>
                                    <span
                                        >Security-first API design with JWT,
                                        OAuth &amp; role-based permissions</span
                                    >
                                </li>
                                <li
                                    class="flex items-start gap-3 text-sm leading-6 text-neutral-700"
                                >
                                    <span
                                        class="mt-0.5 inline-flex h-5 w-5 flex-none items-center justify-center rounded-full bg-red-50 text-red-600 ring-1 ring-red-100"
                                    >
                                        <svg
                                            class="h-3 w-3"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </span>
                                    <span
                                        >End-to-end deployment ownership on AWS
                                        (EC2, S3, RDS), Hostinger, GoDaddy &amp;
                                        Render</span
                                    >
                                </li>
                                <li
                                    class="flex items-start gap-3 text-sm leading-6 text-neutral-700"
                                >
                                    <span
                                        class="mt-0.5 inline-flex h-5 w-5 flex-none items-center justify-center rounded-full bg-red-50 text-red-600 ring-1 ring-red-100"
                                    >
                                        <svg
                                            class="h-3 w-3"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </span>
                                    <span
                                        >Database query optimization delivering
                                        up to 95% faster performance</span
                                    >
                                </li>
                                <li
                                    class="flex items-start gap-3 text-sm leading-6 text-neutral-700"
                                >
                                    <span
                                        class="mt-0.5 inline-flex h-5 w-5 flex-none items-center justify-center rounded-full bg-red-50 text-red-600 ring-1 ring-red-100"
                                    >
                                        <svg
                                            class="h-3 w-3"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    </span>
                                    <span
                                        >Multi-tenant SaaS architecture built
                                        across 20+ modules (Instivio)</span
                                    >
                                </li>
                            </ul>
                        </section>
                    </aside>
                </div>
            </div>
        </section>

        <!-- ================================================================
             03. SKILLS
             ================================================================ -->
        <section
            id="skills"
            class="relative isolate overflow-hidden py-[clamp(3.5rem,7vw,6rem)] text-[#262626] [background-color:#fafafa] [background-image:linear-gradient(rgba(0,0,0,0.035)_1px,transparent_1px),linear-gradient(90deg,rgba(0,0,0,0.035)_1px,transparent_1px)] [background-size:56px_56px]"
            :class="{ 'skills-visible': skillsInView }"
        >
            <span
                aria-hidden="true"
                class="ps-float-slow pointer-events-none absolute -right-24 top-24 -z-10 h-80 w-80 rounded-full bg-[#dc2626]/[0.08] blur-3xl"
            />
            <span
                aria-hidden="true"
                class="ps-float pointer-events-none absolute -left-24 bottom-16 -z-10 h-72 w-72 rounded-full bg-black/[0.04] blur-3xl"
            />
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-px bg-gradient-to-r from-transparent via-[#dc2626]/35 to-transparent"
            />
            <span
                aria-hidden="true"
                class="ps-float pointer-events-none absolute left-[12%] top-[18%] -z-10 h-2 w-2 rounded-full bg-[#dc2626]/30"
            />
            <span
                aria-hidden="true"
                class="ps-float-slow pointer-events-none absolute right-[16%] top-[42%] -z-10 h-1.5 w-1.5 rounded-full bg-[#0a0a0a]/30"
            />
            <span
                aria-hidden="true"
                class="ps-float pointer-events-none absolute bottom-[22%] left-[8%] -z-10 h-1.5 w-1.5 rounded-full bg-[#ef4444]/40"
            />

            <div
                class="relative mx-auto w-full max-w-[1180px] px-[clamp(1rem,4vw,2rem)]"
            >
                <header
                    class="mb-[clamp(2rem,4vw,3rem)] flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between"
                    data-aos="fade-up"
                >
                    <div class="max-w-[40rem]">
                        <h2
                            class="m-0 text-[clamp(1.75rem,3.2vw,2.5rem)] font-extrabold leading-[1.1] tracking-[-0.03em] text-[#0a0a0a] max-[639px]:tracking-[-0.02em]"
                        >
                            Skills that power
                            <span class="text-[#dc2626]"
                                >scalable software</span
                            >
                        </h2>

                        <p
                            class="mt-[0.9rem] max-w-[38rem] text-[clamp(0.9rem,1.1vw,1rem)] leading-[1.65] text-[#525252]"
                        >
                            Backend engineering with Laravel and PHP, secure
                            REST APIs, database optimization, modern frontend
                            development and AWS deployment, applied across live
                            client projects.
                        </p>
                    </div>

                    <!-- Three-dot infinite ornament -->
                    <div
                        aria-hidden="true"
                        class="relative hidden h-44 w-44 flex-none shrink-0 self-center lg:block"
                    >
                        <span
                            class="ps-orbit absolute inset-0 rounded-full border border-dashed border-[#dc2626]/20"
                        />
                        <span
                            class="absolute inset-7 rounded-full border border-black/10"
                        />
                        <span
                            class="ps-float absolute left-1/2 top-0 h-2.5 w-2.5 -translate-x-1/2 rounded-full bg-[#dc2626]/80 shadow-[0_0_0_5px_rgba(220,38,38,0.12)]"
                        />
                        <span
                            class="ps-float-slow absolute bottom-2 right-4 h-2 w-2 rounded-full bg-[#0a0a0a]/75 shadow-[0_0_0_4px_rgba(0,0,0,0.08)]"
                        />
                        <span
                            class="absolute bottom-10 left-3 h-1.5 w-1.5 rounded-full bg-[#ef4444]/45"
                        />
                        <div
                            class="absolute inset-0 flex items-center justify-center"
                        >
                            <div
                                class="flex flex-col items-center gap-2 rounded-2xl border border-[#e5e5e5] bg-white/90 px-4 py-3 shadow-[0_14px_30px_rgba(0,0,0,0.08)] backdrop-blur"
                            >
                                <span
                                    class="ps-dots text-[#dc2626]"
                                    style="--ps-dot: 0.5rem; gap: 0.3rem"
                                    ><span></span><span></span><span></span
                                ></span>
                                <span
                                    class="text-[0.56rem] font-bold uppercase tracking-[0.16em] text-[#0a0a0a]"
                                >
                                    Always shipping
                                </span>
                            </div>
                        </div>
                    </div>
                </header>
                <div
                    class="grid auto-rows-fr grid-cols-1 items-stretch gap-4 sm:gap-5 md:grid-cols-2"
                >
                    <!-- ===================== 1. Backend Engineering ===================== -->
                    <article
                        class="group relative flex flex-col overflow-hidden rounded-md border border-neutral-200 bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04),0_20px_44px_-24px_rgba(0,0,0,0.18)] transition duration-300 hover:-translate-y-1 hover:border-red-300 hover:shadow-[0_30px_60px_-28px_rgba(220,38,38,0.35)] motion-reduce:transform-none sm:p-6"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-red-600 via-red-500 to-neutral-900 opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                        ></span>
                        <span
                            aria-hidden="true"
                            class="pointer-events-none absolute -right-16 -top-16 h-44 w-44 rounded-full bg-red-600/[0.07] blur-2xl"
                        ></span>

                        <header class="relative flex items-center gap-3.5">
                            <span
                                class="inline-flex h-12 w-12 flex-none items-center justify-center rounded-full bg-red-50 text-red-600 ring-1 ring-red-100 transition duration-300 group-hover:scale-105 group-hover:bg-red-600 group-hover:text-white group-hover:ring-red-600 motion-reduce:transform-none"
                            >
                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <rect
                                        x="2"
                                        y="3"
                                        width="20"
                                        height="8"
                                        rx="2"
                                    />
                                    <rect
                                        x="2"
                                        y="13"
                                        width="20"
                                        height="8"
                                        rx="2"
                                    />
                                    <line x1="6" y1="7" x2="6.01" y2="7" />
                                    <line x1="6" y1="17" x2="6.01" y2="17" />
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <h3
                                    class="m-0 text-base font-extrabold tracking-tight text-neutral-950"
                                >
                                    Backend Engineering
                                </h3>
                                <p
                                    class="m-0 mt-0.5 text-xs leading-5 text-neutral-500"
                                >
                                    Laravel, API development &amp; application
                                    security
                                </p>
                            </div>
                            <span
                                class="flex-none rounded-full bg-red-50 px-2.5 py-1 text-[0.7rem] font-semibold text-red-700 ring-1 ring-red-100"
                                >5 skills</span
                            >
                        </header>

                        <div
                            aria-hidden="true"
                            class="relative mt-4 h-px bg-gradient-to-r from-neutral-200 via-neutral-200 to-transparent"
                        ></div>

                        <ul class="relative mt-4 grid list-none gap-2.5 p-0">
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><i
                                        class="devicon-laravel-plain text-base leading-none"
                                        aria-hidden="true"
                                    ></i
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Laravel Service Container &amp;
                                            Providers</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >96%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 96%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="m12 2 10 5-10 5L2 7z" />
                                        <path d="m2 17 10 5 10-5" />
                                        <path d="m2 12 10 5 10-5" /></svg
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Design Patterns &amp; SOLID
                                            Principles</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >95%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 95%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 6v6l4 2" /></svg
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Laravel Queues, Jobs &amp; Task
                                            Scheduling</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >94%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 94%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="M13 2 3 14h9l-1 8 10-12h-9z"
                                        /></svg
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Event-Driven Architecture &amp;
                                            Listeners</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >93%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 93%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <rect
                                            x="2"
                                            y="3"
                                            width="20"
                                            height="8"
                                            rx="2"
                                        />
                                        <rect
                                            x="2"
                                            y="13"
                                            width="20"
                                            height="8"
                                            rx="2"
                                        />
                                        <line x1="6" y1="7" x2="6.01" y2="7" />
                                        <line
                                            x1="6"
                                            y1="17"
                                            x2="6.01"
                                            y2="17"
                                        /></svg
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Microservices &amp; Scalable
                                            Backend Systems</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >92%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 92%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </article>

                    <!-- ===================== 2. Database Engineering ===================== -->
                    <article
                        class="group relative flex flex-col overflow-hidden rounded-md border border-neutral-200 bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04),0_20px_44px_-24px_rgba(0,0,0,0.18)] transition duration-300 hover:-translate-y-1 hover:border-red-300 hover:shadow-[0_30px_60px_-28px_rgba(220,38,38,0.35)] motion-reduce:transform-none sm:p-6"
                        data-aos="fade-up"
                        data-aos-delay="80"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-red-600 via-red-500 to-neutral-900 opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                        ></span>
                        <span
                            aria-hidden="true"
                            class="pointer-events-none absolute -right-16 -top-16 h-44 w-44 rounded-full bg-red-600/[0.07] blur-2xl"
                        ></span>

                        <header class="relative flex items-center gap-3.5">
                            <span
                                class="inline-flex h-12 w-12 flex-none items-center justify-center rounded-full bg-red-50 text-red-600 ring-1 ring-red-100 transition duration-300 group-hover:scale-105 group-hover:bg-red-600 group-hover:text-white group-hover:ring-red-600 motion-reduce:transform-none"
                            >
                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <ellipse cx="12" cy="5" rx="9" ry="3" />
                                    <path d="M3 5v14a9 3 0 0 0 18 0V5" />
                                    <path d="M3 12a9 3 0 0 0 18 0" />
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <h3
                                    class="m-0 text-base font-extrabold tracking-tight text-neutral-950"
                                >
                                    Database Engineering
                                </h3>
                                <p
                                    class="m-0 mt-0.5 text-xs leading-5 text-neutral-500"
                                >
                                    Database architecture, optimization &amp;
                                    performance
                                </p>
                            </div>
                            <span
                                class="flex-none rounded-full bg-red-50 px-2.5 py-1 text-[0.7rem] font-semibold text-red-700 ring-1 ring-red-100"
                                >5 skills</span
                            >
                        </header>

                        <div
                            aria-hidden="true"
                            class="relative mt-4 h-px bg-gradient-to-r from-neutral-200 via-neutral-200 to-transparent"
                        ></div>

                        <ul class="relative mt-4 grid list-none gap-2.5 p-0">
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><i
                                        class="devicon-mysql-plain text-base leading-none"
                                        aria-hidden="true"
                                    ></i
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >MySQL Database Architecture &amp;
                                            Modeling</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >96%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 96%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><i
                                        class="devicon-laravel-plain text-base leading-none"
                                        aria-hidden="true"
                                    ></i
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Advanced Eloquent ORM &amp; Query
                                            Builder</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >97%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 97%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="m16 18 6-6-6-6" />
                                        <path d="m8 6-6 6 6 6" /></svg
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Complex SQL Queries &amp;
                                            Optimization</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >95%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 95%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="m12 14 4-4" />
                                        <path
                                            d="M3.34 19a10 10 0 1 1 17.32 0"
                                        /></svg
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Database Indexing &amp; Query
                                            Profiling</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >94%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 94%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <rect
                                            x="3"
                                            y="3"
                                            width="18"
                                            height="18"
                                            rx="2"
                                        />
                                        <path d="M3 9h18" />
                                        <path d="M3 15h18" />
                                        <path d="M9 3v18" /></svg
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Migrations, Seeders &amp; Data
                                            Integrity</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >96%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 96%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </article>

                    <!-- ===================== 3. Frontend Development ===================== -->
                    <article
                        class="group relative flex flex-col overflow-hidden rounded-md border border-neutral-200 bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04),0_20px_44px_-24px_rgba(0,0,0,0.18)] transition duration-300 hover:-translate-y-1 hover:border-red-300 hover:shadow-[0_30px_60px_-28px_rgba(220,38,38,0.35)] motion-reduce:transform-none sm:p-6"
                        data-aos="fade-up"
                        data-aos-delay="160"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-red-600 via-red-500 to-neutral-900 opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                        ></span>
                        <span
                            aria-hidden="true"
                            class="pointer-events-none absolute -right-16 -top-16 h-44 w-44 rounded-full bg-red-600/[0.07] blur-2xl"
                        ></span>

                        <header class="relative flex items-center gap-3.5">
                            <span
                                class="inline-flex h-12 w-12 flex-none items-center justify-center rounded-full bg-red-50 text-red-600 ring-1 ring-red-100 transition duration-300 group-hover:scale-105 group-hover:bg-red-600 group-hover:text-white group-hover:ring-red-600 motion-reduce:transform-none"
                            >
                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <rect
                                        x="3"
                                        y="3"
                                        width="18"
                                        height="18"
                                        rx="2"
                                    />
                                    <path d="M3 9h18" />
                                    <path d="M9 21V9" />
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <h3
                                    class="m-0 text-base font-extrabold tracking-tight text-neutral-950"
                                >
                                    Frontend Development
                                </h3>
                                <p
                                    class="m-0 mt-0.5 text-xs leading-5 text-neutral-500"
                                >
                                    Modern UI, responsive design &amp; user
                                    experiences
                                </p>
                            </div>
                            <span
                                class="flex-none rounded-full bg-red-50 px-2.5 py-1 text-[0.7rem] font-semibold text-red-700 ring-1 ring-red-100"
                                >5 skills</span
                            >
                        </header>

                        <div
                            aria-hidden="true"
                            class="relative mt-4 h-px bg-gradient-to-r from-neutral-200 via-neutral-200 to-transparent"
                        ></div>

                        <ul class="relative mt-4 grid list-none gap-2.5 p-0">
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><i
                                        class="devicon-javascript-plain text-base leading-none"
                                        aria-hidden="true"
                                    ></i
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >JavaScript</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >90%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 90%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><i
                                        class="devicon-react-original text-base leading-none"
                                        aria-hidden="true"
                                    ></i
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >React Js</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >88%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 88%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><i
                                        class="devicon-bootstrap-plain text-base leading-none"
                                        aria-hidden="true"
                                    ></i
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Bootstrap 5</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >94%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 94%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><i
                                        class="devicon-tailwindcss-original text-base leading-none"
                                        aria-hidden="true"
                                    ></i
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Tailwind CSS</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >90%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 90%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><i
                                        class="devicon-vuejs-plain text-base leading-none"
                                        aria-hidden="true"
                                    ></i
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Vue.js &amp; Inertia.js</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >88%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 88%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </article>

                    <!-- ===================== 4. Cloud & DevOps Engineering ===================== -->
                    <article
                        class="group relative flex flex-col overflow-hidden rounded-md border border-neutral-200 bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.04),0_20px_44px_-24px_rgba(0,0,0,0.18)] transition duration-300 hover:-translate-y-1 hover:border-red-300 hover:shadow-[0_30px_60px_-28px_rgba(220,38,38,0.35)] motion-reduce:transform-none sm:p-6"
                        data-aos="fade-up"
                        data-aos-delay="240"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-red-600 via-red-500 to-neutral-900 opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                        ></span>
                        <span
                            aria-hidden="true"
                            class="pointer-events-none absolute -right-16 -top-16 h-44 w-44 rounded-full bg-red-600/[0.07] blur-2xl"
                        ></span>

                        <header class="relative flex items-center gap-3.5">
                            <span
                                class="inline-flex h-12 w-12 flex-none items-center justify-center rounded-full bg-red-50 text-red-600 ring-1 ring-red-100 transition duration-300 group-hover:scale-105 group-hover:bg-red-600 group-hover:text-white group-hover:ring-red-600 motion-reduce:transform-none"
                            >
                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9z"
                                    />
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <h3
                                    class="m-0 text-base font-extrabold tracking-tight text-neutral-950"
                                >
                                    Cloud &amp; DevOps Engineering
                                </h3>
                                <p
                                    class="m-0 mt-0.5 text-xs leading-5 text-neutral-500"
                                >
                                    AWS infrastructure, server management &amp;
                                    deployment
                                </p>
                            </div>
                            <span
                                class="flex-none rounded-full bg-red-50 px-2.5 py-1 text-[0.7rem] font-semibold text-red-700 ring-1 ring-red-100"
                                >5 skills</span
                            >
                        </header>

                        <div
                            aria-hidden="true"
                            class="relative mt-4 h-px bg-gradient-to-r from-neutral-200 via-neutral-200 to-transparent"
                        ></div>

                        <ul class="relative mt-4 grid list-none gap-2.5 p-0">
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><i
                                        class="devicon-amazonwebservices-original text-base leading-none"
                                        aria-hidden="true"
                                    ></i
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >AWS (EC2, S3, RDS)</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >88%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 88%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><i
                                        class="devicon-github-original text-base leading-none"
                                        aria-hidden="true"
                                    ></i
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Git &amp; GitHub
                                            Collaboration</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >94%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 94%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9z"
                                        /></svg
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Deployment (Hostinger, GoDaddy,
                                            Render)</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >92%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 92%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><i
                                        class="devicon-linux-plain text-base leading-none"
                                        aria-hidden="true"
                                    ></i
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Linux &amp; Server Management</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >85%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 85%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="skill-row group/skill flex items-center gap-3 rounded-md border border-neutral-200 bg-neutral-50/70 p-2.5 transition duration-200 hover:-translate-y-0.5 hover:border-red-300 hover:bg-white hover:shadow-md motion-reduce:transform-none"
                            >
                                <span
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-white text-red-600 shadow-sm ring-1 ring-neutral-200 transition duration-200 group-hover/skill:scale-110 group-hover/skill:bg-red-600 group-hover/skill:text-white group-hover/skill:ring-red-600 motion-reduce:transform-none"
                                    ><svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M3 12a9 9 0 0 1 15-6.7L21 8" />
                                        <path d="M21 3v5h-5" />
                                        <path
                                            d="M21 12a9 9 0 0 1-15 6.7L3 16"
                                        />
                                        <path d="M8 16H3v5" /></svg
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-[0.82rem] font-semibold leading-snug text-neutral-900"
                                            >Production Deployment &amp;
                                            Maintenance</span
                                        ><span
                                            class="flex-none text-xs font-bold tabular-nums text-red-600"
                                            >90%</span
                                        >
                                    </div>
                                    <div
                                        class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-neutral-200"
                                    >
                                        <span
                                            class="skill-fill block h-full w-0 rounded-full bg-gradient-to-r from-red-800 via-red-600 to-red-400 transition-[width] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                                            style="--lv: 90%"
                                        ></span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================================================================
             05. EXPERIENCE
             ================================================================ -->
        <section
            id="experience"
            class="relative isolate overflow-clip py-[clamp(3.5rem,7vw,6rem)] text-[#404040] [background-color:#fafafa] [background-image:linear-gradient(rgba(10,10,10,0.04)_1px,transparent_1px),linear-gradient(90deg,rgba(10,10,10,0.04)_1px,transparent_1px)] [background-size:56px_56px]"
        >
            <span
                aria-hidden="true"
                class="ps-float-slow pointer-events-none absolute -right-24 top-20 -z-10 h-80 w-80 rounded-full bg-[#dc2626]/10 blur-3xl"
            />
            <span
                aria-hidden="true"
                class="ps-float pointer-events-none absolute -left-24 bottom-16 -z-10 h-72 w-72 rounded-full bg-[#0a0a0a]/[0.06] blur-3xl"
            />
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-px bg-gradient-to-r from-transparent via-[#dc2626]/45 to-transparent"
            />

            <div
                class="relative mx-auto w-full max-w-[1120px] px-[clamp(1rem,4vw,2rem)]"
            >
                <header
                    class="mb-[clamp(2rem,4vw,3rem)] max-w-[46rem]"
                    data-aos="fade-up"
                >
                    <h2
                        class="m-0 text-[clamp(1.75rem,3.2vw,2.5rem)] font-extrabold leading-[1.1] tracking-[-0.03em] text-[#0a0a0a] max-[639px]:tracking-[-0.02em]"
                    >
                        Experience, Innovation &amp;
                        <span class="text-[#dc2626]"
                            >Successful Project Delivery</span
                        >
                    </h2>
                    <span
                        aria-hidden="true"
                        class="mt-4 block h-1 w-16 rounded-full bg-gradient-to-r from-[#dc2626] to-[#ef4444]"
                    />
                    <p
                        class="mt-4 text-[clamp(0.9rem,1.1vw,1rem)] leading-[1.65] text-[#525252]"
                    >
                        4 years of continuous Laravel &amp; full-stack
                        engineering since March 2023 across fintech systems,
                        multi-tenant SaaS, and live client platforms.
                    </p>
                </header>

                <div class="grid items-start gap-6 lg:grid-cols-12 lg:gap-8">
                    <!-- Left: career summary -->
                    <aside class="lg:col-span-4" data-aos="fade-right">
                        <div class="flex flex-col gap-5 lg:sticky lg:top-24">
                            <div
                                class="group relative overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-[0_1px_2px_rgba(10,10,10,0.04),0_14px_34px_rgba(10,10,10,0.06)] transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1 hover:border-[rgba(220,38,38,0.35)] hover:shadow-[0_24px_50px_rgba(10,10,10,0.12)] motion-reduce:transition-none motion-reduce:hover:translate-y-0 p-[clamp(1.15rem,2vw,1.5rem)]"
                            >
                                <span
                                    aria-hidden="true"
                                    class="absolute inset-x-0 top-0 h-[3px] origin-left scale-x-0 bg-gradient-to-r from-[#dc2626] via-[#ef4444] to-transparent transition-transform duration-500 group-hover:scale-x-100 motion-reduce:transition-none"
                                />
                                <span
                                    aria-hidden="true"
                                    class="pointer-events-none absolute -right-14 -top-14 h-40 w-40 rounded-full bg-[#dc2626]/[0.07] blur-2xl transition-opacity duration-500 group-hover:opacity-100"
                                />
                                <div class="relative flex items-center gap-3">
                                    <span
                                        class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-md bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca] transition-colors duration-300 group-hover:bg-[#dc2626] group-hover:text-white"
                                        ><PublicIcon
                                            name="briefcase"
                                            class="h-[1.1rem] w-[1.1rem]"
                                    /></span>
                                    <div class="min-w-0">
                                        <h3
                                            class="m-0 text-[1.05rem] font-extrabold tracking-[-0.01em] text-[#0a0a0a]"
                                        >
                                            Career snapshot
                                        </h3>
                                        <p
                                            class="m-0 mt-0.5 text-[0.76rem] text-[#525252]"
                                        >
                                            A quick look at my professional
                                            journey.
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="relative mt-5 overflow-hidden rounded-md bg-gradient-to-br from-[#dc2626] to-[#991b1b] p-4 text-white shadow-[0_16px_30px_-16px_rgba(220,38,38,0.8)] before:pointer-events-none before:absolute before:inset-0 before:-translate-x-full before:bg-gradient-to-r before:from-transparent before:via-white/25 before:to-transparent before:transition-transform before:duration-1000 hover:before:translate-x-full motion-reduce:before:hidden"
                                >
                                    <span
                                        aria-hidden="true"
                                        class="ps-float-slow pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/10 blur-2xl"
                                    />
                                    <div
                                        class="relative flex items-center gap-3"
                                    >
                                        <span
                                            class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-md bg-white/15 ring-1 ring-white/25"
                                            ><PublicIcon
                                                name="building"
                                                class="h-4 w-4"
                                        /></span>
                                        <div class="min-w-0">
                                            <p
                                                class="m-0 flex items-center gap-1.5 text-[0.72rem] font-semibold text-white/80"
                                            >
                                                <span
                                                    class="relative flex h-1.5 w-1.5"
                                                    ><span
                                                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#fecaca] opacity-75 motion-reduce:animate-none" /><span
                                                        class="relative inline-flex h-1.5 w-1.5 rounded-full bg-white"
                                                /></span>
                                                Currently at
                                            </p>
                                            <p
                                                class="m-0 mt-0.5 truncate text-[0.95rem] font-bold"
                                            >
                                                SmartAi Soft, Lahore
                                            </p>
                                            <p
                                                class="m-0 text-[0.76rem] text-white/85"
                                            >
                                                Full-Stack Laravel Developer
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    class="relative mt-4 grid grid-cols-2 gap-3"
                                >
                                    <div
                                        class="rounded-md border border-[#e5e5e5] bg-gradient-to-b from-[#fafafa] to-white px-3 py-3 text-center transition-[transform,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[rgba(220,38,38,0.35)] hover:shadow-[0_10px_20px_rgba(10,10,10,0.07)] motion-reduce:hover:translate-y-0"
                                    >
                                        <strong
                                            class="block text-[1.35rem] font-extrabold leading-none tracking-[-0.02em] text-[#0a0a0a]"
                                            >4</strong
                                        >
                                        <span
                                            class="mt-1 block text-[0.7rem] font-medium text-[#525252]"
                                            >Years</span
                                        >
                                    </div>
                                    <div
                                        class="rounded-md border border-[#e5e5e5] bg-gradient-to-b from-[#fafafa] to-white px-3 py-3 text-center transition-[transform,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[rgba(220,38,38,0.35)] hover:shadow-[0_10px_20px_rgba(10,10,10,0.07)] motion-reduce:hover:translate-y-0"
                                    >
                                        <strong
                                            class="block text-[1.35rem] font-extrabold leading-none tracking-[-0.02em] text-[#0a0a0a]"
                                            >2</strong
                                        >
                                        <span
                                            class="mt-1 block text-[0.7rem] font-medium text-[#525252]"
                                            >Companies</span
                                        >
                                    </div>
                                    <div
                                        class="rounded-md border border-[#e5e5e5] bg-gradient-to-b from-[#fafafa] to-white px-3 py-3 text-center transition-[transform,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[rgba(220,38,38,0.35)] hover:shadow-[0_10px_20px_rgba(10,10,10,0.07)] motion-reduce:hover:translate-y-0"
                                    >
                                        <strong
                                            class="block text-[1.35rem] font-extrabold leading-none tracking-[-0.02em] text-[#0a0a0a]"
                                            >12+</strong
                                        >
                                        <span
                                            class="mt-1 block text-[0.7rem] font-medium text-[#525252]"
                                            >Projects</span
                                        >
                                    </div>
                                    <div
                                        class="rounded-md border border-[#e5e5e5] bg-gradient-to-b from-[#fafafa] to-white px-3 py-3 text-center transition-[transform,border-color,box-shadow] duration-200 hover:-translate-y-0.5 hover:border-[rgba(220,38,38,0.35)] hover:shadow-[0_10px_20px_rgba(10,10,10,0.07)] motion-reduce:hover:translate-y-0"
                                    >
                                        <strong
                                            class="block text-[1.35rem] font-extrabold leading-none tracking-[-0.02em] text-[#0a0a0a]"
                                            >95%</strong
                                        >
                                        <span
                                            class="mt-1 block text-[0.7rem] font-medium text-[#525252]"
                                            >Speedup</span
                                        >
                                    </div>
                                </div>
                            </div>

                            <div
                                class="group relative overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-[0_1px_2px_rgba(10,10,10,0.04),0_14px_34px_rgba(10,10,10,0.06)] transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1 hover:border-[rgba(220,38,38,0.35)] hover:shadow-[0_24px_50px_rgba(10,10,10,0.12)] motion-reduce:transition-none motion-reduce:hover:translate-y-0 p-[clamp(1.15rem,2vw,1.5rem)]"
                            >
                                <span
                                    aria-hidden="true"
                                    class="absolute inset-x-0 top-0 h-[3px] origin-left scale-x-0 bg-gradient-to-r from-[#dc2626] via-[#ef4444] to-transparent transition-transform duration-500 group-hover:scale-x-100 motion-reduce:transition-none"
                                />
                                <div class="relative flex items-center gap-3">
                                    <span
                                        class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-md bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca] transition-colors duration-300 group-hover:bg-[#dc2626] group-hover:text-white"
                                        ><PublicIcon
                                            name="spark"
                                            class="h-[1.1rem] w-[1.1rem]"
                                    /></span>
                                    <div class="min-w-0">
                                        <h3
                                            class="m-0 text-[1.05rem] font-extrabold tracking-[-0.01em] text-[#0a0a0a]"
                                        >
                                            Core focus
                                        </h3>
                                        <p
                                            class="m-0 mt-0.5 text-[0.76rem] text-[#525252]"
                                        >
                                            Where I deliver the most impact.
                                        </p>
                                    </div>
                                </div>
                                <ul
                                    class="relative m-0 mt-2 grid list-none gap-2.5 p-0"
                                >
                                    <li
                                        class="flex items-start gap-3 rounded-md border border-[#ededed] bg-[#fafafa] p-3 transition-[border-color,background-color,box-shadow,transform] duration-200 hover:translate-x-0.5 hover:border-[rgba(220,38,38,0.3)] hover:bg-white hover:shadow-[0_8px_18px_rgba(10,10,10,0.05)] motion-reduce:hover:translate-x-0"
                                    >
                                        <span
                                            class="inline-flex h-8 w-8 flex-none items-center justify-center rounded-md bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                            ><PublicIcon
                                                name="building"
                                                class="h-4 w-4"
                                        /></span>
                                        <span
                                            class="text-[0.8rem] leading-[1.5] text-[#404040]"
                                            ><strong
                                                class="block font-bold text-[#0a0a0a]"
                                                >Fintech &amp; banking</strong
                                            >Backends and secure transaction
                                            systems.</span
                                        >
                                    </li>
                                    <li
                                        class="flex items-start gap-3 rounded-md border border-[#ededed] bg-[#fafafa] p-3 transition-[border-color,background-color,box-shadow,transform] duration-200 hover:translate-x-0.5 hover:border-[rgba(220,38,38,0.3)] hover:bg-white hover:shadow-[0_8px_18px_rgba(10,10,10,0.05)] motion-reduce:hover:translate-x-0"
                                    >
                                        <span
                                            class="inline-flex h-8 w-8 flex-none items-center justify-center rounded-md bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                            ><PublicIcon
                                                name="layers"
                                                class="h-4 w-4"
                                        /></span>
                                        <span
                                            class="text-[0.8rem] leading-[1.5] text-[#404040]"
                                            ><strong
                                                class="block font-bold text-[#0a0a0a]"
                                                >Multi-tenant SaaS</strong
                                            >Platforms with clean, scalable
                                            architecture.</span
                                        >
                                    </li>
                                    <li
                                        class="flex items-start gap-3 rounded-md border border-[#ededed] bg-[#fafafa] p-3 transition-[border-color,background-color,box-shadow,transform] duration-200 hover:translate-x-0.5 hover:border-[rgba(220,38,38,0.3)] hover:bg-white hover:shadow-[0_8px_18px_rgba(10,10,10,0.05)] motion-reduce:hover:translate-x-0"
                                    >
                                        <span
                                            class="inline-flex h-8 w-8 flex-none items-center justify-center rounded-md bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                            ><PublicIcon
                                                name="cloud"
                                                class="h-4 w-4"
                                        /></span>
                                        <span
                                            class="text-[0.8rem] leading-[1.5] text-[#404040]"
                                            ><strong
                                                class="block font-bold text-[#0a0a0a]"
                                                >AWS &amp; deployments</strong
                                            >Across EC2, S3, RDS and managed
                                            hosts.</span
                                        >
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </aside>

                    <!-- Right: timeline + client deployments -->
                    <div class="lg:col-span-8">
                        <div class="relative">
                            <span
                                aria-hidden="true"
                                class="absolute bottom-6 left-[15px] top-6 w-0.5 rounded-full bg-gradient-to-b from-[rgba(220,38,38,0.5)] via-[rgba(239,68,68,0.35)] to-[rgba(10,10,10,0.15)]"
                            />
                            <span
                                aria-hidden="true"
                                class="ps-timeline-pulse absolute bottom-6 left-[14px] top-6 w-[3px] rounded-full"
                            />
                            <div class="grid gap-6">
                                <article
                                    class="relative pl-12 sm:pl-14"
                                    data-aos="fade-up"
                                    data-aos-delay="0"
                                >
                                    <span
                                        aria-hidden="true"
                                        class="absolute left-0 top-6 z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-white text-white ring-4 bg-gradient-to-br from-[#dc2626] to-[#991b1b] ring-[#fee2e2]"
                                    >
                                        <span
                                            aria-hidden="true"
                                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#dc2626]/40 motion-reduce:animate-none"
                                        />
                                        <PublicIcon
                                            name="briefcase"
                                            class="relative h-3.5 w-3.5"
                                        />
                                    </span>
                                    <div
                                        class="group relative overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-[0_1px_2px_rgba(10,10,10,0.04),0_14px_34px_rgba(10,10,10,0.06)] transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1 hover:border-[rgba(220,38,38,0.35)] hover:shadow-[0_24px_50px_rgba(10,10,10,0.12)] motion-reduce:transition-none motion-reduce:hover:translate-y-0 p-[clamp(1.15rem,2vw,1.6rem)]"
                                    >
                                        <span
                                            aria-hidden="true"
                                            class="absolute inset-y-0 left-0 w-[3px] bg-gradient-to-b from-[#dc2626] via-[#ef4444] to-transparent opacity-80"
                                        />
                                        <span
                                            aria-hidden="true"
                                            class="absolute inset-x-0 top-0 h-[3px] origin-left scale-x-0 bg-gradient-to-r from-[#dc2626] via-[#ef4444] to-transparent transition-transform duration-500 group-hover:scale-x-100 motion-reduce:transition-none"
                                        />
                                        <span
                                            aria-hidden="true"
                                            class="pointer-events-none absolute -right-14 -top-14 h-40 w-40 rounded-full bg-[#dc2626]/[0.07] blur-2xl transition-opacity duration-500 group-hover:opacity-100"
                                        />
                                        <header
                                            class="relative flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between"
                                        >
                                            <div class="min-w-0">
                                                <div
                                                    class="flex flex-wrap items-center gap-2"
                                                >
                                                    <h3
                                                        class="m-0 text-[1.08rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0a0a0a]"
                                                    >
                                                        Full-Stack Laravel
                                                        Developer
                                                    </h3>
                                                    <span
                                                        class="inline-flex items-center gap-1.5 rounded-full border border-[rgba(220,38,38,0.28)] bg-[#fef2f2] px-2.5 py-0.5 text-[0.7rem] font-semibold text-[#b91c1c]"
                                                        ><span
                                                            class="relative flex h-1.5 w-1.5"
                                                            ><span
                                                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#dc2626] opacity-70 motion-reduce:animate-none" /><span
                                                                class="relative inline-flex h-1.5 w-1.5 rounded-full bg-[#dc2626]" /></span
                                                        >Current</span
                                                    >
                                                </div>
                                                <p
                                                    class="m-0 mt-1.5 inline-flex items-center gap-1.5 text-[0.86rem] font-bold text-[#dc2626]"
                                                >
                                                    <PublicIcon
                                                        name="building"
                                                        class="h-3.5 w-3.5"
                                                    />SmartAi Soft, Lahore
                                                </p>
                                            </div>
                                            <span
                                                class="inline-flex flex-none items-center gap-1.5 self-start rounded-md border border-[#e5e5e5] bg-[#fafafa] px-3 py-1.5 text-[0.74rem] font-semibold text-[#404040]"
                                                ><PublicIcon
                                                    name="calendar"
                                                    class="h-3.5 w-3.5 text-[#dc2626]"
                                                />Nov 2024 &ndash; Present</span
                                            >
                                        </header>
                                        <ul
                                            class="relative m-0 mt-2 grid list-none gap-3 p-0"
                                        >
                                            <li
                                                class="flex items-start gap-3 transition-transform duration-200 hover:translate-x-1 motion-reduce:hover:translate-x-0"
                                            >
                                                <span
                                                    class="mt-[0.2rem] inline-flex h-[1.1rem] w-[1.1rem] flex-none items-center justify-center rounded-full bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                                    ><PublicIcon
                                                        name="check"
                                                        class="h-2.5 w-2.5"
                                                /></span>
                                                <span
                                                    class="text-[0.84rem] leading-[1.6] text-[#404040]"
                                                    >Architect and develop the
                                                    <strong
                                                        class="font-semibold text-[#0a0a0a]"
                                                        >Agency Banking
                                                        App</strong
                                                    >
                                                    (Laravel 12 and React
                                                    Native), a
                                                    JazzCash/Easypaisa-style
                                                    wallet with real-time
                                                    transactions, agent
                                                    commissions, automated
                                                    settlements and full ledger
                                                    history.</span
                                                >
                                            </li>
                                            <li
                                                class="flex items-start gap-3 transition-transform duration-200 hover:translate-x-1 motion-reduce:hover:translate-x-0"
                                            >
                                                <span
                                                    class="mt-[0.2rem] inline-flex h-[1.1rem] w-[1.1rem] flex-none items-center justify-center rounded-full bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                                    ><PublicIcon
                                                        name="check"
                                                        class="h-2.5 w-2.5"
                                                /></span>
                                                <span
                                                    class="text-[0.84rem] leading-[1.6] text-[#404040]"
                                                    >Engineered
                                                    <strong
                                                        class="font-semibold text-[#0a0a0a]"
                                                        >Instivio</strong
                                                    >, a multi-tenant SaaS for
                                                    schools, colleges and
                                                    universities, with
                                                    <strong
                                                        class="font-semibold text-[#0a0a0a]"
                                                        >20+ modules</strong
                                                    >
                                                    (attendance, HR, fee
                                                    billing, exams) and strict
                                                    role-based access across
                                                    multiple branches.</span
                                                >
                                            </li>
                                            <li
                                                class="flex items-start gap-3 transition-transform duration-200 hover:translate-x-1 motion-reduce:hover:translate-x-0"
                                            >
                                                <span
                                                    class="mt-[0.2rem] inline-flex h-[1.1rem] w-[1.1rem] flex-none items-center justify-center rounded-full bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                                    ><PublicIcon
                                                        name="check"
                                                        class="h-2.5 w-2.5"
                                                /></span>
                                                <span
                                                    class="text-[0.84rem] leading-[1.6] text-[#404040]"
                                                    >Secured financial and
                                                    client data with
                                                    <strong
                                                        class="font-semibold text-[#0a0a0a]"
                                                        >RESTful APIs, JWT/OAuth
                                                        authentication</strong
                                                    >
                                                    and rigorous financial
                                                    security safeguards.</span
                                                >
                                            </li>
                                            <li
                                                class="flex items-start gap-3 transition-transform duration-200 hover:translate-x-1 motion-reduce:hover:translate-x-0"
                                            >
                                                <span
                                                    class="mt-[0.2rem] inline-flex h-[1.1rem] w-[1.1rem] flex-none items-center justify-center rounded-full bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                                    ><PublicIcon
                                                        name="check"
                                                        class="h-2.5 w-2.5"
                                                /></span>
                                                <span
                                                    class="text-[0.84rem] leading-[1.6] text-[#404040]"
                                                    >Tuned slow queries and
                                                    application bottlenecks,
                                                    improving performance by
                                                    <strong
                                                        class="font-semibold text-[#0a0a0a]"
                                                        >up to 95%</strong
                                                    >.</span
                                                >
                                            </li>
                                            <li
                                                class="flex items-start gap-3 transition-transform duration-200 hover:translate-x-1 motion-reduce:hover:translate-x-0"
                                            >
                                                <span
                                                    class="mt-[0.2rem] inline-flex h-[1.1rem] w-[1.1rem] flex-none items-center justify-center rounded-full bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                                    ><PublicIcon
                                                        name="check"
                                                        class="h-2.5 w-2.5"
                                                /></span>
                                                <span
                                                    class="text-[0.84rem] leading-[1.6] text-[#404040]"
                                                    >Deployed live commercial
                                                    platforms for Thinkrill and
                                                    SmartAi Soft on
                                                    <strong
                                                        class="font-semibold text-[#0a0a0a]"
                                                        >AWS (EC2, S3,
                                                        RDS)</strong
                                                    >
                                                    with clean Laravel
                                                    backends.</span
                                                >
                                            </li>
                                        </ul>
                                    </div>
                                </article>

                                <article
                                    class="relative pl-12 sm:pl-14"
                                    data-aos="fade-up"
                                    data-aos-delay="100"
                                >
                                    <span
                                        aria-hidden="true"
                                        class="absolute left-0 top-6 z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-white text-white ring-4 bg-gradient-to-br from-[#262626] to-[#0a0a0a] ring-[#e5e5e5]"
                                    >
                                        <PublicIcon
                                            name="briefcase"
                                            class="relative h-3.5 w-3.5"
                                        />
                                    </span>
                                    <div
                                        class="group relative overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-[0_1px_2px_rgba(10,10,10,0.04),0_14px_34px_rgba(10,10,10,0.06)] transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1 hover:border-[rgba(220,38,38,0.35)] hover:shadow-[0_24px_50px_rgba(10,10,10,0.12)] motion-reduce:transition-none motion-reduce:hover:translate-y-0 p-[clamp(1.15rem,2vw,1.6rem)]"
                                    >
                                        <span
                                            aria-hidden="true"
                                            class="absolute inset-y-0 left-0 w-[3px] bg-gradient-to-b from-[#0a0a0a] via-[#ef4444] to-transparent opacity-80"
                                        />
                                        <span
                                            aria-hidden="true"
                                            class="absolute inset-x-0 top-0 h-[3px] origin-left scale-x-0 bg-gradient-to-r from-[#dc2626] via-[#ef4444] to-transparent transition-transform duration-500 group-hover:scale-x-100 motion-reduce:transition-none"
                                        />
                                        <span
                                            aria-hidden="true"
                                            class="pointer-events-none absolute -right-14 -top-14 h-40 w-40 rounded-full bg-[#dc2626]/[0.07] blur-2xl transition-opacity duration-500 group-hover:opacity-100"
                                        />
                                        <header
                                            class="relative flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between"
                                        >
                                            <div class="min-w-0">
                                                <div
                                                    class="flex flex-wrap items-center gap-2"
                                                >
                                                    <h3
                                                        class="m-0 text-[1.08rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0a0a0a]"
                                                    >
                                                        Laravel Developer
                                                    </h3>
                                                </div>
                                                <p
                                                    class="m-0 mt-1.5 inline-flex items-center gap-1.5 text-[0.86rem] font-bold text-[#dc2626]"
                                                >
                                                    <PublicIcon
                                                        name="building"
                                                        class="h-3.5 w-3.5"
                                                    />SmartFun Studios
                                                </p>
                                            </div>
                                            <span
                                                class="inline-flex flex-none items-center gap-1.5 self-start rounded-md border border-[#e5e5e5] bg-[#fafafa] px-3 py-1.5 text-[0.74rem] font-semibold text-[#404040]"
                                                ><PublicIcon
                                                    name="calendar"
                                                    class="h-3.5 w-3.5 text-[#dc2626]"
                                                />Mar 2023 &ndash; Nov
                                                2024</span
                                            >
                                        </header>
                                        <ul
                                            class="relative m-0 mt-2 grid list-none gap-3 p-0"
                                        >
                                            <li
                                                class="flex items-start gap-3 transition-transform duration-200 hover:translate-x-1 motion-reduce:hover:translate-x-0"
                                            >
                                                <span
                                                    class="mt-[0.2rem] inline-flex h-[1.1rem] w-[1.1rem] flex-none items-center justify-center rounded-full bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                                    ><PublicIcon
                                                        name="check"
                                                        class="h-2.5 w-2.5"
                                                /></span>
                                                <span
                                                    class="text-[0.84rem] leading-[1.6] text-[#404040]"
                                                    >Built and shipped
                                                    <strong
                                                        class="font-semibold text-[#0a0a0a]"
                                                        >live Laravel and PHP
                                                        client projects</strong
                                                    >
                                                    from backend development to
                                                    going live.</span
                                                >
                                            </li>
                                            <li
                                                class="flex items-start gap-3 transition-transform duration-200 hover:translate-x-1 motion-reduce:hover:translate-x-0"
                                            >
                                                <span
                                                    class="mt-[0.2rem] inline-flex h-[1.1rem] w-[1.1rem] flex-none items-center justify-center rounded-full bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                                    ><PublicIcon
                                                        name="check"
                                                        class="h-2.5 w-2.5"
                                                /></span>
                                                <span
                                                    class="text-[0.84rem] leading-[1.6] text-[#404040]"
                                                    >Designed
                                                    <strong
                                                        class="font-semibold text-[#0a0a0a]"
                                                        >database
                                                        architecture</strong
                                                    >
                                                    and backend logic for custom
                                                    web applications.</span
                                                >
                                            </li>
                                            <li
                                                class="flex items-start gap-3 transition-transform duration-200 hover:translate-x-1 motion-reduce:hover:translate-x-0"
                                            >
                                                <span
                                                    class="mt-[0.2rem] inline-flex h-[1.1rem] w-[1.1rem] flex-none items-center justify-center rounded-full bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                                    ><PublicIcon
                                                        name="check"
                                                        class="h-2.5 w-2.5"
                                                /></span>
                                                <span
                                                    class="text-[0.84rem] leading-[1.6] text-[#404040]"
                                                    >Delivered custom web
                                                    applications under
                                                    <strong
                                                        class="font-semibold text-[#0a0a0a]"
                                                        >rigorous delivery
                                                        schedules</strong
                                                    >
                                                    while keeping clean code
                                                    standards.</span
                                                >
                                            </li>
                                            <li
                                                class="flex items-start gap-3 transition-transform duration-200 hover:translate-x-1 motion-reduce:hover:translate-x-0"
                                            >
                                                <span
                                                    class="mt-[0.2rem] inline-flex h-[1.1rem] w-[1.1rem] flex-none items-center justify-center rounded-full bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                                    ><PublicIcon
                                                        name="check"
                                                        class="h-2.5 w-2.5"
                                                /></span>
                                                <span
                                                    class="text-[0.84rem] leading-[1.6] text-[#404040]"
                                                    >Worked directly with
                                                    clients, turning
                                                    requirements into working
                                                    features through clear
                                                    <strong
                                                        class="font-semibold text-[#0a0a0a]"
                                                        >client
                                                        communication</strong
                                                    >.</span
                                                >
                                            </li>
                                            <li
                                                class="flex items-start gap-3 transition-transform duration-200 hover:translate-x-1 motion-reduce:hover:translate-x-0"
                                            >
                                                <span
                                                    class="mt-[0.2rem] inline-flex h-[1.1rem] w-[1.1rem] flex-none items-center justify-center rounded-full bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca]"
                                                    ><PublicIcon
                                                        name="check"
                                                        class="h-2.5 w-2.5"
                                                /></span>
                                                <span
                                                    class="text-[0.84rem] leading-[1.6] text-[#404040]"
                                                    >Collaborated with frontend
                                                    developers and project
                                                    managers using
                                                    <strong
                                                        class="font-semibold text-[#0a0a0a]"
                                                        >Git and GitHub</strong
                                                    >
                                                    workflows.</span
                                                >
                                            </li>
                                        </ul>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================
     06. EDUCATION
     ================================================================ -->
        <section
            id="education"
            class="relative isolate overflow-hidden py-[clamp(3.5rem,7vw,6rem)] text-[#404040] [background-color:#fafafa] [background-image:linear-gradient(rgba(10,10,10,0.04)_1px,transparent_1px),linear-gradient(90deg,rgba(10,10,10,0.04)_1px,transparent_1px)] [background-size:56px_56px]"
        >
            <span
                aria-hidden="true"
                class="ps-float pointer-events-none absolute -left-20 top-1/4 -z-10 h-72 w-72 rounded-full bg-[#dc2626]/10 blur-3xl"
            />
            <span
                aria-hidden="true"
                class="ps-float-slow pointer-events-none absolute -right-16 bottom-10 -z-10 h-72 w-72 rounded-full bg-[#0a0a0a]/[0.06] blur-3xl"
            />
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-px bg-gradient-to-r from-transparent via-[#dc2626]/45 to-transparent"
            />

            <div
                class="relative mx-auto w-full max-w-[1180px] px-[clamp(1rem,4vw,2rem)]"
            >
                <header
                    class="mx-auto mb-[clamp(1.75rem,3.5vw,2.75rem)] max-w-[46rem] text-center"
                    data-aos="fade-up"
                >
                    <h2
                        class="m-0 text-[clamp(1.75rem,3.2vw,2.5rem)] font-extrabold leading-[1.1] tracking-[-0.03em] text-[#0a0a0a] max-[639px]:tracking-[-0.02em]"
                    >
                        Academic foundation &amp;
                        <span class="text-[#dc2626]">verified skills</span>
                    </h2>
                    <span
                        aria-hidden="true"
                        class="mx-auto mt-4 block h-1 w-16 rounded-full bg-gradient-to-r from-[#dc2626] to-[#ef4444]"
                    />
                    <p
                        class="mt-4 text-[clamp(0.9rem,1.1vw,1rem)] leading-[1.65] text-[#525252]"
                    >
                        Computer Science degree from Government College
                        University, Faisalabad, paired with proven production
                        expertise.
                    </p>
                    <div
                        class="mt-5 flex flex-wrap items-center justify-center gap-2.5"
                    >
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#fecaca] bg-white px-3.5 py-1.5 text-[0.76rem] font-bold text-[#b91c1c] shadow-[0_1px_2px_rgba(10,10,10,0.04)]"
                            ><PublicIcon name="cap" class="h-3.5 w-3.5" />BSCS
                            graduate</span
                        >
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#e5e5e5] bg-white px-3.5 py-1.5 text-[0.76rem] font-semibold text-[#404040]"
                            ><PublicIcon
                                name="building"
                                class="h-3.5 w-3.5 text-[#dc2626]"
                            />GCUF</span
                        >
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#0a0a0a] bg-[#0a0a0a] px-3.5 py-1.5 text-[0.76rem] font-bold text-white"
                            ><PublicIcon
                                name="award"
                                class="h-3.5 w-3.5 text-[#ef4444]"
                            />CGPA 3.33 / 4.00</span
                        >
                    </div>
                </header>

                <div class="grid items-stretch gap-6 lg:grid-cols-12">
                    <!-- Featured degree (full width) -->
                    <article
                        class="group relative overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-[0_1px_2px_rgba(10,10,10,0.04),0_18px_44px_rgba(10,10,10,0.08)] transition-[box-shadow,border-color] duration-300 hover:border-[rgba(220,38,38,0.35)] hover:shadow-[0_28px_58px_rgba(10,10,10,0.13)] motion-reduce:transition-none lg:col-span-12"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <span
                            aria-hidden="true"
                            class="absolute inset-x-0 top-0 z-10 h-[3px] origin-left scale-x-0 bg-gradient-to-r from-[#dc2626] via-[#ef4444] to-transparent transition-transform duration-500 group-hover:scale-x-100 motion-reduce:transition-none"
                        />
                        <div class="grid lg:grid-cols-12">
                            <!-- Left: dark identity panel -->
                            <div
                                class="relative flex flex-col justify-between gap-8 overflow-hidden p-[clamp(1.4rem,3vw,2.25rem)] lg:col-span-5 [background-image:linear-gradient(140deg,#1a1a1a_0%,#050505_100%)]"
                            >
                                <span
                                    aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 opacity-60 [background-image:linear-gradient(rgba(255,255,255,0.06)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.06)_1px,transparent_1px)] [background-size:28px_28px]"
                                />
                                <span
                                    aria-hidden="true"
                                    class="ps-float-slow pointer-events-none absolute -bottom-24 -left-12 h-60 w-60 rounded-full bg-[#dc2626]/25 blur-3xl"
                                />
                                <span
                                    aria-hidden="true"
                                    class="ps-orbit pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full border border-dashed border-white/15"
                                />
                                <span
                                    aria-hidden="true"
                                    class="ps-float pointer-events-none absolute right-[22%] top-10 h-2 w-2 rounded-full bg-[#ef4444] shadow-[0_0_0_5px_rgba(239,68,68,0.2)]"
                                />

                                <!-- University Information -->
                                <div class="mt-5 flex items-start gap-3">
                                    <span
                                        class="inline-flex h-11 w-11 flex-none items-center justify-center rounded-md bg-[#dc2626]/20 text-[#ef4444] ring-1 ring-inset ring-[#dc2626]/40"
                                    >
                                        <PublicIcon
                                            name="cap"
                                            class="h-5 w-5"
                                        />
                                    </span>

                                    <div class="min-w-0">
                                        <p
                                            class="m-0 text-[clamp(1rem,1.5vw,1.15rem)] font-bold leading-[1.3] text-white"
                                        >
                                            Government College University,
                                            Faisalabad
                                        </p>
                                        <p
                                            class="m-0 mt-0.5 text-[0.8rem] font-medium text-white/65"
                                        >
                                            GCUF, Pakistan
                                        </p>
                                    </div>
                                </div>

                                <!-- Academic Foundation -->
                                <div class="mt-5 flex items-start gap-3">
                                    <span
                                        class="inline-flex h-11 w-11 flex-none items-center justify-center rounded-md bg-[#dc2626]/20 text-[#ef4444] ring-1 ring-inset ring-[#dc2626]/40"
                                    >
                                        <PublicIcon
                                            name="book"
                                            class="h-5 w-5"
                                        />
                                    </span>

                                    <div class="min-w-0">
                                        <h3
                                            class="m-0 text-[clamp(1rem,1.5vw,1.15rem)] font-bold leading-[1.3] text-white"
                                        >
                                            Academic Foundation
                                        </h3>
                                        <p
                                            class="m-0 mt-1 text-[0.8rem] leading-[1.55] text-white/70"
                                        >
                                            Strong foundation in Computer
                                            Science, software engineering,
                                            programming, and system
                                            architecture.
                                        </p>
                                    </div>
                                </div>

                                <!-- Professional Experience -->
                                <div class="mt-4 flex items-start gap-3">
                                    <span
                                        class="inline-flex h-11 w-11 flex-none items-center justify-center rounded-md bg-[#dc2626]/20 text-[#ef4444] ring-1 ring-inset ring-[#dc2626]/40"
                                    >
                                        <PublicIcon
                                            name="briefcase"
                                            class="h-5 w-5"
                                        />
                                    </span>

                                    <div class="min-w-0">
                                        <h3
                                            class="m-0 text-[clamp(1rem,1.5vw,1.15rem)] font-bold leading-[1.3] text-white"
                                        >
                                            Professional Experience
                                        </h3>
                                        <p
                                            class="m-0 mt-1 text-[0.8rem] leading-[1.55] text-white/70"
                                        >
                                            4+ years of hands-on experience
                                            building scalable Laravel
                                            applications, SaaS platforms, and
                                            business solutions.
                                        </p>
                                    </div>
                                </div>

                                <!-- CGPA ring (3.33 / 4.00 = 83.25%) -->
                                <div class="relative flex items-center gap-5">
                                    <div class="relative flex-none">
                                        <span
                                            aria-hidden="true"
                                            class="ps-orbit pointer-events-none absolute -inset-2.5 rounded-full border border-dashed border-white/25"
                                        />
                                        <div
                                            class="relative h-[7.5rem] w-[7.5rem] rounded-full p-[6px] shadow-[0_0_40px_rgba(239,68,68,0.35)] transition-transform duration-500 group-hover:scale-105 motion-reduce:transform-none [background:conic-gradient(#ef4444_0_83.25%,rgba(255,255,255,0.14)_0)]"
                                            role="img"
                                            aria-label="CGPA 3.33 out of 4.00"
                                        >
                                            <div
                                                class="flex h-full w-full flex-col items-center justify-center rounded-full bg-[#0a0a0a]"
                                            >
                                                <span
                                                    class="text-[0.72rem] font-semibold text-white/65"
                                                    >CGPA</span
                                                >
                                                <strong
                                                    class="text-[1.9rem] font-extrabold leading-none tracking-[-0.03em] text-white"
                                                    >3.33</strong
                                                >
                                                <span
                                                    class="mt-1 text-[0.72rem] font-semibold text-[#fca5a5]"
                                                    >out of 4.00</span
                                                >
                                            </div>
                                        </div>
                                    </div>
                                    <p
                                        class="m-0 text-[0.84rem] leading-[1.55] text-white/75"
                                    >
                                        Graduated with a strong academic record
                                        and went straight into
                                        <strong class="font-semibold text-white"
                                            >production Laravel work</strong
                                        >.
                                    </p>
                                </div>
                            </div>

                            <!-- Right: degree-related points -->
                            <div
                                class="flex flex-col p-[clamp(1.25rem,2.6vw,2rem)] lg:col-span-7"
                            >
                                <div
                                    class="flex flex-wrap items-end justify-between gap-2"
                                >
                                    <div>
                                        <h4
                                            class="m-0 text-[1.08rem] font-extrabold tracking-[-0.01em] text-[#0a0a0a]"
                                        >
                                            Academic Foundation
                                        </h4>
                                        <p
                                            class="m-0 mt-1 text-[0.82rem] text-[#525252]"
                                        >
                                            Each subject, and where I use it in
                                            real projects.
                                        </p>
                                    </div>
                                </div>
                                <ul
                                    class="m-0 mt-5 grid list-none gap-3.5 p-0 sm:grid-cols-2"
                                >
                                    <li
                                        class="group/pt relative flex gap-3.5 rounded-md border border-[#ededed] bg-[#fafafa] p-4 transition-[transform,border-color,background-color,box-shadow] duration-300 hover:-translate-y-1 hover:border-[rgba(220,38,38,0.35)] hover:bg-white hover:shadow-[0_16px_32px_rgba(10,10,10,0.09)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                                        data-aos="fade-up"
                                        data-aos-delay="0"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-md bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca] transition-[background-color,color,transform] duration-300 group-hover/pt:scale-105 group-hover/pt:bg-[#dc2626] group-hover/pt:text-white motion-reduce:transform-none"
                                            ><PublicIcon
                                                name="spark"
                                                class="h-[1.05rem] w-[1.05rem]"
                                        /></span>
                                        <div class="min-w-0">
                                            <h4
                                                class="m-0 text-[0.92rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0a0a0a]"
                                            >
                                                Data Structures &amp; Algorithms
                                            </h4>
                                            <p
                                                class="m-0 mt-1 text-[0.8rem] leading-[1.55] text-[#525252]"
                                            >
                                                Efficient ways to store, search
                                                and process data.
                                            </p>
                                            <p
                                                class="m-0 mt-2 inline-flex items-start gap-1.5 text-[0.76rem] font-semibold leading-[1.45] text-[#b91c1c]"
                                            >
                                                <PublicIcon
                                                    name="check"
                                                    class="mt-[0.15rem] h-3 w-3 flex-none"
                                                /><span
                                                    >Used in: query and code
                                                    optimization, up to 95%
                                                    faster</span
                                                >
                                            </p>
                                        </div>
                                    </li>
                                    <li
                                        class="group/pt relative flex gap-3.5 rounded-md border border-[#ededed] bg-[#fafafa] p-4 transition-[transform,border-color,background-color,box-shadow] duration-300 hover:-translate-y-1 hover:border-[rgba(220,38,38,0.35)] hover:bg-white hover:shadow-[0_16px_32px_rgba(10,10,10,0.09)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                                        data-aos="fade-up"
                                        data-aos-delay="80"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-md bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca] transition-[background-color,color,transform] duration-300 group-hover/pt:scale-105 group-hover/pt:bg-[#dc2626] group-hover/pt:text-white motion-reduce:transform-none"
                                            ><PublicIcon
                                                name="layers"
                                                class="h-[1.05rem] w-[1.05rem]"
                                        /></span>
                                        <div class="min-w-0">
                                            <h4
                                                class="m-0 text-[0.92rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0a0a0a]"
                                            >
                                                Relational Database Systems
                                            </h4>
                                            <p
                                                class="m-0 mt-1 text-[0.8rem] leading-[1.55] text-[#525252]"
                                            >
                                                Database design and querying
                                                with relational models.
                                            </p>
                                            <p
                                                class="m-0 mt-2 inline-flex items-start gap-1.5 text-[0.76rem] font-semibold leading-[1.45] text-[#b91c1c]"
                                            >
                                                <PublicIcon
                                                    name="check"
                                                    class="mt-[0.15rem] h-3 w-3 flex-none"
                                                /><span
                                                    >Used in: multi-tenant
                                                    Instivio and MySQL-backed
                                                    platforms</span
                                                >
                                            </p>
                                        </div>
                                    </li>
                                    <li
                                        class="group/pt relative flex gap-3.5 rounded-md border border-[#ededed] bg-[#fafafa] p-4 transition-[transform,border-color,background-color,box-shadow] duration-300 hover:-translate-y-1 hover:border-[rgba(220,38,38,0.35)] hover:bg-white hover:shadow-[0_16px_32px_rgba(10,10,10,0.09)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                                        data-aos="fade-up"
                                        data-aos-delay="160"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-md bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca] transition-[background-color,color,transform] duration-300 group-hover/pt:scale-105 group-hover/pt:bg-[#dc2626] group-hover/pt:text-white motion-reduce:transform-none"
                                            ><PublicIcon
                                                name="book"
                                                class="h-[1.05rem] w-[1.05rem]"
                                        /></span>
                                        <div class="min-w-0">
                                            <h4
                                                class="m-0 text-[0.92rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0a0a0a]"
                                            >
                                                Software Engineering
                                            </h4>
                                            <p
                                                class="m-0 mt-1 text-[0.8rem] leading-[1.55] text-[#525252]"
                                            >
                                                Structured development, clean
                                                code and team workflows.
                                            </p>
                                            <p
                                                class="m-0 mt-2 inline-flex items-start gap-1.5 text-[0.76rem] font-semibold leading-[1.45] text-[#b91c1c]"
                                            >
                                                <PublicIcon
                                                    name="check"
                                                    class="mt-[0.15rem] h-3 w-3 flex-none"
                                                /><span
                                                    >Used in: client projects
                                                    delivered with Git and
                                                    GitHub</span
                                                >
                                            </p>
                                        </div>
                                    </li>
                                    <li
                                        class="group/pt relative flex gap-3.5 rounded-md border border-[#ededed] bg-[#fafafa] p-4 transition-[transform,border-color,background-color,box-shadow] duration-300 hover:-translate-y-1 hover:border-[rgba(220,38,38,0.35)] hover:bg-white hover:shadow-[0_16px_32px_rgba(10,10,10,0.09)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                                        data-aos="fade-up"
                                        data-aos-delay="240"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-md bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca] transition-[background-color,color,transform] duration-300 group-hover/pt:scale-105 group-hover/pt:bg-[#dc2626] group-hover/pt:text-white motion-reduce:transform-none"
                                            ><PublicIcon
                                                name="building"
                                                class="h-[1.05rem] w-[1.05rem]"
                                        /></span>
                                        <div class="min-w-0">
                                            <h4
                                                class="m-0 text-[0.92rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0a0a0a]"
                                            >
                                                Systems Architecture
                                            </h4>
                                            <p
                                                class="m-0 mt-1 text-[0.8rem] leading-[1.55] text-[#525252]"
                                            >
                                                Designing scalable, well-layered
                                                systems.
                                            </p>
                                            <p
                                                class="m-0 mt-2 inline-flex items-start gap-1.5 text-[0.76rem] font-semibold leading-[1.45] text-[#b91c1c]"
                                            >
                                                <PublicIcon
                                                    name="check"
                                                    class="mt-[0.15rem] h-3 w-3 flex-none"
                                                /><span
                                                    >Used in: multi-tenant SaaS
                                                    and AWS deployments</span
                                                >
                                            </p>
                                        </div>
                                    </li>
                                    <li
                                        class="group/pt relative flex gap-3.5 rounded-md border border-[#ededed] bg-[#fafafa] p-4 transition-[transform,border-color,background-color,box-shadow] duration-300 hover:-translate-y-1 hover:border-[rgba(220,38,38,0.35)] hover:bg-white hover:shadow-[0_16px_32px_rgba(10,10,10,0.09)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                                        data-aos="fade-up"
                                        data-aos-delay="320"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-md bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca] transition-[background-color,color,transform] duration-300 group-hover/pt:scale-105 group-hover/pt:bg-[#dc2626] group-hover/pt:text-white motion-reduce:transform-none"
                                            ><PublicIcon
                                                name="cloud"
                                                class="h-[1.05rem] w-[1.05rem]"
                                        /></span>
                                        <div class="min-w-0">
                                            <h4
                                                class="m-0 text-[0.92rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0a0a0a]"
                                            >
                                                Web Technologies
                                            </h4>
                                            <p
                                                class="m-0 mt-1 text-[0.8rem] leading-[1.55] text-[#525252]"
                                            >
                                                How web applications, APIs and
                                                clients work together.
                                            </p>
                                            <p
                                                class="m-0 mt-2 inline-flex items-start gap-1.5 text-[0.76rem] font-semibold leading-[1.45] text-[#b91c1c]"
                                            >
                                                <PublicIcon
                                                    name="check"
                                                    class="mt-[0.15rem] h-3 w-3 flex-none"
                                                /><span
                                                    >Used in: Laravel backends,
                                                    REST APIs and React Native
                                                    apps</span
                                                >
                                            </p>
                                        </div>
                                    </li>
                                    <li
                                        class="group/pt relative flex gap-3.5 rounded-md border border-[#ededed] bg-[#fafafa] p-4 transition-[transform,border-color,background-color,box-shadow] duration-300 hover:-translate-y-1 hover:border-[rgba(220,38,38,0.35)] hover:bg-white hover:shadow-[0_16px_32px_rgba(10,10,10,0.09)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                                        data-aos="fade-up"
                                        data-aos-delay="400"
                                    >
                                        <span
                                            class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-md bg-[#fef2f2] text-[#dc2626] ring-1 ring-[#fecaca] transition-[background-color,color,transform] duration-300 group-hover/pt:scale-105 group-hover/pt:bg-[#dc2626] group-hover/pt:text-white motion-reduce:transform-none"
                                            ><PublicIcon
                                                name="award"
                                                class="h-[1.05rem] w-[1.05rem]"
                                        /></span>
                                        <div class="min-w-0">
                                            <h4
                                                class="m-0 text-[0.92rem] font-extrabold leading-[1.3] tracking-[-0.01em] text-[#0a0a0a]"
                                            >
                                                CS Principles in Fintech
                                            </h4>
                                            <p
                                                class="m-0 mt-1 text-[0.8rem] leading-[1.55] text-[#525252]"
                                            >
                                                Applying core theory to secure,
                                                reliable financial logic.
                                            </p>
                                            <p
                                                class="m-0 mt-2 inline-flex items-start gap-1.5 text-[0.76rem] font-semibold leading-[1.45] text-[#b91c1c]"
                                            >
                                                <PublicIcon
                                                    name="check"
                                                    class="mt-[0.15rem] h-3 w-3 flex-none"
                                                /><span
                                                    >Used in: Agency Banking
                                                    App: ledgers, settlements,
                                                    JWT/OAuth</span
                                                >
                                            </p>
                                        </div>
                                    </li>
                                </ul>
                                <div
                                    class="mt-auto flex flex-wrap gap-2 border-t border-[#ededed] pt-5"
                                >
                                    <span
                                        class="inline-flex items-center rounded-full border border-[#e5e5e5] bg-white px-3 py-1 text-[0.72rem] font-semibold text-[#404040] transition-colors duration-200 hover:border-[#dc2626] hover:bg-[#dc2626] hover:text-white"
                                        >Computer Science</span
                                    ><span
                                        class="inline-flex items-center rounded-full border border-[#e5e5e5] bg-white px-3 py-1 text-[0.72rem] font-semibold text-[#404040] transition-colors duration-200 hover:border-[#dc2626] hover:bg-[#dc2626] hover:text-white"
                                        >Systems Architecture</span
                                    ><span
                                        class="inline-flex items-center rounded-full border border-[#e5e5e5] bg-white px-3 py-1 text-[0.72rem] font-semibold text-[#404040] transition-colors duration-200 hover:border-[#dc2626] hover:bg-[#dc2626] hover:text-white"
                                        >Software Engineering</span
                                    ><span
                                        class="inline-flex items-center rounded-full border border-[#e5e5e5] bg-white px-3 py-1 text-[0.72rem] font-semibold text-[#404040] transition-colors duration-200 hover:border-[#dc2626] hover:bg-[#dc2626] hover:text-white"
                                        >Data Structures</span
                                    ><span
                                        class="inline-flex items-center rounded-full border border-[#e5e5e5] bg-white px-3 py-1 text-[0.72rem] font-semibold text-[#404040] transition-colors duration-200 hover:border-[#dc2626] hover:bg-[#dc2626] hover:text-white"
                                        >Algorithms</span
                                    ><span
                                        class="inline-flex items-center rounded-full border border-[#e5e5e5] bg-white px-3 py-1 text-[0.72rem] font-semibold text-[#404040] transition-colors duration-200 hover:border-[#dc2626] hover:bg-[#dc2626] hover:text-white"
                                        >DBMS</span
                                    ><span
                                        class="inline-flex items-center rounded-full border border-[#e5e5e5] bg-white px-3 py-1 text-[0.72rem] font-semibold text-[#404040] transition-colors duration-200 hover:border-[#dc2626] hover:bg-[#dc2626] hover:text-white"
                                        >Web Technologies</span
                                    >
                                </div>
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
            class="relative isolate overflow-hidden py-[clamp(3.5rem,7vw,6rem)] text-[#404040] [background-color:#fafafa] [background-image:linear-gradient(rgba(10,10,10,0.04)_1px,transparent_1px),linear-gradient(90deg,rgba(10,10,10,0.04)_1px,transparent_1px)] [background-size:56px_56px]"
        >
            <span
                aria-hidden="true"
                class="ps-float pointer-events-none absolute -left-24 top-1/3 -z-10 h-80 w-80 rounded-full bg-[#0a0a0a]/[0.06] blur-3xl"
            />
            <span
                aria-hidden="true"
                class="ps-float-slow pointer-events-none absolute -right-20 bottom-16 -z-10 h-72 w-72 rounded-full bg-[#dc2626]/10 blur-3xl"
            />
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-px bg-gradient-to-r from-transparent via-[#dc2626]/45 to-transparent"
            />
            <span
                aria-hidden="true"
                class="ps-float pointer-events-none absolute left-[10%] top-[16%] -z-10 h-2 w-2 rounded-full bg-[#dc2626]/30"
            />
            <span
                aria-hidden="true"
                class="ps-float-slow pointer-events-none absolute right-[12%] top-[56%] -z-10 h-1.5 w-1.5 rounded-full bg-[#0a0a0a]/30"
            />
            <div
                class="relative mx-auto w-full max-w-[1180px] px-[clamp(1rem,4vw,2rem)]"
            >
                <header
                    class="mx-auto mb-[clamp(1.75rem,3.5vw,2.75rem)] max-w-[46rem] text-center"
                    data-aos="fade-up"
                >
                    <h2
                        class="m-0 text-[clamp(1.75rem,3.2vw,2.5rem)] font-extrabold leading-[1.1] tracking-[-0.03em] text-[#0a0a0a] max-[639px]:tracking-[-0.02em]"
                    >
                        Real-World Systems, &amp;
                        <span class="text-[#dc2626]"> Live in Production</span>
                    </h2>
                    <p
                        class="mt-[0.9rem] text-[clamp(0.9rem,1.1vw,1rem)] leading-[1.65] text-[#525252]"
                    >
                        10+ client applications delivered, including fintech
                        banking backends and multi-tenant SaaS platforms for
                        education, healthcare, and service businesses. Built
                        with Laravel, secure, scalable, and live in production
                    </p>
                </header>

                <div
                    class="grid grid-cols-1 auto-rows-fr gap-5 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <article
                        v-show="
                            activeFilter === 'All' ||
                            activeFilter === 'REST API'
                        "
                        class="group relative flex flex-col h-full overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-[0_1px_2px_rgba(10,10,10,0.04),0_14px_34px_rgba(10,10,10,0.07)] transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1.5 hover:border-[rgba(220,38,38,0.38)] hover:shadow-[0_26px_52px_rgba(10,10,10,0.14)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <div
                            class="relative flex h-[clamp(9.5rem,14vw,11rem)] items-end justify-center overflow-hidden px-4 pt-8 [background-image:linear-gradient(135deg,#dc2626_0%,#991b1b_100%)]"
                        >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 opacity-80 [background-image:radial-gradient(28rem_16rem_at_80%_0%,rgba(255,255,255,0.16),transparent_62%)]"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -left-10 -top-12 h-32 w-32 rounded-full bg-white/10 blur-2xl"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -bottom-16 -right-8 h-36 w-36 rounded-full bg-black/15 blur-2xl"
                            />
                            <div
                                class="relative w-[min(60%,15rem)] overflow-hidden rounded-t-lg bg-white shadow-[0_10px_30px_rgba(0,0,0,0.28)] transition-transform duration-500 ease-out group-hover:-translate-y-1 group-hover:scale-[1.04] motion-reduce:transition-none motion-reduce:group-hover:translate-y-0 motion-reduce:group-hover:scale-100"
                                aria-hidden="true"
                            >
                                <div
                                    class="flex gap-1 bg-[#f5f5f5] px-2 py-[6px]"
                                >
                                    <i
                                        class="h-1.5 w-1.5 rounded-full bg-[#dc2626]"
                                    /><i
                                        class="h-1.5 w-1.5 rounded-full bg-[#171717]"
                                    /><i
                                        class="h-1.5 w-1.5 rounded-full bg-[#a3a3a3]"
                                    />
                                </div>
                                <div
                                    class="grid h-[5.2rem] grid-cols-[22%_1fr]"
                                >
                                    <div
                                        class="grid content-start gap-[5px] bg-[#0a0a0a] px-[6px] py-2"
                                    >
                                        <b
                                            class="h-1 rounded-[2px] bg-[#ef4444]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        />
                                    </div>
                                    <div class="p-2">
                                        <div class="grid grid-cols-3 gap-[5px]">
                                            <b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            /><b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            /><b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            />
                                        </div>
                                        <div
                                            class="mt-2 flex h-[26px] items-end gap-1"
                                        >
                                            <b
                                                class="h-[35%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[55%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[45%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[75%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[60%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[95%] flex-1 rounded-t-[2px] bg-[#dc2626]"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span
                                class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-2.5 py-1 text-[0.58rem] font-bold uppercase tracking-[0.12em] text-white backdrop-blur-[4px]"
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full bg-white/90"
                                    aria-hidden="true"
                                />
                                REST API
                            </span>
                            <span
                                class="absolute right-3 top-3 text-[0.62rem] font-bold tracking-[0.12em] text-white/60"
                                >01</span
                            >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-black/20 to-transparent"
                            />
                        </div>

                        <div
                            class="flex flex-1 flex-col px-[1.25rem] pb-5 pt-[1.15rem]"
                        >
                            <h3
                                class="m-0 text-[0.98rem] font-extrabold leading-[1.32] tracking-[-0.01em] text-[#0a0a0a] transition-colors duration-200 group-hover:text-[#dc2626]"
                            >
                                Agency Banking App (JazzCash / Easypaisa Style)
                            </h3>
                            <p
                                class="mt-[0.55rem] text-[0.78rem] leading-[1.62] text-[#525252]"
                            >
                                Digital wallet platform for agents and
                                merchants, built with Laravel 12 and React
                                Native. Handles live transactions, commissions,
                                automated settlements and ledger history with
                                role-based access.
                            </p>
                            <div class="mt-auto pt-[1rem]">
                                <div
                                    class="flex flex-wrap items-center justify-center gap-2 border-t border-[#ededed] pt-[0.9rem]"
                                >
                                    <a
                                        href="https://example.com/agency-banking"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#dc2626] to-[#b91c1c] px-3.5 py-[0.45rem] text-[0.72rem] font-bold !text-white no-underline shadow-[0_8px_18px_rgba(220,38,38,0.24)] transition-[transform,box-shadow,filter] duration-200 hover:-translate-y-0.5 hover:shadow-[0_12px_24px_rgba(220,38,38,0.34)] hover:!text-white hover:brightness-[1.03] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                                    >
                                        <PublicIcon
                                            name="external"
                                            class="h-[0.85rem] w-[0.85rem]"
                                        />
                                        Live demo
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>

                    <article
                        v-show="
                            activeFilter === 'All' || activeFilter === 'Laravel'
                        "
                        class="group relative flex flex-col h-full overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-[0_1px_2px_rgba(10,10,10,0.04),0_14px_34px_rgba(10,10,10,0.07)] transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1.5 hover:border-[rgba(220,38,38,0.38)] hover:shadow-[0_26px_52px_rgba(10,10,10,0.14)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                        data-aos="fade-up"
                        data-aos-delay="80"
                    >
                        <div
                            class="relative flex h-[clamp(9.5rem,14vw,11rem)] items-end justify-center overflow-hidden px-4 pt-8 [background-image:linear-gradient(135deg,#1f1f1f_0%,#050505_100%)]"
                        >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 opacity-80 [background-image:radial-gradient(28rem_16rem_at_80%_0%,rgba(220,38,38,0.16),transparent_62%)]"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -left-10 -top-12 h-32 w-32 rounded-full bg-white/10 blur-2xl"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -bottom-16 -right-8 h-36 w-36 rounded-full bg-black/20 blur-2xl"
                            />
                            <svg
                                viewBox="0 0 240 150"
                                fill="none"
                                aria-hidden="true"
                                class="relative h-full w-auto max-w-full transition-transform duration-500 ease-out group-hover:scale-[1.04] motion-reduce:transition-none"
                            >
                                <rect
                                    x="0"
                                    y="140"
                                    width="240"
                                    height="10"
                                    fill="#000"
                                    fill-opacity=".25"
                                />
                                <rect
                                    x="40"
                                    y="134"
                                    width="160"
                                    height="6"
                                    fill="#fff"
                                    fill-opacity=".6"
                                />
                                <rect
                                    x="48"
                                    y="128"
                                    width="144"
                                    height="6"
                                    fill="#fff"
                                    fill-opacity=".85"
                                />
                                <rect
                                    x="6"
                                    y="88"
                                    width="34"
                                    height="46"
                                    fill="#fff"
                                    fill-opacity=".88"
                                />
                                <rect
                                    x="200"
                                    y="88"
                                    width="34"
                                    height="46"
                                    fill="#fff"
                                    fill-opacity=".88"
                                />
                                <rect
                                    x="14"
                                    y="98"
                                    width="6"
                                    height="12"
                                    rx="1"
                                    fill="#dc2626"
                                    fill-opacity=".75"
                                />
                                <rect
                                    x="26"
                                    y="98"
                                    width="6"
                                    height="12"
                                    rx="1"
                                    fill="#dc2626"
                                    fill-opacity=".75"
                                />
                                <rect
                                    x="208"
                                    y="98"
                                    width="6"
                                    height="12"
                                    rx="1"
                                    fill="#dc2626"
                                    fill-opacity=".75"
                                />
                                <rect
                                    x="220"
                                    y="98"
                                    width="6"
                                    height="12"
                                    rx="1"
                                    fill="#dc2626"
                                    fill-opacity=".75"
                                />
                                <rect
                                    x="14"
                                    y="116"
                                    width="6"
                                    height="12"
                                    rx="1"
                                    fill="#dc2626"
                                    fill-opacity=".75"
                                />
                                <rect
                                    x="26"
                                    y="116"
                                    width="6"
                                    height="12"
                                    rx="1"
                                    fill="#dc2626"
                                    fill-opacity=".75"
                                />
                                <rect
                                    x="208"
                                    y="116"
                                    width="6"
                                    height="12"
                                    rx="1"
                                    fill="#dc2626"
                                    fill-opacity=".75"
                                />
                                <rect
                                    x="220"
                                    y="116"
                                    width="6"
                                    height="12"
                                    rx="1"
                                    fill="#dc2626"
                                    fill-opacity=".75"
                                />
                                <path
                                    d="M40 62 L120 28 L200 62 Z"
                                    fill="#fff"
                                />
                                <circle cx="120" cy="47" r="7" fill="#dc2626" />
                                <rect
                                    x="46"
                                    y="62"
                                    width="148"
                                    height="8"
                                    fill="#fff"
                                    fill-opacity=".92"
                                />
                                <rect
                                    x="56"
                                    y="70"
                                    width="8"
                                    height="58"
                                    fill="#fff"
                                    fill-opacity=".95"
                                />
                                <rect
                                    x="80"
                                    y="70"
                                    width="8"
                                    height="58"
                                    fill="#fff"
                                    fill-opacity=".95"
                                />
                                <rect
                                    x="104"
                                    y="70"
                                    width="8"
                                    height="58"
                                    fill="#fff"
                                    fill-opacity=".95"
                                />
                                <rect
                                    x="128"
                                    y="70"
                                    width="8"
                                    height="58"
                                    fill="#fff"
                                    fill-opacity=".95"
                                />
                                <rect
                                    x="152"
                                    y="70"
                                    width="8"
                                    height="58"
                                    fill="#fff"
                                    fill-opacity=".95"
                                />
                                <rect
                                    x="176"
                                    y="70"
                                    width="8"
                                    height="58"
                                    fill="#fff"
                                    fill-opacity=".95"
                                />
                                <rect
                                    x="112"
                                    y="96"
                                    width="16"
                                    height="32"
                                    rx="8"
                                    fill="#0a0a0a"
                                    fill-opacity=".55"
                                />
                                <line
                                    x1="120"
                                    y1="28"
                                    x2="120"
                                    y2="8"
                                    stroke="#fff"
                                    stroke-width="2"
                                />
                                <path
                                    d="M120 8 L138 13 L120 18 Z"
                                    fill="#fff"
                                />
                                <g transform="translate(186 20) rotate(-10)">
                                    <path
                                        d="M0 10 L24 0 L48 10 L24 20 Z"
                                        fill="#fff"
                                    />
                                    <path
                                        d="M10 15 V26 C10 31 38 31 38 26 V15 L24 21 Z"
                                        fill="#fff"
                                        fill-opacity=".8"
                                    />
                                    <line
                                        x1="46"
                                        y1="11"
                                        x2="46"
                                        y2="26"
                                        stroke="#fff"
                                        stroke-width="2"
                                    />
                                    <circle
                                        cx="46"
                                        cy="28"
                                        r="2.5"
                                        fill="#dc2626"
                                    />
                                </g>
                            </svg>
                            <span
                                class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-2.5 py-1 text-[0.58rem] font-bold uppercase tracking-[0.12em] text-white backdrop-blur-[4px]"
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full bg-[#ef4444]"
                                    aria-hidden="true"
                                />
                                Laravel
                            </span>
                            <span
                                class="absolute right-3 top-3 text-[0.62rem] font-bold tracking-[0.12em] text-white/60"
                                >02</span
                            >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-black/25 to-transparent"
                            />
                        </div>

                        <div
                            class="flex flex-1 flex-col px-[1.25rem] pb-5 pt-[1.15rem]"
                        >
                            <h3
                                class="m-0 text-[0.98rem] font-extrabold leading-[1.32] tracking-[-0.01em] text-[#0a0a0a] transition-colors duration-200 group-hover:text-[#dc2626]"
                            >
                                Instivio &mdash; Multi-Tenant SaaS for Schools,
                                Colleges &amp; Universities
                            </h3>
                            <p
                                class="mt-[0.55rem] text-[0.78rem] leading-[1.62] text-[#525252]"
                            >
                                One platform to run a whole institute. 20+
                                connected modules cover attendance, HR, fee
                                billing, exams and administration, with separate
                                data and role-based access for every branch of
                                the campus.
                            </p>
                            <div class="mt-auto pt-[1rem]">
                                <div
                                    class="flex flex-wrap items-center justify-center gap-2 border-t border-[#ededed] pt-[0.9rem]"
                                >
                                    <a
                                        href="https://example.com/instivio"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#dc2626] to-[#b91c1c] px-3.5 py-[0.45rem] text-[0.72rem] font-bold !text-white no-underline shadow-[0_8px_18px_rgba(220,38,38,0.24)] transition-[transform,box-shadow,filter] duration-200 hover:-translate-y-0.5 hover:shadow-[0_12px_24px_rgba(220,38,38,0.34)] hover:!text-white hover:brightness-[1.03] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                                    >
                                        <PublicIcon
                                            name="external"
                                            class="h-[0.85rem] w-[0.85rem]"
                                        />
                                        Live demo
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>

                    <article
                        v-show="
                            activeFilter === 'All' ||
                            activeFilter === 'Full-Stack'
                        "
                        class="group relative flex flex-col h-full overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-[0_1px_2px_rgba(10,10,10,0.04),0_14px_34px_rgba(10,10,10,0.07)] transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1.5 hover:border-[rgba(220,38,38,0.38)] hover:shadow-[0_26px_52px_rgba(10,10,10,0.14)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                        data-aos="fade-up"
                        data-aos-delay="160"
                    >
                        <div
                            class="relative flex h-[clamp(9.5rem,14vw,11rem)] items-end justify-center overflow-hidden px-4 pt-8 [background-image:linear-gradient(135deg,#dc2626_0%,#991b1b_100%)]"
                        >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 opacity-80 [background-image:radial-gradient(28rem_16rem_at_80%_0%,rgba(255,255,255,0.16),transparent_62%)]"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -left-10 -top-12 h-32 w-32 rounded-full bg-white/10 blur-2xl"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -bottom-16 -right-8 h-36 w-36 rounded-full bg-black/15 blur-2xl"
                            />
                            <div
                                class="relative w-[min(60%,15rem)] overflow-hidden rounded-t-lg bg-white shadow-[0_10px_30px_rgba(0,0,0,0.28)] transition-transform duration-500 ease-out group-hover:-translate-y-1 group-hover:scale-[1.04] motion-reduce:transition-none motion-reduce:group-hover:translate-y-0 motion-reduce:group-hover:scale-100"
                                aria-hidden="true"
                            >
                                <div
                                    class="flex gap-1 bg-[#f5f5f5] px-2 py-[6px]"
                                >
                                    <i
                                        class="h-1.5 w-1.5 rounded-full bg-[#dc2626]"
                                    /><i
                                        class="h-1.5 w-1.5 rounded-full bg-[#171717]"
                                    /><i
                                        class="h-1.5 w-1.5 rounded-full bg-[#a3a3a3]"
                                    />
                                </div>
                                <div
                                    class="grid h-[5.2rem] grid-cols-[22%_1fr]"
                                >
                                    <div
                                        class="grid content-start gap-[5px] bg-[#0a0a0a] px-[6px] py-2"
                                    >
                                        <b
                                            class="h-1 rounded-[2px] bg-[#ef4444]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        />
                                    </div>
                                    <div class="p-2">
                                        <div class="grid grid-cols-3 gap-[5px]">
                                            <b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            /><b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            /><b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            />
                                        </div>
                                        <div
                                            class="mt-2 flex h-[26px] items-end gap-1"
                                        >
                                            <b
                                                class="h-[35%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[55%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[45%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[75%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[60%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[95%] flex-1 rounded-t-[2px] bg-[#dc2626]"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span
                                class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-2.5 py-1 text-[0.58rem] font-bold uppercase tracking-[0.12em] text-white backdrop-blur-[4px]"
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full bg-white/90"
                                    aria-hidden="true"
                                />
                                Full-Stack
                            </span>
                            <span
                                class="absolute right-3 top-3 text-[0.62rem] font-bold tracking-[0.12em] text-white/60"
                                >03</span
                            >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-black/20 to-transparent"
                            />
                        </div>

                        <div
                            class="flex flex-1 flex-col px-[1.25rem] pb-5 pt-[1.15rem]"
                        >
                            <h3
                                class="m-0 text-[0.98rem] font-extrabold leading-[1.32] tracking-[-0.01em] text-[#0a0a0a] transition-colors duration-200 group-hover:text-[#dc2626]"
                            >
                                Thinkrill &amp; SmartAi Soft Enterprise
                                Platforms
                            </h3>
                            <p
                                class="mt-[0.55rem] text-[0.78rem] leading-[1.62] text-[#525252]"
                            >
                                Live business platforms built for Thinkrill and
                                SmartAi Soft in Lahore. Clean Laravel backends,
                                MySQL queries tuned to run up to 95% faster, and
                                a secure production deployment on AWS servers.
                            </p>
                            <div class="mt-auto pt-[1rem]">
                                <div
                                    class="flex flex-wrap items-center justify-center gap-2 border-t border-[#ededed] pt-[0.9rem]"
                                >
                                    <a
                                        href="https://smartaisoft.com"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#dc2626] to-[#b91c1c] px-3.5 py-[0.45rem] text-[0.72rem] font-bold !text-white no-underline shadow-[0_8px_18px_rgba(220,38,38,0.24)] transition-[transform,box-shadow,filter] duration-200 hover:-translate-y-0.5 hover:shadow-[0_12px_24px_rgba(220,38,38,0.34)] hover:!text-white hover:brightness-[1.03] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                                    >
                                        <PublicIcon
                                            name="external"
                                            class="h-[0.85rem] w-[0.85rem]"
                                        />
                                        Live demo
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>

                    <article
                        v-show="
                            activeFilter === 'All' ||
                            activeFilter === 'Full-Stack'
                        "
                        class="group relative flex flex-col h-full overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-[0_1px_2px_rgba(10,10,10,0.04),0_14px_34px_rgba(10,10,10,0.07)] transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1.5 hover:border-[rgba(220,38,38,0.38)] hover:shadow-[0_26px_52px_rgba(10,10,10,0.14)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <div
                            class="relative flex h-[clamp(9.5rem,14vw,11rem)] items-end justify-center overflow-hidden px-4 pt-8 [background-image:linear-gradient(135deg,#dc2626_0%,#991b1b_100%)]"
                        >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 opacity-80 [background-image:radial-gradient(28rem_16rem_at_80%_0%,rgba(255,255,255,0.16),transparent_62%)]"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -left-10 -top-12 h-32 w-32 rounded-full bg-white/10 blur-2xl"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -bottom-16 -right-8 h-36 w-36 rounded-full bg-black/15 blur-2xl"
                            />
                            <div
                                class="relative w-[min(60%,15rem)] overflow-hidden rounded-t-lg bg-white shadow-[0_10px_30px_rgba(0,0,0,0.28)] transition-transform duration-500 ease-out group-hover:-translate-y-1 group-hover:scale-[1.04] motion-reduce:transition-none motion-reduce:group-hover:translate-y-0 motion-reduce:group-hover:scale-100"
                                aria-hidden="true"
                            >
                                <div
                                    class="flex gap-1 bg-[#f5f5f5] px-2 py-[6px]"
                                >
                                    <i
                                        class="h-1.5 w-1.5 rounded-full bg-[#dc2626]"
                                    /><i
                                        class="h-1.5 w-1.5 rounded-full bg-[#171717]"
                                    /><i
                                        class="h-1.5 w-1.5 rounded-full bg-[#a3a3a3]"
                                    />
                                </div>
                                <div
                                    class="grid h-[5.2rem] grid-cols-[22%_1fr]"
                                >
                                    <div
                                        class="grid content-start gap-[5px] bg-[#0a0a0a] px-[6px] py-2"
                                    >
                                        <b
                                            class="h-1 rounded-[2px] bg-[#ef4444]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        />
                                    </div>
                                    <div class="p-2">
                                        <div class="grid grid-cols-3 gap-[5px]">
                                            <b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            /><b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            /><b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            />
                                        </div>
                                        <div
                                            class="mt-2 flex h-[26px] items-end gap-1"
                                        >
                                            <b
                                                class="h-[35%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[55%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[45%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[75%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[60%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[95%] flex-1 rounded-t-[2px] bg-[#dc2626]"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span
                                class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-2.5 py-1 text-[0.58rem] font-bold uppercase tracking-[0.12em] text-white backdrop-blur-[4px]"
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full bg-white/90"
                                    aria-hidden="true"
                                />
                                Full-Stack
                            </span>
                            <span
                                class="absolute right-3 top-3 text-[0.62rem] font-bold tracking-[0.12em] text-white/60"
                                >04</span
                            >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-black/20 to-transparent"
                            />
                        </div>

                        <div
                            class="flex flex-1 flex-col px-[1.25rem] pb-5 pt-[1.15rem]"
                        >
                            <h3
                                class="m-0 text-[0.98rem] font-extrabold leading-[1.32] tracking-[-0.01em] text-[#0a0a0a] transition-colors duration-200 group-hover:text-[#dc2626]"
                            >
                                Queen College of Nursing &amp; Allied Health
                                Sciences (Khairpur)
                            </h3>
                            <p
                                class="mt-[0.55rem] text-[0.78rem] leading-[1.62] text-[#525252]"
                            >
                                Live academic and clinical portal for a nursing
                                college in Khairpur. Staff manage admissions,
                                clinical schedules, student records and fee
                                collection in one place, replacing old paper
                                registers.
                            </p>
                            <div class="mt-auto pt-[1rem]">
                                <div
                                    class="flex flex-wrap items-center justify-center gap-2 border-t border-[#ededed] pt-[0.9rem]"
                                >
                                    <a
                                        href="https://example.com/queen-college"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#dc2626] to-[#b91c1c] px-3.5 py-[0.45rem] text-[0.72rem] font-bold !text-white no-underline shadow-[0_8px_18px_rgba(220,38,38,0.24)] transition-[transform,box-shadow,filter] duration-200 hover:-translate-y-0.5 hover:shadow-[0_12px_24px_rgba(220,38,38,0.34)] hover:!text-white hover:brightness-[1.03] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                                    >
                                        <PublicIcon
                                            name="external"
                                            class="h-[0.85rem] w-[0.85rem]"
                                        />
                                        Live demo
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>

                    <article
                        v-show="
                            activeFilter === 'All' || activeFilter === 'Laravel'
                        "
                        class="group relative flex flex-col h-full overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-[0_1px_2px_rgba(10,10,10,0.04),0_14px_34px_rgba(10,10,10,0.07)] transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1.5 hover:border-[rgba(220,38,38,0.38)] hover:shadow-[0_26px_52px_rgba(10,10,10,0.14)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                        data-aos="fade-up"
                        data-aos-delay="80"
                    >
                        <div
                            class="relative flex h-[clamp(9.5rem,14vw,11rem)] items-end justify-center overflow-hidden px-4 pt-8 [background-image:linear-gradient(135deg,#1f1f1f_0%,#050505_100%)]"
                        >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 opacity-80 [background-image:radial-gradient(28rem_16rem_at_80%_0%,rgba(220,38,38,0.16),transparent_62%)]"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -left-10 -top-12 h-32 w-32 rounded-full bg-white/10 blur-2xl"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -bottom-16 -right-8 h-36 w-36 rounded-full bg-black/20 blur-2xl"
                            />
                            <div
                                class="relative w-[min(60%,15rem)] overflow-hidden rounded-t-lg bg-white shadow-[0_10px_30px_rgba(0,0,0,0.28)] transition-transform duration-500 ease-out group-hover:-translate-y-1 group-hover:scale-[1.04] motion-reduce:transition-none motion-reduce:group-hover:translate-y-0 motion-reduce:group-hover:scale-100"
                                aria-hidden="true"
                            >
                                <div
                                    class="flex gap-1 bg-[#f5f5f5] px-2 py-[6px]"
                                >
                                    <i
                                        class="h-1.5 w-1.5 rounded-full bg-[#dc2626]"
                                    /><i
                                        class="h-1.5 w-1.5 rounded-full bg-[#171717]"
                                    /><i
                                        class="h-1.5 w-1.5 rounded-full bg-[#a3a3a3]"
                                    />
                                </div>
                                <div
                                    class="grid h-[5.2rem] grid-cols-[22%_1fr]"
                                >
                                    <div
                                        class="grid content-start gap-[5px] bg-[#0a0a0a] px-[6px] py-2"
                                    >
                                        <b
                                            class="h-1 rounded-[2px] bg-[#ef4444]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        />
                                    </div>
                                    <div class="p-2">
                                        <div class="grid grid-cols-3 gap-[5px]">
                                            <b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            /><b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            /><b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            />
                                        </div>
                                        <div
                                            class="mt-2 flex h-[26px] items-end gap-1"
                                        >
                                            <b
                                                class="h-[35%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[55%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[45%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[75%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[60%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[95%] flex-1 rounded-t-[2px] bg-[#dc2626]"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span
                                class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-2.5 py-1 text-[0.58rem] font-bold uppercase tracking-[0.12em] text-white backdrop-blur-[4px]"
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full bg-[#ef4444]"
                                    aria-hidden="true"
                                />
                                Laravel
                            </span>
                            <span
                                class="absolute right-3 top-3 text-[0.62rem] font-bold tracking-[0.12em] text-white/60"
                                >05</span
                            >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-black/25 to-transparent"
                            />
                        </div>

                        <div
                            class="flex flex-1 flex-col px-[1.25rem] pb-5 pt-[1.15rem]"
                        >
                            <h3
                                class="m-0 text-[0.98rem] font-extrabold leading-[1.32] tracking-[-0.01em] text-[#0a0a0a] transition-colors duration-200 group-hover:text-[#dc2626]"
                            >
                                Faisal Al Fadl &amp; ANZWAY Institute Portals
                            </h3>
                            <p
                                class="mt-[0.55rem] text-[0.78rem] leading-[1.62] text-[#525252]"
                            >
                                Custom management portals for two institutes,
                                with online payment gateway integration, secure
                                role permissions, student records and fast,
                                accurate reporting that saves admin teams time
                                daily.
                            </p>
                            <div class="mt-auto pt-[1rem]">
                                <div
                                    class="flex flex-wrap items-center justify-center gap-2 border-t border-[#ededed] pt-[0.9rem]"
                                >
                                    <a
                                        href="https://example.com/anzway"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#dc2626] to-[#b91c1c] px-3.5 py-[0.45rem] text-[0.72rem] font-bold !text-white no-underline shadow-[0_8px_18px_rgba(220,38,38,0.24)] transition-[transform,box-shadow,filter] duration-200 hover:-translate-y-0.5 hover:shadow-[0_12px_24px_rgba(220,38,38,0.34)] hover:!text-white hover:brightness-[1.03] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                                    >
                                        <PublicIcon
                                            name="external"
                                            class="h-[0.85rem] w-[0.85rem]"
                                        />
                                        Live demo
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>

                    <article
                        v-show="
                            activeFilter === 'All' ||
                            activeFilter === 'Full-Stack'
                        "
                        class="group relative flex flex-col h-full overflow-hidden rounded-md border border-[#e5e5e5] bg-white shadow-[0_1px_2px_rgba(10,10,10,0.04),0_14px_34px_rgba(10,10,10,0.07)] transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1.5 hover:border-[rgba(220,38,38,0.38)] hover:shadow-[0_26px_52px_rgba(10,10,10,0.14)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                        data-aos="fade-up"
                        data-aos-delay="160"
                    >
                        <div
                            class="relative flex h-[clamp(9.5rem,14vw,11rem)] items-end justify-center overflow-hidden px-4 pt-8 [background-image:linear-gradient(135deg,#dc2626_0%,#991b1b_100%)]"
                        >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 opacity-80 [background-image:radial-gradient(28rem_16rem_at_80%_0%,rgba(255,255,255,0.16),transparent_62%)]"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -left-10 -top-12 h-32 w-32 rounded-full bg-white/10 blur-2xl"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -bottom-16 -right-8 h-36 w-36 rounded-full bg-black/15 blur-2xl"
                            />
                            <div
                                class="relative w-[min(60%,15rem)] overflow-hidden rounded-t-lg bg-white shadow-[0_10px_30px_rgba(0,0,0,0.28)] transition-transform duration-500 ease-out group-hover:-translate-y-1 group-hover:scale-[1.04] motion-reduce:transition-none motion-reduce:group-hover:translate-y-0 motion-reduce:group-hover:scale-100"
                                aria-hidden="true"
                            >
                                <div
                                    class="flex gap-1 bg-[#f5f5f5] px-2 py-[6px]"
                                >
                                    <i
                                        class="h-1.5 w-1.5 rounded-full bg-[#dc2626]"
                                    /><i
                                        class="h-1.5 w-1.5 rounded-full bg-[#171717]"
                                    /><i
                                        class="h-1.5 w-1.5 rounded-full bg-[#a3a3a3]"
                                    />
                                </div>
                                <div
                                    class="grid h-[5.2rem] grid-cols-[22%_1fr]"
                                >
                                    <div
                                        class="grid content-start gap-[5px] bg-[#0a0a0a] px-[6px] py-2"
                                    >
                                        <b
                                            class="h-1 rounded-[2px] bg-[#ef4444]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        /><b
                                            class="h-1 rounded-[2px] bg-white/[0.35]"
                                        />
                                    </div>
                                    <div class="p-2">
                                        <div class="grid grid-cols-3 gap-[5px]">
                                            <b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            /><b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            /><b
                                                class="h-[14px] rounded-[3px] bg-[#fef2f2]"
                                            />
                                        </div>
                                        <div
                                            class="mt-2 flex h-[26px] items-end gap-1"
                                        >
                                            <b
                                                class="h-[35%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[55%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[45%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[75%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[60%] flex-1 rounded-t-[2px] bg-[#fca5a5]"
                                            /><b
                                                class="h-[95%] flex-1 rounded-t-[2px] bg-[#dc2626]"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span
                                class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-2.5 py-1 text-[0.58rem] font-bold uppercase tracking-[0.12em] text-white backdrop-blur-[4px]"
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full bg-white/90"
                                    aria-hidden="true"
                                />
                                Full-Stack
                            </span>
                            <span
                                class="absolute right-3 top-3 text-[0.62rem] font-bold tracking-[0.12em] text-white/60"
                                >06</span
                            >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-black/20 to-transparent"
                            />
                        </div>

                        <div
                            class="flex flex-1 flex-col px-[1.25rem] pb-5 pt-[1.15rem]"
                        >
                            <h3
                                class="m-0 text-[0.98rem] font-extrabold leading-[1.32] tracking-[-0.01em] text-[#0a0a0a] transition-colors duration-200 group-hover:text-[#dc2626]"
                            >
                                Bees Daycare &amp; Salamah Integrated Services
                            </h3>
                            <p
                                class="mt-[0.55rem] text-[0.78rem] leading-[1.62] text-[#525252]"
                            >
                                Production websites for two service businesses,
                                delivered end to end: backend development,
                                responsive frontend design, and a live cloud
                                deployment that clients can use from the very
                                first day.
                            </p>
                            <div class="mt-auto pt-[1rem]">
                                <div
                                    class="flex flex-wrap items-center justify-center gap-2 border-t border-[#ededed] pt-[0.9rem]"
                                >
                                    <a
                                        href="https://example.com/salamah"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#dc2626] to-[#b91c1c] px-3.5 py-[0.45rem] text-[0.72rem] font-bold !text-white no-underline shadow-[0_8px_18px_rgba(220,38,38,0.24)] transition-[transform,box-shadow,filter] duration-200 hover:-translate-y-0.5 hover:shadow-[0_12px_24px_rgba(220,38,38,0.34)] hover:!text-white hover:brightness-[1.03] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(220,38,38,0.45)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
                                    >
                                        <PublicIcon
                                            name="external"
                                            class="h-[0.85rem] w-[0.85rem]"
                                        />
                                        Live demo
                                    </a>
                                </div>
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
            class="relative isolate overflow-hidden py-[clamp(3.5rem,7vw,6rem)] text-[#d4d4d4] [background-color:#0a0a0a] [background-image:radial-gradient(34rem_22rem_at_100%_0%,rgba(220,38,38,0.18),transparent_70%),radial-gradient(30rem_20rem_at_0%_100%,rgba(185,28,28,0.22),transparent_70%),linear-gradient(rgba(255,255,255,0.035)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.035)_1px,transparent_1px)] [background-size:auto,auto,48px_48px,48px_48px]"
        >
            <span
                aria-hidden="true"
                class="ps-float-slow pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-[#dc2626]/20 blur-3xl"
            />
            <span
                aria-hidden="true"
                class="ps-float pointer-events-none absolute -right-20 bottom-10 h-80 w-80 rounded-full bg-[#991b1b]/25 blur-3xl"
            />
            <span
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#ef4444]/50 to-transparent"
            />
            <span
                aria-hidden="true"
                class="ps-float pointer-events-none absolute left-[14%] top-[22%] h-1.5 w-1.5 rounded-full bg-[#ef4444]/60"
            />

            <div
                class="relative mx-auto w-full max-w-[1200px] px-[clamp(1rem,4vw,2rem)]"
            >
                <div class="grid items-stretch gap-6 lg:grid-cols-12 lg:gap-8">
                    <!-- Contact panel -->
                    <div
                        class="lg:col-span-5"
                        data-aos="fade-up"
                        data-aos-delay="0"
                    >
                        <div
                            class="relative flex h-full flex-col overflow-hidden rounded-md border border-white/10 bg-white/[0.035] p-[clamp(1.25rem,2.4vw,1.75rem)] shadow-[0_24px_60px_rgba(0,0,0,0.45)] backdrop-blur-sm"
                        >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-[#dc2626]/20 blur-3xl"
                            />
                            <span
                                aria-hidden="true"
                                class="ps-orbit pointer-events-none absolute -right-10 top-24 h-40 w-40 rounded-full border border-dashed border-white/10"
                            />
                            <span
                                aria-hidden="true"
                                class="ps-float-slow pointer-events-none absolute right-8 top-10 h-1.5 w-1.5 rounded-full bg-[#ef4444]/70"
                            />

                            <div
                                class="relative flex flex-wrap items-center gap-2"
                            >
                                <p
                                    class="mb-[0.9rem] flex items-center gap-[0.6rem] text-[0.68rem] font-bold uppercase tracking-[0.14em] text-[#ef4444]"
                                >
                                    <span
                                        class="h-px w-[1.6rem] bg-current"
                                        aria-hidden="true"
                                    />
                                    Contact
                                </p>
                            </div>
                            <span
                                class="relative mt-1 inline-flex w-fit items-center gap-2 rounded-full border border-[rgba(239,68,68,0.35)] bg-[rgba(220,38,38,0.14)] px-3 py-1.5 text-[0.62rem] font-bold uppercase tracking-[0.12em] text-[#fecaca]"
                            >
                                <span
                                    class="ps-dots text-[#ef4444]"
                                    style="--ps-dot: 0.28rem; gap: 0.24rem"
                                    aria-hidden="true"
                                >
                                    <span />
                                    <span />
                                    <span />
                                </span>
                                Available for new projects
                            </span>

                            <h2
                                class="relative mt-4 text-[clamp(1.85rem,3.4vw,2.6rem)] font-bold leading-[1.08] tracking-[-0.03em] text-white max-[639px]:tracking-[-0.02em]"
                            >
                                Have a project in mind?
                                <span class="block text-[#ef4444]"
                                    >Let's talk.</span
                                >
                            </h2>
                            <p
                                class="relative mt-[0.9rem] max-w-[30rem] text-[clamp(0.86rem,1.05vw,0.95rem)] leading-[1.65] text-[#a3a3a3]"
                            >
                                Tell me what you are building and I will get
                                back to you within one business day. Available
                                for full-time roles, core team contracts, and
                                freelance builds.
                            </p>

                         
<div class="relative mt-5 grid w-full grid-cols-1 gap-[0.55rem]">
    <!-- Email Card -->
    <a
        href="mailto:hubdarali.dev0572@gmail.com"
        class="group flex w-full min-w-0 items-center gap-3 rounded-[0.8rem] border border-white/10 bg-white/[0.045] p-3 no-underline transition-[border-color,background-color,transform] duration-200 hover:-translate-y-0.5 hover:border-[rgba(239,68,68,0.55)] hover:bg-white/[0.07] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(239,68,68,0.55)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
    >
        <span class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-[0.6rem] bg-[#dc2626]/20 text-[#f87171] ring-1 ring-inset ring-white/10 transition-colors duration-200 group-hover:bg-[#dc2626] group-hover:text-white">
            <PublicIcon name="mail" class="h-4 w-4" />
        </span>

        <span class="min-w-0 flex-1 text-[0.8rem] font-bold text-white [overflow-wrap:anywhere]">
            hubdarali.dev0572@gmail.com
        </span>

        <PublicIcon
            name="arrow"
            class="ml-auto h-3.5 w-3.5 flex-none -translate-x-1 text-[#f87171] opacity-0 transition-[opacity,transform] duration-200 group-hover:translate-x-0 group-hover:opacity-100 motion-reduce:transition-none"
        />
    </a>

    <!-- WhatsApp Card -->
    <a
        href="https://wa.me/923004854177"
        target="_blank"
        rel="noopener noreferrer"
        class="group flex w-full min-w-0 items-center gap-3 rounded-[0.8rem] border border-white/10 bg-white/[0.045] p-3 no-underline transition-[border-color,background-color,transform] duration-200 hover:-translate-y-0.5 hover:border-[rgba(239,68,68,0.55)] hover:bg-white/[0.07] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(239,68,68,0.55)] motion-reduce:transition-none motion-reduce:hover:translate-y-0"
    >
        <span class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-[0.6rem] bg-[#dc2626]/20 text-[#f87171] ring-1 ring-inset ring-white/10 transition-colors duration-200 group-hover:bg-[#dc2626] group-hover:text-white">
            <PublicIcon name="whatsapp" class="h-4 w-4" />
        </span>

        <span class="min-w-0 flex-1 text-[0.8rem] font-bold text-white">
            +92 300 4854 177
        </span>

        <PublicIcon
            name="arrow"
            class="ml-auto h-3.5 w-3.5 flex-none -translate-x-1 text-[#f87171] opacity-0 transition-[opacity,transform] duration-200 group-hover:translate-x-0 group-hover:opacity-100 motion-reduce:transition-none"
        />
    </a>
</div>

                        </div>
                    </div>

                    <!-- Form -->
                    <div
                        class="lg:col-span-7"
                        data-aos="fade-up"
                        data-aos-delay="80"
                    >
                        <div
                            class="relative h-full overflow-hidden rounded-md border border-white/10 bg-[#121212]/95 p-[clamp(1.25rem,2.4vw,1.75rem)] shadow-[0_30px_70px_rgba(0,0,0,0.55)] backdrop-blur-sm"
                        >
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#ef4444] via-[#dc2626] to-transparent"
                            />
                            <span
                                aria-hidden="true"
                                class="pointer-events-none absolute -right-20 -top-20 h-48 w-48 rounded-full bg-[#dc2626]/15 blur-3xl"
                            />

                            <div
                                class="relative mb-[1.15rem] flex items-start justify-between gap-4"
                            >
                                <div>
                                    <h3
                                        class="m-0 text-[1.05rem] font-extrabold tracking-[-0.01em] text-white"
                                    >
                                        Send a message
                                    </h3>
                                    <p
                                        class="mt-1 text-[0.76rem] text-[#a3a3a3]"
                                    >
                                        Share a few details and I will reply
                                        personally.
                                    </p>
                                </div>
                                <span
                                    class="inline-flex h-[2.5rem] w-[2.5rem] flex-none items-center justify-center rounded-[0.65rem] bg-[#dc2626]/20 text-[#f87171] ring-1 ring-inset ring-white/10"
                                >
                                    <PublicIcon
                                        name="send"
                                        class="h-[1.05rem] w-[1.05rem]"
                                    />
                                </span>
                            </div>

                            <p
                                v-if="page.props.flash?.success"
                                class="relative mb-[0.9rem] rounded-[0.6rem] border border-[rgba(239,68,68,0.4)] bg-[rgba(220,38,38,0.16)] px-[0.85rem] py-[0.6rem] text-[0.8rem] font-semibold text-[#fecaca]"
                            >
                                {{ page.props.flash.success }}
                            </p>

                            <form class="relative" @submit.prevent="submit">
                                <div
                                    class="grid grid-cols-1 gap-x-[0.9rem] gap-y-[0.85rem] sm:grid-cols-2"
                                >
                                    <div class="min-w-0">
                                        <label
                                            for="contact-name"
                                            class="mb-[0.4rem] block text-[0.66rem] font-bold uppercase tracking-[0.08em] text-[#d4d4d4]"
                                        >
                                            Name
                                        </label>
                                        <input
                                            id="contact-name"
                                            v-model="form.name"
                                            type="text"
                                            autocomplete="name"
                                            placeholder="Your full name"
                                            required
                                            class="block h-[2.7rem] w-full rounded-[0.55rem] border border-white/[0.12] bg-white/[0.05] px-[0.85rem] py-0 font-[inherit] text-[0.85rem] text-white transition-[border-color,box-shadow,background-color] duration-200 placeholder:text-[#737373] focus:border-[#ef4444] focus:bg-white/[0.07] focus:shadow-[0_0_0_3px_rgba(239,68,68,0.2)] focus:outline-none"
                                        />
                                        <p
                                            v-if="form.errors.name"
                                            class="mt-[0.3rem] text-[0.7rem] text-[#f87171]"
                                        >
                                            {{ form.errors.name }}
                                        </p>
                                    </div>
                                    <div class="min-w-0">
                                        <label
                                            for="contact-email"
                                            class="mb-[0.4rem] block text-[0.66rem] font-bold uppercase tracking-[0.08em] text-[#d4d4d4]"
                                        >
                                            Email
                                        </label>
                                        <input
                                            id="contact-email"
                                            v-model="form.email"
                                            type="email"
                                            autocomplete="email"
                                            placeholder="you@company.com"
                                            required
                                            class="block h-[2.7rem] w-full rounded-[0.55rem] border border-white/[0.12] bg-white/[0.05] px-[0.85rem] py-0 font-[inherit] text-[0.85rem] text-white transition-[border-color,box-shadow,background-color] duration-200 placeholder:text-[#737373] focus:border-[#ef4444] focus:bg-white/[0.07] focus:shadow-[0_0_0_3px_rgba(239,68,68,0.2)] focus:outline-none"
                                        />
                                        <p
                                            v-if="form.errors.email"
                                            class="mt-[0.3rem] text-[0.7rem] text-[#f87171]"
                                        >
                                            {{ form.errors.email }}
                                        </p>
                                    </div>
                                    <div class="min-w-0">
                                        <label
                                            for="contact-phone"
                                            class="mb-[0.4rem] block text-[0.66rem] font-bold uppercase tracking-[0.08em] text-[#d4d4d4]"
                                        >
                                            Phone / WhatsApp
                                        </label>
                                        <input
                                            id="contact-phone"
                                            v-model="form.phone"
                                            type="tel"
                                            autocomplete="tel"
                                            placeholder="+92 300 0000000"
                                            required
                                            class="block h-[2.7rem] w-full rounded-[0.55rem] border border-white/[0.12] bg-white/[0.05] px-[0.85rem] py-0 font-[inherit] text-[0.85rem] text-white transition-[border-color,box-shadow,background-color] duration-200 placeholder:text-[#737373] focus:border-[#ef4444] focus:bg-white/[0.07] focus:shadow-[0_0_0_3px_rgba(239,68,68,0.2)] focus:outline-none"
                                        />
                                        <p
                                            v-if="form.errors.phone"
                                            class="mt-[0.3rem] text-[0.7rem] text-[#f87171]"
                                        >
                                            {{ form.errors.phone }}
                                        </p>
                                    </div>
                                    <div class="min-w-0">
                                        <label
                                            for="contact-subject"
                                            class="mb-[0.4rem] block text-[0.66rem] font-bold uppercase tracking-[0.08em] text-[#d4d4d4]"
                                        >
                                            Subject
                                        </label>
                                        <input
                                            id="contact-subject"
                                            v-model="form.subject"
                                            type="text"
                                            placeholder="Project inquiry or role"
                                            required
                                            class="block h-[2.7rem] w-full rounded-[0.55rem] border border-white/[0.12] bg-white/[0.05] px-[0.85rem] py-0 font-[inherit] text-[0.85rem] text-white transition-[border-color,box-shadow,background-color] duration-200 placeholder:text-[#737373] focus:border-[#ef4444] focus:bg-white/[0.07] focus:shadow-[0_0_0_3px_rgba(239,68,68,0.2)] focus:outline-none"
                                        />
                                        <p
                                            v-if="form.errors.subject"
                                            class="mt-[0.3rem] text-[0.7rem] text-[#f87171]"
                                        >
                                            {{ form.errors.subject }}
                                        </p>
                                    </div>
                                    <div class="col-span-full min-w-0">
                                        <label
                                            for="contact-message"
                                            class="mb-[0.4rem] block text-[0.66rem] font-bold uppercase tracking-[0.08em] text-[#d4d4d4]"
                                        >
                                            Message
                                        </label>
                                        <textarea
                                            id="contact-message"
                                            v-model="form.message"
                                            rows="6"
                                            placeholder="Describe your project scope, stack, or timeline..."
                                            required
                                            class="block min-h-[8rem] w-full resize-y rounded-[0.55rem] border border-white/[0.12] bg-white/[0.05] px-[0.85rem] py-[0.7rem] font-[inherit] text-[0.85rem] text-white transition-[border-color,box-shadow,background-color] duration-200 placeholder:text-[#737373] focus:border-[#ef4444] focus:bg-white/[0.07] focus:shadow-[0_0_0_3px_rgba(239,68,68,0.2)] focus:outline-none"
                                        />
                                        <p
                                            v-if="form.errors.message"
                                            class="mt-[0.3rem] text-[0.7rem] text-[#f87171]"
                                        >
                                            {{ form.errors.message }}
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="mt-4 flex flex-wrap items-center justify-center gap-x-[0.9rem] gap-y-[0.7rem] max-[639px]:flex-col max-[639px]:items-stretch"
                                >
                                    <button
                                        type="submit"
                                        class="inline-flex h-[2.7rem] items-center justify-center gap-2 rounded-[0.55rem] border-0 bg-gradient-to-r from-[#dc2626] to-[#b91c1c] px-[1.25rem] text-[0.82rem] font-bold text-white shadow-[0_12px_26px_rgba(220,38,38,0.34)] transition-[transform,box-shadow,filter] duration-[180ms] hover:-translate-y-0.5 hover:shadow-[0_16px_32px_rgba(220,38,38,0.45)] hover:brightness-[1.04] focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-[rgba(239,68,68,0.55)] disabled:cursor-not-allowed disabled:opacity-70 disabled:hover:translate-y-0 disabled:hover:brightness-100 max-[639px]:w-full"
                                        :disabled="form.processing"
                                    >
                                        {{
                                            form.processing
                                                ? "Sending…"
                                                : "Send Message"
                                        }}
                                        <PublicIcon
                                            name="arrow"
                                            class="h-4 w-4"
                                        />
                                    </button>
                                </div>
                            </form>
                        </div>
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

.skills-visible .skill-row {
    animation: ps-row-in 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
}

.skills-visible .skill-row:nth-child(1) {
    animation-delay: 0.04s;
}

.skills-visible .skill-row:nth-child(2) {
    animation-delay: 0.1s;
}

.skills-visible .skill-row:nth-child(3) {
    animation-delay: 0.16s;
}

.skills-visible .skill-row:nth-child(4) {
    animation-delay: 0.22s;
}

.skills-visible .skill-row:nth-child(5) {
    animation-delay: 0.28s;
}

.ps-dots {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}

.ps-dots > span {
    display: inline-block;
    width: var(--ps-dot, 0.32rem);
    height: var(--ps-dot, 0.32rem);
    border-radius: 9999px;
    background: currentColor;
    animation: ps-dot 1.3s ease-in-out infinite;
}

.ps-dots > span:nth-child(2) {
    animation-delay: 0.16s;
}

.ps-dots > span:nth-child(3) {
    animation-delay: 0.32s;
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

.ps-orbit {
    transform-origin: center;
    animation: ps-spin 34s linear infinite;
}

.ps-timeline-pulse {
    background-image: linear-gradient(
        to bottom,
        transparent,
        rgba(220, 38, 38, 0.95),
        transparent
    );
    background-repeat: no-repeat;
    background-size: 100% 26%;
    animation: ps-line-flow 4.5s ease-in-out infinite;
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

@keyframes ps-row-in {
    from {
        opacity: 0;
        transform: translate3d(0, 10px, 0);
    }

    to {
        opacity: 1;
        transform: translate3d(0, 0, 0);
    }
}

@keyframes ps-dot {
    0%,
    60%,
    100% {
        transform: translateY(0);
        opacity: 0.35;
    }

    30% {
        transform: translateY(-0.32rem);
        opacity: 1;
    }
}

@keyframes ps-line-flow {
    0% {
        background-position: 0 -30%;
    }

    100% {
        background-position: 0 130%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .skill-fill {
        transition: none;
    }

    .skills-visible .skill-row,
    .ps-dots > span {
        animation: none;
    }

    .ps-float,
    .ps-float-slow,
    .ps-spin,
    .ps-orbit,
    .ps-timeline-pulse {
        animation: none;
    }

    .ps-timeline-pulse {
        background-image: none;
    }

    [data-aos] {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
    }
}
</style>
