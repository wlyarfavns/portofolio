<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Link;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Support\ImageProcessor;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Profile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Willy Arif Avines',
                'handle' => 'willy.dev',
                'role' => 'Web/Apps Developer',
                'graduation_label' => '2023 — 2027',
                'avatar' => ImageProcessor::toWebp('profile/avatar.jpg', 400, 86),
                'summary' => "Hey there! I'm Willy — an Informatics Engineering student at Universitas Harkat Negeri (2023 batch, graduating in 2027) who genuinely enjoys turning ideas into clean, working web and mobile apps.\n\nMost of my hands-on time goes into Laravel, Flutter, Python, Flask, and Java. I've built an online ordering site for a local screen-printing shop (Crazyfans Tegal) for our PPM project, shipped real systems during my internship in Sleman — Marketplace, POS, Kajian locator, and a multi-role HRIS — plus apps like Simpul and Mbege with AI features baked in.\n\nWhen I'm not chasing bugs or slicing UI from Figma, you'll probably find me behind a camera or exploring new tech. Always down for an internship, junior dev role, or cool collab — let's build something great!",
                'city' => 'Tegal, Jawa Tengah, Indonesia',
                'email' => 'willyarifavines25@gmail.com',
                'phone' => '081997061759',
                'domain' => null,
                'whatsapp_url' => 'https://wa.me/6281997061759',
                'availability_status' => 'Open to work (Internship / Junior)',
                'is_available' => true,
                'verified' => true,
                'resume_pdf' => 'resume/cv-willy-arif-avines.pdf',
            ]
        );

        Experience::query()->delete();
        $experiences = [
            [
                'company' => 'IT Solution',
                'role' => 'Web Developer Intern (Laravel)',
                'kind' => 'internship',
                'period' => '2026 — Present',
                'started_at' => '2026-01-01',
                'ended_at' => null,
                'summary' => 'Sleman, Yogyakarta. Built multiple Laravel web applications including a Marketplace platform, Point of Sales (POS), Kajian System (schedule & nearest venue), and HRIS System.',
                'contribution' => 'Contributed to database schema design, feature development, and responsive Blade/Tailwind interfaces across marketplace, POS, kajian, and HRIS modules.',
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Blade', 'Tailwind CSS'],
                'is_current' => true,
                'sort_order' => 1,
            ],
            [
                'company' => 'Vistoria.Photo',
                'role' => 'Freelance Wedding Photographer',
                'kind' => 'freelance',
                'period' => '2026 — Present',
                'started_at' => '2026-01-01',
                'ended_at' => null,
                'summary' => 'Documenting wedding events, coordinating with clients and team to match visual concepts, directing poses, and curating high-quality photo assets for editing.',
                'contribution' => 'Managed end-to-end shooting workflow and selected final deliverables.',
                'tech' => ['Photography', 'Visual Direction'],
                'is_current' => true,
                'sort_order' => 2,
            ],
            [
                'company' => 'Brand Whatchout — Matahari Department Store',
                'role' => 'Sales Promotion Boy (SPB)',
                'kind' => 'parttime',
                'period' => '2025',
                'started_at' => '2025-01-01',
                'ended_at' => '2025-12-31',
                'summary' => 'Assisted customers with product selection, pricing information, and inquiries while coordinating with the store team for smooth service.',
                'contribution' => 'Delivered direct customer communication and store-floor support.',
                'tech' => ['Communication', 'Customer Service'],
                'is_current' => false,
                'sort_order' => 3,
            ],
            [
                'company' => 'Himpunan Mahasiswa Teknik Informatika (HMPTI)',
                'role' => 'Humas Internal',
                'kind' => 'organization',
                'period' => '2023 — 2025',
                'started_at' => '2023-09-01',
                'ended_at' => '2025-09-01',
                'summary' => 'Managed internal communication between members and board, collaborated on study-community events, and bridged internal coordination.',
                'contribution' => 'Maintained information flow and cross-division collaboration.',
                'tech' => ['Public Relations', 'Teamwork'],
                'is_current' => false,
                'sort_order' => 4,
            ],
            [
                'company' => 'UKM Rana 9 (Fotografi)',
                'role' => 'Humas Eksternal',
                'kind' => 'organization',
                'period' => '2023 — 2025',
                'started_at' => '2023-09-01',
                'ended_at' => '2025-09-01',
                'summary' => 'Built external partnerships across campus photography communities, served as official PIC for regional forums, and contributed as event documentation team.',
                'contribution' => 'Expanded external network and represented UKM Rana 9 in external events.',
                'tech' => ['External Relations', 'Documentation'],
                'is_current' => false,
                'sort_order' => 5,
            ],
        ];

        foreach ($experiences as $exp) {
            Experience::create($exp);
        }

        Education::query()->delete();
        Education::create([
            'institution' => 'Universitas Harkat Negeri',
            'degree' => 'Sarjana Terapan Teknik Informatika (D4)',
            'period' => 'September 2023 — 2027 (Expected)',
            'gpa' => '3.48 / 4.0',
            'notes' => 'Focused on Front-End Mobile & Web development, REST API integration, and AI-assisted applications.',
            'coursework' => [
                'Pemrograman Web',
                'Pemrograman Mobile',
                'Basis Data',
                'Big Data',
                'Computer Vision',
                'Pengujian Perangkat Lunak',
                'Rekayasa Perangkat Lunak',
                'Kecerdasan Buatan',
            ],
            'sort_order' => 1,
        ]);

        Project::updateOrCreate(
            ['slug' => 'crazyfans-umkm-profile'],
            [
                'title' => 'Crazyfans — UMKM Screen Printing Profile & Ordering',
                'kind' => 'pkm',
                'role' => 'Front-end Developer',
                'started_at' => '2025-09-01',
                'ended_at' => '2025-12-01',
                'summary' => 'Responsive company profile and digital catalog website built for Crazyfans (t-shirt screen-printing UMKM) connected dynamically to MySQL.',
                'problem' => 'Crazyfans previously relied on walk-in customers and word-of-mouth, making it hard for people outside the immediate area to browse services or place orders.',
                'solution' => 'Developed a responsive web catalog and connected the frontend structure cleanly to MySQL so services and pricing stay dynamic.',
                'impact' => null,
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Blade', 'Tailwind CSS'],
                'repo_url' => null,
                'demo_url' => null,
                'featured' => true,
                'sort_order' => 1,
                'is_published' => true,
            ]
        );

        Project::updateOrCreate(
            ['slug' => 'kajian-locator-laravel'],
            [
                'title' => 'Kajian Schedule & Nearest Venue System',
                'kind' => 'internship',
                'role' => 'Laravel Developer Intern',
                'started_at' => '2026-01-01',
                'ended_at' => null,
                'summary' => 'Laravel web application developed during internship at IT Solution (Sleman, Yogyakarta) to list kajian schedules and find the nearest venue from the user\'s position.',
                'problem' => 'Attendees struggled to find up-to-date kajian schedules and identify which nearby venues were closest to their current location.',
                'solution' => 'Implemented a structured schedule directory paired with geolocation/distance calculation to surface the nearest kajian locations cleanly.',
                'impact' => null,
                'tech' => ['Laravel', 'PHP', 'MySQL', 'Alpine.js', 'Tailwind CSS'],
                'repo_url' => null,
                'demo_url' => null,
                'featured' => true,
                'sort_order' => 2,
                'is_published' => true,
            ]
        );

        Project::updateOrCreate(
            ['slug' => 'simpul-wedding-planner'],
            [
                'title' => 'Simpul — Wedding Planner Mobile App',
                'kind' => 'course',
                'role' => 'Mobile Front-end Developer',
                'started_at' => '2025-05-01',
                'ended_at' => '2025-08-01',
                'summary' => 'Cross-platform wedding planning mobile app built with Flutter and GetX, integrated with FastAPI backend and Face Recognition verification.',
                'problem' => 'Needed a responsive mobile interface with secure user verification for wedding planning workflows.',
                'solution' => 'Built modular Flutter UI with GetX state management and connected REST APIs to FastAPI including Face Recognition verification.',
                'impact' => null,
                'tech' => ['Flutter', 'GetX', 'Figma', 'FastAPI', 'Face Recognition'],
                'repo_url' => null,
                'demo_url' => null,
                'featured' => false,
                'sort_order' => 3,
                'is_published' => true,
            ]
        );

        Project::updateOrCreate(
            ['slug' => 'mbege-nutrition-monitoring'],
            [
                'title' => 'Mbege — Pemantauan Program Makanan Bergizi',
                'kind' => 'course',
                'role' => 'Mobile Front-end Developer & AI Integrator',
                'started_at' => '2025-09-01',
                'ended_at' => '2025-12-01',
                'summary' => 'Interactive nutrition monitoring mobile app built with Flutter, integrating Flask REST APIs, NLP Chatbot, and YOLO Computer Vision for KTP/student card detection.',
                'problem' => 'Required an intuitive mobile interface capable of verifying identity cards automatically and assisting users via an AI chatbot.',
                'solution' => 'Sliced Figma UI into Flutter components, wired JWT-authenticated Flask APIs, integrated NLP chatbot, and connected YOLO object detection during registration.',
                'impact' => null,
                'tech' => ['Flutter', 'Figma', 'Flask', 'SQLAlchemy', 'YOLO', 'Chatbot NLP'],
                'repo_url' => null,
                'demo_url' => null,
                'featured' => false,
                'sort_order' => 4,
                'is_published' => true,
            ]
        );

        Project::updateOrCreate(
            ['slug' => 'kasir-pos-java'],
            [
                'title' => 'Kasir Point of Sales (POS)',
                'kind' => 'course',
                'role' => 'Front-end Developer',
                'started_at' => '2024-09-01',
                'ended_at' => '2024-12-01',
                'summary' => 'Desktop Point of Sales GUI application built in Java (Swing/JavaFX) with cart management, automatic change calculation, and real-time stock updates.',
                'problem' => 'Cashier operators needed an ergonomic desktop interface to speed up product lookup, cart calculation, and stock updates.',
                'solution' => 'Designed an intuitive Java GUI connected to a local database for real-time catalog, pricing, and inventory updates.',
                'impact' => null,
                'tech' => ['Java', 'Java Swing', 'JavaFX', 'SQL'],
                'repo_url' => null,
                'demo_url' => null,
                'featured' => false,
                'sort_order' => 5,
                'is_published' => true,
            ]
        );

        Project::updateOrCreate(
            ['slug' => 'siber-game-3d'],
            [
                'title' => 'Siber Game — 3D Time-Trial Racing',
                'kind' => 'course',
                'role' => 'Game Developer',
                'started_at' => '2024-05-01',
                'ended_at' => '2024-08-01',
                'summary' => '3D time-trial car racing game built with Unity and C#, featuring vehicle physics, collision detection, level progression, UI, and audio integration.',
                'problem' => 'Designed an interactive 3D racing loop with responsive controls and smooth frame pacing.',
                'solution' => 'Implemented C# vehicle movement, collision handling, 3D assets, HUD UI, and performance optimization in Unity.',
                'impact' => null,
                'tech' => ['Unity', 'C#', '3D Game'],
                'repo_url' => null,
                'demo_url' => null,
                'featured' => false,
                'sort_order' => 6,
                'is_published' => true,
            ]
        );

        Skill::query()->delete();
        $skills = [
            ['name' => 'Flutter & Dart', 'group' => 'Frontend', 'status' => 'Used in project', 'sort_order' => 1],
            ['name' => 'Laravel & Blade', 'group' => 'Frontend', 'status' => 'Used in project', 'sort_order' => 2],
            ['name' => 'Tailwind CSS', 'group' => 'Frontend', 'status' => 'Used in project', 'sort_order' => 3],
            ['name' => 'JavaScript & Alpine.js', 'group' => 'Frontend', 'status' => 'Used in project', 'sort_order' => 4],
            ['name' => 'Laravel & PHP', 'group' => 'Backend', 'status' => 'Used in project', 'sort_order' => 1],
            ['name' => 'Python & Flask', 'group' => 'Backend', 'status' => 'Used in project', 'sort_order' => 2],
            ['name' => 'Java', 'group' => 'Backend', 'status' => 'Used in project', 'sort_order' => 3],
            ['name' => 'FastAPI & REST API', 'group' => 'Backend', 'status' => 'Used in project', 'sort_order' => 4],
            ['name' => 'AI Integration (YOLO, NLP)', 'group' => 'Backend', 'status' => 'Used in project', 'sort_order' => 5],
            ['name' => 'MySQL', 'group' => 'Database', 'status' => 'Used in project', 'sort_order' => 1],
            ['name' => 'MongoDB', 'group' => 'Database', 'status' => 'Used in project', 'sort_order' => 2],
            ['name' => 'SQLite & SQLAlchemy', 'group' => 'Database', 'status' => 'Used in project', 'sort_order' => 3],
            ['name' => 'Git & GitHub', 'group' => 'Tools', 'status' => 'Used in project', 'sort_order' => 1],
            ['name' => 'Figma & Vercel', 'group' => 'Tools', 'status' => 'Used in project', 'sort_order' => 2],
            ['name' => 'Unity (C#)', 'group' => 'Tools', 'status' => 'Used in project', 'sort_order' => 3],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name'], 'group' => $skill['group']],
                $skill
            );
        }

        Certificate::where('slug', 'like', 'placeholder-%')->delete();

        $certificates = [
            [
                'slug' => 'huawei-cloud-advanced',
                'title' => 'Cloud Advanced: Architecture and Technologies',
                'issuer' => 'Huawei ICT Academy',
                'category' => 'cloud',
                'issue_date' => '2025-11-21',
                'credential_id' => 'EBG20251121000175',
                'image' => 'certificates/huawei-cloud-advanced.png',
                'skills' => ['Cloud Architecture', 'Cloud Computing'],
                'description' => 'Completed study and exam for Huawei ICT Academy Cloud Advanced: Architecture and Technologies.',
                'featured' => true,
            ],
            [
                'slug' => 'huawei-hcia-big-data-v35',
                'title' => 'HCIA-Big Data V3.5 Course',
                'issuer' => 'Huawei ICT Academy',
                'category' => 'ai',
                'issue_date' => '2025-11-20',
                'credential_id' => 'EBG20251120000121',
                'image' => 'certificates/huawei-hcia-big-data-v35.png',
                'skills' => ['Big Data', 'HCIA'],
                'description' => 'Completed study and exam for HCIA-Big Data V3.5 Course at Huawei ICT Academy.',
                'featured' => true,
            ],
            [
                'slug' => 'huawei-overview-of-ai',
                'title' => 'Overview of AI',
                'issuer' => 'Huawei Talent',
                'category' => 'ai',
                'issue_date' => '2025-05-24',
                'credential_id' => 'ICT20250524052623',
                'image' => 'certificates/huawei-overview-of-ai.png',
                'skills' => ['Artificial Intelligence', 'ML Basics'],
                'description' => 'Completed study and exam for Overview of AI at Huawei Talent.',
                'featured' => true,
            ],
            [
                'slug' => 'huawei-ai-basic-overview-cra',
                'title' => 'AI Basic: Overview of AI (CRA Training Program)',
                'issuer' => 'Huawei Talent',
                'category' => 'ai',
                'issue_date' => '2025-05-24',
                'credential_id' => 'ICTCRA20250524050088',
                'image' => 'certificates/huawei-ai-basic-overview-cra.png',
                'skills' => ['Artificial Intelligence', 'CRA'],
                'description' => 'Completed study and exam for AI Basic: Overview of AI (CRA Training Program) at Huawei Talent.',
                'featured' => false,
            ],
            [
                'slug' => 'huawei-data-management-analysis',
                'title' => 'Data Management and Analysis (CRA Training Program)',
                'issuer' => 'Huawei ICT Academy',
                'category' => 'ai',
                'issue_date' => '2025-06-23',
                'credential_id' => 'ICTCRA20250623000058',
                'image' => 'certificates/huawei-data-management-analysis.png',
                'skills' => ['Data Management', 'Data Analysis'],
                'description' => 'Completed study and exam for Data Management and Analysis (CRA Training Program).',
                'featured' => false,
            ],
            [
                'slug' => 'huawei-computer-network',
                'title' => 'Computer Network',
                'issuer' => 'Huawei Talent',
                'category' => 'cloud',
                'issue_date' => '2025-05-24',
                'credential_id' => 'ICT20250524000254',
                'image' => 'certificates/huawei-computer-network.png',
                'skills' => ['Computer Network', 'Networking'],
                'description' => 'Completed study and exam for Computer Network at Huawei Talent.',
                'featured' => false,
            ],
            [
                'slug' => 'huawei-computer-networks-cra',
                'title' => 'Computer Networks (CRA Training Program)',
                'issuer' => 'Huawei Talent',
                'category' => 'cloud',
                'issue_date' => '2025-05-24',
                'credential_id' => 'ICTCRA20250524000254',
                'image' => 'certificates/huawei-computer-networks-cra.png',
                'skills' => ['Computer Networks', 'CRA'],
                'description' => 'Completed study and exam for Computer Networks (CRA Training Program).',
                'featured' => false,
            ],
            [
                'slug' => 'huawei-algorithm-program-design',
                'title' => 'Algorithm and Program Design',
                'issuer' => 'Huawei Talent Online',
                'category' => 'other',
                'issue_date' => '2024-07-26',
                'credential_id' => 'ICT20240726000239',
                'image' => 'certificates/huawei-algorithm-program-design.png',
                'skills' => ['Algorithms', 'Program Design'],
                'description' => 'Completed course assessment for Algorithm and Program Design at Huawei Talent Online.',
                'featured' => false,
            ],
            [
                'slug' => 'huawei-python-programming-basics',
                'title' => 'Python Programming Basics',
                'issuer' => 'Huawei Talent Online',
                'category' => 'other',
                'issue_date' => '2024-07-26',
                'credential_id' => 'ICT20240726000239',
                'image' => 'certificates/huawei-python-programming-basics.png',
                'skills' => ['Python', 'Programming'],
                'description' => 'Completed course assessment for Python Programming Basics at Huawei Talent Online.',
                'featured' => false,
            ],
            [
                'slug' => 'huawei-hcie-big-data-mining',
                'title' => 'HCIE-Big Data-Data Mining',
                'issuer' => 'Huawei Talent Online',
                'category' => 'ai',
                'issue_date' => '2024-06-13',
                'credential_id' => 'EBG20240613000227',
                'image' => 'certificates/huawei-hcie-big-data-mining.png',
                'skills' => ['Big Data', 'Data Mining'],
                'description' => 'Completed online course assessment for HCIE-Big Data-Data Mining.',
                'featured' => false,
            ],
            [
                'slug' => 'hmpti-workshop-mobile-2025',
                'title' => 'National IT Workshop "Mobile Development" (INVOFEST 2025)',
                'issuer' => 'HMPTI Universitas Harkat Negeri',
                'category' => 'mobile',
                'issue_date' => '2025-11-25',
                'credential_id' => '651.25/HMPTI.KMUHN/XI/2025',
                'image' => 'certificates/hmpti-workshop-mobile-2025.jpg',
                'skills' => ['Mobile Development', 'Workshop'],
                'description' => 'Participant in National IT Workshop "Mobile Development" at Informatics Vocational Festival (INVOFEST) 2025.',
                'featured' => false,
            ],
            [
                'slug' => 'hmpti-panitia-invofest-2025',
                'title' => 'Panitia Divisi Perlengkapan — INVOFEST 2025',
                'issuer' => 'HMPTI Universitas Harkat Negeri',
                'category' => 'organization',
                'issue_date' => '2025-11-27',
                'credential_id' => '882.25/HMPTI.KMUHN/XI/2025',
                'image' => 'certificates/hmpti-panitia-invofest-2025.jpg',
                'skills' => ['Event Operations', 'Teamwork'],
                'description' => 'Organizing committee (Equipment Division) for Informatics Vocational Festival (INVOFEST) 2025.',
                'featured' => false,
            ],
            [
                'slug' => 'hmpti-seminar-invofest-2025',
                'title' => 'Seminar Nasional Informatics Vocational Festival (INVOFEST) 2025',
                'issuer' => 'HMPTI Universitas Harkat Negeri',
                'category' => 'other',
                'issue_date' => '2025-11-27',
                'credential_id' => '832.25/HMPTI.KMUHN/XI/2025',
                'image' => 'certificates/hmpti-seminar-invofest-2025.jpg',
                'skills' => ['IT Seminar', 'Informatics'],
                'description' => 'Participant in National Seminar at INVOFEST 2025, Universitas Harkat Negeri.',
                'featured' => false,
            ],
            [
                'slug' => 'himaprodi-ti-2025-2026',
                'title' => 'Koor. Divisi Humas Internal Himaprodi D4 Teknik Informatika (2025/2026)',
                'issuer' => 'Universitas Harkat Negeri',
                'category' => 'organization',
                'issue_date' => '2025-02-18',
                'credential_id' => '381.22/PENGMHS.HN/III/2026',
                'image' => 'certificates/himaprodi-ti-2025-2026.png',
                'pdf' => 'certificates/pdfs/himaprodi-ti-2025-2026.pdf',
                'skills' => ['Leadership', 'Public Relations'],
                'description' => 'Award of appreciation as Coordinator of Internal Public Relations Division, Himaprodi D4 Teknik Informatika (2025/2026).',
                'featured' => false,
            ],
            [
                'slug' => 'ukm-rana9-2025-2026',
                'title' => 'Koor Humas Eksternal UKM Rana 9 (2025/2026)',
                'issuer' => 'Universitas Harkat Negeri',
                'category' => 'organization',
                'issue_date' => '2025-02-18',
                'credential_id' => '640.22/PENGMHS.HN/III/2026',
                'image' => 'certificates/ukm-rana9-2025-2026.png',
                'pdf' => 'certificates/pdfs/ukm-rana9-2025-2026.pdf',
                'skills' => ['Leadership', 'External Relations'],
                'description' => 'Award of appreciation as Coordinator of External Public Relations, UKM Rana 9 (2025/2026).',
                'featured' => false,
            ],
            [
                'slug' => 'ormawa-hmpti-2024',
                'title' => 'Divisi Humas Internal HIMAPRODI Teknik Informatika (2024/2025)',
                'issuer' => 'Politeknik Harapan Bersama',
                'category' => 'organization',
                'issue_date' => '2025-02-18',
                'credential_id' => '293.23/WD3.PHB/II/2025',
                'image' => 'certificates/ormawa-hmpti-2024.png',
                'pdf' => 'certificates/pdfs/ormawa-hmpti-2024.pdf',
                'skills' => ['Public Relations', 'HMPTI'],
                'description' => 'Award of appreciation for contribution in Internal Public Relations Division of HIMAPRODI Teknik Informatika (2024/2025).',
                'featured' => false,
            ],
            [
                'slug' => 'ormawa-rana9-2024',
                'title' => 'Humas Unit Kegiatan Mahasiswa Rana 9 (2024/2025)',
                'issuer' => 'Politeknik Harapan Bersama',
                'category' => 'organization',
                'issue_date' => '2025-02-18',
                'credential_id' => '339.23/WD3.PHB/II/2025',
                'image' => 'certificates/ormawa-rana9-2024.png',
                'pdf' => 'certificates/pdfs/ormawa-rana9-2024.pdf',
                'skills' => ['Public Relations', 'UKM Rana 9'],
                'description' => 'Award of appreciation for contribution in Public Relations of UKM Rana 9 (2024/2025).',
                'featured' => false,
            ],
            [
                'slug' => 'rana9-panitia-ranafest-2024',
                'title' => 'Panitia Pameran Akbar RanaFest VOL.II 2024',
                'issuer' => 'UKM Rana 9 Politeknik Harapan Bersama',
                'category' => 'organization',
                'issue_date' => '2024-12-07',
                'credential_id' => '042.23/UKM.RANA9.KMPHB/XII/2024',
                'image' => 'certificates/rana9-panitia-ranafest-2024.jpg',
                'skills' => ['Event Committee', 'Photography'],
                'description' => 'Organizing committee for RanaFest VOL.II 2024 Grand Exhibition at Trasa Coworking Space.',
                'featured' => false,
            ],
            [
                'slug' => 'lomba-fotografi-vocreation-2024',
                'title' => 'Peserta Lomba Fotografi — Kompetisi Vocreation 2024 Tingkat Nasional',
                'issuer' => 'Pelita Indonesia',
                'category' => 'other',
                'issue_date' => '2024-11-02',
                'credential_id' => '030/Ext-Pelita/Vocreation/XI/2024',
                'image' => 'certificates/lomba-fotografi-vocreation-2024.png',
                'pdf' => 'certificates/pdfs/lomba-fotografi-vocreation-2024.pdf',
                'skills' => ['Photography', 'National Competition'],
                'description' => 'National-level Photography Competition participant at Vocreation Pelita Annual Talent Competition 2024.',
                'featured' => false,
            ],
            [
                'slug' => 'rana9-panitia-mental-heart-2024',
                'title' => 'Panitia Pameran Diksar "MENTAL HEART" 2024',
                'issuer' => 'UKM Rana 9 Politeknik Harapan Bersama',
                'category' => 'organization',
                'issue_date' => '2024-08-18',
                'credential_id' => '012.23/UKM.RANA9.KMPHB/VIII/2024',
                'image' => 'certificates/rana9-panitia-mental-heart-2024.png',
                'skills' => ['Committee', 'Exhibition'],
                'description' => 'Organizing committee for "MENTAL HEART" exhibition by UKM Rana 9.',
                'featured' => false,
            ],
            [
                'slug' => 'seminar-engineering-tefa-2024',
                'title' => 'Seminar Engineering: Peranan Sistem dan Implementasi TEFA Menuju Era Society 5.0',
                'issuer' => 'HMP D3 Teknik Mesin Politeknik Harapan Bersama',
                'category' => 'other',
                'issue_date' => '2024-07-30',
                'credential_id' => '03/HMP.T.MESIN.KMPHB/VII/2024',
                'image' => 'certificates/seminar-engineering-tefa-2024.png',
                'pdf' => 'certificates/pdfs/seminar-engineering-tefa-2024.pdf',
                'skills' => ['Engineering', 'Society 5.0'],
                'description' => 'Participant in Engineering Seminar on TEFA system implementation towards Society 5.0.',
                'featured' => false,
            ],
            [
                'slug' => 'silogy-expo-uiux-2024',
                'title' => 'Peserta UI/UX — Silogy Expo National Competition 2024',
                'issuer' => 'Silogy Expo (Sponsored by DomaiNesia)',
                'category' => 'web',
                'issue_date' => '2024-07-27',
                'credential_id' => null,
                'image' => 'certificates/silogy-expo-uiux-2024.png',
                'pdf' => 'certificates/pdfs/silogy-expo-uiux-2024.pdf',
                'skills' => ['UI/UX Design', 'Web Design'],
                'description' => 'UI/UX participant in Silogy Expo National Competition themed "Teknologi & Sistem Informasi".',
                'featured' => false,
            ],
            [
                'slug' => 'seminar-dunia-kerja-2024',
                'title' => 'Seminar: Persiapan Diri untuk Memasuki Dunia Kerja',
                'issuer' => 'Politeknik Harapan Bersama',
                'category' => 'other',
                'issue_date' => '2024-05-27',
                'credential_id' => '0147.23/WD3.PHB/V/2024',
                'image' => 'certificates/seminar-dunia-kerja-2024.png',
                'pdf' => 'certificates/pdfs/seminar-dunia-kerja-2024.pdf',
                'skills' => ['Career Readiness'],
                'description' => 'Participant in career preparation seminar hosted by Student Affairs of Politeknik Harapan Bersama.',
                'featured' => false,
            ],
            [
                'slug' => 'bssn-kesadaran-keamanan-siber',
                'title' => 'Survei Kesadaran Keamanan Siber — Predikat Sangat Baik (97.5)',
                'issuer' => 'Badan Siber dan Sandi Negara (BSSN)',
                'category' => 'cloud',
                'issue_date' => '2024-01-15',
                'credential_id' => null,
                'image' => 'certificates/bssn-kesadaran-keamanan-siber.png',
                'pdf' => 'certificates/pdfs/bssn-kesadaran-keamanan-siber.pdf',
                'skills' => ['Cybersecurity', 'Security Awareness'],
                'description' => 'Achieved "Sangat Baik" (97.5/100) in BSSN Cybersecurity Awareness Survey (Technical 95, Social 100).',
                'featured' => false,
            ],
            [
                'slug' => 'it-talkshow-invofest-2023',
                'title' => 'IT Talkshow: Navigasi Karir di Era Digital (INVOFEST 2023)',
                'issuer' => 'HMPTI Politeknik Harapan Bersama',
                'category' => 'other',
                'issue_date' => '2023-10-23',
                'credential_id' => '791.23/HMPTI.KMPHB/X/2023',
                'image' => 'certificates/it-talkshow-invofest-2023.png',
                'pdf' => 'certificates/pdfs/it-talkshow-invofest-2023.pdf',
                'skills' => ['IT Career', 'Talkshow'],
                'description' => 'Participant in IT Talkshow "Navigasi Karir di Era Digital" at INVOFEST 2023.',
                'featured' => false,
            ],
            [
                'slug' => 'pkkmb-phb-2023',
                'title' => 'Pengenalan Kehidupan Kampus Mahasiswa Baru (PKKMB) 2023',
                'issuer' => 'Politeknik Harapan Bersama',
                'category' => 'other',
                'issue_date' => '2023-09-12',
                'credential_id' => '1206.23/PHB/IX/2023',
                'image' => 'certificates/pkkmb-phb-2023.png',
                'pdf' => 'certificates/pdfs/pkkmb-phb-2023.pdf',
                'skills' => ['Campus Orientation'],
                'description' => 'Completed PKKMB 2023 student orientation program (8 hours 10 minutes).',
                'featured' => false,
            ],
        ];

        foreach ($certificates as $cert) {
            $webpPath = ImageProcessor::toWebp($cert['image'], 1400, 84);

            Certificate::updateOrCreate(
                ['slug' => $cert['slug']],
                array_merge($cert, [
                    'image' => $webpPath,
                    'is_published' => true,
                ])
            );
        }

        Post::query()->delete();

        $posts = [
            [
                'slug' => 'web-profile-pemesanan-online-crazyfans-tegal',
                'title' => 'Web Profile & Pemesanan Online — UMKM Crazyfans Tegal',
                'excerpt' => 'Proyek PPM semester 5 membantu UMKM sablon kaos Crazyfans Tegal memiliki katalog digital dan fitur pemesanan online langsung lewat web.',
                'tag' => 'PPM',
                'reading_time' => 4,
                'published_at' => now()->subDays(25),
                'body' => <<<'MD'
## Latar Belakang

Pada kegiatan **PPM (Pengabdian Pada Masyarakat) semester 5**, saya bersama tim membuat website profile untuk **Crazyfans Tegal**, sebuah UMKM jasa sablon kaos. Sebelumnya, calon pelanggan harus datang langsung ke toko atau bertanya satu per satu lewat chat untuk melihat layanan dan melakukan pemesanan.

## Fitur Utama

- **Profil & katalog layanan** yang responsif sehingga mudah diakses dari HP maupun desktop.
- **Pemesanan online lewat web** agar pelanggan di luar area atau yang tidak sempat datang langsung tetap bisa melakukan order secara terstruktur.
- **Pengelolaan data dinamis** berbasis Laravel dan MySQL.

## Stack Teknologi

- Laravel & PHP
- MySQL
- Blade & Tailwind CSS

## Pelajaran Utama

Mengerjakan proyek langsung untuk UMKM membuat saya lebih memahami pentingnya alur yang sederhana dan jelas bagi pengguna non-teknis—mulai dari melihat pilihan sablon hingga mengirim pesanan.
MD,
            ],
            [
                'slug' => 'web-marketplace-laravel',
                'title' => 'Web Marketplace — Pengalaman Membangun Katalog & Transaksi',
                'excerpt' => 'Catatan pengembangan web marketplace saat magang di IT Solution: pengelolaan katalog produk, pencarian, dan alur transaksi.',
                'tag' => 'Internship',
                'reading_time' => 4,
                'published_at' => now()->subDays(18),
                'body' => <<<'MD'
## Tentang Proyek

**Web Marketplace** merupakan salah satu sistem web yang saya kerjakan selama magang di **IT Solution (Sleman, Yogyakarta)**. Fokus utamanya adalah menyediakan platform jual beli online dengan struktur katalog produk dan alur transaksi yang rapi.

## Bagian yang Dikerjakan

- **Katalog & detail produk** dengan tampilan responsif agar nyaman dilihat di desktop maupun mobile.
- **Pencarian & filter** untuk memudahkan pengguna menemukan produk yang dibutuhkan.
- **Alur keranjang & transaksi** yang terhubung langsung dengan database relasional.

## Stack Teknologi

- Laravel & PHP
- MySQL
- Blade & Tailwind CSS

## Pelajaran Utama

Di proyek marketplace, konsistensi data antara harga, jumlah stok, dan status transaksi sangat krusial. Merancang relasi tabel yang bersih sejak awal sangat membantu saat fitur berkembang.
MD,
            ],
            [
                'slug' => 'sistem-pos-web-laravel',
                'title' => 'Point of Sales (POS) — Sistem Kasir Berbasis Web',
                'excerpt' => 'Catatan membangun aplikasi kasir (POS) berbasis web saat magang untuk mempercepat pencatatan transaksi dan pembaruan stok.',
                'tag' => 'Internship',
                'reading_time' => 4,
                'published_at' => now()->subDays(12),
                'body' => <<<'MD'
## Tentang Proyek

Selain marketplace, saya juga membangun sistem **Point of Sales (POS)** berbasis web selama magang di **IT Solution**. Sistem ini dirancang untuk membantu operator kasir mencatat penjualan harian dengan cepat dan akurat.

## Fitur Utama

- **Antarmuka kasir yang ringan** dan fokus pada kecepatan input transaksi.
- **Keranjang belanja & hitung otomatis** untuk total harga, diskon, dan kembalian.
- **Manajemen produk & stok** yang langsung terhubung ke database sehingga ketersediaan barang selalu terbarui.
- **Riwayat transaksi** untuk memudahkan rekap penjualan.

## Stack Teknologi

- Laravel & PHP
- MySQL
- Blade, Alpine.js & Tailwind CSS

## Pelajaran Utama

Untuk aplikasi kasir, antarmuka yang minim klik dan responsif sangat menentukan kenyamanan pengguna. Penanganan validasi stok sebelum transaksi disimpan juga penting agar tidak terjadi selisih data.
MD,
            ],
            [
                'slug' => 'sistem-kajian-lokasi-terdekat-laravel',
                'title' => 'Kajian System — Jadwal & Pencari Lokasi Kajian Terdekat',
                'excerpt' => 'Membangun sistem informasi kajian berbasis Laravel dengan fitur jadwal dan pencarian tempat kajian terdekat dari posisi pengguna.',
                'tag' => 'Internship',
                'reading_time' => 4,
                'published_at' => now()->subDays(7),
                'body' => <<<'MD'
## Tentang Proyek

**Kajian System** adalah aplikasi web berbasis Laravel yang saya kerjakan saat magang di **IT Solution (Sleman, Yogyakarta)**. Tujuannya membantu pengguna melihat jadwal kajian terbaru sekaligus menemukan lokasi kajian terdekat dari posisi mereka.

## Fitur Utama

- **Daftar jadwal kajian** yang terstruktur dan mudah dibaca di layar ponsel.
- **Pencarian lokasi terdekat** berdasarkan koordinat pengguna dan lokasi tempat kajian.
- **Manajemen jadwal & lokasi** dari sisi admin.

## Contoh Perhitungan Jarak (Haversine)

Untuk mengurutkan lokasi kajian dari yang paling dekat, jarak dihitung menggunakan formula Haversine:

```php
$distance = 6371 * acos(
    cos(deg2rad($userLat))
    * cos(deg2rad($venueLat))
    * cos(deg2rad($venueLng) - deg2rad($userLng))
    + sin(deg2rad($userLat)) * sin(deg2rad($venueLat))
);
```

## Pelajaran Utama

Perlu selalu menyiapkan *fallback* tampilan yang tetap berguna ketika pengguna belum atau menolak memberikan izin lokasi di browser.
MD,
            ],
            [
                'slug' => 'sistem-hris-web-laravel',
                'title' => 'HRIS System — Platform Web & Mobile dengan Absensi Geolocation',
                'excerpt' => 'Sistem HRIS dua platform (web 6 role & mobile 1 role karyawan) dengan pengaturan radius geolocation untuk absensi, pengajuan cuti, dan reimbursement.',
                'tag' => 'Internship',
                'reading_time' => 5,
                'published_at' => now()->subDays(2),
                'body' => <<<'MD'
## Tentang Proyek

**HRIS (Human Resource Information System)** adalah proyek yang saya kerjakan selama magang di **IT Solution (Sleman, Yogyakarta)**. Sistem ini dibangun dalam **dua platform** yang saling terhubung, yaitu **Web** dan **Mobile**, untuk memudahkan pengelolaan data karyawan, absensi, hingga pengajuan administrasi harian.

## Versi Web (6 Role)

Sisi web digunakan oleh **6 role** berbeda seperti **HR**, **Finance**, **Supervisor**, dan role operasional lainnya sesuai kebutuhan hak akses masing-masing. Beberapa fokus utamanya:

- **Manajemen data karyawan & hak akses** berdasarkan masing-masing role.
- **Pengaturan geolocation & radius absensi** untuk menentukan titik lokasi kantor serta batas jarak absensi karyawan.
- **Pemantauan kehadiran dan rekap administrasi** agar tim HR, Finance, dan Supervisor mudah melakukan pengecekan dan persetujuan pengajuan.

## Versi Mobile (1 Role: Karyawan)

Sisi mobile dibuat khusus untuk **1 role**, yaitu **Karyawan**, agar aktivitas harian bisa dilakukan langsung dari ponsel:

- **Absensi berbasis geolocation** yang divalidasi mengikuti titik lokasi dan jarak radius absensi yang diatur dari panel web.
- **Pengajuan mandiri** seperti *reimbursement*, cuti, dan pengajuan kebutuhan karyawan lainnya secara terstruktur.

## Stack Teknologi

- **Web & Backend API**: Laravel, PHP, MySQL, Blade & Tailwind CSS
- **Mobile & Integrasi**: Aplikasi mobile karyawan yang terhubung ke backend melalui REST API serta validasi koordinat geolocation

## Pelajaran Utama

Membangun satu ekosistem HRIS yang mencakup web multi-role dan aplikasi mobile karyawan mengajarkan pentingnya konsistensi aturan bisnis di backend—terutama soal pembagian hak akses (RBAC), validasi jarak geolocation, dan sinkronisasi status pengajuan antara karyawan dan tim penyetuju.
MD,
            ],
        ];

        $posts[] = [
            'slug' => 'simpul-wedding-planner-flutter',
            'title' => 'Simpul — Aplikasi Mobile Wedding Planner dengan Face Recognition',
            'excerpt' => 'Pengembangan antarmuka mobile perencanaan pernikahan menggunakan Flutter, GetX, FastAPI, dan verifikasi Face Recognition.',
            'tag' => 'Mobile',
            'reading_time' => 4,
            'published_at' => now()->subDays(30),
            'body' => <<<'MD'
## Tentang Proyek

**Simpul** adalah aplikasi mobile perencanaan pernikahan yang saya kerjakan sebagai **Mobile Front-end Developer**. Aplikasi ini membantu pengguna merencanakan kebutuhan pernikahan dengan antarmuka yang rapi sekaligus dilengkapi lapisan verifikasi keamanan.

## Bagian yang Dikerjakan

- **Pengembangan UI mobile** menggunakan **Flutter** dengan arsitektur *state management* **GetX**.
- **Integrasi backend FastAPI** untuk menghubungkan tampilan frontend dengan data dan layanan aplikasi.
- **Fitur Face Recognition** untuk keperluan verifikasi dan keamanan akun pengguna.

## Stack Teknologi

- Flutter & Dart (GetX)
- Figma
- FastAPI
- Face Recognition

## Pelajaran Utama

Menggabungkan alur UI perencanaan yang cukup kompleks dengan fitur verifikasi wajah membuat saya terbiasa mengelola state, validasi respons API, serta menangani kondisi error secara jelas di sisi mobile.
MD,
        ];

        $posts[] = [
            'slug' => 'mbege-pemantauan-makanan-bergizi',
            'title' => 'Mbege — Aplikasi Pemantauan Makanan Bergizi dengan YOLO & Chatbot NLP',
            'excerpt' => 'Slicing desain Figma ke Flutter dan integrasi REST API Flask dengan deteksi KTP/Kartu Pelajar (YOLO) serta chatbot NLP.',
            'tag' => 'Mobile & AI',
            'reading_time' => 4,
            'published_at' => now()->subDays(28),
            'body' => <<<'MD'
## Tentang Proyek

**Mbege (Pemantauan Program Makanan Bergizi)** adalah proyek aplikasi mobile di mana saya berperan sebagai **Mobile Front-end Developer & AI Integrator**. Fokusnya adalah menghadirkan antarmuka pemantauan gizi yang interaktif sekaligus terhubung dengan layanan AI.

## Bagian yang Dikerjakan

- **Slicing desain UI/UX dari Figma** menjadi komponen **Flutter** yang responsif dan interaktif dengan *state management*.
- **Integrasi REST API Flask** (dengan **SQLAlchemy** dan **Flask-JWT-Extended**) untuk autentikasi dan pertukaran data.
- **Integrasi Chatbot NLP** untuk membantu menjawab pertanyaan pengguna langsung dari dalam aplikasi.
- **Integrasi model Computer Vision (YOLO)** untuk memproses deteksi **KTP atau Kartu Pelajar** saat proses registrasi akun.

## Stack Teknologi

- Flutter & Figma
- Flask, SQLAlchemy, Flask-JWT-Extended
- YOLO (Computer Vision) & Chatbot NLP

## Pelajaran Utama

Proyek ini memberi pengalaman langsung menghubungkan aplikasi mobile dengan beberapa layanan AI sekaligus—mulai dari pengiriman file gambar untuk deteksi objek hingga menyajikan respons chatbot secara nyaman di antarmuka pengguna.
MD,
        ];

        foreach ($posts as $post) {
            Post::create(array_merge($post, ['is_published' => true]));
        }

        Link::query()->delete();

        $links = [
            ['label' => 'github', 'url' => 'https://github.com/wlyarfavns', 'group' => 'primary', 'handle' => '@wlyarfavns', 'sort_order' => 1],
            ['label' => 'instagram', 'url' => 'https://www.instagram.com/willyarfavns/', 'group' => 'primary', 'handle' => '@willyarfavns', 'sort_order' => 2],
            ['label' => 'portfolio', 'url' => '/', 'group' => 'primary', 'handle' => 'willy.dev', 'sort_order' => 3],
            ['label' => 'resume', 'url' => '/resume', 'group' => 'primary', 'handle' => 'pdf', 'sort_order' => 4],
            ['label' => 'threads', 'url' => 'https://www.threads.com/@willyarfavns', 'group' => 'secondary', 'handle' => null, 'sort_order' => 5],
            ['label' => 'youtube', 'url' => 'https://youtube.com/@placeholder', 'group' => 'secondary', 'handle' => null, 'sort_order' => 6],
            ['label' => 'mail', 'url' => 'mailto:willyarifavines25@gmail.com', 'group' => 'secondary', 'handle' => null, 'sort_order' => 7],
            ['label' => 'whatsapp', 'url' => 'https://wa.me/6281997061759', 'group' => 'secondary', 'handle' => null, 'sort_order' => 8],
        ];

        foreach ($links as $link) {
            Link::updateOrCreate(
                ['label' => $link['label'], 'group' => $link['group']],
                $link
            );
        }
    }
}
