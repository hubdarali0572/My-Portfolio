<script setup>
import { Head, useForm, usePage } from "@inertiajs/vue3";
import { computed, onMounted, onUnmounted, ref } from "vue";
import PublicSiteLayout from "@/Layouts/PublicSite/PublicSiteLayout.vue";
import PublicIcon from "@/Components/PublicSite/PublicIcon.vue";
import { profile as staticProfile } from "@/portfolio";

const props = defineProps({
    portfolio: {
        type: Object,
        default: () => ({}),
    },
});

const page = usePage();
const flash = computed(() => page.props.flash || {});

/* --------------------------------------------------------------------------
 * 1. Profile & Identity
 * -------------------------------------------------------------------------- */
const profile = computed(() => {
    const p = props.portfolio?.profile || {};
    return {
        name: p.name || staticProfile.name || "Hubdar Ali",
        firstName: p.firstName || p.first_name || staticProfile.firstName || "Hubdar",
        lastName: p.lastName || p.last_name || staticProfile.lastName || "Ali",
        role: p.role || staticProfile.role || "Full-Stack Laravel Developer",
        heroRole: "Senior PHP Laravel Developer",
        heroBio:
            "Full-Stack Laravel Developer with 3+ years of experience engineering secure digital banking applications, multi-tenant SaaS platforms, optimized REST APIs, and AWS deployments.",
        availability: "Available for Full-Time Roles & Core Team Assignments",
        experience: p.experience || p.experience_years || "3+",
        projectsCount: p.projectsCount || p.projects_count || "10+",
        performanceGain: p.satisfactionRate || p.satisfaction_rate || "95%",
        location: p.location || "Lahore, Pakistan",
        currentEmployer: "SmartAi Soft, Lahore (Since Nov 2024)",
        email: p.email || staticProfile.email || "hubdar.dev0572@gmail.com",
        phone: p.phone || staticProfile.phone || "+92 300 4854177",
        whatsapp: p.whatsapp || staticProfile.whatsapp || "923004854177",
        cvUrl: p.cvUrl || p.cv_url || staticProfile.cvUrl || "/files/hubdar-ali-cv.pdf",
        github: p.github || p.github_url || staticProfile.github || "https://github.com/hubdaraligopang",
        linkedin: p.linkedin || p.linkedin_url || staticProfile.linkedin || "https://www.linkedin.com/in/hubdaraligopang",
        bioShort:
            p.bioShort ||
            p.bio_short ||
            "Full-Stack Laravel Developer with 3+ years of professional experience designing, developing, and deploying scalable web applications, secure digital banking solutions, and multi-tenant SaaS platforms.",
        goals: p.goals || [
            "Architect high-concurrency financial backends and secure fintech architectures.",
            "Deliver scalable multi-tenant SaaS systems with zero-downtime database schemas.",
            "Achieve peak database performance through advanced query indexing and caching.",
            "Collaborate effectively with frontend developers, designers, and project managers using Git workflows.",
        ],
        interests: p.interests || [
            "Fintech & Digital Banking Systems",
            "Multi-Tenant SaaS Architecture",
            "AWS Cloud Deployments (EC2, S3, RDS)",
            "Database Query Optimization (Up to 95% Speedup)",
            "REST APIs & JWT/OAuth Security",
            "Laravel 12 Ecosystem",
        ],
    };
});

const socialLinks = computed(() => [
    { name: "GitHub", icon: "github", href: profile.value.github },
    { name: "LinkedIn", icon: "linkedin", href: profile.value.linkedin },
    { name: "Email", icon: "mail", href: `mailto:${profile.value.email}` },
    { name: "WhatsApp", icon: "whatsapp", href: `https://wa.me/${profile.value.whatsapp}` },
]);

/* --------------------------------------------------------------------------
 * 1b. Hero "Full-Stack Ecosystem" panel data
 *     Logos load from the devicon CDN. For production, download them to
 *     public/images/tech/ and change the dev() helper to point there.
 * -------------------------------------------------------------------------- */
const dev = (name, file = `${name}-original`) =>
    `https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/${name}/${file}.svg`;

const heroMainTiles = [
    { label: "PHP 8+", variant: "php", icon: null },
    { label: "Laravel", variant: "laravel", icon: dev("laravel"), invert: true },
    { label: "React JS", variant: "react", icon: dev("react") },
    { label: "Tailwind CSS", variant: "tailwind", icon: dev("tailwindcss") },
];

const heroMiniTiles = [
    { label: "MySQL", icon: dev("mysql", "mysql-original-wordmark") },
    { label: "REST API", icon: null, svgName: "server" },
    { label: "AWS", icon: dev("amazonwebservices", "amazonwebservices-plain-wordmark"), aws: true },
    { label: "Git", icon: dev("git", "git-original-wordmark") },
];

const heroToolRows = [
    [
        { label: "TypeScript", icon: dev("typescript") },
        { label: "JavaScript", icon: dev("javascript") },
        { label: "Bootstrap", icon: dev("bootstrap") },
    ],
    [
        { label: "Express", icon: dev("express", "express-original-wordmark") },
        { label: "Node.js", icon: dev("nodejs") },
        { label: "SQL", icon: null, svgName: "database" },
        { label: "Python", icon: dev("python") },
    ],
    [
        { label: "GitHub", icon: dev("github") },
        { label: "Vue.js", icon: dev("vuejs") },
        { label: "Redux", icon: dev("redux") },
    ],
    [
        { label: "Composer", icon: dev("composer") },
        { label: "npm", icon: dev("npm", "npm-original-wordmark"), logoOnly: true },
        { label: "Docker", icon: dev("docker") },
    ],
];

/* --------------------------------------------------------------------------
 * 2. About — Career snapshot rows
 * -------------------------------------------------------------------------- */
const quickFacts = computed(() => [
    { label: "Full Name", value: profile.value.name },
    { label: "Proposed Role", value: profile.value.heroRole },
    { label: "Current Employer", value: profile.value.currentEmployer },
    { label: "Experience", value: `${profile.value.experience} years (Since Mar 2023)` },
    { label: "Languages", value: "English, Urdu" },
    { label: "Location", value: profile.value.location },
    { label: "Availability", value: profile.value.availability },
]);

/* --------------------------------------------------------------------------
 * 3. Skills & Technologies
 * -------------------------------------------------------------------------- */

const defaultSkillGroups = [
    {
        title: "Backend Engineering",
        note: "Laravel, API development & application security",
        icon: "server",
       skills: [
            { name: "Laravel Service Container & Providers", level: 96 },
            { name: "Design Patterns & SOLID Principles", level: 95 },
            { name: "Laravel Queues, Jobs & Task Scheduling", level: 94 },
            { name: "Event-Driven Architecture & Listeners", level: 93 },
            { name: "Microservices & Scalable Backend Systems", level: 92 },
        ],
    },
    {
        title: "Database Engineering",
        note: "Database architecture, optimization & performance",
        icon: "database",
      skills: [
            { name: "MySQL Database Architecture & Modeling", level: 96 },
            { name: "Advanced Eloquent ORM & Query Builder", level: 97 },
            { name: "Complex SQL Queries & Optimization", level: 95 },
            { name: "Database Indexing & Query Profiling", level: 94 },
            { name: "Migrations, Seeders & Data Integrity", level: 96 },
        ],
    },
    {
        title: "Frontend Development",
        note: "Modern UI, responsive design & user experiences",
        icon: "layout",
        skills: [
            { name: "JavaScript", level: 90 },
            { name: "React Js", level: 88 },
            { name: "Bootstrap 5", level: 94 },
            { name: "Tailwind CSS", level: 90 },
            { name: "Vue.js & Inertia.js", level: 88 },
        ],
    },
    {
        title: "Cloud & DevOps Engineering",
        note: "AWS infrastructure, server management & deployment",
        icon: "cloud",
        skills: [
            { name: "AWS (EC2, S3, RDS)", level: 88 },
            { name: "Git & GitHub Collaboration", level: 94 },
            { name: "Deployment (Hostinger, GoDaddy, Render)", level: 92 },
            { name: "Linux & Server Management", level: 85 },
            { name: "Production Deployment & Maintenance", level: 90 },
        ],
    },
];


const skillGroups = computed(() => {
    const dynamicSkills = props.portfolio?.skills || [];
    if (!dynamicSkills.length) {
        return defaultSkillGroups;
    }

    const groupMeta = {
        Backend: { title: "Backend Engineering", note: "Laravel, API development & application security", icon: "server" },
        Frontend: { title: "Frontend Development", note: "Modern UI, responsive design & user experiences", icon: "layout" },
        Database: { title: "Database Engineering", note: "Database architecture, optimization & performance", icon: "database" },
        DevOps: { title: "Cloud & DevOps Engineering", note: "AWS infrastructure, server management & deployment", icon: "cloud" },
    };

    const grouped = {};
    dynamicSkills.forEach((s) => {
        const cat = s.category || "Backend";
        if (!grouped[cat]) {
            const meta = groupMeta[cat] || { title: cat, note: "Production engineering", icon: "code" };
            grouped[cat] = { ...meta, skills: [] };
        }
        grouped[cat].skills.push({ name: s.name, level: s.level });
    });

    return Object.values(grouped);
});

const extraSkills = [
    "Laravel 12 & Modern PHP",
    "React Native API Integration",
    "Multi-Tenant SaaS Architecture",
    "AWS EC2 Infrastructure",
    "AWS S3 Storage Management",
    "AWS RDS Database Services",
    "GoDaddy Hosting & Deployment",
    "Hostinger Hosting & Deployment",
    "Render Cloud Deployment",
    "GitHub Pages Deployment",
    "MySQL Query & Performance Optimization",
];

/* --------------------------------------------------------------------------
 * 4. Projects
 * -------------------------------------------------------------------------- */
const projectCategories = ["All", "Laravel", "Full-Stack", "REST API"];
const activeFilter = ref("All");

const projectGradients = [
    "linear-gradient(135deg, #0f766e 0%, #0b5b55 100%)",
    "linear-gradient(135deg, #14305a 0%, #0b1f3a 100%)",
    "linear-gradient(135deg, #0f766e 0%, #0b5b55 100%)",
    "linear-gradient(135deg, #0f766e 0%, #0b5b55 100%)",
    "linear-gradient(135deg, #14305a 0%, #0b1f3a 100%)",
    "linear-gradient(135deg, #0f766e 0%, #0b5b55 100%)",
];

