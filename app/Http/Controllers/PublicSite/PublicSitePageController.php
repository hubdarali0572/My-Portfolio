<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCertification;
use App\Models\PortfolioEducation;
use App\Models\PortfolioExperience;
use App\Models\PortfolioMessage;
use App\Models\PortfolioProfile;
use App\Models\PortfolioProject;
use App\Models\PortfolioService;
use App\Models\PortfolioSkill;
use App\Models\PortfolioTestimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class PublicSitePageController extends Controller
{
    public function home(): Response
    {
        // 1. Profile / Hero data from CV
        $profile = null;
        if (Schema::hasTable('portfolio_profiles')) {
            $profile = PortfolioProfile::query()->first();
        }

        $profileData = [
            'name' => $profile->name ?? 'Hubdar Ali',
            'firstName' => $profile->first_name ?? 'Hubdar',
            'lastName' => $profile->last_name ?? 'Ali',
            'initials' => $profile->initials ?? 'HA',
            'role' => $profile->role ?? 'Full-Stack Laravel Developer',
            'shortRole' => $profile->short_role ?? 'Full-Stack Laravel Developer at SmartAi Soft',
            'availability' => $profile->availability ?? 'Available for Full-Time Roles & Core Team Assignments',
            'experience' => $profile->experience_years ?? '3+',
            'projectsCount' => $profile->projects_count ?? '10+',
            'clientsCount' => $profile->clients_count ?? '10+',
            'satisfactionRate' => $profile->satisfaction_rate ?? '95%',
            'location' => $profile->location ?? 'Lahore, Pakistan',
            'nationality' => 'Pakistani',
            'currentEmployer' => 'SmartAi Soft, Lahore',
            'timezone' => $profile->timezone ?? 'PKT (GMT+5) — Flexible Global Working Hours',
            'email' => $profile->email ?? 'hubdaraligopang0572@gmail.com',
            'phone' => $profile->phone ?? '+92 300 0000000',
            'whatsapp' => $profile->whatsapp ?? '923000000000',
            'cvUrl' => $profile->cv_url ?? '/files/hubdar-ali-cv.pdf',
            'github' => $profile->github_url ?? 'https://github.com/hubdaraligopang',
            'linkedin' => $profile->linkedin_url ?? 'https://www.linkedin.com/in/hubdaraligopang',
            'twitter' => $profile->twitter_url ?? 'https://twitter.com',
            'bioShort' => $profile->bio_short ?? 'Full-Stack Laravel Developer with 3+ years of experience engineering secure digital banking applications, multi-tenant SaaS platforms, optimized REST APIs, and AWS deployments.',
            'aboutNarrative' => $profile->about_narrative ?? "I am Hubdar Ali, a dedicated Full-Stack Laravel Developer based in Lahore, Pakistan, with 3+ years of continuous hands-on experience (since March 2023) delivering production-grade web systems.\n\nCurrently at SmartAi Soft, Lahore, I develop high-stakes financial platforms such as the Agency Banking App (Laravel 12, React Native)—a fintech system akin to JazzCash/Easypaisa handling transactions, commission structures, settlements, and stringent role-based access control.\n\nI also architected Instivio, a multi-tenant SaaS institute management platform with 20+ modules designed for multi-branch scale. Over the past 3+ years, I have successfully delivered 10+ live client platforms, boosted application performance by up to 95% via query and code optimization, and managed end-to-end cloud deployments across AWS (EC2, S3, RDS), Hostinger, GoDaddy, and Render.",
            'goals' => $profile->goals ?? [
                'Architect high-concurrency financial backends and secure fintech architectures.',
                'Deliver scalable multi-tenant SaaS systems with zero-downtime database schemas.',
                'Achieve peak database performance through advanced query indexing and caching.',
                'Collaborate effectively with frontend developers, designers, and project managers using Git workflows.'
            ],
            'interests' => $profile->interests ?? [
                'Fintech & Digital Banking Systems',
                'Multi-Tenant SaaS Architecture',
                'AWS Cloud Deployments (EC2, S3, RDS)',
                'Database Query Optimization (Up to 95% Speedup)',
                'REST APIs & JWT/OAuth Security',
                'Laravel 12 Ecosystem'
            ],
            'avatar' => $profile->avatar_image ?? null,
        ];

        // 2. Skills from CV
        $skills = [];
        if (Schema::hasTable('portfolio_skills')) {
            $skills = PortfolioSkill::query()->orderBy('order')->get()->toArray();
        }

        if (empty($skills)) {
            $skills = [
                // Backend Core
                ['id' => 1, 'name' => 'Laravel (Laravel 12)', 'category' => 'Backend', 'level' => 96, 'icon' => 'server'],
                ['id' => 2, 'name' => 'PHP (Modern PHP 8+)', 'category' => 'Backend', 'level' => 95, 'icon' => 'filetype-php'],
                ['id' => 3, 'name' => 'REST API Development', 'category' => 'Backend', 'level' => 95, 'icon' => 'hdd-network'],
                ['id' => 4, 'name' => 'JWT & OAuth Authentication', 'category' => 'Backend', 'level' => 92, 'icon' => 'shield-lock'],
                ['id' => 5, 'name' => 'Role-Based Access Control (RBAC)', 'category' => 'Backend', 'level' => 94, 'icon' => 'person-lock'],
                ['id' => 6, 'name' => 'Payment Gateway Integrations', 'category' => 'Backend', 'level' => 90, 'icon' => 'credit-card'],

                // Database & Optimization
                ['id' => 7, 'name' => 'MySQL Schema Design', 'category' => 'Database', 'level' => 92, 'icon' => 'database'],
                ['id' => 8, 'name' => 'Query & Code Optimization (95% Boost)', 'category' => 'Database', 'level' => 95, 'icon' => 'speedometer2'],
                ['id' => 9, 'name' => 'Database Indexing & Caching', 'category' => 'Database', 'level' => 90, 'icon' => 'lightning-charge'],

                // Frontend
                ['id' => 10, 'name' => 'JavaScript', 'category' => 'Frontend', 'level' => 90, 'icon' => 'filetype-js'],
                ['id' => 11, 'name' => 'React & React Native Integration', 'category' => 'Frontend', 'level' => 88, 'icon' => 'code-square'],
                ['id' => 12, 'name' => 'Bootstrap 5', 'category' => 'Frontend', 'level' => 94, 'icon' => 'bootstrap'],
                ['id' => 13, 'name' => 'Tailwind CSS', 'category' => 'Frontend', 'level' => 90, 'icon' => 'layers'],

                // Cloud & Deployment
                ['id' => 14, 'name' => 'AWS (EC2, S3, RDS)', 'category' => 'DevOps', 'level' => 88, 'icon' => 'cloud-check'],
                ['id' => 15, 'name' => 'Git & GitHub Collaboration', 'category' => 'DevOps', 'level' => 94, 'icon' => 'git'],
                ['id' => 16, 'name' => 'Deployment (Hostinger, GoDaddy, Render)', 'category' => 'DevOps', 'level' => 92, 'icon' => 'hdd-rack'],
            ];
        }

        // 3. Projects from CV
        $projects = [];
        if (Schema::hasTable('portfolio_projects')) {
            $projects = PortfolioProject::query()->orderBy('order')->get()->toArray();
        }

        if (empty($projects)) {
            $projects = [
                [
                    'id' => 1,
                    'title' => 'Agency Banking App (JazzCash / Easypaisa Scale)',
                    'category' => 'REST API',
                    'description' => 'Digital banking system engineered with Laravel 12 and React Native integration. Delivers real-time financial transactions, agent commission management, automated settlements, full ledger transaction history, and strict multi-tier role-based permissions.',
                    'image' => null,
                    'tech_stack' => ['Laravel 12', 'React Native', 'REST API', 'JWT & OAuth', 'MySQL', 'RBAC'],
                    'demo_url' => 'https://example.com/agency-banking',
                    'repo_url' => $profileData['github'],
                ],
                [
                    'id' => 2,
                    'title' => 'Instivio — Multi-Tenant SaaS Institute System',
                    'category' => 'Laravel',
                    'description' => 'Scalable multi-tenant SaaS architecture featuring 20+ integrated modules (attendance, HR, fee billing, exams, administration) with role-based access designed to scale seamlessly across multi-branch educational institutes.',
                    'image' => null,
                    'tech_stack' => ['Laravel', 'Multi-Tenant SaaS', 'MySQL', '20+ Modules', 'Bootstrap 5'],
                    'demo_url' => 'https://example.com/instivio',
                    'repo_url' => $profileData['github'],
                ],
                [
                    'id' => 3,
                    'title' => 'Thinkrill & SmartAI Soft Enterprise Platforms',
                    'category' => 'Full-Stack',
                    'description' => 'Live commercial web platforms engineered for Thinkrill and SmartAi Soft, Lahore. Built with clean Laravel backends, optimized MySQL queries (up to 95% speedup), and AWS cloud deployment.',
                    'image' => null,
                    'tech_stack' => ['Laravel', 'PHP', 'MySQL', 'AWS (EC2, S3, RDS)', 'JavaScript'],
                    'demo_url' => 'https://smartaisoft.com',
                    'repo_url' => $profileData['github'],
                ],
                [
                    'id' => 4,
                    'title' => 'Queen College of Nursing & Allied Health Sciences (Khairpur)',
                    'category' => 'Full-Stack',
                    'description' => 'Live institutional academic & clinical portal for Queen College of Nursing in Khairpur, streamlining admissions, clinical schedules, student records, and fee administration.',
                    'image' => null,
                    'tech_stack' => ['Laravel', 'PHP', 'MySQL', 'Bootstrap', 'Hostinger'],
                    'demo_url' => 'https://example.com/queen-college',
                    'repo_url' => $profileData['github'],
                ],
                [
                    'id' => 5,
                    'title' => 'Faisal Al Fadl & ANZWAY Institutes Portals',
                    'category' => 'Laravel',
                    'description' => 'Custom client web platforms and management portals incorporating payment gateway integrations, secure role permissions, and optimized reporting workflows.',
                    'image' => null,
                    'tech_stack' => ['Laravel', 'REST APIs', 'Payment Gateways', 'MySQL', 'GoDaddy'],
                    'demo_url' => 'https://example.com/anzway',
                    'repo_url' => $profileData['github'],
                ],
                [
                    'id' => 6,
                    'title' => 'Bees Daycare & Salamah Integrated Services',
                    'category' => 'Full-Stack',
                    'description' => 'Production service management & client engagement websites delivered end-to-end from backend architecture and frontend styling to live cloud deployment.',
                    'image' => null,
                    'tech_stack' => ['Laravel', 'MySQL', 'Bootstrap 5', 'Tailwind CSS', 'Render'],
                    'demo_url' => 'https://example.com/salamah',
                    'repo_url' => $profileData['github'],
                ],
            ];
        }

        // 4. Experiences from CV
        $experiences = [];
        if (Schema::hasTable('portfolio_experiences')) {
            $experiences = PortfolioExperience::query()->orderBy('order')->get()->toArray();
        }

        if (empty($experiences)) {
            $experiences = [
                [
                    'id' => 1,
                    'role' => 'Full-Stack Laravel Developer',
                    'company' => 'SmartAi Soft, Lahore',
                    'period' => 'Nov 2024 – Present',
                    'location' => 'Lahore, Pakistan',
                    'responsibilities' => [
                        'Architect and develop the core Agency Banking App (Laravel 12, React Native backend) providing digital banking features comparable to JazzCash/Easypaisa with commission management, settlements, and ledger history.',
                        'Engineered Instivio, a scalable multi-tenant SaaS institute management system with 20+ modules (attendance, HR, fees, exams) and strict role-based access control across multiple branches.',
                        'Implement secure RESTful APIs, JWT/OAuth authentication protocols, and rigorous financial security safeguards.',
                    ],
                    'achievements' => [
                        'Built Agency Banking Core Engine',
                        'Architected Multi-Tenant SaaS Instivio (20+ Modules)',
                        'Laravel 12 & React Native Integration'
                    ],
                    'is_current' => true,
                ],
                [
                    'id' => 2,
                    'role' => 'Laravel Developer',
                    'company' => 'SmartFun Studios',
                    'period' => 'Mar 2023 – Nov 2024',
                    'location' => 'Pakistan',
                    'responsibilities' => [
                        'Worked on live Laravel and PHP client projects: backend development, database architecture, and client communication.',
                        'Delivered custom web applications under rigorous delivery schedules while maintaining clean code standards.',
                        'Collaborated with frontend developers and project managers using Git and GitHub workflows.',
                    ],
                    'achievements' => [
                        'Delivered Multiple Live Client Applications',
                        'Zero Delivery Delays Across Projects',
                        'Solid Foundation in Client-Facing Laravel Architecture'
                    ],
                    'is_current' => false,
                ],
                [
                    'id' => 3,
                    'role' => 'Full-Stack Laravel Developer (Client Deployments)',
                    'company' => 'Various Clients (SmartFun Studios / SmartAi Soft)',
                    'period' => 'Mar 2023 – Present',
                    'location' => 'Lahore / Remote',
                    'responsibilities' => [
                        'Delivered 10+ live client platforms including Thinkrill, SmartAI Soft, Faisal Al Fadl, ANZWAY Institutes, Queen College of Nursing, Bees Daycare, and Salamah Integrated Services.',
                        'Integrated payment gateways and designed reliable REST API endpoints for web and mobile clients.',
                        'Optimized slow queries and application bottlenecks, improving application performance by up to 95%.',
                        'Handled complete cloud deployments across AWS (EC2, S3, RDS), Hostinger, GoDaddy, Render, and GitHub Pages.',
                    ],
                    'achievements' => [
                        'Delivered 10+ Live Commercial Platforms',
                        'Up to 95% Performance Boost via Query Optimization',
                        'Production AWS (EC2, S3, RDS) Deployments'
                    ],
                    'is_current' => true,
                ],
            ];
        }

        // 5. Services based on CV
        $services = [];
        if (Schema::hasTable('portfolio_services')) {
            $services = PortfolioService::query()->orderBy('order')->get()->toArray();
        }

        if (empty($services)) {
            $services = [
                [
                    'id' => 1,
                    'title' => 'Digital Banking & Fintech Backend Development',
                    'description' => 'Architecting secure digital banking and wallet systems featuring real-time transactions, commission management, balance settlements, and comprehensive ledger histories.',
                    'icon' => 'bank',
                    'features' => ['Transaction Processing', 'Commission & Settlement Engines', 'Role-Based Access Control', 'Strict Security & Accuracy'],
                ],
                [
                    'id' => 2,
                    'title' => 'Multi-Tenant SaaS System Architecture',
                    'description' => 'Engineering scalable multi-tenant SaaS platforms with modular architecture (like Instivio with 20+ modules) designed to serve multiple institutions or branches.',
                    'icon' => 'layers-fill',
                    'features' => ['Multi-Tenant Database Separation', '20+ Modular Business Modules', 'Role & Permission Controls', 'High Branch Scalability'],
                ],
                [
                    'id' => 3,
                    'title' => 'Secure REST API Development (JWT & OAuth)',
                    'description' => 'Designing clean, versioned, token-secured RESTful APIs powering mobile applications (React Native) and modern web clients.',
                    'icon' => 'hdd-network',
                    'features' => ['JWT & OAuth Security', 'Mobile App Integration', 'Rate Limiting & Validation', 'Webhook Integrations'],
                ],
                [
                    'id' => 4,
                    'title' => 'Query & Code Optimization (Up to 95% Boost)',
                    'description' => 'Diagnosing database query bottlenecks, indexing relational schemas, optimizing Eloquent queries, and achieving dramatic load-time reductions of up to 95%.',
                    'icon' => 'speedometer2',
                    'features' => ['Query Profiling & Indexing', 'Up to 95% Performance Gain', 'Memory & CPU Optimization', 'Cache Implementation'],
                ],
                [
                    'id' => 5,
                    'title' => 'Payment Gateway Integration',
                    'description' => 'Integrating secure payment gateways, recurring subscriptions, and wallet payouts with automated receipt generation and error recovery.',
                    'icon' => 'credit-card-2-front',
                    'features' => ['Card & Wallet Processing', 'Instant Webhook Handlers', 'Idempotent Transactions', 'Settlement Reporting'],
                ],
                [
                    'id' => 6,
                    'title' => 'Cloud Deployment & DevOps (AWS, Hostinger, GoDaddy)',
                    'description' => 'End-to-end server configuration, SSL installation, and deployment across AWS (EC2, S3, RDS), Hostinger, GoDaddy, and Render with automated Git workflows.',
                    'icon' => 'cloud-arrow-up',
                    'features' => ['AWS EC2, S3, RDS Setup', 'Hostinger & GoDaddy Deployment', 'Render & GitHub Pages', 'Git Code Collaboration'],
                ],
            ];
        }

        // 6. Education from CV
        $educations = [];
        if (Schema::hasTable('portfolio_educations')) {
            $educations = PortfolioEducation::query()->orderBy('order')->get()->toArray();
        }

        if (empty($educations)) {
            $educations = [
                [
                    'id' => 1,
                    'degree' => 'Bachelor of Science in Computer Science (BSCS)',
                    'institution' => 'Government College University, Faisalabad (GCUF)',
                    'period' => 'Computer Science Degree',
                    'grade' => 'BS Computer Science Graduate',
                    'icon' => 'mortarboard-fill',
                    'points' => [
                        'Comprehensive academic foundation in Computer Science, Systems Architecture, and Software Engineering.',
                        'Core studies in Data Structures, Algorithms, Relational Database Management Systems, and Web Technologies.',
                        'Rigorous application of computer science principles to production full-stack web applications and financial backends.',
                    ],
                ],
            ];
        }

        // 7. Certifications
        $certifications = [];
        if (Schema::hasTable('portfolio_certifications')) {
            $certifications = PortfolioCertification::query()->orderBy('order')->get()->toArray();
        }

        // 8. Testimonials
        $testimonials = [];
        if (Schema::hasTable('portfolio_testimonials')) {
            $testimonials = PortfolioTestimonial::query()->orderBy('order')->get()->toArray();
        }

        if (empty($testimonials)) {
            $testimonials = [
                [
                    'id' => 1,
                    'client_name' => 'Technical Lead',
                    'client_role' => 'Technical Director',
                    'company' => 'SmartAi Soft, Lahore',
                    'avatar' => null,
                    'quote' => 'Hubdar has been instrumental in architecting our Agency Banking App and Instivio multi-tenant SaaS. His focus on database security, role permissions, and up to 95% performance optimization is commendable.',
                    'rating' => 5,
                    'project_name' => 'Agency Banking & Instivio SaaS',
                ],
                [
                    'id' => 2,
                    'client_name' => 'Project Manager',
                    'client_role' => 'Operations Head',
                    'company' => 'SmartFun Studios',
                    'avatar' => null,
                    'quote' => 'Hubdar consistently met critical delivery deadlines on our client projects. Strong backend PHP/Laravel skills, clear client communication, and reliable deployment execution.',
                    'rating' => 5,
                    'project_name' => 'Client Web Applications',
                ],
                [
                    'id' => 3,
                    'client_name' => 'Campus Director',
                    'client_role' => 'Administrator',
                    'company' => 'Queen College of Nursing (Khairpur)',
                    'avatar' => null,
                    'quote' => 'Hubdar delivered our institutional portal flawlessly. The system has streamlined our student records, clinical rotations, and fee collections with zero downtime.',
                    'rating' => 5,
                    'project_name' => 'College Management Portal',
                ],
            ];
        }

        return Inertia::render('PublicSite/Home', [
            'portfolio' => [
                'profile' => $profileData,
                'skills' => $skills,
                'projects' => $projects,
                'experiences' => $experiences,
                'services' => $services,
                'educations' => $educations,
                'certifications' => $certifications,
                'testimonials' => $testimonials,
            ]
        ]);
    }

    public function contactSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        if (Schema::hasTable('portfolio_messages')) {
            PortfolioMessage::create($validated);
        }

        return back()->with(
            'success',
            'Thank you! Your message has been transmitted successfully. I will get back to you within 24 hours.'
        );
    }
}
