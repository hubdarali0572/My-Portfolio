<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm, router } from "@inertiajs/vue3";
import { ref } from "vue";

const props = defineProps({
    profile: Object,
    skills: Array,
    projects: Array,
    experiences: Array,
    services: Array,
    educations: Array,
    certifications: Array,
    testimonials: Array,
    messages: Array,
});

const activeTab = ref("profile");

// 1. Profile Form
const profileForm = useForm({
    name: props.profile?.name || "Hubdar Ali",
    role: props.profile?.role || "Full-Stack Laravel Developer",
    short_role: props.profile?.short_role || "Full-Stack Laravel Developer at SmartAi Soft",
    availability: props.profile?.availability || "Available for Full-Time Roles & Core Team Contracts",
    experience_years: props.profile?.experience_years || "3+",
    projects_count: props.profile?.projects_count || "10+",
    clients_count: props.profile?.clients_count || "10+",
    satisfaction_rate: props.profile?.satisfaction_rate || "95%",
    location: props.profile?.location || "Lahore, Pakistan",
    timezone: props.profile?.timezone || "PKT (GMT+5) — Flexible Global Working Hours",
    email: props.profile?.email || "hubdaraligopang0572@gmail.com",
    phone: props.profile?.phone || "+92 300 0000000",
    whatsapp: props.profile?.whatsapp || "923000000000",
    cv_url: props.profile?.cv_url || "/files/hubdar-ali-cv.pdf",
    github_url: props.profile?.github_url || "https://github.com/hubdaraligopang",
    linkedin_url: props.profile?.linkedin_url || "https://www.linkedin.com/in/hubdaraligopang",
    twitter_url: props.profile?.twitter_url || "https://twitter.com",
    bio_short: props.profile?.bio_short || "Senior PHP & Full-Stack Laravel Developer with 3+ years of production experience (since March 2023) engineering secure digital banking apps, multi-tenant SaaS platforms, REST APIs, and AWS deployments.",
    about_narrative: props.profile?.about_narrative || "",
});

const submitProfile = () => {
    profileForm.post(route("admin.portfolio.profile.update"), {
        preserveScroll: true,
    });
};

// 2. Skill Form & Modal
const isSkillModalOpen = ref(false);
const editingSkillId = ref(null);
const skillForm = useForm({
    name: "",
    category: "Backend",
    level: 90,
    icon: "code-slash",
    order: 0,
});

const openNewSkill = () => {
    editingSkillId.value = null;
    skillForm.reset();
    isSkillModalOpen.value = true;
};

const openEditSkill = (skill) => {
    editingSkillId.value = skill.id;
    skillForm.name = skill.name;
    skillForm.category = skill.category;
    skillForm.level = skill.level;
    skillForm.icon = skill.icon || "code-slash";
    skillForm.order = skill.order || 0;
    isSkillModalOpen.value = true;
};

const submitSkill = () => {
    if (editingSkillId.value) {
        skillForm.put(route("admin.portfolio.skills.update", editingSkillId.value), {
            preserveScroll: true,
            onSuccess: () => { isSkillModalOpen.value = false; },
        });
    } else {
        skillForm.post(route("admin.portfolio.skills.store"), {
            preserveScroll: true,
            onSuccess: () => { isSkillModalOpen.value = false; },
        });
    }
};

const deleteSkill = (id) => {
    if (confirm("Delete this skill?")) {
        router.delete(route("admin.portfolio.skills.delete", id), { preserveScroll: true });
    }
};

// 3. Project Form & Modal
const isProjectModalOpen = ref(false);
const editingProjectId = ref(null);
const projectForm = useForm({
    title: "",
    category: "Laravel",
    description: "",
    tech_stack_input: "Laravel 12, MySQL, REST API, Bootstrap 5",
    demo_url: "",
    repo_url: "",
    order: 0,
});

const openNewProject = () => {
    editingProjectId.value = null;
    projectForm.reset();
    isProjectModalOpen.value = true;
};

const openEditProject = (project) => {
    editingProjectId.value = project.id;
    projectForm.title = project.title;
    projectForm.category = project.category;
    projectForm.description = project.description;
    projectForm.tech_stack_input = Array.isArray(project.tech_stack)
        ? project.tech_stack.join(", ")
        : (project.tech_stack || "");
    projectForm.demo_url = project.demo_url || "";
    projectForm.repo_url = project.repo_url || "";
    projectForm.order = project.order || 0;
    isProjectModalOpen.value = true;
};

const submitProject = () => {
    const payload = {
        ...projectForm.data(),
        tech_stack: projectForm.tech_stack_input.split(",").map(s => s.trim()).filter(Boolean),
    };
    if (editingProjectId.value) {
        router.put(route("admin.portfolio.projects.update", editingProjectId.value), payload, {
            preserveScroll: true,
            onSuccess: () => { isProjectModalOpen.value = false; },
        });
    } else {
        router.post(route("admin.portfolio.projects.store"), payload, {
            preserveScroll: true,
            onSuccess: () => { isProjectModalOpen.value = false; },
        });
    }
};