const defaultProjects = [
    {
        title: "Agency Banking App (JazzCash / Easypaisa Scale)",
        category: "REST API",
        description:
            "Digital banking system engineered with Laravel 12 and React Native integration. Delivers real-time financial transactions, agent commission management, automated settlements, full ledger transaction history, and strict multi-tier role-based permissions.",
        tech_stack: ["Laravel 12", "React Native", "REST API", "JWT & OAuth", "MySQL", "RBAC"],
        demo_url: "https://example.com",
        repo_url: staticProfile.github,
    },
    {
        title: "Instivio — Multi-Tenant SaaS Institute System",
        category: "Laravel",
        description:
            "Scalable multi-tenant SaaS architecture featuring 20+ integrated modules (attendance, HR, fee billing, exams, administration) with role-based access designed to scale seamlessly across multi-branch educational institutes.",
        tech_stack: ["Laravel", "Multi-Tenant SaaS", "MySQL", "20+ Modules", "Bootstrap 5"],
        demo_url: "https://example.com",
        repo_url: staticProfile.github,
    },
    {
        title: "Thinkrill & SmartAI Soft Enterprise Platforms",
        category: "Full-Stack",
        description:
            "Live commercial web platforms engineered for Thinkrill and SmartAI Soft. Built with clean Laravel backends, optimized MySQL queries (up to 95% speedup), and AWS cloud deployment.",
        tech_stack: ["Laravel", "PHP", "MySQL", "AWS (EC2, S3, RDS)", "JavaScript"],
        demo_url: "https://smartaisoft.com",
        repo_url: staticProfile.github,
    },
    {
        title: "Queen College of Nursing & Allied Health Sciences (Khairpur)",
        category: "Full-Stack",
        description:
            "Live institutional academic & clinical portal for Queen College of Nursing in Khairpur, streamlining admissions, clinical schedules, student records, and fee administration.",
        tech_stack: ["Laravel", "PHP", "MySQL", "Bootstrap 5", "Student Portal"],
        demo_url: "https://example.com",
        repo_url: staticProfile.github,
    },
    {
        title: "Faisal Al Fadl & ANZWAY Institutes Portals",
        category: "Laravel",
        description:
            "Custom client web platforms and management portals incorporating payment gateway integrations, secure role permissions, and optimized reporting workflows.",
        tech_stack: ["Laravel", "PHP", "MySQL", "Payment Gateways", "RBAC"],
        demo_url: "https://example.com",
        repo_url: staticProfile.github,
    },
    {
        title: "Bees Daycare & Salamah Integrated Services",
        category: "Full-Stack",
        description:
            "Production service management & client engagement websites delivered end-to-end from backend architecture and frontend styling to live cloud deployment.",
        tech_stack: ["Laravel", "Tailwind CSS", "MySQL", "Cloud Deployment", "Render"],
        demo_url: "https://example.com",
        repo_url: staticProfile.github,
    },
];

const normalizedProjects = computed(() => {
    const source = (props.portfolio?.projects || []).length
        ? props.portfolio.projects
        : defaultProjects;

    return source.map((proj, idx) => ({
        name: proj.title || proj.name,
        category: proj.category || "Laravel",
        description: proj.description,
        tech: Array.isArray(proj.tech_stack)
            ? proj.tech_stack
            : typeof proj.tech_stack === "string"
              ? proj.tech_stack.split(",").map((s) => s.trim()).filter(Boolean)
              : proj.tech || [],
        image: proj.image || null,
        gradient: proj.gradient || projectGradients[idx % projectGradients.length],
        demo: proj.demo_url || proj.demo || "#",
        repo: proj.repo_url || proj.repo || profile.value.github,
    }));
});

const filteredProjects = computed(() =>
    activeFilter.value === "All"
        ? normalizedProjects.value
        : normalizedProjects.value.filter((project) => project.category === activeFilter.value),
);

/* --------------------------------------------------------------------------
 * 5. Work Experience
 * -------------------------------------------------------------------------- */
const defaultExperience = [
    {
        role: "Full-Stack Laravel Developer",
        company: "SmartAi Soft, Lahore",
        period: "Nov 2024 – Present",
        responsibilities: [
            "Architect and develop the core Agency Banking App (Laravel 12, React Native backend) providing digital banking features comparable to JazzCash/Easypaisa with commission management, settlements, and ledger history.",
            "Engineered Instivio, a scalable multi-tenant SaaS institute management system with 20+ modules (attendance, HR, fees, exams) and strict role-based access control across multiple branches.",
            "Implement secure RESTful APIs, JWT/OAuth authentication protocols, and rigorous financial security safeguards.",
        ],
        achievements: [
            "Built Agency Banking Core Engine",
            "Architected Multi-Tenant SaaS Instivio (20+ Modules)",
            "Laravel 12 & React Native Integration",
        ],
    },
    {
        role: "Laravel Developer",
        company: "SmartFun Studios",
        period: "Mar 2023 – Nov 2024",
        responsibilities: [
            "Worked on live Laravel and PHP client projects: backend development, database architecture, and client communication.",
            "Delivered custom web applications under rigorous delivery schedules while maintaining clean code standards.",
            "Collaborated with frontend developers and project managers using Git and GitHub workflows.",
        ],
        achievements: [
            "Delivered Multiple Live Client Applications",
            "Consistent On-Time Delivery",
            "Solid Foundation in Client-Facing Laravel Architecture",
        ],
    },
    {
        role: "Full-Stack Laravel Developer (Client Deployments)",
        company: "Various Clients (SmartFun Studios / SmartAi Soft)",
        period: "Mar 2023 – Present",
        responsibilities: [
            "Delivered 10+ live client platforms including Thinkrill, SmartAI Soft, Faisal Al Fadl, ANZWAY Institutes, Queen College of Nursing, Bees Daycare, and Salamah Integrated Services.",
            "Integrated payment gateways and designed reliable REST API endpoints for web and mobile clients.",
            "Optimized slow queries and application bottlenecks, improving application performance by up to 95%.",
            "Handled complete cloud deployments across AWS (EC2, S3, RDS), Hostinger, GoDaddy, Render, and GitHub Pages.",
        ],
        achievements: [
            "Delivered 10+ Live Commercial Platforms",
            "Up to 95% Performance Boost via Query Optimization",
            "Production AWS (EC2, S3, RDS) Deployments",
        ],
    },
];

const experience = computed(() =>
    (props.portfolio?.experiences || []).length
        ? props.portfolio.experiences
        : defaultExperience,
);

/* --------------------------------------------------------------------------
 * 6. Education & Core Competencies
 * -------------------------------------------------------------------------- */
const defaultEducation = [
    {
        degree: "Bachelor of Science in Computer Science (BSCS)",
        school: "Government College University, Faisalabad (GCUF)",
        year: "Computer Science Degree",
        icon: "cap",
        points: [
            "Comprehensive academic foundation in Computer Science, Systems Architecture, and Software Engineering.",
            "Core studies in Data Structures, Algorithms, Relational Database Management Systems, and Web Technologies.",
            "Rigorous application of computer science principles to production full-stack web applications and financial backends.",
        ],
    },
    {
        degree: "Core Production Competencies",
        school: "Fintech, Multi-Tenant SaaS & Cloud",
        year: "Verified in Live Apps",
        icon: "award",
        points: [
            "Digital Banking Architecture (Laravel 12, React Native APIs, Settlements & Ledgers)",
            "Multi-Tenant SaaS Design (Instivio with 20+ modules across multiple branches)",
            "Up to 95% application speedup via query and code optimization",
        ],
    },
    {
        degree: "Team Workflow & Certifications",
        school: "Git & GitHub Collaboration",
        year: "Formal Certs: None",
        icon: "book",
        points: [
            "Professional certifications: None (per official CV profile)",
            "Daily Git & GitHub collaboration with frontend developers, designers & project managers",
            "Production deployments across AWS (EC2, S3, RDS), Hostinger, GoDaddy & Render",
        ],
    },
];

const educationCards = computed(() => {
    const dbEdus = props.portfolio?.educations || [];
    const dbCerts = props.portfolio?.certifications || [];

    if (!dbEdus.length && !dbCerts.length) {
        return defaultEducation;
    }

    const mapped = dbEdus.map((e) => ({
        degree: e.degree,
        school: e.institution,
        year: e.period,
        icon: "cap",
        points: Array.isArray(e.points) ? e.points : [],
    }));

    if (dbCerts.length) {
        mapped.push({
            degree: "Professional Certifications",
            school: dbCerts.map((c) => c.issuer).slice(0, 2).join(" • "),
            year: dbCerts[0]?.issue_year || "Verified",
            icon: "award",
            points: dbCerts.map((c) => `${c.title} (${c.issue_year})`),
        });
    } else {
        mapped.push(defaultEducation[1], defaultEducation[2]);
    }

    return mapped;
});

/* --------------------------------------------------------------------------
 * 7. Services
 * -------------------------------------------------------------------------- */
const defaultServices = [
    {
        title: "Digital Banking & Fintech Backends",
        icon: "bolt",
        description:
            "Secure financial backend systems with transactions, commission engines, settlements, ledger histories, and strict role-based access control.",
        features: ["Transaction ledgers", "Commission & settlements", "Financial security & RBAC"],
    },
    {
        title: "Multi-Tenant SaaS Architecture",
        icon: "layers",
        description:
            "Scalable SaaS platforms with modular design (20+ modules) engineered to support multiple branches, institutes, and tenants cleanly.",
        features: ["Multi-branch isolation", "Modular 20+ suites", "Role & permission controls"],
    },
    {
        title: "REST API & Mobile Integration",
        icon: "server",
        description:
            "Clean, token-secured REST APIs using JWT and OAuth authentication to power React Native mobile apps and modern web clients.",
        features: ["JWT & OAuth security", "React Native integration", "Payment gateways"],
    },
    {
        title: "Query & Code Optimization",
        icon: "database",
        description:
            "Profiling slow MySQL queries, refining Eloquent relations, and refactoring bottlenecks to achieve up to 95% performance improvements.",
        features: ["Up to 95% faster loads", "MySQL indexing & tuning", "Clean code refactoring"],
    },
    {
        title: "Full-Stack Web Applications",
        icon: "code",
        description:
            "End-to-end Laravel and modern frontend development using JavaScript, React, Vue.js, Bootstrap 5, and Tailwind CSS.",
        features: ["Laravel 12 + React / Vue", "Bootstrap & Tailwind UI", "Deadline-driven delivery"],
    },
    {
        title: "Cloud Deployment & Server Ops",
        icon: "globe",
        description:
            "Complete production deployment, storage, and database configuration across AWS (EC2, S3, RDS), Hostinger, GoDaddy, and Render.",
        features: ["AWS EC2, S3 & RDS", "Hostinger & GoDaddy", "Git & GitHub workflows"],
    },
];

const serviceIconMap = {
    bank: "bolt",
    "layers-fill": "layers",
    "hdd-network": "server",
    speedometer2: "database",
    "credit-card-2-front": "award",
    "cloud-arrow-up": "globe",
    "code-slash": "code",
};

const services = computed(() => {
    const dbServices = props.portfolio?.services || [];
    if (!dbServices.length) {
        return defaultServices;
    }

    return dbServices.map((s) => ({
        title: s.title,
        icon: serviceIconMap[s.icon] || (["code", "layers", "server", "database", "refresh", "globe", "bolt"].includes(s.icon) ? s.icon : "code"),
        description: s.description,
        features: Array.isArray(s.features) ? s.features : [],
    }));
});

