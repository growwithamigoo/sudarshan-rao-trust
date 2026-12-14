<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\Initiative;
use App\Models\PageSection;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin User
        User::updateOrCreate(
            ['email' => 'admin@sudarshanraotrust.org'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Global Site Settings
        $settings = [
            // General
            ['key' => 'trust_name', 'value' => 'Sudarshan Rao Charitable Trust', 'group' => 'general', 'type' => 'text'],
            ['key' => 'trust_tagline', 'value' => 'Transforming lives, building communities', 'group' => 'general', 'type' => 'text'],
            ['key' => 'reg_no', 'value' => '28/2026', 'group' => 'general', 'type' => 'text'],
            ['key' => 'csr_no', 'value' => 'CSR00112699', 'group' => 'general', 'type' => 'text'],
            ['key' => 'pan_no', 'value' => 'ABOTS4126L', 'group' => 'general', 'type' => 'text'],
            ['key' => 'it_exemption', 'value' => 'u/s 332(8) & 354(4) of Income Tax Act (80G Tax Exemption Available)', 'group' => 'general', 'type' => 'text'],
            ['key' => 'footer_about', 'value' => 'Empowering communities, transforming lives, and building a future rooted in compassion, dignity, and equal opportunity for all.', 'group' => 'general', 'type' => 'textarea'],
            
            // Contact
            ['key' => 'primary_phone', 'value' => '+91 9390945695', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'secondary_phone', 'value' => '+91 7674827259', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'primary_email', 'value' => 'info@sudarshanraotrust.org', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'volunteer_email', 'value' => 'volunteer@sudarshanraotrust.org', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'address_line1', 'value' => 'G5 Eden Amsri Square (Adjacent to Apollo Hospital)', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'address_line2', 'value' => "Sangeeth Circle, St. John's Road, Secunderabad - 500003, Telangana, India", 'group' => 'contact', 'type' => 'text'],
            ['key' => 'office_hours', 'value' => 'Mon - Sat, 9:00 AM - 6:00 PM', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'whatsapp_number', 'value' => '919390945695', 'group' => 'contact', 'type' => 'text'],
            ['key' => 'google_map_embed', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.0!2d78.5!3d17.44!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTfCsDI2JzI0LjAiTiA3OMKwMzAnMDAuMCJF!5e0!3m2!1sen!2sin!4v1', 'group' => 'contact', 'type' => 'textarea'],

            // Social links
            ['key' => 'facebook_url', 'value' => 'https://facebook.com', 'group' => 'social', 'type' => 'text'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com', 'group' => 'social', 'type' => 'text'],
            ['key' => 'twitter_url', 'value' => 'https://twitter.com', 'group' => 'social', 'type' => 'text'],
            ['key' => 'linkedin_url', 'value' => 'https://linkedin.com', 'group' => 'social', 'type' => 'text'],
            ['key' => 'youtube_url', 'value' => 'https://youtube.com', 'group' => 'social', 'type' => 'text'],

            // Donations & Banking
            ['key' => 'bank_name', 'value' => 'State Bank of India', 'group' => 'donation', 'type' => 'text'],
            ['key' => 'bank_account_name', 'value' => 'Sudarshan Rao Charitable Trust', 'group' => 'donation', 'type' => 'text'],
            ['key' => 'bank_account_no', 'value' => 'XXXXXXXXXXXX', 'group' => 'donation', 'type' => 'text'],
            ['key' => 'bank_ifsc', 'value' => 'SBIN0000000', 'group' => 'donation', 'type' => 'text'],
            ['key' => 'bank_branch', 'value' => 'Secunderabad Branch', 'group' => 'donation', 'type' => 'text'],
            ['key' => 'upi_id', 'value' => 'sudarshanraotrust@sbi', 'group' => 'donation', 'type' => 'text'],
            ['key' => 'upi_qr_path', 'value' => '', 'group' => 'donation', 'type' => 'image'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 3. Page Sections for All 8 Pages
        $sections = [
            // === HOME PAGE ===
            [
                'page_slug' => 'home',
                'section_key' => 'hero',
                'badge' => 'Reg. No. 28/2026 Secunderabad',
                'title' => 'Transforming Lives, Building Communities',
                'subtitle' => 'Empowering underprivileged communities across India through sustainable programs in education, healthcare, and holistic development — creating lasting change for generations.',
                'content' => null,
                'image_path' => 'assets/gallery-community.png',
                'button_text' => 'Make a Difference',
                'button_url' => '/donate',
                'metadata' => [
                    'slides' => [
                        'assets/gallery-education.png',
                        'assets/gallery-healthcare.png',
                        'assets/gallery-food.png',
                    ],
                    'card_title' => 'Compassion in Action',
                    'card_subtitle' => 'Building bridges of hope across communities',
                    'float_card_1_number' => '5,000+',
                    'float_card_1_label' => 'Students Educated',
                    'float_card_2_number' => '50+',
                    'float_card_2_label' => 'Communities Served',
                    'stats' => [
                        ['number' => '25K+', 'label' => 'Lives Touched'],
                        ['number' => '150+', 'label' => 'Projects'],
                        ['number' => '15+', 'label' => 'Years of Service'],
                    ]
                ],
                'order' => 1,
            ],
            [
                'page_slug' => 'home',
                'section_key' => 'impact',
                'badge' => 'Our Impact',
                'title' => 'Numbers That Tell Our Story',
                'subtitle' => 'Every number represents a life changed, a community strengthened, and a future brightened.',
                'content' => null,
                'image_path' => null,
                'button_text' => null,
                'button_url' => null,
                'metadata' => [
                    'cards' => [
                        ['number' => '25K+', 'label' => 'Lives Touched', 'icon' => 'user-check'],
                        ['number' => '150+', 'label' => 'Projects Completed', 'icon' => 'shield'],
                        ['number' => '50+', 'label' => 'Communities Served', 'icon' => 'users'],
                    ]
                ],
                'order' => 2,
            ],
            [
                'page_slug' => 'home',
                'section_key' => 'vision',
                'badge' => 'Our Vision',
                'title' => 'Our Story',
                'subtitle' => 'We envision a world where every individual has the opportunity to thrive.',
                'content' => null,
                'image_path' => null,
                'button_text' => null,
                'button_url' => null,
                'metadata' => [
                    'pillars' => [
                        [
                            'title' => 'Empowerment',
                            'text' => 'Equipping individuals with skills, knowledge, and confidence to transform their own communities.'
                        ],
                        [
                            'title' => 'Sustainability',
                            'text' => 'Creating self-sustaining ecosystems of growth that continue to thrive independently.'
                        ],
                        [
                            'title' => 'Inclusivity',
                            'text' => 'Ensuring no one is left behind — serving all sections of society with equal dedication.'
                        ],
                    ]
                ],
                'order' => 3,
            ],
            [
                'page_slug' => 'home',
                'section_key' => 'testimonials_header',
                'badge' => 'Testimonials',
                'title' => 'Voices of Gratitude',
                'subtitle' => 'Stories from the lives touched by the Sudarshan Rao Charitable Trust.',
                'content' => null,
                'image_path' => null,
                'button_text' => null,
                'button_url' => null,
                'metadata' => null,
                'order' => 4,
            ],
            [
                'page_slug' => 'home',
                'section_key' => 'volunteer',
                'badge' => 'Join Our Mission',
                'title' => 'Be the Change You Wish to See',
                'subtitle' => 'Whether you have an hour or a lifetime to give, your contribution makes a real difference. Join our growing family of volunteers and help us create lasting, meaningful change in communities that need it most.',
                'content' => null,
                'image_path' => null,
                'button_text' => 'Submit Application',
                'button_url' => '#volunteer-form',
                'metadata' => [
                    'benefits' => [
                        'Make a direct, visible impact on underserved communities',
                        'Gain enriching experiences and build meaningful connections',
                        'Flexible volunteer roles — in-person or remote',
                        'Be part of an award-worthy legacy of compassion',
                    ]
                ],
                'order' => 5,
            ],

            // === ABOUT PAGE ===
            [
                'page_slug' => 'about',
                'section_key' => 'banner',
                'badge' => null,
                'title' => 'About Us',
                'subtitle' => 'Discover our history, mission, and the principles that guide our work.',
                'content' => null,
                'image_path' => 'assets/about-ban.png',
                'button_text' => null,
                'button_url' => null,
                'metadata' => null,
                'order' => 1,
            ],
            [
                'page_slug' => 'about',
                'section_key' => 'story',
                'badge' => 'About the Trust',
                'title' => 'A Legacy of Compassion & Service',
                'subtitle' => null,
                'content' => "The Sudarshan Rao Charitable Trust was established with a profound commitment to uplifting the most vulnerable communities across Telangana and beyond. What began as a single act of kindness has grown into a comprehensive movement touching thousands of lives through education, healthcare, food security, and skills training.\n\nGuided by the vision of our Founder, Rev. Sudarshan Rao Bonala, the trust operates on the principle that sustainable change comes from empowering individuals with the tools, knowledge, and dignity they deserve.",
                'image_path' => 'assets/gallery-education.png',
                'button_text' => null,
                'button_url' => null,
                'metadata' => [
                    'values' => [
                        ['title' => 'Compassion', 'desc' => 'Leading with empathy in every initiative'],
                        ['title' => 'Integrity', 'desc' => 'Transparent and accountable stewardship'],
                        ['title' => 'Excellence', 'desc' => 'Delivering meaningful, measurable impact'],
                        ['title' => 'Sustainability', 'desc' => 'Building programs that endure and grow'],
                    ]
                ],
                'order' => 2,
            ],

            // === FOUNDER PAGE ===
            [
                'page_slug' => 'founder',
                'section_key' => 'banner',
                'badge' => null,
                'title' => 'Our Founder',
                'subtitle' => 'The visionary and heartbeat behind the Sudarshan Rao Charitable Trust.',
                'content' => null,
                'image_path' => 'assets/founder-banner.png',
                'button_text' => null,
                'button_url' => null,
                'metadata' => null,
                'order' => 1,
            ],
            [
                'page_slug' => 'founder',
                'section_key' => 'profile',
                'badge' => 'The Visionary',
                'title' => 'Rev. Sudarshan Rao Bonala',
                'subtitle' => 'Founder Chairman & Managing Trustee',
                'content' => "Rev. Sudarshan Rao Bonala founded the Sudarshan Rao Charitable Trust with a singular vision — to create sustainable, meaningful change in the lives of India's most vulnerable communities. With decades of selfless service, he has transformed his deep compassion into a movement that spans education, healthcare, women's empowerment, and community development.\n\nHis philosophy is rooted in the belief that every individual, regardless of circumstance, deserves access to opportunity, dignity, and hope. Under his visionary leadership, the trust has grown from a local initiative into a recognised force for positive change.\n\nHe is supported in this mission by Trustee Sri. Manne Mahender Reddy, who works alongside the founder to guide the organisation's operations and implement strategic charitable initiatives across the state.",
                'image_path' => 'assets/founder.jpg',
                'button_text' => null,
                'button_url' => null,
                'metadata' => [
                    'quote' => 'True service is not a transaction — it is a transformation. When we lift others, we rise together.',
                    'achievements' => [
                        ['number' => '15+', 'label' => 'Years of Service'],
                        ['number' => '25K+', 'label' => 'Lives Impacted'],
                        ['number' => '50+', 'label' => 'Communities'],
                    ]
                ],
                'order' => 2,
            ],

            // === INITIATIVES PAGE ===
            [
                'page_slug' => 'initiatives',
                'section_key' => 'banner',
                'badge' => null,
                'title' => 'Our Initiatives',
                'subtitle' => 'Holistic, sustainable programs touching every sphere of community development.',
                'content' => null,
                'image_path' => 'assets/init-ban.png',
                'button_text' => null,
                'button_url' => null,
                'metadata' => null,
                'order' => 1,
            ],
            [
                'page_slug' => 'initiatives',
                'section_key' => 'intro',
                'badge' => 'What We Do',
                'title' => 'Initiatives That Create Lasting Change',
                'subtitle' => 'Our programs address the most pressing needs of underserved communities through holistic, sustainable solutions.',
                'content' => null,
                'image_path' => null,
                'button_text' => null,
                'button_url' => null,
                'metadata' => null,
                'order' => 2,
            ],

            // === EVENTS PAGE ===
            [
                'page_slug' => 'events',
                'section_key' => 'banner',
                'badge' => null,
                'title' => 'Events',
                'subtitle' => 'Join us in our upcoming community events and celebrate past achievements.',
                'content' => null,
                'image_path' => 'assets/events-ban.png',
                'button_text' => null,
                'button_url' => null,
                'metadata' => null,
                'order' => 1,
            ],
            [
                'page_slug' => 'events',
                'section_key' => 'intro',
                'badge' => 'Events',
                'title' => 'Recent Activities',
                'subtitle' => 'Highlights from our recent events and programs that continue to make a difference.',
                'content' => null,
                'image_path' => null,
                'button_text' => null,
                'button_url' => null,
                'metadata' => null,
                'order' => 2,
            ],

            // === GALLERY PAGE ===
            [
                'page_slug' => 'gallery',
                'section_key' => 'banner',
                'badge' => null,
                'title' => 'Gallery',
                'subtitle' => 'Visual memories of our journey, programs, and the lives we touch.',
                'content' => null,
                'image_path' => 'assets/gallery-ban.png',
                'button_text' => null,
                'button_url' => null,
                'metadata' => null,
                'order' => 1,
            ],
            [
                'page_slug' => 'gallery',
                'section_key' => 'intro',
                'badge' => 'Gallery',
                'title' => 'Moments of Impact',
                'subtitle' => "A glimpse into the lives we've touched and the communities we've strengthened.",
                'content' => null,
                'image_path' => null,
                'button_text' => null,
                'button_url' => null,
                'metadata' => null,
                'order' => 2,
            ],

            // === DONATE PAGE ===
            [
                'page_slug' => 'donate',
                'section_key' => 'banner',
                'badge' => null,
                'title' => 'Make a Difference',
                'subtitle' => 'Your contribution empowers lives and brings hope to those in need.',
                'content' => null,
                'image_path' => 'assets/donation-ban.png',
                'button_text' => null,
                'button_url' => null,
                'metadata' => null,
                'order' => 1,
            ],
            [
                'page_slug' => 'donate',
                'section_key' => 'intro',
                'badge' => 'Support Our Cause',
                'title' => 'Your Generosity Creates Ripples of Change',
                'subtitle' => 'Every contribution, no matter the size, directly impacts the lives of those who need it most.',
                'content' => null,
                'image_path' => null,
                'button_text' => null,
                'button_url' => null,
                'metadata' => [
                    'trust_badges' => [
                        '100% Transparent',
                        'Tax Deductible',
                        'Secure & Verified',
                        'Reg. No. 28/2026',
                    ],
                    'donation_tiers' => [
                        [
                            'label' => 'Education Supporter',
                            'amount' => '₹ 2,500',
                            'impact' => 'Provides books and supplies for one child for an entire school year.',
                            'featured' => false,
                        ],
                        [
                            'label' => 'Community Champion',
                            'amount' => '₹ 5,000',
                            'impact' => 'Funds a complete healthcare check-up for 10 families in underserved areas.',
                            'featured' => true,
                        ],
                        [
                            'label' => 'Impact Leader',
                            'amount' => '₹ 10,000',
                            'impact' => 'Sponsors a full skill development programme for one aspiring entrepreneur.',
                            'featured' => false,
                        ],
                    ]
                ],
                'order' => 2,
            ],

            // === CONTACT PAGE ===
            [
                'page_slug' => 'contact',
                'section_key' => 'banner',
                'badge' => null,
                'title' => 'Contact Us',
                'subtitle' => 'Have questions or want to partner with us? We are here to connect.',
                'content' => null,
                'image_path' => 'assets/contact-ban.png',
                'button_text' => null,
                'button_url' => null,
                'metadata' => null,
                'order' => 1,
            ],
            [
                'page_slug' => 'contact',
                'section_key' => 'intro',
                'badge' => 'Get in Touch',
                'title' => "Let's Connect",
                'subtitle' => "We'd love to hear from you. Whether it's a question, partnership, or a word of support — reach out.",
                'content' => null,
                'image_path' => null,
                'button_text' => 'Send Message',
                'button_url' => '#contact-form',
                'metadata' => null,
                'order' => 2,
            ],
        ];

        foreach ($sections as $section) {
            PageSection::updateOrCreate(
                [
                    'page_slug' => $section['page_slug'],
                    'section_key' => $section['section_key'],
                ],
                $section
            );
        }

        // 4. Initiatives
        $initiatives = [
            [
                'title' => 'Education & Scholarships',
                'slug' => 'education-scholarships',
                'category' => 'Education',
                'short_description' => 'Building foundations for brighter futures through quality education, mentorship programs, scholarship support, and learning resource centres in underserved areas.',
                'full_description' => 'Education is the cornerstone of societal progress. Our scholarship and academic support program has helped over 5,000 students complete schooling and higher education.',
                'image_path' => 'assets/gallery-education.png',
                'target_beneficiaries' => '5,000+ Students',
                'order' => 1,
            ],
            [
                'title' => 'Healthcare Access',
                'slug' => 'healthcare-access',
                'category' => 'Healthcare',
                'short_description' => 'Free medical camps, essential medicines, and preventive care for communities without reliable healthcare access.',
                'full_description' => 'Regular health camps, diagnostic screening, cataract operations, and essential prescription supplies provided free of cost.',
                'image_path' => 'assets/gallery-healthcare.png',
                'target_beneficiaries' => '10,000+ Patients',
                'order' => 2,
            ],
            [
                'title' => 'Food Distribution',
                'slug' => 'food-distribution',
                'category' => 'Food Relief',
                'short_description' => 'Nourishing communities with dignity through organised food drives and nutrition programs.',
                'full_description' => 'Providing warm, nutritious meals and dry ration kits to elderly, migrant workers, and daily-wage families.',
                'image_path' => 'assets/gallery-food.png',
                'target_beneficiaries' => '50,000+ Meals Served',
                'order' => 3,
            ],
            [
                'title' => 'Women Empowerment',
                'slug' => 'women-empowerment',
                'category' => 'Empowerment',
                'short_description' => 'Enabling independence through vocational training, financial literacy, and entrepreneurship support.',
                'full_description' => 'Self-help group formation, tailoring classes, digital literacy, and micro-grant mentorship for women entrepreneurs.',
                'image_path' => 'assets/gallery-empowerment.png',
                'target_beneficiaries' => '1,200+ Women',
                'order' => 4,
            ],
            [
                'title' => 'Youth Development',
                'slug' => 'youth-development',
                'category' => 'Youth',
                'short_description' => "Shaping tomorrow's leaders through sports, arts, leadership workshops, and career guidance programs.",
                'full_description' => 'Empowering youth through life skill workshops, career counselling, competitive exam coaching, and sports equipment.',
                'image_path' => 'assets/gallery-youth.png',
                'target_beneficiaries' => '3,000+ Youth',
                'order' => 5,
            ],
            [
                'title' => 'Skill Development & Livelihoods',
                'slug' => 'skill-development-livelihoods',
                'category' => 'Livelihoods',
                'short_description' => 'Building self-sustaining livelihoods through professional training in technology, crafts, tailoring, and industry-relevant skills that enable financial independence.',
                'full_description' => 'Certified vocational programs connecting trainees to direct employment and self-employment avenues.',
                'image_path' => 'assets/gallery-community.png',
                'target_beneficiaries' => '2,500+ Trainees',
                'order' => 6,
            ],
            [
                'title' => 'Emergency Relief',
                'slug' => 'emergency-relief',
                'category' => 'Disaster Relief',
                'short_description' => 'Swift humanitarian response during natural disasters and crises with essential supplies and shelter.',
                'full_description' => 'Immediate on-ground deployment providing shelter materials, clean drinking water, emergency medical supplies, and food.',
                'image_path' => 'assets/gallery-community.png',
                'target_beneficiaries' => 'Crises Responses',
                'order' => 7,
            ],
            [
                'title' => 'Community Welfare',
                'slug' => 'community-welfare',
                'category' => 'Community',
                'short_description' => 'Strengthening the social fabric through cultural programs, community centres, and civic engagement.',
                'full_description' => 'Creating shared safe spaces for learning, dialogue, recreation, and collective community action.',
                'image_path' => 'assets/gallery-community.png',
                'target_beneficiaries' => '50+ Communities',
                'order' => 8,
            ],
            [
                'title' => 'Child Support',
                'slug' => 'child-support',
                'category' => 'Child Care',
                'short_description' => 'Protecting and nurturing young lives through nutrition, education sponsorship, and safe environments.',
                'full_description' => 'Supporting orphans and children from single-parent households with education, food, and emotional well-being.',
                'image_path' => 'assets/gallery-education.png',
                'target_beneficiaries' => '800+ Children',
                'order' => 9,
            ],
            [
                'title' => 'Senior Citizen Care',
                'slug' => 'senior-citizen-care',
                'category' => 'Elders',
                'short_description' => 'Honouring our elders with healthcare support, companionship programs, and dignified living assistance.',
                'full_description' => 'Geriatric health camps, regular checkups, walking aids distribution, and community companionship circles.',
                'image_path' => 'assets/gallery-healthcare.png',
                'target_beneficiaries' => '1,500+ Elders',
                'order' => 10,
            ],
        ];

        foreach ($initiatives as $init) {
            Initiative::updateOrCreate(['slug' => $init['slug']], $init);
        }

        // 5. Events
        $events = [
            [
                'title' => 'Annual Free Health Camp',
                'slug' => 'annual-free-health-camp-2026',
                'event_date' => '2026-03-15',
                'event_time' => '9:00 AM - 4:00 PM',
                'location' => 'Secunderabad Community Grounds',
                'description' => 'Our largest healthcare initiative provided free medical check-ups, medicines, and specialist consultations to over 3,000 residents across 12 communities in Secunderabad and surrounding areas.',
                'image_path' => 'assets/gallery-healthcare.png',
                'status' => 'completed',
                'is_featured' => true,
            ],
            [
                'title' => 'Education & Scholarship Summit',
                'slug' => 'education-scholarship-summit-2026',
                'event_date' => '2026-01-20',
                'event_time' => '10:00 AM - 2:00 PM',
                'location' => 'Trust Central Auditorium, Secunderabad',
                'description' => 'Over 500 students received scholarships and educational resources at our annual summit, with career guidance workshops and mentorship pairings for aspiring professionals.',
                'image_path' => 'assets/gallery-education.png',
                'status' => 'completed',
                'is_featured' => true,
            ],
            [
                'title' => 'Community Unity Festival',
                'slug' => 'community-unity-festival-2025',
                'event_date' => '2025-11-10',
                'event_time' => '4:00 PM - 9:00 PM',
                'location' => 'Secunderabad Public Park',
                'description' => 'A vibrant celebration bringing together over 2,000 community members with cultural performances, food distribution, and awareness programs promoting social harmony.',
                'image_path' => 'assets/gallery-community.png',
                'status' => 'completed',
                'is_featured' => true,
            ],
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(['slug' => $event['slug']], $event);
        }

        // 6. Gallery Items
        $gallery = [
            [
                'title' => 'Education Program',
                'category' => 'education',
                'image_path' => 'assets/gallery-education.png',
                'caption' => 'Children learning with dedicated volunteer teachers in classroom',
                'order' => 1,
                'is_featured' => true,
            ],
            [
                'title' => 'Healthcare Initiative',
                'category' => 'healthcare',
                'image_path' => 'assets/gallery-healthcare.png',
                'caption' => 'Free medical consultation and diagnostic check-up camp',
                'order' => 2,
                'is_featured' => true,
            ],
            [
                'title' => 'Food Distribution',
                'category' => 'food',
                'image_path' => 'assets/gallery-food.png',
                'caption' => 'Wholesome nutrition drive for underserved families and workers',
                'order' => 3,
                'is_featured' => true,
            ],
            [
                'title' => 'Community Celebration',
                'category' => 'community',
                'image_path' => 'assets/gallery-community.png',
                'caption' => 'Gathering of trust members and local community volunteers',
                'order' => 4,
                'is_featured' => true,
            ],
            [
                'title' => 'Women Empowerment',
                'category' => 'empowerment',
                'image_path' => 'assets/gallery-empowerment.png',
                'caption' => 'Skills workshop and entrepreneurship training session',
                'order' => 5,
                'is_featured' => true,
            ],
            [
                'title' => 'Youth Development',
                'category' => 'youth',
                'image_path' => 'assets/gallery-youth.png',
                'caption' => 'Leadership, arts, and educational enrichment activities',
                'order' => 6,
                'is_featured' => true,
            ],
        ];

        foreach ($gallery as $item) {
            GalleryItem::updateOrCreate(['title' => $item['title']], $item);
        }

        // 7. Testimonials
        $testimonials = [
            [
                'name' => 'Rajesh Kumar',
                'role' => 'Parent & Community Member',
                'quote' => "The trust's education program changed my daughter's life completely. She received a full scholarship and is now pursuing engineering — something we could never have afforded. We are forever grateful.",
                'rating' => 5,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Priya Sharma',
                'role' => 'Beneficiary Family Member',
                'quote' => 'Thanks to the healthcare initiative, my mother received free treatment for her chronic condition. The doctors were compassionate and professional. This trust truly serves with heart.',
                'rating' => 5,
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Lakshmi Bai',
                'role' => 'Skill Development Graduate',
                'quote' => 'The skill development programme gave me hope when I had none. I learned tailoring and now run a small business from home, supporting my entire family independently. Thank you, Sudarshan Rao Trust.',
                'rating' => 5,
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Anand Reddy',
                'role' => 'Long-term Volunteer',
                'quote' => "Volunteering with this trust has been the most fulfilling experience of my life. The team's dedication and the impact they create is truly extraordinary. It has taught me the real meaning of service.",
                'rating' => 5,
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(['name' => $testimonial['name']], $testimonial);
        }
    }
}
