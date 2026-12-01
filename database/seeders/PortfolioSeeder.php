<?php

namespace Database\Seeders;

use App\Models\PortfolioCertification;
use App\Models\PortfolioEducation;
use App\Models\PortfolioExperience;
use App\Models\PortfolioProfile;
use App\Models\PortfolioProject;
use App\Models\PortfolioService;
use App\Models\PortfolioSkill;
use App\Models\PortfolioTestimonial;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Profile Data from CV
        PortfolioProfile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Hubdar Ali',
                'first_name' => 'Hubdar',
                'last_name' => 'Ali',
                'initials' => 'HA',
                'role' => 'Senior PHP Laravel Developer',
                'short_role' => 'Full-Stack Laravel Developer at SmartAi Soft',
                'availability' => 'Available for Full-Time Roles & Core Team Assignments',
                'experience_years' => '3+',
                'projects_count' => '10+',
                'clients_count' => '10+',
                'satisfaction_rate' => '95%',
                'location' => 'Lahore, Pakistan',
                'timezone' => 'PKT (GMT+5) — Flexible Global Working Hours',
                'email' => 'hubdaraligopang0572@gmail.com',
                'phone' => '+92 300 0000000',
                'whatsapp' => '923000000000',
                'cv_url' => '/files/hubdar-ali-cv.pdf',
                'github_url' => 'https://github.com/hubdaraligopang',
                'linkedin_url' => 'https://www.linkedin.com/in/hubdaraligopang',
                'twitter_url' => 'https://twitter.com',
                'bio_short' => 'Full-Stack Laravel Developer with 3+ years of experience engineering secure digital banking applications, multi-tenant SaaS platforms, optimized REST APIs, and AWS deployments.',
                'about_narrative' => "I am Hubdar Ali, a dedicated Full-Stack Laravel Developer based in Lahore, Pakistan, with 3+ years of continuous hands-on experience (since March 2023) delivering production-grade web systems.\n\nCurrently at SmartAi Soft, Lahore, I develop high-stakes financial platforms such as the Agency Banking App (Laravel 12, React Native)—a fintech system akin to JazzCash/Easypaisa handling transactions, commission structures, settlements, and stringent role-based access control.\n\nI also architected Instivio, a multi-tenant SaaS institute management platform with 20+ modules designed for multi-branch scale. Over the past 3+ years, I have successfully delivered 10+ live client platforms, boosted application performance by up to 95% via query and code optimization, and managed end-to-end cloud deployments across AWS (EC2, S3, RDS), Hostinger, GoDaddy, and Render.",
                'goals' => [
                    'Architect high-concurrency financial backends and secure fintech architectures.',
                    'Deliver scalable multi-tenant SaaS systems with zero-downtime database schemas.',
                    'Achieve peak database performance through advanced query indexing and caching.',
                    'Collaborate effectively with frontend developers, designers, and project managers using Git workflows.'
                ],
                'interests' => [
                    'Fintech & Digital Banking Systems',
                    'Multi-Tenant SaaS Architecture',
                    'AWS Cloud Deployments (EC2, S3, RDS)',
                    'Database Query Optimization (Up to 95% Speedup)',
                    'REST APIs & JWT/OAuth Security',
                    'Laravel 12 Ecosystem'
                ],
                'avatar_image' => null,
            ]
        );

        // 2. Skills from CV
        $skills = [
            // Backend Core
            ['name' => 'Laravel (Laravel 12)', 'category' => 'Backend', 'level' => 96, 'icon' => 'server', 'order' => 1],
            ['name' => 'PHP (Modern PHP 8+)', 'category' => 'Backend', 'level' => 95, 'icon' => 'filetype-php', 'order' => 2],
            ['name' => 'REST API Development', 'category' => 'Backend', 'level' => 95, 'icon' => 'hdd-network', 'order' => 3],
            ['name' => 'JWT & OAuth Authentication', 'category' => 'Backend', 'level' => 92, 'icon' => 'shield-lock', 'order' => 4],
            ['name' => 'Role-Based Access Control (RBAC)', 'category' => 'Backend', 'level' => 94, 'icon' => 'person-lock', 'order' => 5],
            ['name' => 'Payment Gateway Integrations', 'category' => 'Backend', 'level' => 90, 'icon' => 'credit-card', 'order' => 6],

            // Database & Optimization
            ['name' => 'MySQL Schema Design', 'category' => 'Database', 'level' => 92, 'icon' => 'database', 'order' => 7],
            ['name' => 'Query & Code Optimization (95% Boost)', 'category' => 'Database', 'level' => 95, 'icon' => 'speedometer2', 'order' => 8],
            ['name' => 'Database Indexing & Caching', 'category' => 'Database', 'level' => 90, 'icon' => 'lightning-charge', 'order' => 9],

            // Frontend
            ['name' => 'JavaScript', 'category' => 'Frontend', 'level' => 90, 'icon' => 'filetype-js', 'order' => 10],
            ['name' => 'React & React Native Integration', 'category' => 'Frontend', 'level' => 88, 'icon' => 'code-square', 'order' => 11],
            ['name' => 'Bootstrap 5', 'category' => 'Frontend', 'level' => 94, 'icon' => 'bootstrap', 'order' => 12],
            ['name' => 'Tailwind CSS', 'category' => 'Frontend', 'level' => 90, 'icon' => 'layers', 'order' => 13],

            // Cloud & Deployment
            ['name' => 'AWS (EC2, S3, RDS)', 'category' => 'DevOps', 'level' => 88, 'icon' => 'cloud-check', 'order' => 14],
            ['name' => 'Git & GitHub Collaboration', 'category' => 'DevOps', 'level' => 94, 'icon' => 'git', 'order' => 15],
            ['name' => 'Deployment (Hostinger, GoDaddy, Render)', 'category' => 'DevOps', 'level' => 92, 'icon' => 'hdd-rack', 'order' => 16],
        ];

        PortfolioSkill::truncate();
        foreach ($skills as $skill) {
            PortfolioSkill::create($skill);
        }

        // 3. Projects from CV
        $projects = [
            [
                'title' => 'Agency Banking App (JazzCash / Easypaisa Scale)',
                'category' => 'REST API',
                'description' => 'Digital banking system engineered with Laravel 12 and React Native integration. Delivers real-time financial transactions, agent commission management, automated settlements, full ledger transaction history, and strict multi-tier role-based permissions.',
                'image' => null,
                'tech_stack' => ['Laravel 12', 'React Native', 'REST API', 'JWT & OAuth', 'MySQL', 'RBAC'],
                'demo_url' => 'https://example.com/agency-banking',
                'repo_url' => 'https://github.com/hubdaraligopang',
                'is_featured' => true,
                'order' => 1,
            ],
            [
                'title' => 'Instivio — Multi-Tenant SaaS Institute System',
                'category' => 'Laravel',
                'description' => 'Scalable multi-tenant SaaS architecture featuring 20+ integrated modules (attendance, HR, fee billing, exams, administration) with role-based access designed to scale seamlessly across multi-branch educational institutes.',
                'image' => null,
                'tech_stack' => ['Laravel', 'Multi-Tenant SaaS', 'MySQL', '20+ Modules', 'Bootstrap 5'],
                'demo_url' => 'https://example.com/instivio',
                'repo_url' => 'https://github.com/hubdaraligopang',
                'is_featured' => true,
                'order' => 2,
            ],
            [
                'title' => 'Thinkrill & SmartAI Soft Enterprise Platforms',
                'category' => 'Full-Stack',
                'description' => 'Live commercial web platforms engineered for Thinkrill and SmartAi Soft, Lahore. Built with clean Laravel backends, optimized MySQL queries (up to 95% speedup), and AWS cloud deployment.',
                'image' => null,
                'tech_stack' => ['Laravel', 'PHP', 'MySQL', 'AWS (EC2, S3, RDS)', 'JavaScript'],
                'demo_url' => 'https://smartaisoft.com',
                'repo_url' => 'https://github.com/hubdaraligopang',
                'is_featured' => true,
                'order' => 3,
            ],
            [
                'title' => 'Queen College of Nursing & Allied Health Sciences (Khairpur)',
                'category' => 'Full-Stack',
                'description' => 'Live institutional academic & clinical portal for Queen College of Nursing in Khairpur, streamlining admissions, clinical schedules, student records, and fee administration.',
                'image' => null,
                'tech_stack' => ['Laravel', 'PHP', 'MySQL', 'Bootstrap', 'Hostinger'],
                'demo_url' => 'https://example.com/queen-college',
                'repo_url' => 'https://github.com/hubdaraligopang',
                'is_featured' => true,
                'order' => 4,
            ],
            [
                'title' => 'Faisal Al Fadl & ANZWAY Institutes Portals',
                'category' => 'Laravel',
                'description' => 'Custom client web platforms and management portals incorporating payment gateway integrations, secure role permissions, and optimized reporting workflows.',
                'image' => null,
                'tech_stack' => ['Laravel', 'REST APIs', 'Payment Gateways', 'MySQL', 'GoDaddy'],
                'demo_url' => 'https://example.com/anzway',
                'repo_url' => 'https://github.com/hubdaraligopang',
                'is_featured' => true,
                'order' => 5,
            ],
            [
                'title' => 'Bees Daycare & Salamah Integrated Services',
                'category' => 'Full-Stack',
                'description' => 'Production service management & client engagement websites delivered end-to-end from backend architecture and frontend styling to live cloud deployment.',
                'image' => null,
                'tech_stack' => ['Laravel', 'MySQL', 'Bootstrap 5', 'Tailwind CSS', 'Render'],
                'demo_url' => 'https://example.com/salamah',
                'repo_url' => 'https://github.com/hubdaraligopang',
                'is_featured' => true,
                'order' => 6,
            ],
        ];

        PortfolioProject::truncate();
        foreach ($projects as $project) {
            PortfolioProject::create($project);
        }

        // 4. Experience from CV
        $experiences = [
            [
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
                'order' => 1,
            ],
            [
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
                'order' => 2,
            ],
            [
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
                'order' => 3,
            ],
        ];

        PortfolioExperience::truncate();
        foreach ($experiences as $exp) {
            PortfolioExperience::create($exp);
        }

        // 5. Services based on CV strengths
        $services = [
            [
                'title' => 'Digital Banking & Fintech Backend Development',
                'description' => 'Architecting secure digital banking and wallet systems featuring real-time transactions, commission management, balance settlements, and comprehensive ledger histories.',
                'icon' => 'bank',
                'features' => ['Transaction Processing', 'Commission & Settlement Engines', 'Role-Based Access Control', 'Strict Security & Accuracy'],
                'order' => 1,
            ],
            [
                'title' => 'Multi-Tenant SaaS System Architecture',
                'description' => 'Engineering scalable multi-tenant SaaS platforms with modular architecture (like Instivio with 20+ modules) designed to serve multiple institutions or branches.',
                'icon' => 'layers-fill',
                'features' => ['Multi-Tenant Database Separation', '20+ Modular Business Modules', 'Role & Permission Controls', 'High Branch Scalability'],
                'order' => 2,
            ],
            [
                'title' => 'Secure REST API Development (JWT & OAuth)',
                'description' => 'Designing clean, versioned, token-secured RESTful APIs powering mobile applications (React Native) and modern web clients.',
                'icon' => 'hdd-network',
                'features' => ['JWT & OAuth Security', 'Mobile App Integration', 'Rate Limiting & Validation', 'Webhook Integrations'],
                'order' => 3,
            ],
            [
                'title' => 'Query & Code Optimization (Up to 95% Boost)',
                'description' => 'Diagnosing database query bottlenecks, indexing relational schemas, optimizing Eloquent queries, and achieving dramatic load-time reductions of up to 95%.',
                'icon' => 'speedometer2',
                'features' => ['Query Profiling & Indexing', 'Up to 95% Performance Gain', 'Memory & CPU Optimization', 'Cache Implementation'],
                'order' => 4,
            ],
            [
                'title' => 'Payment Gateway Integration',
                'description' => 'Integrating secure payment gateways, recurring subscriptions, and wallet payouts with automated receipt generation and error recovery.',
                'icon' => 'credit-card-2-front',
                'features' => ['Card & Wallet Processing', 'Instant Webhook Handlers', 'Idempotent Transactions', 'Settlement Reporting'],
                'order' => 5,
            ],
            [
                'title' => 'Cloud Deployment & DevOps (AWS, Hostinger, GoDaddy)',
                'description' => 'End-to-end server configuration, SSL installation, and deployment across AWS (EC2, S3, RDS), Hostinger, GoDaddy, and Render with automated Git workflows.',
                'icon' => 'cloud-arrow-up',
                'features' => ['AWS EC2, S3, RDS Setup', 'Hostinger & GoDaddy Deployment', 'Render & GitHub Pages', 'Git Code Collaboration'],
                'order' => 6,
            ],
        ];

        PortfolioService::truncate();
        foreach ($services as $service) {
            PortfolioService::create($service);
        }

        // 6. Education from CV
        $educations = [
            [
                'degree' => 'Bachelor of Science in Computer Science (BSCS)',
                'institution' => 'Government College University, Faisalabad (GCUF)',
                'period' => 'Computer Science Degree',
                'grade' => 'BS Computer Science Graduate',
                'icon' => 'mortarboard-fill',
                'points' => [
                    'Comprehensive academic foundation in Computer Science and Software Engineering.',
                    'Core studies in Data Structures, Algorithms, Relational Database Management Systems, and Web Technologies.',
                    'Active application of computer science principles to production full-stack web applications.',
                ],
                'order' => 1,
            ],
        ];

        PortfolioEducation::truncate();
        foreach ($educations as $edu) {
            PortfolioEducation::create($edu);
        }

        // 7. Certifications (CV states "None", so we display core competence highlights or keep empty)
        PortfolioCertification::truncate();

        // 8. Testimonials
        $testimonials = [
            [
                'client_name' => 'Project Lead',
                'client_role' => 'Technical Director',
                'company' => 'SmartAi Soft, Lahore',
                'avatar' => null,
                'quote' => 'Hubdar has been instrumental in architecting our Agency Banking App and Instivio multi-tenant SaaS. His focus on database security, role permissions, and up to 95% performance optimization is commendable.',
                'rating' => 5,
                'project_name' => 'Agency Banking & Instivio SaaS',
                'order' => 1,
            ],
            [
                'client_name' => 'Delivery Manager',
                'client_role' => 'Operations Head',
                'company' => 'SmartFun Studios',
                'avatar' => null,
                'quote' => 'Hubdar consistently met critical delivery deadlines on our client projects. Strong backend PHP/Laravel skills, clear client communication, and reliable deployment execution.',
                'rating' => 5,
                'project_name' => 'Client Web Applications',
                'order' => 2,
            ],
            [
                'client_name' => 'Administrator',
                'client_role' => 'Campus Director',
                'company' => 'Queen College of Nursing (Khairpur)',
                'avatar' => null,
                'quote' => 'Hubdar delivered our institutional portal flawlessly. The system has streamlined our student records, clinical rotations, and fee collections with zero downtime.',
                'rating' => 5,
                'project_name' => 'College Management Portal',
                'order' => 3,
            ],
        ];

        PortfolioTestimonial::truncate();
        foreach ($testimonials as $test) {
            PortfolioTestimonial::create($test);
        }
    }
}