/* --------------------------------------------------------------------------
 * 8. Testimonials
 * -------------------------------------------------------------------------- */
const defaultTestimonials = [
    {
        client_name: "Technical Lead",
        client_role: "Engineering Management",
        company: "SmartAi Soft, Lahore",
        quote: "Hubdar played a key role in engineering our Agency Banking App and Instivio multi-tenant SaaS. His attention to financial accuracy, RBAC security, and Laravel 12 API quality is dependable.",
        rating: 5,
    },
    {
        client_name: "Operations Lead",
        client_role: "Project Delivery",
        company: "SmartFun Studios",
        quote: "Delivered live Laravel and PHP client applications under tight schedules with proactive client communication and clean Git team collaboration.",
        rating: 5,
    },
    {
        client_name: "Campus Administration",
        client_role: "Institutional Client",
        company: "Queen College of Nursing (Khairpur)",
        quote: "Delivered our institutional web platform smoothly with fast query response times and reliable live hosting setup.",
        rating: 5,
    },
];

const testimonials = computed(() =>
    (props.portfolio?.testimonials || []).length
        ? props.portfolio.testimonials
        : defaultTestimonials,
);

/* --------------------------------------------------------------------------
 * 9. Contact
 * -------------------------------------------------------------------------- */
const contactChannels = computed(() => [
    { label: "Email", value: profile.value.email, icon: "mail", href: `mailto:${profile.value.email}` },
    { label: "WhatsApp / Phone", value: profile.value.phone, icon: "whatsapp", href: `https://wa.me/${profile.value.whatsapp}` },
    { label: "LinkedIn", value: profile.value.linkedin.replace(/^https?:\/\/(www\.)?/, ""), icon: "linkedin", href: profile.value.linkedin },
    { label: "GitHub", value: profile.value.github.replace(/^https?:\/\/(www\.)?/, ""), icon: "github", href: profile.value.github },
    { label: "Location", value: profile.value.location, icon: "pin", href: `https://www.google.com/maps?q=${encodeURIComponent(profile.value.location)}` },
]);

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