const deleteProject = (id) => {
    if (confirm("Delete this project?")) {
        router.delete(route("admin.portfolio.projects.delete", id), { preserveScroll: true });
    }
};

// 4. Experience CRUD
const isExpModalOpen = ref(false);
const editingExpId = ref(null);
const expForm = useForm({
    role: "",
    company: "",
    period: "",
    location: "Lahore, Pakistan",
    responsibilities_input: "",
    achievements_input: "",
    is_current: false,
    order: 0,
});

const openNewExp = () => {
    editingExpId.value = null;
    expForm.reset();
    isExpModalOpen.value = true;
};

const openEditExp = (exp) => {
    editingExpId.value = exp.id;
    expForm.role = exp.role;
    expForm.company = exp.company;
    expForm.period = exp.period;
    expForm.location = exp.location || "";
    expForm.responsibilities_input = Array.isArray(exp.responsibilities) ? exp.responsibilities.join("\n") : "";
    expForm.achievements_input = Array.isArray(exp.achievements) ? exp.achievements.join(", ") : "";
    expForm.is_current = !!exp.is_current;
    expForm.order = exp.order || 0;
    isExpModalOpen.value = true;
};

const submitExp = () => {
    const payload = {
        ...expForm.data(),
        responsibilities: expForm.responsibilities_input.split("\n").map(s => s.trim()).filter(Boolean),
        achievements: expForm.achievements_input.split(",").map(s => s.trim()).filter(Boolean),
    };
    if (editingExpId.value) {
        router.put(route("admin.portfolio.experiences.update", editingExpId.value), payload, {
            preserveScroll: true,
            onSuccess: () => { isExpModalOpen.value = false; },
        });
    } else {
        router.post(route("admin.portfolio.experiences.store"), payload, {
            preserveScroll: true,
            onSuccess: () => { isExpModalOpen.value = false; },
        });
    }
};

const deleteExp = (id) => {
    if (confirm("Delete this experience?")) {
        router.delete(route("admin.portfolio.experiences.delete", id), { preserveScroll: true });
    }
};

// 5. Services CRUD
const isServiceModalOpen = ref(false);
const editingServiceId = ref(null);
const serviceForm = useForm({
    title: "",
    description: "",
    icon: "code-slash",
    features_input: "",
    order: 0,
});

const openNewService = () => {
    editingServiceId.value = null;
    serviceForm.reset();
    isServiceModalOpen.value = true;
};

const openEditService = (service) => {
    editingServiceId.value = service.id;
    serviceForm.title = service.title;
    serviceForm.description = service.description;
    serviceForm.icon = service.icon || "code-slash";
    serviceForm.features_input = Array.isArray(service.features) ? service.features.join("\n") : "";
    serviceForm.order = service.order || 0;
    isServiceModalOpen.value = true;
};

const submitService = () => {
    const payload = {
        title: serviceForm.title,
        description: serviceForm.description,
        icon: serviceForm.icon,
        order: serviceForm.order,
        features: serviceForm.features_input.split("\n").map(s => s.trim()).filter(Boolean),
    };
    if (editingServiceId.value) {
        router.put(route("admin.portfolio.services.update", editingServiceId.value), payload, {
            preserveScroll: true,
            onSuccess: () => { isServiceModalOpen.value = false; },
        });
    } else {
        router.post(route("admin.portfolio.services.store"), payload, {
            preserveScroll: true,
            onSuccess: () => { isServiceModalOpen.value = false; },
        });
    }
};

const deleteService = (id) => {
    if (confirm("Delete this service?")) {
        router.delete(route("admin.portfolio.services.delete", id), { preserveScroll: true });
    }
};

// 6. Education CRUD
const isEduModalOpen = ref(false);
const editingEduId = ref(null);
const eduForm = useForm({
    degree: "",
    institution: "",
    period: "",
    grade: "",
    points_input: "",
    order: 0,
});

const openNewEdu = () => {
    editingEduId.value = null;
    eduForm.reset();
    isEduModalOpen.value = true;
};

const openEditEdu = (edu) => {
    editingEduId.value = edu.id;
    eduForm.degree = edu.degree;
    eduForm.institution = edu.institution;
    eduForm.period = edu.period;
    eduForm.grade = edu.grade || "";
    eduForm.points_input = Array.isArray(edu.points) ? edu.points.join("\n") : "";
    eduForm.order = edu.order || 0;
    isEduModalOpen.value = true;
};

