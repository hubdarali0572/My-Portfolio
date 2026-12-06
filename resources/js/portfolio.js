// Central portfolio details updated with official CV data
export const profile = {
    name: "Hubdar Ali",
    firstName: "Hubdar",
    lastName: "Ali",
    initials: "HA",
    role: "Full-Stack Laravel Developer",
    shortRole: "Full-Stack Laravel Developer",
    email: "hubdaraligopang0572@gmail.com",
    phone: "+92 300 0000000",
    phoneHref: "+923128573570",
    whatsapp: "923128573570",
    location: "Lahore, Pakistan",
    nationality: "Pakistani",
    currentEmployer: "SmartAi Soft, Lahore",
    availability: "Available for Full-time Roles & Contracts",
    experience: "3+",
    cvUrl: "/files/hubdar-ali-cv.pdf",
    github: "https://github.com/hubdaraligopang",
    linkedin: "https://www.linkedin.com/in/hubdaraligopang",
};

export const navItems = [
    { label: "Home", id: "home" },
    { label: "About", id: "about" },
    { label: "Skills", id: "skills" },
    { label: "Experience", id: "experience" },
    { label: "Education", id: "education" },
    { label: "Projects", id: "projects" },
    { label: "Contact", id: "contact" },
].map((item) => ({ ...item, href: `#${item.id}` }));

export const socialLinks = [
    {
        name: "GitHub",
        icon: "github",
        href: profile.github,
    },
    {
        name: "LinkedIn",
        icon: "linkedin",
        href: profile.linkedin,
    },
    {
        name: "Email",
        icon: "mail",
        href: `mailto:${profile.email}`,
    },
    {
        name: "WhatsApp",
        icon: "whatsapp",
        href: `https://wa.me/${profile.whatsapp}`,
    },
];