/* Skill bars animate once when the section scrolls into view */
const skillsInView = ref(false);
let skillsObserver;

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
        <Head :title="profile.role">
            <meta head-key="description" name="description" :content="profile.bioShort" />
            <meta head-key="author" name="author" :content="profile.name" />
            <meta head-key="theme-color" name="theme-color" content="#0b1f3a" />
            <meta head-key="og:type" property="og:type" content="website" />
            <meta head-key="og:title" property="og:title" :content="`${profile.name} — ${profile.role}`" />
            <meta head-key="og:description" property="og:description" :content="profile.bioShort" />
            <meta head-key="og:url" property="og:url" :content="route('publicSite.home')" />
            <meta head-key="twitter:card" name="twitter:card" content="summary" />
            <link head-key="canonical" rel="canonical" :href="route('publicSite.home')" />
        </Head>

        <!-- ================================================================
             01. HERO
             ================================================================ -->
        <section id="home" class="hx-hero">
            <div class="hx-grid">
                <div class="hx-left">
                    <div class="hx-left-inner" data-aos="fade-up">
                        <span class="hx-badge">
                            <span class="hx-badge-dot" aria-hidden="true" />
                            {{ profile.availability }}
                        </span>

                        <p class="hx-greeting">Hello, I’m</p>

                        <h1 class="hx-name">
                            {{ profile.firstName }}
                            <span class="hx-name-accent">{{ profile.lastName }}</span>
                        </h1>

                        <p class="hx-role">{{ profile.heroRole }}</p>
                        <p class="hx-bio">{{ profile.heroBio }}</p>

                        <div class="hx-actions">
                            <a :href="profile.cvUrl" class="hx-btn hx-btn-navy" download>
                                <PublicIcon name="download" class="hx-btn-icon" />
                                Download CV
                            </a>
                            <a href="#contact" class="hx-btn hx-btn-teal">
                                <PublicIcon name="send" class="hx-btn-icon" />
                                Hire Me
                            </a>
                            <a href="#projects" class="hx-btn hx-btn-outline">
                                View Projects
                                <PublicIcon name="arrow" class="hx-btn-icon" />
                            </a>
                        </div>

                        <div class="hx-social">
                            <span class="hx-social-label">Find me on</span>
                            <a
                                v-for="social in socialLinks"
                                :key="social.name"
                                :href="social.href"
                                class="hx-social-link"
                                :aria-label="social.name"
                                :target="social.href.startsWith('http') ? '_blank' : null"
                                :rel="social.href.startsWith('http') ? 'noopener noreferrer' : null"
                            >
                                <PublicIcon :name="social.icon" />
                            </a>
                        </div>
                    </div>
                </div>

                <aside class="hx-right" aria-label="Full-Stack Ecosystem" data-aos="fade-left">
                    <div class="hx-panel">
                        <div class="hx-hub">
                            <svg class="hx-hub-svg" viewBox="0 0 96 64" fill="none" aria-hidden="true">
                                <defs>
                                    <linearGradient id="hxg" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0" stop-color="#2bb3a6" />
                                        <stop offset="1" stop-color="#e8b34b" />
                                    </linearGradient>
                                </defs>
                                <circle cx="48" cy="30" r="22" stroke="url(#hxg)" stroke-width="1.4" opacity=".55" />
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
                                <text x="48" y="34" text-anchor="middle" font-size="11" font-weight="700" fill="#0f766e">API</text>
                            </svg>
                            <span class="hx-hub-label">Full-Stack Ecosystem</span>
                        </div>

                        <div class="hx-main-grid">
                            <div
                                v-for="tile in heroMainTiles"
                                :key="tile.label"
                                class="hx-main-tile"
                                :class="`hx-tile-${tile.variant}`"
                            >
                                <img
                                    v-if="tile.icon"
                                    :src="tile.icon"
                                    alt=""
                                    class="hx-main-icon"
                                    :class="{ 'is-invert': tile.invert }"
                                    loading="lazy"
                                />
                                <span class="hx-main-label">{{ tile.label }}</span>
                            </div>
                        </div>

                        <div class="hx-mini-grid">
                            <div v-for="tile in heroMiniTiles" :key="tile.label" class="hx-mini-tile" :title="tile.label">
                                <img
                                    v-if="tile.icon"
                                    :src="tile.icon"
                                    :alt="tile.label"
                                    class="hx-mini-icon"
                                    :class="{ 'is-aws': tile.aws }"
                                    loading="lazy"
                                />
                                <template v-else>
                                    <PublicIcon :name="tile.svgName" class="hx-mini-glyph" />
                                    <span class="hx-mini-text">{{ tile.label }}</span>
                                </template>
                            </div>
                        </div>

                        <p class="hx-other-label">Other Frameworks &amp; Tools</p>
                        <div class="hx-tool-rows">
                            <div
                                v-for="(row, r) in heroToolRows"
                                :key="r"
                                class="hx-tool-row"
                                :class="{ 'is-four': row.length === 4 }"
                            >
                                <span v-for="tool in row" :key="tool.label" class="hx-pill">
                                    <img v-if="tool.icon" :src="tool.icon" alt="" class="hx-pill-icon" loading="lazy" />
                                    <PublicIcon v-else :name="tool.svgName" class="hx-pill-glyph" />
                                    <span v-if="!tool.logoOnly">{{ tool.label }}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </section>

        <!-- ================================================================
             02. ABOUT
             ================================================================ -->
        <section id="about" class="sx-section sx-light">
            <div class="sx-container">
                <header class="sx-head" data-aos="fade-up">
                    <p class="sx-eyebrow"><span class="sx-eyebrow-line" aria-hidden="true" />01 — About me</p>
                    <h2 class="sx-title">
                        Engineering scalable systems with
                        <span class="sx-accent">precision &amp; speed</span>
                    </h2>
                    <p class="sx-sub">
                        Full-Stack Laravel Developer at SmartAi Soft, Lahore — turning complex fintech, SaaS, and business requirements into secure, high-performance applications.
                    </p>
                </header>

                <div class="sx-about-grid">
                    <article class="sx-card sx-card-top sx-about-main" data-aos="fade-up">
                        <h3 class="sx-card-title">{{ profile.name }} — Profile Overview</h3>
                        <p>
                            I'm {{ profile.name }}, a {{ profile.heroRole }} based in {{ profile.location }} with {{ profile.experience }} years of hands-on experience (since March 2023) building production PHP/Laravel applications, RESTful APIs, and responsive user interfaces.
                        </p>
                        <p>
                            Currently at <strong>SmartAi Soft, Lahore</strong>, I engineer mission-critical applications including the <strong>Agency Banking App</strong> (Laravel 12, React Native) and <strong>Instivio</strong>, a multi-tenant SaaS institute management system spanning 20+ modules. Across 10+ live client deployments, I have achieved up to <strong>95% performance improvements</strong> via query optimization and handled deployments across AWS (EC2, S3, RDS), Hostinger, GoDaddy, and Render.
                        </p>

                        <h4 class="sx-subhead">Professional focus &amp; goals</h4>
                        <ul class="sx-checks">
                            <li v-for="goal in profile.goals" :key="goal">
                                <PublicIcon name="check" class="sx-i" />
                                <span>{{ goal }}</span>
                            </li>
                        </ul>

                        <h4 class="sx-subhead">Specializations &amp; interests</h4>
                        <div class="sx-chips">
                            <span v-for="interest in profile.interests" :key="interest" class="sx-chip">
                                {{ interest }}
                            </span>
                        </div>
                    </article>

                    <aside class="sx-about-side" data-aos="fade-up" data-aos-delay="80">
                        <div class="sx-card">
                            <h3 class="sx-card-title">Career Snapshot</h3>
                            <p class="sx-card-lead">Official profile summary, availability, and background.</p>
                            <dl class="sx-facts">
                                <div v-for="fact in quickFacts" :key="fact.label" class="sx-fact">
                                    <dt>{{ fact.label }}</dt>
                                    <dd>{{ fact.value }}</dd>
                                </div>
                            </dl>
                            <div class="sx-stats">
                                <div class="sx-stat">
                                    <strong>{{ profile.experience }}</strong>
                                    <span>Years</span>
                                </div>
                                <div class="sx-stat">
                                    <strong>{{ profile.projectsCount }}</strong>
                                    <span>Live Projects</span>
                                </div>
                                <div class="sx-stat">
                                    <strong>{{ profile.performanceGain }}</strong>
                                    <span>Speed Gain</span>
                                </div>
                            </div>
                        </div>

                        <div class="sx-card">
                            <h3 class="sx-card-title">Collaboration &amp; Delivery</h3>
                            <ul class="sx-checks sx-checks-tight">
                                <li>
                                    <PublicIcon name="check" class="sx-i" />
                                    <span>Daily Git &amp; GitHub collaboration with frontend devs, designers &amp; PMs</span>
                                </li>
                                <li>
                                    <PublicIcon name="check" class="sx-i" />
                                    <span>Security-first API design with JWT, OAuth &amp; role permissions</span>
                                </li>
                                <li>
                                    <PublicIcon name="check" class="sx-i" />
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
            class="sx-section sx-light sx-skills"
            :class="{ 'is-visible': skillsInView }"
        >
            <div class="sx-container">
                <header class="sx-head" data-aos="fade-up">
                    <p class="sx-eyebrow"><span class="sx-eyebrow-line" aria-hidden="true" />02 — Skills &amp; technologies</p>
                    <h2 class="sx-title">
                        The stack I use to
                        <span class="sx-accent">ship production systems</span>
                    </h2>
                    <p class="sx-sub">
                        A battle-tested toolkit spanning backend PHP/Laravel engineering, database query tuning, modern frontend interfaces, and AWS cloud deployments.
                    </p>
                </header>

                <div class="sx-skill-grid">
                    <article
                        v-for="(group, index) in skillGroups"
                        :key="group.title"
                        class="sx-card sx-card-top sx-skill-card"
                        data-aos="fade-up"
                        :data-aos-delay="index * 70"
                    >
                        <div class="sx-skill-head">
                            <span class="sx-icon-tile"><PublicIcon :name="group.icon" class="sx-i" /></span>
                            <div>
                                <h3>{{ group.title }}</h3>
                                <p>{{ group.note }}</p>
                            </div>
                        </div>

                        <div v-for="skill in group.skills" :key="skill.name" class="sx-skill">
                            <div class="sx-skill-top">
                                <span>{{ skill.name }}</span>
                                <span>{{ skill.level }}%</span>
                            </div>
                            <div class="sx-skill-bar">
                                <span class="sx-skill-fill" :style="{ '--lv': `${skill.level}%` }" />
                            </div>
                        </div>
                    </article>
                </div>

                <div class="sx-skill-foot" data-aos="fade-up">
                    <p class="sx-skill-foot-label">Platforms, cloud services &amp; workflows</p>
                    <div class="sx-chips">
                        <span v-for="skill in extraSkills" :key="skill" class="sx-chip sx-chip-sm">{{ skill }}</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================
             04. PROJECTS
             ================================================================ -->
        <section id="projects" class="sx-section sx-light">
            <div class="sx-container">
                <header class="sx-head sx-head-center" data-aos="fade-up">
                    <p class="sx-eyebrow sx-eyebrow-center"><span class="sx-eyebrow-line" aria-hidden="true" />03 — Selected projects</p>
                    <h2 class="sx-title">
                        Live platforms &amp;
                        <span class="sx-accent">enterprise systems</span>
                    </h2>
                    <p class="sx-sub">
                        Over 10+ delivered client applications, fintech banking backends, and multi-tenant SaaS systems across education, healthcare, and services.
                    </p>
                </header>

                <div class="sx-filters" data-aos="fade-up">
                    <button
                        v-for="category in projectCategories"
                        :key="category"
                        type="button"
                        class="sx-filter"
                        :class="{ 'is-active': activeFilter === category }"
                        @click="activeFilter = category"
                    >
                        {{ category }}
                    </button>
                </div>

                <div class="sx-project-grid">
                    <article
                        v-for="(project, index) in filteredProjects"
                        :key="project.name"
                        class="sx-project"
                        data-aos="fade-up"
                        :data-aos-delay="(index % 3) * 70"
                    >
                        <div class="sx-project-visual" :style="project.image ? null : { background: project.gradient }">
                            <img
                                v-if="project.image"
                                :src="project.image"
                                :alt="`${project.name} screenshot`"
                                class="sx-project-image"
                                loading="lazy"
                            />
                            <template v-else>
                                <span class="sx-project-curve" aria-hidden="true" />
                                <div class="sx-mock" aria-hidden="true">
                                    <div class="sx-mock-bar"><i /><i /><i /></div>
                                    <div class="sx-mock-body">
                                        <div class="sx-mock-side"><b /><b /><b /><b /></div>
                                        <div class="sx-mock-main">
                                            <div class="sx-mock-stats"><b /><b /><b /></div>
                                            <div class="sx-mock-chart"><b /><b /><b /><b /><b /><b /></div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <span class="sx-project-badge">{{ project.category }}</span>
                        </div>

                        <div class="sx-project-body">
                            <h3 class="sx-project-title">{{ project.name }}</h3>
                            <p class="sx-project-copy">{{ project.description }}</p>
                            <div class="sx-tags">
                                <span v-for="tech in project.tech" :key="tech" class="sx-tag">{{ tech }}</span>
                            </div>
                            <div class="sx-project-links">
                                <a :href="project.demo" target="_blank" rel="noopener noreferrer">
                                    <PublicIcon name="external" class="sx-i" />
                                    Live demo
                                </a>
                                <a :href="project.repo" target="_blank" rel="noopener noreferrer">
                                    <PublicIcon name="github" class="sx-i" />
                                    GitHub
                                </a>
                            </div>
                        </div>
                    </article>

                    <p v-if="!filteredProjects.length" class="sx-empty">
                        New projects in this category are on the way.
                    </p>
                </div>
            </div>
        </section>

        <!-- ================================================================
             05. EXPERIENCE
             ================================================================ -->
        <section id="experience" class="sx-section sx-light">
            <div class="sx-container sx-container-narrow">
                <header class="sx-head" data-aos="fade-up">
                    <p class="sx-eyebrow"><span class="sx-eyebrow-line" aria-hidden="true" />04 — Work experience</p>
                    <h2 class="sx-title">
                        Relevant employment &amp;
                        <span class="sx-accent">project delivery</span>
                    </h2>
                    <p class="sx-sub">
                        3+ years of continuous Laravel &amp; full-stack engineering since March 2023 across fintech systems, multi-tenant SaaS, and live client platforms.
                    </p>
                </header>

                <div class="sx-timeline">
                    <article
                        v-for="(job, index) in experience"
                        :key="job.role + job.period"
                        class="sx-job"
                        data-aos="fade-up"
                        :data-aos-delay="index * 80"
                    >
                        <div class="sx-job-head">
                            <div>
                                <h3 class="sx-job-role">{{ job.role }}</h3>
                                <p class="sx-job-company">{{ job.company }}</p>
                            </div>
                            <span class="sx-job-date">
                                <PublicIcon name="calendar" class="sx-i" />
                                {{ job.period }}
                            </span>
                        </div>

                        <ul class="sx-job-list">
                            <li v-for="item in (Array.isArray(job.responsibilities) ? job.responsibilities : [])" :key="item">
                                {{ item }}
                            </li>
                        </ul>

                        <div v-if="job.achievements?.length" class="sx-achievements">
                            <span v-for="achievement in job.achievements" :key="achievement">{{ achievement }}</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================================================================
             06. EDUCATION
             ================================================================ -->
        <section id="education" class="sx-section sx-light">
            <div class="sx-container">
                <header class="sx-head" data-aos="fade-up">
                    <p class="sx-eyebrow"><span class="sx-eyebrow-line" aria-hidden="true" />05 — Education &amp; competencies</p>
                    <h2 class="sx-title">
                        Academic foundation &amp;
                        <span class="sx-accent">verified skills</span>
                    </h2>
                    <p class="sx-sub">
                        Computer Science degree from Government College University, Faisalabad paired with proven production expertise.
                    </p>
                </header>

                <div class="sx-edu-grid">
                    <article
                        v-for="(item, index) in educationCards"
                        :key="item.degree"
                        class="sx-card sx-edu-card"
                        data-aos="fade-up"
                        :data-aos-delay="index * 80"
                    >
                        <div class="sx-edu-top">
                            <span class="sx-icon-tile sx-icon-tile-lg"><PublicIcon :name="item.icon" class="sx-i" /></span>
                            <span class="sx-edu-year">{{ item.year }}</span>
                        </div>
                        <h3 class="sx-edu-degree">{{ item.degree }}</h3>
                        <p class="sx-edu-school">{{ item.school }}</p>
                        <ul class="sx-edu-list">
                            <li v-for="point in item.points" :key="point">{{ point }}</li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================================================================
             07. SERVICES
             ================================================================ -->
        <section id="services" class="sx-section sx-light">
            <div class="sx-container">
                <header class="sx-head" data-aos="fade-up">
                    <p class="sx-eyebrow"><span class="sx-eyebrow-line" aria-hidden="true" />06 — Services</p>
                    <h2 class="sx-title">
                        How I can
                        <span class="sx-accent">help your team</span>
                    </h2>
                    <p class="sx-sub">
                        Focused engineering services from secure financial backends and multi-tenant SaaS to query optimization and AWS deployments.
                    </p>
                </header>

                <div class="sx-three-grid">
                    <article
                        v-for="(service, index) in services"
                        :key="service.title"
                        class="sx-card sx-card-top sx-service"
                        data-aos="fade-up"
                        :data-aos-delay="(index % 3) * 70"
                    >
                        <span class="sx-icon-tile sx-icon-tile-lg"><PublicIcon :name="service.icon" class="sx-i" /></span>
                        <h3 class="sx-service-title">{{ service.title }}</h3>
                        <p class="sx-service-copy">{{ service.description }}</p>
                        <ul class="sx-checks sx-checks-tight">
                            <li v-for="feature in service.features" :key="feature">
                                <PublicIcon name="check" class="sx-i" />
                                <span>{{ feature }}</span>
                            </li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================================================================
             08. TESTIMONIALS
             ================================================================ -->
        <section id="testimonials" class="sx-section sx-light">
            <div class="sx-container">
                <header class="sx-head" data-aos="fade-up">
                    <p class="sx-eyebrow"><span class="sx-eyebrow-line" aria-hidden="true" />07 — Endorsements</p>
                    <h2 class="sx-title">
                        Feedback from
                        <span class="sx-accent">teams &amp; clients</span>
                    </h2>
                    <p class="sx-sub">
                        Consistent delivery, clean backend architecture, and measurable speed improvements across production deployments.
                    </p>
                </header>

                <div class="sx-three-grid">
                    <article
                        v-for="(t, index) in testimonials"
                        :key="t.client_name + index"
                        class="sx-card sx-card-top sx-testimonial"
                        data-aos="fade-up"
                        :data-aos-delay="index * 80"
                    >
                        <div class="sx-testimonial-top">
                            <div class="sx-stars" aria-label="5 out of 5 stars">
                                <PublicIcon v-for="s in (t.rating || 5)" :key="s" name="star" class="sx-i sx-star" />
                            </div>
                            <span class="sx-quote-mark"><PublicIcon name="quote" class="sx-i" /></span>
                        </div>
                        <p class="sx-testimonial-quote">"{{ t.quote }}"</p>
                        <div class="sx-testimonial-author">
                            <span class="sx-avatar">
                                {{ t.client_name.split(' ').map((n) => n[0]).join('').slice(0, 2) }}
                            </span>
                            <div>
                                <strong>{{ t.client_name }}</strong>
                                <span>{{ t.client_role }} — {{ t.company }}</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================================================================
             09. CONTACT (dark)
             ================================================================ -->
        <section id="contact" class="sx-section sx-contact">
            <div class="sx-container sx-container-contact">
                <div class="sx-contact-grid">
                    <div class="sx-contact-left" data-aos="fade-up">
                        <p class="sx-eyebrow sx-eyebrow-dark"><span class="sx-eyebrow-line" aria-hidden="true" />08 — Contact</p>
                        <h2 class="sx-title sx-title-light">
                            Have a project in mind?
                            <span class="sx-accent-light">Let's talk.</span>
                        </h2>
                        <p class="sx-sub sx-sub-light">
                            Tell me what you are building and I will get back to you within one business day. Available for full-time roles, core team contracts, and freelance builds.
                        </p>

                        <div class="sx-contact-list">
                            <a
                                v-for="channel in contactChannels"
                                :key="channel.label"
                                :href="channel.href"
                                class="sx-contact-item"
                                :target="channel.href.startsWith('http') ? '_blank' : null"
                                :rel="channel.href.startsWith('http') ? 'noopener noreferrer' : null"
                            >
                                <span class="sx-contact-icon"><PublicIcon :name="channel.icon" class="sx-i" /></span>
                                <span class="sx-contact-text">
                                    <span class="sx-contact-label">{{ channel.label }}</span>
                                    <span class="sx-contact-value">{{ channel.value }}</span>
                                </span>
                            </a>
                        </div>

                        <div class="sx-contact-social">
                            <a
                                v-for="social in socialLinks"
                                :key="social.name"
                                :href="social.href"
                                :aria-label="social.name"
                                :target="social.href.startsWith('http') ? '_blank' : null"
                                :rel="social.href.startsWith('http') ? 'noopener noreferrer' : null"
                            >
                                <PublicIcon :name="social.icon" class="sx-i" />
                            </a>
                        </div>
                    </div>

                    <div class="sx-form-card" data-aos="fade-up" data-aos-delay="80">
                        <div class="sx-form-head">
                            <div>
                                <h3>Send a message</h3>
                                <p>Share a few details and I will reply personally.</p>
                            </div>
                            <span class="sx-form-icon"><PublicIcon name="send" class="sx-i" /></span>
                        </div>

                        <p v-if="flash.success" class="sx-success">{{ flash.success }}</p>

                        <form @submit.prevent="submit">
                            <div class="sx-form-grid">
                                <div class="sx-field">
                                    <label for="contact-name">Name</label>
                                    <input id="contact-name" v-model="form.name" type="text" autocomplete="name" placeholder="Your full name" required />
                                    <p v-if="form.errors.name" class="sx-error">{{ form.errors.name }}</p>
                                </div>

                                <div class="sx-field">
                                    <label for="contact-email">Email</label>
                                    <input id="contact-email" v-model="form.email" type="email" autocomplete="email" placeholder="you@company.com" required />
                                    <p v-if="form.errors.email" class="sx-error">{{ form.errors.email }}</p>
                                </div>

                                <div class="sx-field">
                                    <label for="contact-phone">Phone / WhatsApp</label>
                                    <input id="contact-phone" v-model="form.phone" type="tel" autocomplete="tel" placeholder="+92 300 0000000" required />
                                    <p v-if="form.errors.phone" class="sx-error">{{ form.errors.phone }}</p>
                                </div>

                                <div class="sx-field">
                                    <label for="contact-subject">Subject</label>
                                    <input id="contact-subject" v-model="form.subject" type="text" placeholder="Project inquiry or role" required />
                                    <p v-if="form.errors.subject" class="sx-error">{{ form.errors.subject }}</p>
                                </div>

                                <div class="sx-field sx-field-full">
                                    <label for="contact-message">Message</label>
                                    <textarea id="contact-message" v-model="form.message" rows="6" placeholder="Describe your project scope, stack, or timeline..." required />
                                    <p v-if="form.errors.message" class="sx-error">{{ form.errors.message }}</p>
                                </div>
                            </div>

                            <div class="sx-form-foot">
                                <button type="submit" class="sx-submit" :disabled="form.processing">
                                    {{ form.processing ? "Sending…" : "Send Message" }}
                                    <PublicIcon name="arrow" class="sx-i" />
                                </button>
                                <span class="sx-form-hint">Typical reply time: within 1 business day.</span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </PublicSiteLayout>