const submitEdu = () => {
    const payload = {
        degree: eduForm.degree,
        institution: eduForm.institution,
        period: eduForm.period,
        grade: eduForm.grade,
        order: eduForm.order,
        points: eduForm.points_input.split("\n").map(s => s.trim()).filter(Boolean),
    };
    if (editingEduId.value) {
        router.put(route("admin.portfolio.educations.update", editingEduId.value), payload, {
            preserveScroll: true,
            onSuccess: () => { isEduModalOpen.value = false; },
        });
    } else {
        router.post(route("admin.portfolio.educations.store"), payload, {
            preserveScroll: true,
            onSuccess: () => { isEduModalOpen.value = false; },
        });
    }
};

const deleteEdu = (id) => {
    if (confirm("Delete this education record?")) {
        router.delete(route("admin.portfolio.educations.delete", id), { preserveScroll: true });
    }
};

// 7. Certifications CRUD
const isCertModalOpen = ref(false);
const editingCertId = ref(null);
const certForm = useForm({
    title: "",
    issuer: "",
    issue_year: "",
    credential_url: "",
    order: 0,
});

const openNewCert = () => {
    editingCertId.value = null;
    certForm.reset();
    isCertModalOpen.value = true;
};

const openEditCert = (cert) => {
    editingCertId.value = cert.id;
    certForm.title = cert.title;
    certForm.issuer = cert.issuer;
    certForm.issue_year = cert.issue_year;
    certForm.credential_url = cert.credential_url || "";
    certForm.order = cert.order || 0;
    isCertModalOpen.value = true;
};

const submitCert = () => {
    if (editingCertId.value) {
        certForm.put(route("admin.portfolio.certifications.update", editingCertId.value), {
            preserveScroll: true,
            onSuccess: () => { isCertModalOpen.value = false; },
        });
    } else {
        certForm.post(route("admin.portfolio.certifications.store"), {
            preserveScroll: true,
            onSuccess: () => { isCertModalOpen.value = false; },
        });
    }
};

const deleteCert = (id) => {
    if (confirm("Delete this certification?")) {
        router.delete(route("admin.portfolio.certifications.delete", id), { preserveScroll: true });
    }
};

// 8. Testimonials CRUD
const isTestimonialModalOpen = ref(false);
const editingTestimonialId = ref(null);
const testForm = useForm({
    client_name: "",
    client_role: "",
    company: "",
    quote: "",
    rating: 5,
    project_name: "",
    order: 0,
});

const openNewTestimonial = () => {
    editingTestimonialId.value = null;
    testForm.reset();
    isTestimonialModalOpen.value = true;
};

const openEditTestimonial = (item) => {
    editingTestimonialId.value = item.id;
    testForm.client_name = item.client_name;
    testForm.client_role = item.client_role;
    testForm.company = item.company || "";
    testForm.quote = item.quote;
    testForm.rating = item.rating || 5;
    testForm.project_name = item.project_name || "";
    testForm.order = item.order || 0;
    isTestimonialModalOpen.value = true;
};

const submitTestimonial = () => {
    if (editingTestimonialId.value) {
        testForm.put(route("admin.portfolio.testimonials.update", editingTestimonialId.value), {
            preserveScroll: true,
            onSuccess: () => { isTestimonialModalOpen.value = false; },
        });
    } else {
        testForm.post(route("admin.portfolio.testimonials.store"), {
            preserveScroll: true,
            onSuccess: () => { isTestimonialModalOpen.value = false; },
        });
    }
};

const deleteTestimonial = (id) => {
    if (confirm("Delete testimonial?")) {
        router.delete(route("admin.portfolio.testimonials.delete", id), { preserveScroll: true });
    }
};

// 9. Messages
const markRead = (id) => {
    router.patch(route("admin.portfolio.messages.read", id), {}, { preserveScroll: true });
};