</template>

<!-- ==========================================================================
     STYLES
       hx-*  = hero
       sx-*  = every other section (shared design system below)
     Palette: Navy #0b1f3a / #071528 · Teal #0f766e / #0b5b55 · Light #f4f9f9
     ========================================================================== -->
<style>
/* ==========================================================================
   HERO (hx-*)
   ========================================================================== */
.hx-hero {
    --hx-navy: #0b1f3a;
    --hx-teal: #0f766e;
    --hx-teal-2: #14857b;
    --hx-ink: #4b5563;
    --hx-line: #e5e9ee;

    position: relative;
    overflow: hidden;
    background: #fff;
    font-family: inherit;
}

.hx-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
        radial-gradient(36rem 30rem at 72% 42%, rgba(45, 190, 170, 0.28), transparent 70%),
        radial-gradient(26rem 20rem at 8% 95%, rgba(11, 31, 58, 0.05), transparent 70%),
        linear-gradient(rgba(11, 31, 58, 0.035) 1px, transparent 1px) 0 0 / 64px 64px,
        linear-gradient(90deg, rgba(11, 31, 58, 0.035) 1px, transparent 1px) 0 0 / 64px 64px;
    -webkit-mask-image: linear-gradient(90deg, #000 0%, #000 70%, transparent 100%);
    mask-image: linear-gradient(90deg, #000 0%, #000 70%, transparent 100%);
}

.hx-grid {
    position: relative;
    display: grid;
    grid-template-columns: minmax(0, 1fr) clamp(380px, 30.8vw, 480px);
    min-height: clamp(34rem, 40vw, 44rem);
}

.hx-left {
    display: flex;
    align-items: center;
    padding: clamp(3rem, 5vw, 4.5rem) clamp(1.5rem, 4vw, 4rem) clamp(3rem, 5vw, 4.5rem)
        max(1.5rem, calc((100vw - 1100px) / 2 - 3.5rem));
}

.hx-left-inner { width: 100%; max-width: 38rem; }

.hx-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    max-width: 100%;
    padding: 0.45rem 0.9rem;
    border: 1px solid rgba(15, 118, 110, 0.28);
    border-radius: 999px;
    background: rgba(230, 245, 242, 0.75);
    color: var(--hx-navy);
    font-size: 0.78rem;
    font-weight: 600;
    line-height: 1.3;
}

.hx-badge-dot {
    flex: none;
    width: 0.45rem;
    height: 0.45rem;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18);
}

.hx-greeting { margin: 1.6rem 0 0.15rem; color: var(--hx-ink); font-size: 0.95rem; }

.hx-name {
    margin: 0;
    color: var(--hx-navy);
    font-size: clamp(2.9rem, 5.2vw, 4.4rem);
    font-weight: 800;
    letter-spacing: -0.035em;
    line-height: 1.02;
}
.hx-name-accent { color: var(--hx-teal); }

.hx-role {
    margin: 1.1rem 0 0;
    color: var(--hx-navy);
    font-size: clamp(1.15rem, 1.7vw, 1.4rem);
    font-weight: 700;
    letter-spacing: -0.01em;
}

.hx-bio {
    max-width: 33rem;
    margin: 1.1rem 0 0;
    color: var(--hx-ink);
    font-size: clamp(0.95rem, 1.15vw, 1.05rem);
    line-height: 1.7;
}

.hx-actions { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1.9rem; }

.hx-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    height: 2.9rem;
    padding: 0 1.25rem;
    border: 1px solid transparent;
    border-radius: 0.55rem;
    font-size: 0.9rem;
    font-weight: 700;
    line-height: 1;
    text-decoration: none;
    white-space: nowrap;
    transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
}
.hx-btn:hover { transform: translateY(-2px); }
.hx-btn:focus-visible,
.hx-social-link:focus-visible { outline: 3px solid rgba(15, 118, 110, 0.45); outline-offset: 2px; }
.hx-btn-icon { width: 1rem; height: 1rem; }

.hx-btn-navy { background: var(--hx-navy); color: #fff; box-shadow: 0 8px 18px rgba(11, 31, 58, 0.22); }
.hx-btn-navy:hover { background: #0d2747; }
.hx-btn-teal { background: var(--hx-teal); color: #fff; box-shadow: 0 8px 18px rgba(15, 118, 110, 0.22); }
.hx-btn-teal:hover { background: var(--hx-teal-2); }
.hx-btn-outline { background: #fff; border-color: var(--hx-line); color: var(--hx-navy); }
.hx-btn-outline:hover { border-color: rgba(15, 118, 110, 0.4); }

.hx-social { display: flex; align-items: center; flex-wrap: wrap; gap: 0.6rem; margin-top: 1.7rem; }
.hx-social-label {
    margin-right: 0.35rem;
    color: #8a94a3;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}
.hx-social-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.35rem;
    height: 2.35rem;
    border: 1px solid var(--hx-line);
    border-radius: 50%;
    background: #fff;
    color: #3b4656;
    transition: color 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
}
.hx-social-link:hover { color: var(--hx-teal); border-color: rgba(15, 118, 110, 0.45); transform: translateY(-2px); }
.hx-social-link svg { width: 1rem; height: 1rem; }

.hx-right {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem clamp(1.5rem, 4.4vw, 4rem);
    border-left: 1px solid rgba(15, 118, 110, 0.12);
    background:
        radial-gradient(22rem 18rem at 100% 0%, rgba(45, 190, 170, 0.16), transparent 70%),
        rgba(255, 255, 255, 0.9);
    -webkit-backdrop-filter: blur(10px);
    backdrop-filter: blur(10px);
}

.hx-panel { width: 100%; max-width: 22rem; }

.hx-hub { display: flex; flex-direction: column; align-items: center; gap: 0.25rem; margin-bottom: 1.1rem; }
.hx-hub-svg { width: 4.6rem; height: auto; }
.hx-hub-label { color: #4b5563; font-size: 0.62rem; font-weight: 600; }

.hx-main-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.5rem; }

.hx-main-tile {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.35rem;
    min-height: 4.4rem;
    padding: 0.6rem;
    border-radius: 0.55rem;
    font-size: clamp(0.95rem, 1.3vw, 1.15rem);
    font-weight: 600;
    text-align: center;
    box-shadow: 0 10px 22px rgba(11, 31, 58, 0.18);
    transition: transform 0.2s ease;
}
.hx-main-tile:hover { transform: translateY(-2px); }

.hx-tile-php { background: #232a36; color: #fff; font-size: clamp(1.3rem, 1.9vw, 1.65rem); font-weight: 700; }
.hx-tile-laravel { flex-direction: row; gap: 0.5rem; background: var(--hx-teal); color: #fff; font-size: clamp(1.1rem, 1.6vw, 1.4rem); }
.hx-tile-react { min-height: 5rem; background: var(--hx-navy); color: #fff; font-size: 0.95rem; font-weight: 500; }
.hx-tile-tailwind {
    min-height: 5rem;
    background: #cfe7f3;
    color: #0b1f3a;
    font-size: 0.95rem;
    font-weight: 500;
    box-shadow: 0 10px 22px rgba(56, 160, 210, 0.2);
}

.hx-main-icon { width: 1.7rem; height: 1.7rem; object-fit: contain; }
.hx-tile-laravel .hx-main-icon { width: 2rem; height: 2rem; }
.hx-main-icon.is-invert { filter: brightness(0) invert(1); }

.hx-mini-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0.45rem; margin-top: 0.5rem; }
.hx-mini-tile {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.25rem;
    height: 2.9rem;
    padding: 0.3rem;
    border-radius: 0.5rem;
    background: #fff;
    color: #4b5563;
    box-shadow: 0 6px 16px rgba(11, 31, 58, 0.12);
    font-size: 0.55rem;
    font-weight: 700;
}
.hx-mini-icon { max-width: 100%; max-height: 1.5rem; object-fit: contain; }
.hx-mini-icon.is-aws { max-height: 1.35rem; }
.hx-mini-glyph { width: 0.85rem; height: 0.85rem; }

.hx-other-label { margin: 1.4rem 0 0.65rem; color: #6b7280; font-size: 0.68rem; font-weight: 500; text-align: center; }
.hx-tool-rows { display: flex; flex-direction: column; gap: 0.4rem; }
.hx-tool-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.4rem; }
.hx-tool-row.is-four { grid-template-columns: repeat(4, auto); justify-content: center; }

.hx-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    min-height: 1.95rem;
    padding: 0.25rem 0.55rem;
    border-radius: 999px;
    background: #fff;
    color: #1f2937;
    font-size: 0.7rem;
    font-weight: 500;
    white-space: nowrap;
    box-shadow: 0 4px 12px rgba(11, 31, 58, 0.1);
}
.hx-pill-icon { width: 0.95rem; height: 0.95rem; object-fit: contain; }
.hx-pill-glyph { width: 0.9rem; height: 0.9rem; color: #6b7280; }

@media (max-width: 1023px) {
    .hx-grid { grid-template-columns: minmax(0, 1fr); min-height: 0; }
    .hx-hero::before {
        -webkit-mask-image: none;
        mask-image: none;
        background:
            radial-gradient(28rem 22rem at 90% 70%, rgba(45, 190, 170, 0.22), transparent 70%),
            linear-gradient(rgba(11, 31, 58, 0.03) 1px, transparent 1px) 0 0 / 56px 56px,
            linear-gradient(90deg, rgba(11, 31, 58, 0.03) 1px, transparent 1px) 0 0 / 56px 56px;
    }
    .hx-left { padding: 3rem 1.75rem 2.25rem; justify-content: center; }
    .hx-left-inner { max-width: 40rem; }
    .hx-right { padding: 2.25rem 1.75rem 3rem; border-left: 0; border-top: 1px solid rgba(15, 118, 110, 0.12); }
    .hx-panel { max-width: 26rem; }
}

@media (max-width: 639px) {
    .hx-left { padding: 2.25rem 1.25rem 1.75rem; }
    .hx-right { padding: 2rem 1.25rem 2.5rem; }
    .hx-badge { font-size: 0.72rem; }
    .hx-greeting { margin-top: 1.3rem; }
    .hx-actions { gap: 0.6rem; }
    .hx-btn { flex: 1 1 calc(50% - 0.3rem); padding: 0 0.9rem; }
    .hx-btn-outline { flex-basis: 100%; }
    .hx-social { margin-top: 1.4rem; }
}

@media (max-width: 380px) {
    .hx-tool-row.is-four { grid-template-columns: repeat(2, auto); }
    .hx-pill { font-size: 0.66rem; padding: 0.25rem 0.45rem; }
    .hx-btn { flex-basis: 100%; }
}

@media (min-width: 1700px) {
    .hx-grid { max-width: 1760px; margin-inline: auto; }
}

/* ==========================================================================
   SHARED DESIGN SYSTEM (sx-*) — About, Skills, Projects, Experience,
   Education, Services, Testimonials, Contact
   ========================================================================== */
:root {
    --sx-navy: #0b1f3a;
    --sx-navy-deep: #071528;
    --sx-teal: #0f766e;
    --sx-teal-dark: #0b5b55;
    --sx-teal-soft: #e3f3f0;
    --sx-text: #3d4856;
    --sx-muted: #6b7684;
    --sx-line: #e2eaec;
    --sx-card-shadow: 0 1px 2px rgba(11, 31, 58, 0.04), 0 10px 28px rgba(11, 31, 58, 0.06);
}

.sx-section {
    position: relative;
    padding: clamp(3.25rem, 6.5vw, 5.5rem) 0;
    font-family: inherit;
    color: var(--sx-text);
}

/* pale mint canvas with a faint grid, like the reference */
.sx-light {
    background-color: #f4f9f9;
    background-image:
        linear-gradient(rgba(15, 118, 110, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(15, 118, 110, 0.05) 1px, transparent 1px);
    background-size: 56px 56px;
}

.sx-container {
    width: 100%;
    max-width: 1180px;
    margin-inline: auto;
    padding-inline: clamp(1rem, 4vw, 2rem);
}
.sx-container-narrow { max-width: 900px; }
.sx-container-contact { max-width: 1080px; }

.sx-i { width: 1rem; height: 1rem; flex: none; }

/* ---- Section heading ---- */
.sx-head { max-width: 46rem; margin-bottom: clamp(1.75rem, 3.5vw, 2.75rem); }
.sx-head-center { margin-inline: auto; text-align: center; }

.sx-eyebrow {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    margin: 0 0 0.9rem;
    color: var(--sx-teal);
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}
.sx-eyebrow-center { justify-content: center; }
.sx-eyebrow-line { width: 1.6rem; height: 1px; background: currentColor; }
.sx-eyebrow-dark { color: #3dd6c3; }

.sx-title {
    margin: 0;
    color: var(--sx-navy);
    font-size: clamp(1.7rem, 3.1vw, 2.35rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.12;
}
.sx-accent { color: var(--sx-teal); }

.sx-sub {
    margin: 0.9rem 0 0;
    color: var(--sx-muted);
    font-size: clamp(0.9rem, 1.1vw, 0.98rem);
    line-height: 1.65;
}

/* ---- Card ---- */
.sx-card {
    position: relative;
    overflow: hidden;
    padding: clamp(1.1rem, 2vw, 1.5rem);
    border: 1px solid var(--sx-line);
    border-radius: 0.85rem;
    background: #fff;
    box-shadow: var(--sx-card-shadow);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}
.sx-card:hover {
    transform: translateY(-3px);
    border-color: rgba(15, 118, 110, 0.3);
    box-shadow: 0 18px 40px rgba(11, 31, 58, 0.1);
}
.sx-card-top::before {
    content: "";
    position: absolute;
    inset: 0 0 auto 0;
    height: 3px;
    background: linear-gradient(90deg, var(--sx-teal), #2fb5a6);
    opacity: 0;
    transition: opacity 0.25s ease;
}
.sx-card-top:hover::before { opacity: 1; }

.sx-card-title { margin: 0; color: var(--sx-navy); font-size: 1rem; font-weight: 800; letter-spacing: -0.01em; }
.sx-card-lead { margin: 0.35rem 0 0; color: var(--sx-muted); font-size: 0.8rem; }

.sx-icon-tile {
    display: inline-flex;
    flex: none;
    align-items: center;
    justify-content: center;
    width: 2.4rem;
    height: 2.4rem;
    border-radius: 0.6rem;
    background: var(--sx-teal-soft);
    color: var(--sx-teal);
    transition: background-color 0.25s ease, color 0.25s ease, transform 0.25s ease;
}
.sx-icon-tile .sx-i { width: 1.1rem; height: 1.1rem; }
.sx-icon-tile-lg { width: 2.9rem; height: 2.9rem; border-radius: 0.75rem; }
.sx-icon-tile-lg .sx-i { width: 1.3rem; height: 1.3rem; }
.sx-card:hover .sx-icon-tile { background: var(--sx-teal); color: #fff; }

/* ---- Check lists, chips ---- */
.sx-checks { display: grid; gap: 0.6rem; margin: 0.9rem 0 0; padding: 0; list-style: none; }
.sx-checks li { display: flex; gap: 0.6rem; align-items: flex-start; font-size: 0.86rem; line-height: 1.5; }
.sx-checks .sx-i { margin-top: 0.15rem; color: var(--sx-teal); width: 0.95rem; height: 0.95rem; }
.sx-checks-tight { gap: 0.5rem; margin-top: 0.75rem; }

.sx-chips { display: flex; flex-wrap: wrap; gap: 0.5rem; }
.sx-chip {
    display: inline-flex;
    align-items: center;
    padding: 0.38rem 0.8rem;
    border: 1px solid var(--sx-line);
    border-radius: 999px;
    background: #fff;
    color: var(--sx-navy);
    font-size: 0.74rem;
    font-weight: 600;
    line-height: 1.3;
    transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
}
.sx-chip:hover { border-color: rgba(15, 118, 110, 0.4); background: var(--sx-teal-soft); color: var(--sx-teal-dark); }
.sx-chip-sm { padding: 0.32rem 0.7rem; font-size: 0.7rem; font-weight: 500; color: var(--sx-text); background: rgba(255, 255, 255, 0.7); }

/* ==========================================================================
   02. ABOUT
   ========================================================================== */
.sx-about-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr);
    gap: 1.1rem;
    align-items: start;
}
.sx-about-side { display: grid; gap: 1.1rem; }

.sx-about-main p { margin: 0.85rem 0 0; font-size: 0.9rem; line-height: 1.65; }
.sx-about-main p strong { color: var(--sx-navy); }

.sx-subhead {
    margin: 1.5rem 0 0;
    padding-top: 1.1rem;
    border-top: 1px solid var(--sx-line);
    color: var(--sx-muted);
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}
.sx-about-main .sx-chips { margin-top: 0.85rem; }

.sx-facts { margin: 0.9rem 0 0; }
.sx-fact {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    padding: 0.7rem 0;
    border-top: 1px solid var(--sx-line);
}
.sx-fact dt {
    flex: none;
    color: var(--sx-muted);
    font-size: 0.66rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding-top: 0.15rem;
}
.sx-fact dd { margin: 0; color: var(--sx-navy); font-size: 0.82rem; font-weight: 700; text-align: right; }

.sx-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.6rem; margin-top: 0.9rem; }
.sx-stat {
    padding: 0.7rem 0.4rem;
    border: 1px solid var(--sx-line);
    border-radius: 0.6rem;
    background: #f6fafa;
    text-align: center;
}
.sx-stat strong { display: block; color: var(--sx-navy); font-size: 1.15rem; font-weight: 800; line-height: 1.2; }
.sx-stat span { color: var(--sx-muted); font-size: 0.6rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; }

/* ==========================================================================
   03. SKILLS
   ========================================================================== */
.sx-skill-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; align-items: start; }
.sx-skill-card { padding: 1.1rem 1.1rem 1.25rem; }

.sx-skill-head { display: flex; gap: 0.7rem; align-items: flex-start; margin-bottom: 1.1rem; }
.sx-skill-head h3 { margin: 0; color: var(--sx-navy); font-size: 0.92rem; font-weight: 800; line-height: 1.25; }
.sx-skill-head p { margin: 0.2rem 0 0; color: var(--sx-muted); font-size: 0.68rem; line-height: 1.4; }

.sx-skill { margin-top: 0.85rem; }
.sx-skill-top {
    display: flex;
    justify-content: space-between;
    gap: 0.6rem;
    color: var(--sx-navy);
    font-size: 0.74rem;
    font-weight: 600;
    line-height: 1.35;
}
.sx-skill-top span:last-child { flex: none; color: var(--sx-muted); font-weight: 500; }
.sx-skill-bar { height: 5px; margin-top: 0.4rem; border-radius: 999px; background: #e3edee; overflow: hidden; }
.sx-skill-fill {
    display: block;
    width: 0;
    height: 100%;
    border-radius: inherit;
    background: linear-gradient(90deg, var(--sx-teal-dark), #1f9c90);
    transition: width 1.1s cubic-bezier(0.22, 1, 0.36, 1);
}
.sx-skills.is-visible .sx-skill-fill { width: var(--lv); }

.sx-skill-foot { margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--sx-line); }
.sx-skill-foot-label {
    margin: 0 0 0.7rem;
    color: var(--sx-muted);
    font-size: 0.66rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}

/* ==========================================================================
   04. PROJECTS
   ========================================================================== */
.sx-filters { display: flex; flex-wrap: wrap; justify-content: center; gap: 0.5rem; margin-bottom: 1.75rem; }
.sx-filter {
    padding: 0.4rem 1rem;
    border: 1px solid var(--sx-line);
    border-radius: 999px;
    background: #fff;
    color: var(--sx-text);
    font: inherit;
    font-size: 0.76rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}
.sx-filter:hover { border-color: rgba(15, 118, 110, 0.45); color: var(--sx-teal); }
.sx-filter.is-active { border-color: var(--sx-teal); background: var(--sx-teal); color: #fff; box-shadow: 0 6px 14px rgba(15, 118, 110, 0.25); }
.sx-filter:focus-visible { outline: 3px solid rgba(15, 118, 110, 0.4); outline-offset: 2px; }

.sx-project-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.25rem; }

.sx-project {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid var(--sx-line);
    border-radius: 0.85rem;
    background: #fff;
    box-shadow: var(--sx-card-shadow);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}
.sx-project:hover { transform: translateY(-4px); border-color: rgba(15, 118, 110, 0.35); box-shadow: 0 22px 44px rgba(11, 31, 58, 0.14); }

.sx-project-visual {
    position: relative;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    height: clamp(9rem, 13vw, 10.5rem);
    padding-top: 1.9rem;
    overflow: hidden;
}
.sx-project-image { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
.sx-project-curve {
    position: absolute;
    right: -18%;
    bottom: -45%;
    width: 75%;
    aspect-ratio: 1;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
}
.sx-project-badge {
    position: absolute;
    top: 0.75rem;
    left: 0.75rem;
    padding: 0.25rem 0.6rem;
    border-radius: 999px;
    background: rgba(7, 21, 40, 0.5);
    color: #fff;
    font-size: 0.6rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    backdrop-filter: blur(4px);
}

/* mock browser window */
.sx-mock {
    position: relative;
    width: min(58%, 15rem);
    border-radius: 0.5rem 0.5rem 0 0;
    background: #fff;
    box-shadow: 0 -4px 24px rgba(0, 0, 0, 0.18);
    overflow: hidden;
}
.sx-mock-bar { display: flex; gap: 4px; padding: 6px 8px; background: #f3f5f8; }
.sx-mock-bar i { width: 6px; height: 6px; border-radius: 50%; background: #f0716b; }
.sx-mock-bar i:nth-child(2) { background: #f5c04f; }
.sx-mock-bar i:nth-child(3) { background: #55c96f; }
.sx-mock-body { display: grid; grid-template-columns: 22% 1fr; height: 5.2rem; }
.sx-mock-side { display: grid; align-content: start; gap: 5px; padding: 8px 6px; background: #1b2638; }
.sx-mock-side b { height: 4px; border-radius: 2px; background: rgba(255, 255, 255, 0.35); }
.sx-mock-side b:first-child { background: #2dbfae; }
.sx-mock-main { padding: 8px; }
.sx-mock-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 5px; }
.sx-mock-stats b { height: 14px; border-radius: 3px; background: #e6f3f1; }
.sx-mock-chart { display: flex; align-items: flex-end; gap: 4px; height: 26px; margin-top: 8px; }
.sx-mock-chart b { flex: 1; border-radius: 2px 2px 0 0; background: #8fd1c9; }
.sx-mock-chart b:nth-child(1) { height: 35%; }
.sx-mock-chart b:nth-child(2) { height: 55%; }
.sx-mock-chart b:nth-child(3) { height: 45%; }
.sx-mock-chart b:nth-child(4) { height: 75%; }
.sx-mock-chart b:nth-child(5) { height: 60%; }
.sx-mock-chart b:nth-child(6) { height: 95%; background: #1f9c90; }

.sx-project-body { display: flex; flex: 1; flex-direction: column; padding: 1.1rem 1.2rem 1rem; }
.sx-project-title { margin: 0; color: var(--sx-navy); font-size: 0.95rem; font-weight: 800; line-height: 1.3; letter-spacing: -0.01em; }
.sx-project-copy { margin: 0.55rem 0 0; color: var(--sx-muted); font-size: 0.78rem; line-height: 1.6; }

.sx-tags { display: flex; flex-wrap: wrap; gap: 0.35rem; margin-top: 0.85rem; }
.sx-tag {
    padding: 0.2rem 0.55rem;
    border: 1px solid var(--sx-line);
    border-radius: 999px;
    background: #fff;
    color: var(--sx-text);
    font-size: 0.64rem;
    font-weight: 600;
}

.sx-project-links {
    display: flex;
    gap: 1.1rem;
    margin-top: auto;
    padding-top: 0.9rem;
    border-top: 1px solid var(--sx-line);
}
.sx-project-body .sx-tags + .sx-project-links { margin-top: 1rem; }
.sx-project-links a {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    color: var(--sx-navy);
    font-size: 0.72rem;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.2s ease;
}
.sx-project-links a:hover { color: var(--sx-teal); }
.sx-project-links .sx-i { width: 0.85rem; height: 0.85rem; }
.sx-empty { grid-column: 1 / -1; text-align: center; color: var(--sx-muted); }

/* ==========================================================================
   05. EXPERIENCE
   ========================================================================== */
.sx-timeline { position: relative; display: grid; gap: 1.1rem; padding-left: 1.6rem; }
.sx-timeline::before {
    content: "";
    position: absolute;
    left: 0.3rem;
    top: 1.2rem;
    bottom: 1.2rem;
    width: 2px;
    border-radius: 2px;
    background: linear-gradient(180deg, var(--sx-teal), rgba(15, 118, 110, 0.25));
}

.sx-job {
    position: relative;
    padding: 1.15rem 1.3rem 1.2rem;
    border: 1px solid var(--sx-line);
    border-left: 3px solid var(--sx-teal);
    border-radius: 0.75rem;
    background: #fff;
    box-shadow: var(--sx-card-shadow);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.sx-job:hover { transform: translateY(-2px); box-shadow: 0 16px 36px rgba(11, 31, 58, 0.1); }
.sx-job::before {
    content: "";
    position: absolute;
    left: -1.82rem;
    top: 1.3rem;
    width: 0.62rem;
    height: 0.62rem;
    border-radius: 50%;
    background: var(--sx-teal);
    box-shadow: 0 0 0 4px #dff0ed;
}

.sx-job-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 0.75rem 1rem; flex-wrap: wrap; }
.sx-job-role { margin: 0; color: var(--sx-navy); font-size: 0.98rem; font-weight: 800; letter-spacing: -0.01em; }
.sx-job-company { margin: 0.2rem 0 0; color: var(--sx-teal); font-size: 0.8rem; font-weight: 700; }
.sx-job-date {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.3rem 0.7rem;
    border: 1px solid var(--sx-line);
    border-radius: 999px;
    background: #f6fafa;
    color: var(--sx-text);
    font-size: 0.68rem;
    font-weight: 600;
    white-space: nowrap;
}
.sx-job-date .sx-i { width: 0.8rem; height: 0.8rem; }

.sx-job-list { display: grid; gap: 0.4rem; margin: 0.85rem 0 0; padding: 0; list-style: none; }
.sx-job-list li { position: relative; padding-left: 0.9rem; color: var(--sx-text); font-size: 0.78rem; line-height: 1.55; }
.sx-job-list li::before { content: ""; position: absolute; left: 0; top: 0.55em; width: 4px; height: 4px; border-radius: 50%; background: #9db7b4; }

.sx-achievements { display: flex; flex-wrap: wrap; gap: 0.4rem; margin-top: 0.95rem; }
.sx-achievements span {
    padding: 0.25rem 0.6rem;
    border-radius: 999px;
    background: var(--sx-teal-soft);
    color: var(--sx-teal-dark);
    font-size: 0.64rem;
    font-weight: 700;
}

/* ==========================================================================
   06. EDUCATION
   ========================================================================== */
.sx-edu-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.25rem; align-items: stretch; }
.sx-edu-card { padding: 1.4rem 1.4rem 1.5rem; border-top: 3px solid var(--sx-teal); border-radius: 0.9rem; }
.sx-edu-top { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; }
.sx-edu-year {
    padding: 0.3rem 0.75rem;
    border: 1px solid rgba(15, 118, 110, 0.25);
    border-radius: 999px;
    background: #eef8f6;
    color: var(--sx-teal-dark);
    font-size: 0.68rem;
    font-weight: 600;
    text-align: center;
}
.sx-edu-degree { margin: 1.1rem 0 0; color: var(--sx-navy); font-size: 1.12rem; font-weight: 800; line-height: 1.3; letter-spacing: -0.015em; }
.sx-edu-school { margin: 0.4rem 0 0; color: var(--sx-teal); font-size: 0.8rem; font-weight: 600; }
.sx-edu-list { display: grid; gap: 0.55rem; margin: 1.05rem 0 0; padding: 0; list-style: none; }
.sx-edu-list li { position: relative; padding-left: 1rem; color: var(--sx-text); font-size: 0.8rem; line-height: 1.55; }
.sx-edu-list li::before { content: ""; position: absolute; left: 0; top: 0.6em; width: 4px; height: 4px; border-radius: 50%; background: #9db7b4; }

/* ==========================================================================
   07–08. SERVICES & TESTIMONIALS
   ========================================================================== */
.sx-three-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.25rem; align-items: stretch; }

.sx-service-title { margin: 1rem 0 0; color: var(--sx-navy); font-size: 1rem; font-weight: 800; letter-spacing: -0.01em; }
.sx-service-copy { margin: 0.5rem 0 0; color: var(--sx-muted); font-size: 0.82rem; line-height: 1.6; }

.sx-testimonial { display: flex; flex-direction: column; }
.sx-testimonial-top { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; }
.sx-stars { display: inline-flex; gap: 0.2rem; color: var(--sx-teal); }
.sx-star { width: 0.9rem; height: 0.9rem; fill: currentColor; }
.sx-quote-mark {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.1rem;
    height: 2.1rem;
    border-radius: 50%;
    background: var(--sx-teal-soft);
    color: var(--sx-teal);
}
.sx-testimonial-quote { flex: 1; margin: 1rem 0 1.2rem; color: var(--sx-text); font-size: 0.86rem; font-style: italic; line-height: 1.7; }
.sx-testimonial-author { display: flex; align-items: center; gap: 0.7rem; padding-top: 0.9rem; border-top: 1px solid var(--sx-line); }
.sx-avatar {
    display: inline-flex;
    flex: none;
    align-items: center;
    justify-content: center;
    width: 2.4rem;
    height: 2.4rem;
    border-radius: 50%;
    background: linear-gradient(145deg, var(--sx-navy), var(--sx-teal-dark));
    color: #fff;
    font-size: 0.76rem;
    font-weight: 800;
}
.sx-testimonial-author strong { display: block; color: var(--sx-navy); font-size: 0.86rem; font-weight: 800; }
.sx-testimonial-author span:not(.sx-avatar) { display: block; color: var(--sx-muted); font-size: 0.72rem; }

/* ==========================================================================
   09. CONTACT (dark)
   ========================================================================== */
.sx-contact {
    overflow: hidden;
    color: #c7d2e0;
    background-color: var(--sx-navy-deep);
    background-image:
        radial-gradient(34rem 22rem at 100% 0%, rgba(20, 160, 145, 0.22), transparent 70%),
        radial-gradient(30rem 20rem at 0% 100%, rgba(20, 160, 145, 0.28), transparent 70%),
        linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
    background-size: auto, auto, 48px 48px, 48px 48px;
}

.sx-contact-grid {
    display: grid;
    grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
    gap: clamp(1.5rem, 3vw, 2.25rem);
    align-items: start;
}

.sx-title-light { color: #fff; }
.sx-accent-light { display: block; color: #27b3a3; }
.sx-sub-light { color: #aab7c8; }

.sx-contact-list { display: grid; gap: 0.6rem; margin-top: 1.5rem; }
.sx-contact-item {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    min-width: 0;
    padding: 0.7rem 0.8rem;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 0.65rem;
    background: rgba(255, 255, 255, 0.04);
    text-decoration: none;
    transition: border-color 0.2s ease, background-color 0.2s ease, transform 0.2s ease;
}
.sx-contact-item:hover { border-color: rgba(61, 214, 195, 0.45); background: rgba(255, 255, 255, 0.07); transform: translateY(-1px); }
.sx-contact-icon {
    display: inline-flex;
    flex: none;
    align-items: center;
    justify-content: center;
    width: 2.2rem;
    height: 2.2rem;
    border-radius: 0.55rem;
    background: rgba(255, 255, 255, 0.08);
    color: #5fd9c9;
    transition: background-color 0.2s ease, color 0.2s ease;
}
.sx-contact-item:hover .sx-contact-icon { background: #1f9c90; color: #fff; }
.sx-contact-text { display: grid; min-width: 0; gap: 0.1rem; }
.sx-contact-label { color: #8696ab; font-size: 0.58rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; }
.sx-contact-value { color: #fff; font-size: 0.84rem; font-weight: 700; overflow-wrap: anywhere; }

.sx-contact-social { display: flex; gap: 0.55rem; margin-top: 1.25rem; }
.sx-contact-social a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.1rem;
    height: 2.1rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    color: #c7d2e0;
    transition: color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
}
.sx-contact-social a:hover { color: #5fd9c9; border-color: #5fd9c9; transform: translateY(-2px); }
.sx-contact-social .sx-i { width: 0.9rem; height: 0.9rem; }

/* form card */
.sx-form-card {
    padding: clamp(1.1rem, 2.4vw, 1.5rem);
    border-radius: 0.9rem;
    background: #fff;
    color: var(--sx-text);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.35);
}
.sx-form-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1.1rem; }
.sx-form-head h3 { margin: 0; color: var(--sx-navy); font-size: 1rem; font-weight: 800; }
.sx-form-head p { margin: 0.25rem 0 0; color: var(--sx-muted); font-size: 0.74rem; }
.sx-form-icon {
    display: inline-flex;
    flex: none;
    align-items: center;
    justify-content: center;
    width: 2.4rem;
    height: 2.4rem;
    border-radius: 0.6rem;
    background: var(--sx-teal-soft);
    color: var(--sx-teal);
}

.sx-success { margin: 0 0 0.9rem; padding: 0.6rem 0.8rem; border-radius: 0.5rem; background: #e6f6f1; color: #0b5b55; font-size: 0.8rem; font-weight: 600; }
.sx-error { margin: 0.3rem 0 0; color: #c2410c; font-size: 0.7rem; }

.sx-form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.85rem 0.9rem; }
.sx-field { min-width: 0; }
.sx-field-full { grid-column: 1 / -1; }
.sx-field label { display: block; margin-bottom: 0.35rem; color: var(--sx-navy); font-size: 0.7rem; font-weight: 700; }
.sx-field input,
.sx-field textarea {
    display: block;
    width: 100%;
    padding: 0.65rem 0.8rem;
    border: 1px solid #e0e6ec;
    border-radius: 0.4rem;
    background: #f4f6f9;
    color: var(--sx-navy);
    font: inherit;
    font-size: 0.82rem;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}
.sx-field input { height: 2.5rem; }
.sx-field textarea { min-height: 7.5rem; resize: vertical; }
.sx-field input::placeholder,
.sx-field textarea::placeholder { color: #98a2b0; }
.sx-field input:focus,
.sx-field textarea:focus { outline: none; border-color: var(--sx-teal); background: #fff; box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.15); }

.sx-form-foot { display: flex; flex-wrap: wrap; align-items: center; gap: 0.7rem 0.9rem; margin-top: 1rem; }
.sx-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    height: 2.5rem;
    padding: 0 1.1rem;
    border: 0;
    border-radius: 0.4rem;
    background: #1f9c90;
    color: #fff;
    font: inherit;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 8px 18px rgba(31, 156, 144, 0.3);
    transition: transform 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
}
.sx-submit:hover:not(:disabled) { background: var(--sx-teal); transform: translateY(-2px); }
.sx-submit:disabled { opacity: 0.7; cursor: not-allowed; }
.sx-submit:focus-visible { outline: 3px solid rgba(15, 118, 110, 0.45); outline-offset: 2px; }
.sx-form-hint { color: var(--sx-muted); font-size: 0.7rem; }

/* ==========================================================================
   RESPONSIVE (sx-*)
   ========================================================================== */
@media (max-width: 1199px) {
    .sx-skill-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

@media (max-width: 1023px) {
    .sx-about-grid { grid-template-columns: minmax(0, 1fr); }
    .sx-project-grid,
    .sx-three-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .sx-edu-grid { grid-template-columns: minmax(0, 1fr); max-width: 40rem; }
}

@media (max-width: 899px) {
    .sx-contact-grid { grid-template-columns: minmax(0, 1fr); }
    .sx-contact-left { max-width: 40rem; }
}

@media (max-width: 639px) {
    .sx-skill-grid,
    .sx-project-grid,
    .sx-three-grid { grid-template-columns: minmax(0, 1fr); }

    .sx-title { letter-spacing: -0.02em; }
    .sx-form-grid { grid-template-columns: minmax(0, 1fr); }
    .sx-form-foot { flex-direction: column; align-items: stretch; }
    .sx-submit { width: 100%; }
    .sx-form-hint { text-align: center; }

    .sx-job { padding: 1rem 1rem 1.1rem; }
    .sx-job-date { order: -1; }
    .sx-fact { flex-direction: column; gap: 0.2rem; }
    .sx-fact dd { text-align: left; }
    .sx-timeline { padding-left: 1.35rem; }
    .sx-job::before { left: -1.58rem; }
}

@media (max-width: 380px) {
    .sx-stats { grid-template-columns: minmax(0, 1fr); }
}

@media (prefers-reduced-motion: reduce) {
    .hx-btn, .hx-social-link, .hx-main-tile,
    .sx-card, .sx-project, .sx-job, .sx-filter, .sx-submit, .sx-contact-item { transition: none; }
    .hx-btn:hover, .hx-social-link:hover, .hx-main-tile:hover,
    .sx-card:hover, .sx-project:hover, .sx-job:hover, .sx-submit:hover { transform: none; }
    .sx-skill-fill { transition: none; }
}

/* ==========================================================================
   HEADER (kept from your original design)
   ========================================================================== */
.ps-header {
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    transition: box-shadow 0.25s ease, border-color 0.25s ease;
}
.ps-header.is-scrolled {
    border-bottom-color: rgba(15, 118, 110, 0.18);
    box-shadow: 0 12px 32px rgba(11, 31, 58, 0.08);
}
.pf-brand-mark { transition: transform 0.25s ease, box-shadow 0.25s ease; }
.pf-brand:hover .pf-brand-mark { transform: translateY(-2px) rotate(-3deg); box-shadow: 0 10px 20px rgba(15, 118, 110, 0.28); }
.ps-nav-link { position: relative; transition: color 0.2s ease, background-color 0.2s ease; }
.ps-nav-link::after {
    content: "";
    position: absolute;
    left: 0.7rem;
    right: 0.7rem;
    bottom: 0.35rem;
    height: 2px;
    border-radius: 999px;
    background: var(--ps-teal);
    transform: scaleX(0);
    transform-origin: center;
    transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
}
.ps-nav-link:hover::after,
.ps-nav-link.is-active::after { transform: scaleX(1); }
</style>