const deleteMsg = (id) => {
    if (confirm("Delete message?")) {
        router.delete(route("admin.portfolio.messages.delete", id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Portfolio Management" />

    <AuthenticatedLayout>
        <div class="space-y-5">
            <!-- Header -->
            <div class="theme-page-header">
                <div>
                    <h2 class="theme-page-title">Portfolio CMS &amp; Content Management</h2>
                    <p class="theme-page-subtitle">Dynamically configure all portfolio sections, projects, tech skills, and messages in real time.</p>
                </div>
                <div class="theme-page-actions">
                    <a href="/" target="_blank" class="theme-btn theme-btn-secondary">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        View Live Portfolio
                    </a>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="theme-tabs flex-wrap">
                <button type="button" class="theme-tab" :class="{ 'is-active': activeTab === 'profile' }" @click="activeTab = 'profile'">
                    Profile &amp; Hero
                </button>
                <button type="button" class="theme-tab" :class="{ 'is-active': activeTab === 'skills' }" @click="activeTab = 'skills'">
                    Skills ({{ skills?.length || 0 }})
                </button>
                <button type="button" class="theme-tab" :class="{ 'is-active': activeTab === 'projects' }" @click="activeTab = 'projects'">
                    Projects ({{ projects?.length || 0 }})
                </button>
                <button type="button" class="theme-tab" :class="{ 'is-active': activeTab === 'experiences' }" @click="activeTab = 'experiences'">
                    Experience ({{ experiences?.length || 0 }})
                </button>
                <button type="button" class="theme-tab" :class="{ 'is-active': activeTab === 'services' }" @click="activeTab = 'services'">
                    Services ({{ services?.length || 0 }})
                </button>
                <button type="button" class="theme-tab" :class="{ 'is-active': activeTab === 'educations' }" @click="activeTab = 'educations'">
                    Education ({{ educations?.length || 0 }})
                </button>
                <button type="button" class="theme-tab" :class="{ 'is-active': activeTab === 'certifications' }" @click="activeTab = 'certifications'">
                    Certifications ({{ certifications?.length || 0 }})
                </button>
                <button type="button" class="theme-tab" :class="{ 'is-active': activeTab === 'testimonials' }" @click="activeTab = 'testimonials'">
                    Testimonials ({{ testimonials?.length || 0 }})
                </button>
                <button type="button" class="theme-tab" :class="{ 'is-active': activeTab === 'messages' }" @click="activeTab = 'messages'">
                    Messages ({{ messages?.length || 0 }})
                </button>
            </div>

            <!-- TAB 1: PROFILE & HERO SETTINGS -->
            <div v-if="activeTab === 'profile'" class="theme-form-card">
                <div class="theme-form-section-header">
                    <h3 class="theme-form-section-title">Developer Identity &amp; Hero Settings</h3>
                </div>
                <form @submit.prevent="submitProfile" class="theme-form-body space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <label class="theme-form-label">Full Name</label>
                            <input v-model="profileForm.name" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Primary Role / Title</label>
                            <input v-model="profileForm.role" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Short Role</label>
                            <input v-model="profileForm.short_role" class="theme-form-input" />
                        </div>
                        <div>
                            <label class="theme-form-label">Availability Status</label>
                            <input v-model="profileForm.availability" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Years of Experience</label>
                            <input v-model="profileForm.experience_years" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Projects Delivered</label>
                            <input v-model="profileForm.projects_count" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Happy Clients</label>
                            <input v-model="profileForm.clients_count" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Performance / Satisfaction Stat</label>
                            <input v-model="profileForm.satisfaction_rate" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Location</label>
                            <input v-model="profileForm.location" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Timezone &amp; Overlap Hours</label>
                            <input v-model="profileForm.timezone" class="theme-form-input" />
                        </div>
                        <div>
                            <label class="theme-form-label">Contact Email</label>
                            <input v-model="profileForm.email" type="email" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Phone / WhatsApp</label>
                            <input v-model="profileForm.phone" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">GitHub URL</label>
                            <input v-model="profileForm.github_url" class="theme-form-input" />
                        </div>
                        <div>
                            <label class="theme-form-label">LinkedIn URL</label>
                            <input v-model="profileForm.linkedin_url" class="theme-form-input" />
                        </div>
                        <div>
                            <label class="theme-form-label">CV Download Link</label>
                            <input v-model="profileForm.cv_url" class="theme-form-input" />
                        </div>
                    </div>

                    <div>
                        <label class="theme-form-label">Hero Bio (Brief Pitch)</label>
                        <textarea v-model="profileForm.bio_short" rows="2" class="theme-form-input"></textarea>
                    </div>

                    <div>
                        <label class="theme-form-label">About Me Full Narrative</label>
                        <textarea v-model="profileForm.about_narrative" rows="4" class="theme-form-input"></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="theme-btn theme-btn-primary" :disabled="profileForm.processing">
                            Save Profile Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- TAB 2: SKILLS CRUD -->
            <div v-if="activeTab === 'skills'" class="space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-lg">Skills &amp; Technologies</h3>
                    <button type="button" @click="openNewSkill" class="theme-btn theme-btn-primary">+ Add Skill</button>
                </div>

                <div class="theme-table-card">
                    <div class="theme-table-wrap">
                        <table class="theme-table">
                            <thead class="theme-table-header">
                                <tr>
                                    <th class="theme-table-header-cell">Skill Name</th>
                                    <th class="theme-table-header-cell">Category</th>
                                    <th class="theme-table-header-cell">Proficiency</th>
                                    <th class="theme-table-header-cell">Order</th>
                                    <th class="theme-table-header-cell text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="theme-table-divide">
                                <tr v-for="skill in skills" :key="skill.id" class="theme-table-row">
                                    <td class="theme-table-cell font-bold">{{ skill.name }}</td>
                                    <td class="theme-table-cell"><span class="theme-badge">{{ skill.category }}</span></td>
                                    <td class="theme-table-cell">{{ skill.level }}%</td>
                                    <td class="theme-table-cell">{{ skill.order }}</td>
                                    <td class="theme-table-cell text-end">
                                        <div class="theme-table-actions">
                                            <button @click="openEditSkill(skill)" class="theme-table-action-btn theme-table-action-edit">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteSkill(skill.id)" class="theme-table-action-btn theme-table-action-delete">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 3: PROJECTS CRUD -->
            <div v-if="activeTab === 'projects'" class="space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-lg">Featured Projects</h3>
                    <button type="button" @click="openNewProject" class="theme-btn theme-btn-primary">+ Add Project</button>
                </div>

                <div class="theme-table-card">
                    <div class="theme-table-wrap">
                        <table class="theme-table">
                            <thead class="theme-table-header">
                                <tr>
                                    <th class="theme-table-header-cell">Title</th>
                                    <th class="theme-table-header-cell">Category</th>
                                    <th class="theme-table-header-cell">Tech Stack</th>
                                    <th class="theme-table-header-cell text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="theme-table-divide">
                                <tr v-for="proj in projects" :key="proj.id" class="theme-table-row">
                                    <td class="theme-table-cell font-bold">{{ proj.title }}</td>
                                    <td class="theme-table-cell"><span class="theme-badge">{{ proj.category }}</span></td>
                                    <td class="theme-table-cell font-mono text-xs">
                                        {{ Array.isArray(proj.tech_stack) ? proj.tech_stack.join(', ') : proj.tech_stack }}
                                    </td>
                                    <td class="theme-table-cell text-end">
                                        <div class="theme-table-actions">
                                            <button @click="openEditProject(proj)" class="theme-table-action-btn theme-table-action-edit">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteProject(proj.id)" class="theme-table-action-btn theme-table-action-delete">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 4: EXPERIENCE CRUD -->
            <div v-if="activeTab === 'experiences'" class="space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-lg">Work Experience</h3>
                    <button type="button" @click="openNewExp" class="theme-btn theme-btn-primary">+ Add Experience</button>
                </div>

                <div class="theme-table-card">
                    <div class="theme-table-wrap">
                        <table class="theme-table">
                            <thead class="theme-table-header">
                                <tr>
                                    <th class="theme-table-header-cell">Role</th>
                                    <th class="theme-table-header-cell">Company</th>
                                    <th class="theme-table-header-cell">Period</th>
                                    <th class="theme-table-header-cell text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="theme-table-divide">
                                <tr v-for="exp in experiences" :key="exp.id" class="theme-table-row">
                                    <td class="theme-table-cell font-bold">{{ exp.role }}</td>
                                    <td class="theme-table-cell">{{ exp.company }}</td>
                                    <td class="theme-table-cell"><span class="theme-badge">{{ exp.period }}</span></td>
                                    <td class="theme-table-cell text-end">
                                        <div class="theme-table-actions">
                                            <button @click="openEditExp(exp)" class="theme-table-action-btn theme-table-action-edit">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteExp(exp.id)" class="theme-table-action-btn theme-table-action-delete">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 5: SERVICES CRUD -->
            <div v-if="activeTab === 'services'" class="space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-lg">Services</h3>
                    <button type="button" @click="openNewService" class="theme-btn theme-btn-primary">+ Add Service</button>
                </div>

                <div class="theme-table-card">
                    <div class="theme-table-wrap">
                        <table class="theme-table">
                            <thead class="theme-table-header">
                                <tr>
                                    <th class="theme-table-header-cell">Title</th>
                                    <th class="theme-table-header-cell">Description</th>
                                    <th class="theme-table-header-cell">Order</th>
                                    <th class="theme-table-header-cell text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="theme-table-divide">
                                <tr v-for="srv in services" :key="srv.id" class="theme-table-row">
                                    <td class="theme-table-cell font-bold">{{ srv.title }}</td>
                                    <td class="theme-table-cell max-w-md truncate">{{ srv.description }}</td>
                                    <td class="theme-table-cell">{{ srv.order }}</td>
                                    <td class="theme-table-cell text-end">
                                        <div class="theme-table-actions">
                                            <button @click="openEditService(srv)" class="theme-table-action-btn theme-table-action-edit">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteService(srv.id)" class="theme-table-action-btn theme-table-action-delete">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 6: EDUCATION CRUD -->
            <div v-if="activeTab === 'educations'" class="space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-lg">Education</h3>
                    <button type="button" @click="openNewEdu" class="theme-btn theme-btn-primary">+ Add Education</button>
                </div>

                <div class="theme-table-card">
                    <div class="theme-table-wrap">
                        <table class="theme-table">
                            <thead class="theme-table-header">
                                <tr>
                                    <th class="theme-table-header-cell">Degree</th>
                                    <th class="theme-table-header-cell">Institution</th>
                                    <th class="theme-table-header-cell">Period</th>
                                    <th class="theme-table-header-cell text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="theme-table-divide">
                                <tr v-for="edu in educations" :key="edu.id" class="theme-table-row">
                                    <td class="theme-table-cell font-bold">{{ edu.degree }}</td>
                                    <td class="theme-table-cell">{{ edu.institution }}</td>
                                    <td class="theme-table-cell"><span class="theme-badge">{{ edu.period }}</span></td>
                                    <td class="theme-table-cell text-end">
                                        <div class="theme-table-actions">
                                            <button @click="openEditEdu(edu)" class="theme-table-action-btn theme-table-action-edit">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteEdu(edu.id)" class="theme-table-action-btn theme-table-action-delete">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 7: CERTIFICATIONS CRUD -->
            <div v-if="activeTab === 'certifications'" class="space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-lg">Certifications</h3>
                    <button type="button" @click="openNewCert" class="theme-btn theme-btn-primary">+ Add Certification</button>
                </div>

                <div class="theme-table-card">
                    <div class="theme-table-wrap">
                        <table class="theme-table">
                            <thead class="theme-table-header">
                                <tr>
                                    <th class="theme-table-header-cell">Title</th>
                                    <th class="theme-table-header-cell">Issuer</th>
                                    <th class="theme-table-header-cell">Year</th>
                                    <th class="theme-table-header-cell text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="theme-table-divide">
                                <tr v-for="cert in certifications" :key="cert.id" class="theme-table-row">
                                    <td class="theme-table-cell font-bold">{{ cert.title }}</td>
                                    <td class="theme-table-cell">{{ cert.issuer }}</td>
                                    <td class="theme-table-cell">{{ cert.issue_year }}</td>
                                    <td class="theme-table-cell text-end">
                                        <div class="theme-table-actions">
                                            <button @click="openEditCert(cert)" class="theme-table-action-btn theme-table-action-edit">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteCert(cert.id)" class="theme-table-action-btn theme-table-action-delete">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 8: TESTIMONIALS -->
            <div v-if="activeTab === 'testimonials'" class="space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-lg">Client Testimonials</h3>
                    <button type="button" @click="openNewTestimonial" class="theme-btn theme-btn-primary">+ Add Testimonial</button>
                </div>

                <div class="theme-table-card">
                    <div class="theme-table-wrap">
                        <table class="theme-table">
                            <thead class="theme-table-header">
                                <tr>
                                    <th class="theme-table-header-cell">Client</th>
                                    <th class="theme-table-header-cell">Company / Role</th>
                                    <th class="theme-table-header-cell">Rating</th>
                                    <th class="theme-table-header-cell">Quote</th>
                                    <th class="theme-table-header-cell text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="theme-table-divide">
                                <tr v-for="t in testimonials" :key="t.id" class="theme-table-row">
                                    <td class="theme-table-cell font-bold">{{ t.client_name }}</td>
                                    <td class="theme-table-cell">{{ t.client_role }} ({{ t.company }})</td>
                                    <td class="theme-table-cell">{{ t.rating }} / 5</td>
                                    <td class="theme-table-cell max-w-xs truncate">{{ t.quote }}</td>
                                    <td class="theme-table-cell text-end">
                                        <div class="theme-table-actions">
                                            <button @click="openEditTestimonial(t)" class="theme-table-action-btn theme-table-action-edit">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteTestimonial(t.id)" class="theme-table-action-btn theme-table-action-delete">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 9: MESSAGES INBOX -->
            <div v-if="activeTab === 'messages'" class="space-y-4">
                <h3 class="font-bold text-lg">Inbound Contact Messages ({{ messages?.length || 0 }})</h3>

                <div class="theme-table-card">
                    <div class="theme-table-wrap">
                        <table class="theme-table">
                            <thead class="theme-table-header">
                                <tr>
                                    <th class="theme-table-header-cell">Sender</th>
                                    <th class="theme-table-header-cell">Subject</th>
                                    <th class="theme-table-header-cell">Message Preview</th>
                                    <th class="theme-table-header-cell">Status</th>
                                    <th class="theme-table-header-cell text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="theme-table-divide">
                                <tr v-for="msg in messages" :key="msg.id" class="theme-table-row">
                                    <td class="theme-table-cell">
                                        <div class="font-bold">{{ msg.name }}</div>
                                        <div class="text-xs opacity-75">{{ msg.email }} | {{ msg.phone }}</div>
                                    </td>
                                    <td class="theme-table-cell font-semibold">{{ msg.subject }}</td>
                                    <td class="theme-table-cell max-w-xs truncate">{{ msg.message }}</td>
                                    <td class="theme-table-cell">
                                        <span class="theme-badge" :class="msg.is_read ? 'theme-badge-muted' : 'theme-badge-accent'">
                                            {{ msg.is_read ? 'Read' : 'New' }}
                                        </span>
                                    </td>
                                    <td class="theme-table-cell text-end">
                                        <div class="theme-table-actions">
                                            <button v-if="!msg.is_read" @click="markRead(msg.id)" class="theme-table-action-btn theme-table-action-view" title="Mark as Read">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            </button>
                                            <button @click="deleteMsg(msg.id)" class="theme-table-action-btn theme-table-action-delete" title="Delete">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- SKILL MODAL -->
        <div v-if="isSkillModalOpen" class="theme-modal-overlay">
            <div class="theme-modal-backdrop" @click="isSkillModalOpen = false"></div>
            <div class="theme-modal-panel w-96 p-4">
                <h4 class="font-bold text-base mb-3">{{ editingSkillId ? 'Edit Skill' : 'Add New Skill' }}</h4>
                <form @submit.prevent="submitSkill" class="space-y-3">
                    <div>
                        <label class="theme-form-label">Skill Name</label>
                        <input v-model="skillForm.name" class="theme-form-input" required />
                    </div>
                    <div>
                        <label class="theme-form-label">Category</label>
                        <select v-model="skillForm.category" class="theme-form-input">
                            <option>Backend</option>
                            <option>Frontend</option>
                            <option>Database</option>
                            <option>DevOps</option>
                        </select>
                    </div>
                    <div>
                        <label class="theme-form-label">Proficiency Level (1-100%)</label>
                        <input v-model="skillForm.level" type="number" min="1" max="100" class="theme-form-input" required />
                    </div>
                    <div>
                        <label class="theme-form-label">Bootstrap Icon Name</label>
                        <input v-model="skillForm.icon" class="theme-form-input" placeholder="e.g. server, database, git" />
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="isSkillModalOpen = false" class="theme-btn theme-btn-secondary">Cancel</button>
                        <button type="submit" class="theme-btn theme-btn-primary">Save Skill</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- PROJECT MODAL -->
        <div v-if="isProjectModalOpen" class="theme-modal-overlay">
            <div class="theme-modal-backdrop" @click="isProjectModalOpen = false"></div>
            <div class="theme-modal-panel w-[32rem] p-4">
                <h4 class="font-bold text-base mb-3">{{ editingProjectId ? 'Edit Project' : 'Add Project' }}</h4>
                <form @submit.prevent="submitProject" class="space-y-3">
                    <div>
                        <label class="theme-form-label">Project Title</label>
                        <input v-model="projectForm.title" class="theme-form-input" required />
                    </div>
                    <div>
                        <label class="theme-form-label">Category</label>
                        <select v-model="projectForm.category" class="theme-form-input">
                            <option>Laravel</option>
                            <option>Full-Stack</option>
                            <option>REST API</option>
                        </select>
                    </div>
                    <div>
                        <label class="theme-form-label">Description</label>
                        <textarea v-model="projectForm.description" rows="3" class="theme-form-input" required></textarea>
                    </div>
                    <div>
                        <label class="theme-form-label">Tech Stack (comma separated)</label>
                        <input v-model="projectForm.tech_stack_input" class="theme-form-input" />
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="theme-form-label">Live Demo URL</label>
                            <input v-model="projectForm.demo_url" class="theme-form-input" />
                        </div>
                        <div>
                            <label class="theme-form-label">GitHub Repo URL</label>
                            <input v-model="projectForm.repo_url" class="theme-form-input" />
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="isProjectModalOpen = false" class="theme-btn theme-btn-secondary">Cancel</button>
                        <button type="submit" class="theme-btn theme-btn-primary">Save Project</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- EXPERIENCE MODAL -->
        <div v-if="isExpModalOpen" class="theme-modal-overlay">
            <div class="theme-modal-backdrop" @click="isExpModalOpen = false"></div>
            <div class="theme-modal-panel w-[32rem] p-4">
                <h4 class="font-bold text-base mb-3">{{ editingExpId ? 'Edit Experience' : 'Add Experience' }}</h4>
                <form @submit.prevent="submitExp" class="space-y-3">
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="theme-form-label">Role</label>
                            <input v-model="expForm.role" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Company</label>
                            <input v-model="expForm.company" class="theme-form-input" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="theme-form-label">Period</label>
                            <input v-model="expForm.period" class="theme-form-input" placeholder="Nov 2024 – Present" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Location</label>
                            <input v-model="expForm.location" class="theme-form-input" />
                        </div>
                    </div>
                    <div>
                        <label class="theme-form-label">Responsibilities (one per line)</label>
                        <textarea v-model="expForm.responsibilities_input" rows="3" class="theme-form-input"></textarea>
                    </div>
                    <div>
                        <label class="theme-form-label">Achievements (comma separated)</label>
                        <input v-model="expForm.achievements_input" class="theme-form-input" />
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="isExpModalOpen = false" class="theme-btn theme-btn-secondary">Cancel</button>
                        <button type="submit" class="theme-btn theme-btn-primary">Save Experience</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- SERVICE MODAL -->
        <div v-if="isServiceModalOpen" class="theme-modal-overlay">
            <div class="theme-modal-backdrop" @click="isServiceModalOpen = false"></div>
            <div class="theme-modal-panel w-[30rem] p-4">
                <h4 class="font-bold text-base mb-3">{{ editingServiceId ? 'Edit Service' : 'Add Service' }}</h4>
                <form @submit.prevent="submitService" class="space-y-3">
                    <div>
                        <label class="theme-form-label">Title</label>
                        <input v-model="serviceForm.title" class="theme-form-input" required />
                    </div>
                    <div>
                        <label class="theme-form-label">Bootstrap Icon</label>
                        <input v-model="serviceForm.icon" class="theme-form-input" placeholder="e.g. bank, layers-fill, speedometer2" />
                    </div>
                    <div>
                        <label class="theme-form-label">Description</label>
                        <textarea v-model="serviceForm.description" rows="3" class="theme-form-input" required></textarea>
                    </div>
                    <div>
                        <label class="theme-form-label">Features (one per line)</label>
                        <textarea v-model="serviceForm.features_input" rows="3" class="theme-form-input"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="isServiceModalOpen = false" class="theme-btn theme-btn-secondary">Cancel</button>
                        <button type="submit" class="theme-btn theme-btn-primary">Save Service</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- EDUCATION MODAL -->
        <div v-if="isEduModalOpen" class="theme-modal-overlay">
            <div class="theme-modal-backdrop" @click="isEduModalOpen = false"></div>
            <div class="theme-modal-panel w-[30rem] p-4">
                <h4 class="font-bold text-base mb-3">{{ editingEduId ? 'Edit Education' : 'Add Education' }}</h4>
                <form @submit.prevent="submitEdu" class="space-y-3">
                    <div>
                        <label class="theme-form-label">Degree</label>
                        <input v-model="eduForm.degree" class="theme-form-input" required />
                    </div>
                    <div>
                        <label class="theme-form-label">Institution</label>
                        <input v-model="eduForm.institution" class="theme-form-input" required />
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="theme-form-label">Period</label>
                            <input v-model="eduForm.period" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Grade / Distinction</label>
                            <input v-model="eduForm.grade" class="theme-form-input" />
                        </div>
                    </div>
                    <div>
                        <label class="theme-form-label">Highlights (one per line)</label>
                        <textarea v-model="eduForm.points_input" rows="3" class="theme-form-input"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="isEduModalOpen = false" class="theme-btn theme-btn-secondary">Cancel</button>
                        <button type="submit" class="theme-btn theme-btn-primary">Save Education</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- CERTIFICATION MODAL -->
        <div v-if="isCertModalOpen" class="theme-modal-overlay">
            <div class="theme-modal-backdrop" @click="isCertModalOpen = false"></div>
            <div class="theme-modal-panel w-[28rem] p-4">
                <h4 class="font-bold text-base mb-3">{{ editingCertId ? 'Edit Certification' : 'Add Certification' }}</h4>
                <form @submit.prevent="submitCert" class="space-y-3">
                    <div>
                        <label class="theme-form-label">Title</label>
                        <input v-model="certForm.title" class="theme-form-input" required />
                    </div>
                    <div>
                        <label class="theme-form-label">Issuer</label>
                        <input v-model="certForm.issuer" class="theme-form-input" required />
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="theme-form-label">Issue Year / Label</label>
                            <input v-model="certForm.issue_year" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Verification URL</label>
                            <input v-model="certForm.credential_url" class="theme-form-input" />
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="isCertModalOpen = false" class="theme-btn theme-btn-secondary">Cancel</button>
                        <button type="submit" class="theme-btn theme-btn-primary">Save Certification</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- TESTIMONIAL MODAL -->
        <div v-if="isTestimonialModalOpen" class="theme-modal-overlay">
            <div class="theme-modal-backdrop" @click="isTestimonialModalOpen = false"></div>
            <div class="theme-modal-panel w-[30rem] p-4">
                <h4 class="font-bold text-base mb-3">{{ editingTestimonialId ? 'Edit Testimonial' : 'Add Testimonial' }}</h4>
                <form @submit.prevent="submitTestimonial" class="space-y-3">
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="theme-form-label">Client Name</label>
                            <input v-model="testForm.client_name" class="theme-form-input" required />
                        </div>
                        <div>
                            <label class="theme-form-label">Client Role</label>
                            <input v-model="testForm.client_role" class="theme-form-input" required />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="theme-form-label">Company</label>
                            <input v-model="testForm.company" class="theme-form-input" />
                        </div>
                        <div>
                            <label class="theme-form-label">Rating (1-5)</label>
                            <input v-model="testForm.rating" type="number" min="1" max="5" class="theme-form-input" required />
                        </div>
                    </div>
                    <div>
                        <label class="theme-form-label">Quote</label>
                        <textarea v-model="testForm.quote" rows="3" class="theme-form-input" required></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="isTestimonialModalOpen = false" class="theme-btn theme-btn-secondary">Cancel</button>
                        <button type="submit" class="theme-btn theme-btn-primary">Save Testimonial</button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
