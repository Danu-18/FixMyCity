<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Department;
use App\Models\Notification;
use App\Models\StatusHistory;
use App\Models\Upvote;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Departments
        $departmentsData = [
            [
                'name' => 'Infrastructure & Road Maintenance',
                'email' => 'roads@fixmycity.org',
                'phone' => '+92-21-99201001',
                'description' => 'Responsible for public roadway repairs, asphalt maintenance, potholes, bridges, and pedestrian walkways.',
                'sla_hours' => 48,
            ],
            [
                'name' => 'Water & Sanitation',
                'email' => 'water@fixmycity.org',
                'phone' => '+92-21-99201002',
                'description' => 'Oversees municipal water supply, pipeline bursts, drinking water quality, and sewage systems.',
                'sla_hours' => 36,
            ],
            [
                'name' => 'Electricity & Power Utilities',
                'email' => 'power@fixmycity.org',
                'phone' => '+92-21-99201003',
                'description' => 'Manages street illumination, electrical grid safety, exposed overhead wiring, and transformers.',
                'sla_hours' => 24,
            ],
            [
                'name' => 'Municipal Waste Management',
                'email' => 'waste@fixmycity.org',
                'phone' => '+92-21-99201004',
                'description' => 'Handles solid waste disposal, overflowing community dumpsters, street sweeping, and storm drains.',
                'sla_hours' => 24,
            ],
            [
                'name' => 'Public Safety & Security',
                'email' => 'safety@fixmycity.org',
                'phone' => '+92-21-99201005',
                'description' => 'Addresses open manholes, hazardous damaged structures, fallen trees, and physical safety hazards.',
                'sla_hours' => 12,
            ],
            [
                'name' => 'Central Administration / IT',
                'email' => 'admin@fixmycity.org',
                'phone' => '+92-21-99201000',
                'description' => 'Central coordination office for inter-departmental escalation and platform management.',
                'sla_hours' => 48,
            ],
        ];

        $deptMap = [];
        foreach ($departmentsData as $data) {
            $dept = Department::create([
                'department_name' => $data['name'],
                'contact_email' => $data['email'],
                'phone' => $data['phone'],
                'description' => $data['description'],
                'sla_hours' => $data['sla_hours'],
            ]);
            $deptMap[$data['name']] = $dept;
        }

        // 2. Categories
        $categoriesData = [
            // Infrastructure & Road Maintenance
            [
                'category_name' => 'Damaged Road / Pothole',
                'department' => 'Infrastructure & Road Maintenance',
                'description' => 'Craters, road cave-ins, and severe asphalt erosion posing vehicular hazard.',
                'default_priority' => 'High',
                'sla_hours' => 48,
                'icon' => 'Car',
            ],
            [
                'category_name' => 'Broken Footpath / Pavement',
                'department' => 'Infrastructure & Road Maintenance',
                'description' => 'Broken curbs and cracked sidewalks hindering pedestrian access.',
                'default_priority' => 'Medium',
                'sla_hours' => 72,
                'icon' => 'Footprints',
            ],
            [
                'category_name' => 'Bridge / Flyover Structural Defect',
                'department' => 'Infrastructure & Road Maintenance',
                'description' => 'Expansion joint cracks, loose guardrails, or structural concrete damage.',
                'default_priority' => 'Urgent',
                'sla_hours' => 24,
                'icon' => 'Landmark',
            ],

            // Water & Sanitation
            [
                'category_name' => 'Water Main Pipe Leakage',
                'department' => 'Water & Sanitation',
                'description' => 'Underground or surface pipe bursting causing water loss and localized flooding.',
                'default_priority' => 'Urgent',
                'sla_hours' => 24,
                'icon' => 'Droplets',
            ],
            [
                'category_name' => 'Contaminated Water Supply',
                'department' => 'Water & Sanitation',
                'description' => 'Discolored, smelly, or unhygienic tap water supplied to residential blocks.',
                'default_priority' => 'Urgent',
                'sla_hours' => 18,
                'icon' => 'AlertTriangle',
            ],
            [
                'category_name' => 'Sewage Overflow / Gutter Blockage',
                'department' => 'Water & Sanitation',
                'description' => 'Sewage water backing up onto streets or into residential frontages.',
                'default_priority' => 'High',
                'sla_hours' => 24,
                'icon' => 'Waves',
            ],

            // Electricity & Power Utilities
            [
                'category_name' => 'Streetlight Outage / Dark Corridor',
                'department' => 'Electricity & Power Utilities',
                'description' => 'Non-functioning street lamps causing dark pedestrian and vehicle zones.',
                'default_priority' => 'Medium',
                'sla_hours' => 36,
                'icon' => 'Lightbulb',
            ],
            [
                'category_name' => 'Exposed Overhead Live Wire',
                'department' => 'Electricity & Power Utilities',
                'description' => 'Loose dangling high-voltage cables posing immediate electrocution hazard.',
                'default_priority' => 'Urgent',
                'sla_hours' => 12,
                'icon' => 'Zap',
            ],
            [
                'category_name' => 'Transformer Sparking / Explosion',
                'department' => 'Electricity & Power Utilities',
                'description' => 'Pole-mounted electrical transformer sparking, smoking, or sparking fires.',
                'default_priority' => 'Urgent',
                'sla_hours' => 12,
                'icon' => 'Flame',
            ],

            // Municipal Waste Management
            [
                'category_name' => 'Overflowing Garbage Container',
                'department' => 'Municipal Waste Management',
                'description' => 'Community garbage bins overflowing with waste spilling onto roads.',
                'default_priority' => 'High',
                'sla_hours' => 24,
                'icon' => 'Trash2',
            ],
            [
                'category_name' => 'Illegal Trash Dumping',
                'department' => 'Municipal Waste Management',
                'description' => 'Unauthorized dumping of commercial or domestic debris in open plots.',
                'default_priority' => 'Medium',
                'sla_hours' => 48,
                'icon' => 'Ban',
            ],
            [
                'category_name' => 'Blocked Storm Water Drain',
                'department' => 'Municipal Waste Management',
                'description' => 'Drains choked with plastic bags and silt preventing rainwater drainage.',
                'default_priority' => 'High',
                'sla_hours' => 36,
                'icon' => 'Filter',
            ],

            // Public Safety & Security
            [
                'category_name' => 'Missing Manhole Cover',
                'department' => 'Public Safety & Security',
                'description' => 'Open deep manholes left uncovered on streets, creating fatal risk.',
                'default_priority' => 'Urgent',
                'sla_hours' => 12,
                'icon' => 'ShieldAlert',
            ],
            [
                'category_name' => 'Fallen / Hazardous Tree',
                'department' => 'Public Safety & Security',
                'description' => 'Large branches or uprooted trees blocking thoroughfares or touching wires.',
                'default_priority' => 'High',
                'sla_hours' => 24,
                'icon' => 'Trees',
            ],

            // Central Administration / IT
            [
                'category_name' => 'Public Pathway Encroachment',
                'department' => 'Central Administration / IT',
                'description' => 'Unauthorized kiosks, stalls, or constructions blocking public rights of way.',
                'default_priority' => 'Low',
                'sla_hours' => 72,
                'icon' => 'Building',
            ],
        ];

        $catMap = [];
        foreach ($categoriesData as $c) {
            $category = Category::create([
                'category_name' => $c['category_name'],
                'department_id' => $deptMap[$c['department']]->id,
                'description' => $c['description'],
                'default_priority' => $c['default_priority'],
                'sla_hours' => $c['sla_hours'],
                'icon' => $c['icon'],
            ]);
            $catMap[$c['category_name']] = $category;
        }

        // 3. Seed Users (RBAC)
        $hashedPassword = Hash::make('password123');
        $verifiedAt = Carbon::now();

        // Super Admin
        $superAdminUser = User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'super_admin',
            'status' => 'active',
            'city' => 'Islamabad',
            'phone' => '+92 300 9999999',
            'email_verified_at' => $verifiedAt,
        ]);

        // Citizens
        $citizenDanial = User::create([
            'name' => 'Danial Arif',
            'email' => 'citizen@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'citizen',
            'status' => 'active',
            'city' => 'Karachi',
            'phone' => '+92 370 3130213',
            'email_verified_at' => $verifiedAt,
        ]);

        $citizenAyesha = User::create([
            'name' => 'Ayesha Khan',
            'email' => 'citizen2@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'citizen',
            'status' => 'active',
            'city' => 'Karachi',
            'phone' => '+92 300 1234567',
            'email_verified_at' => $verifiedAt,
        ]);

        $citizenBilal = User::create([
            'name' => 'Bilal Siddiqui',
            'email' => 'bilal.citizen@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'citizen',
            'status' => 'active',
            'city' => 'Lahore',
            'phone' => '+92 322 4455667',
            'email_verified_at' => $verifiedAt,
        ]);

        $citizenFatima = User::create([
            'name' => 'Fatima Noor',
            'email' => 'fatima.citizen@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'citizen',
            'status' => 'active',
            'city' => 'Islamabad',
            'phone' => '+92 334 7788990',
            'email_verified_at' => $verifiedAt,
        ]);

        $citizenHamza = User::create([
            'name' => 'Hamza Qureshi',
            'email' => 'hamza.citizen@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'citizen',
            'status' => 'active',
            'city' => 'Rawalpindi',
            'phone' => '+92 315 5544332',
            'email_verified_at' => $verifiedAt,
        ]);

        $allCitizens = [$citizenDanial, $citizenAyesha, $citizenBilal, $citizenFatima, $citizenHamza];

        // Authority Staff (Karachi)
        $staffRoads = User::create([
            'name' => 'Engr. Tariq Mehmood',
            'email' => 'roads@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'authority',
            'status' => 'active',
            'city' => 'Karachi',
            'department_id' => $deptMap['Infrastructure & Road Maintenance']->id,
            'phone' => '+92 321 9876543',
            'email_verified_at' => $verifiedAt,
        ]);

        $staffWater = User::create([
            'name' => 'Zubair Ahmed',
            'email' => 'water@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'authority',
            'status' => 'active',
            'city' => 'Karachi',
            'department_id' => $deptMap['Water & Sanitation']->id,
            'phone' => '+92 333 4567890',
            'email_verified_at' => $verifiedAt,
        ]);

        $staffPower = User::create([
            'name' => 'Farhan Ali',
            'email' => 'power@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'authority',
            'status' => 'active',
            'city' => 'Karachi',
            'department_id' => $deptMap['Electricity & Power Utilities']->id,
            'phone' => '+92 312 3456789',
            'email_verified_at' => $verifiedAt,
        ]);

        $staffWaste = User::create([
            'name' => 'Sadia Qureshi',
            'email' => 'waste@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'authority',
            'status' => 'active',
            'city' => 'Karachi',
            'department_id' => $deptMap['Municipal Waste Management']->id,
            'phone' => '+92 345 6789012',
            'email_verified_at' => $verifiedAt,
        ]);

        $staffSafety = User::create([
            'name' => 'Inspector Majid Raza',
            'email' => 'safety@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'authority',
            'status' => 'active',
            'city' => 'Karachi',
            'department_id' => $deptMap['Public Safety & Security']->id,
            'phone' => '+92 301 2345678',
            'email_verified_at' => $verifiedAt,
        ]);

        // Authority Staff (Lahore - for cross-city isolation testing)
        $staffRoadsLahore = User::create([
            'name' => 'Engr. Usman Tariq',
            'email' => 'roads.lahore@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'authority',
            'status' => 'active',
            'city' => 'Lahore',
            'department_id' => $deptMap['Infrastructure & Road Maintenance']->id,
            'phone' => '+92 321 1122334',
            'email_verified_at' => $verifiedAt,
        ]);

        // Admin
        $adminUser = User::create([
            'name' => 'Director General Civic Affairs',
            'email' => 'admin@fixmycity.org',
            'password' => $hashedPassword,
            'role' => 'admin',
            'status' => 'active',
            'city' => 'Karachi',
            'department_id' => $deptMap['Central Administration / IT']->id,
            'phone' => '+92 300 0000000',
            'email_verified_at' => $verifiedAt,
        ]);

        $deptStaffMap = [
            $deptMap['Infrastructure & Road Maintenance']->id => $staffRoads,
            $deptMap['Water & Sanitation']->id => $staffWater,
            $deptMap['Electricity & Power Utilities']->id => $staffPower,
            $deptMap['Municipal Waste Management']->id => $staffWaste,
            $deptMap['Public Safety & Security']->id => $staffSafety,
            $deptMap['Central Administration / IT']->id => $adminUser,
        ];

        // 4. Seed 35 Realistic Civic Complaints with Verified Street Photos & Pakistani Geospatial Coordinates
        $seedComplaints = [
            // --- Core 1-10 (Preserving FMC-2026-1001..1010 with real photos & Lahore Roads first) ---
            [
                'tracking' => 'FMC-2026-1001',
                'user' => $citizenDanial,
                'category' => $catMap['Damaged Road / Pothole'],
                'title' => 'Severe Pothole Cluster near Gulshan Chowrangi',
                'description' => 'Multiple deep water-filled potholes spanning 4 meters on the main carriageway causing heavy tire damage, rickshaw breakdowns, and severe traffic congestion during peak hours.',
                'image_path' => 'complaints/pothole_cluster.jpg',
                'lat' => 24.9288,
                'lng' => 67.0982,
                'address' => 'Main University Road, Near Gulshan Chowrangi, Karachi',
                'city' => 'Karachi',
                'status' => 'Pending',
                'priority' => 'High',
                'created_at' => Carbon::now()->subHours(10),
                'sla_deadline' => Carbon::now()->addHours(38),
                'upvotes' => 5,
            ],
            [
                'tracking' => 'FMC-2026-1002',
                'user' => $citizenAyesha,
                'category' => $catMap['Water Main Pipe Leakage'],
                'title' => 'Burst 12-inch Water Main Flooding Street',
                'description' => 'High-pressure clean water gushing from a fractured underground distribution main since early morning. Flooding 200 meters of residential lane and depriving 40+ households of drinking water.',
                'image_path' => 'complaints/water_main.jpg',
                'lat' => 24.8615,
                'lng' => 67.0099,
                'address' => 'Lane 4, Saddar Commercial Area, Karachi',
                'city' => 'Karachi',
                'status' => 'In Progress',
                'priority' => 'Urgent',
                'created_at' => Carbon::now()->subHours(18),
                'sla_deadline' => Carbon::now()->addHours(6),
                'upvotes' => 4,
            ],
            [
                'tracking' => 'FMC-2026-1003',
                'user' => $citizenDanial,
                'category' => $catMap['Missing Manhole Cover'],
                'title' => 'Lethal Open Manhole on School Transit Route',
                'description' => 'Circular sewer manhole cover missing for 3 days directly in front of the primary school gate. Residents stuck a tree branch inside as a makeshift warning for children and motorcyclists.',
                'image_path' => 'complaints/open_manhole_road.jpg',
                'lat' => 24.8934,
                'lng' => 67.0872,
                'address' => 'Block 7, Gulshan-e-Iqbal, Karachi',
                'city' => 'Karachi',
                'status' => 'Resolved',
                'priority' => 'Urgent',
                'created_at' => Carbon::now()->subDays(2),
                'sla_deadline' => Carbon::now()->subDays(1),
                'resolved_at' => Carbon::now()->subDays(1)->subHours(8),
                'resolution_notes' => 'Emergency rapid response unit deployed a heavy reinforced concrete slab cover and sealed the surrounding rim.',
                'upvotes' => 5,
            ],
            [
                'tracking' => 'FMC-2026-1004',
                'user' => $citizenAyesha,
                'category' => $catMap['Overflowing Garbage Container'],
                'title' => 'Massive Waste Dumpster Spilling into Market',
                'description' => 'Solid waste compactor has not visited for 5 days. Overflowing bags of household and commercial waste are spilling across the road edge, spreading foul stench and flies near fruit stalls.',
                'image_path' => 'complaints/garbage_dump.jpg',
                'lat' => 24.8732,
                'lng' => 67.0543,
                'address' => 'Tariq Road Market Corner, PECHS, Karachi',
                'city' => 'Karachi',
                'status' => 'In Progress',
                'priority' => 'High',
                'created_at' => Carbon::now()->subHours(20),
                'sla_deadline' => Carbon::now()->addHours(4),
                'upvotes' => 4,
            ],
            [
                'tracking' => 'FMC-2026-1005',
                'user' => $citizenDanial,
                'category' => $catMap['Exposed Overhead Live Wire'],
                'title' => 'Dangling 440V Cable Touching Metal Gate',
                'description' => 'Overhead utility cable snapped during a windstorm and is hanging approximately 5 feet above the pavement, sparking whenever wind pushes it against adjacent metal shop shutters.',
                'image_path' => 'complaints/dangling_wire.jpg',
                'lat' => 24.9452,
                'lng' => 67.0628,
                'address' => 'North Nazimabad Block H, Karachi',
                'city' => 'Karachi',
                'status' => 'Pending',
                'priority' => 'Urgent',
                'created_at' => Carbon::now()->subHours(2),
                'sla_deadline' => Carbon::now()->addHours(10),
                'upvotes' => 5,
            ],
            [
                'tracking' => 'FMC-2026-1006',
                'user' => $citizenAyesha,
                'category' => $catMap['Streetlight Outage / Dark Corridor'],
                'title' => 'Total Blackout of 8 Consecutive Streetlights',
                'description' => 'Entire 400-meter stretch of residential road is plunged into pitch darkness after sunset due to a faulty feeder line. Commuters and families feel unsafe walking at night.',
                'image_path' => 'complaints/streetlight_outage.jpg',
                'lat' => 24.8138,
                'lng' => 67.0490,
                'address' => 'Khayaban-e-Shamsheer, Phase 5, DHA, Karachi',
                'city' => 'Karachi',
                'status' => 'Pending',
                'priority' => 'Medium',
                'created_at' => Carbon::now()->subHours(15),
                'sla_deadline' => Carbon::now()->addHours(21),
                'upvotes' => 3,
            ],
            [
                'tracking' => 'FMC-2026-1007',
                'user' => $citizenDanial,
                'category' => $catMap['Sewage Overflow / Gutter Blockage'],
                'title' => 'Foul Sewage Backflow on Main Commercial Strip',
                'description' => 'Main sewer gutter line is choked with plastic and silt, causing dark untreated sewage to overflow continuously across the commercial corner and pedestrian crossing.',
                'image_path' => 'complaints/sewage_backflow.jpg',
                'lat' => 24.8302,
                'lng' => 67.0345,
                'address' => 'Near Zamzama Boulevard, Clifton, Karachi',
                'city' => 'Karachi',
                'status' => 'Resolved',
                'priority' => 'High',
                'created_at' => Carbon::now()->subDays(3),
                'sla_deadline' => Carbon::now()->subDays(1),
                'resolved_at' => Carbon::now()->subDays(2),
                'resolution_notes' => 'Jetting and suction truck cleared blockage from the 18-inch mainline sewer and disinfected the intersection.',
                'upvotes' => 4,
            ],
            [
                'tracking' => 'FMC-2026-1008',
                'user' => $citizenAyesha,
                'category' => $catMap['Public Pathway Encroachment'],
                'title' => 'Steel Shed Erected Over Entire Pedestrian Walkway',
                'description' => 'Commercial welding workshop extended an unauthorized iron-frame shed and equipment tables directly across the public sidewalk, forcing pedestrians into 60km/h traffic.',
                'image_path' => 'complaints/shed_encroachment.jpg',
                'lat' => 24.9123,
                'lng' => 67.1145,
                'address' => 'Rashid Minhas Road, Near Millennium Mall, Karachi',
                'city' => 'Karachi',
                'status' => 'Pending',
                'priority' => 'Low',
                'created_at' => Carbon::now()->subHours(30),
                'sla_deadline' => Carbon::now()->addHours(42),
                'upvotes' => 2,
            ],
            [
                'tracking' => 'FMC-2026-1009',
                'user' => $citizenDanial,
                'category' => $catMap['Damaged Road / Pothole'],
                'title' => 'Deep Road Cave-In near Liberty Roundabout',
                'description' => 'Substantial asphalt collapse on the main boulevard near Liberty Roundabout has created a sunken crater, forcing two lanes to merge and causing heavy evening bottlenecks.',
                'image_path' => 'complaints/road_cave_in.jpg',
                'lat' => 31.5204,
                'lng' => 74.3587,
                'address' => 'Main Boulevard Gulberg, Near Liberty Roundabout, Lahore',
                'city' => 'Lahore',
                'status' => 'Pending',
                'priority' => 'High',
                'created_at' => Carbon::now()->subHours(8),
                'sla_deadline' => Carbon::now()->addHours(40),
                'upvotes' => 4,
            ],
            [
                'tracking' => 'FMC-2026-1010',
                'user' => $citizenDanial,
                'category' => $catMap['Streetlight Outage / Dark Corridor'],
                'title' => 'Faulty Streetlights Creating Dark Corridor in Sector F-7',
                'description' => 'Multiple LED street lamp poles along Street 14 have stopped working since last week, leaving the pedestrian footpath near Jinnah Super completely dark after 7 PM.',
                'image_path' => 'complaints/streetlight_outage.jpg',
                'lat' => 33.7215,
                'lng' => 73.0543,
                'address' => 'Street 14, Sector F-7/2, Islamabad',
                'city' => 'Islamabad',
                'status' => 'Pending',
                'priority' => 'Medium',
                'moderation_status' => 'pending_review',
                'created_at' => Carbon::now()->subHours(2),
                'sla_deadline' => Carbon::now()->addHours(24),
                'upvotes' => 1,
            ],

            // --- Complaints 11-35: Rich Multi-City, Multi-Department, Multi-Status Dataset ---
            [
                'tracking' => 'FMC-2026-1011',
                'user' => $citizenBilal,
                'category' => $catMap['Bridge / Flyover Structural Defect'],
                'title' => 'Exposed Rebar & Expansion Joint Crack on Kalma Flyover',
                'description' => 'Concrete spalling along the eastern ramp expansion joint has exposed corroded steel rebar, creating jarring impacts for heavy vehicles and risking further deck deterioration.',
                'image_path' => 'complaints/flyover_crack.jpg',
                'lat' => 31.5035,
                'lng' => 74.3312,
                'address' => 'Kalma Chowk Underpass & Flyover Ramp, Lahore',
                'city' => 'Lahore',
                'status' => 'In Progress',
                'priority' => 'Urgent',
                'created_at' => Carbon::now()->subHours(14),
                'sla_deadline' => Carbon::now()->addHours(10),
                'upvotes' => 5,
            ],
            [
                'tracking' => 'FMC-2026-1012',
                'user' => $citizenFatima,
                'category' => $catMap['Broken Footpath / Pavement'],
                'title' => 'Collapsed Concrete Sidewalk Outside G-9 Markaz',
                'description' => 'Over 30 meters of pedestrian footpath tiles have buckled and caved in due to tree roots and utility trenching, making it impassable for elderly residents and wheelchairs.',
                'image_path' => 'complaints/broken_footpath.jpg',
                'lat' => 33.6884,
                'lng' => 73.0355,
                'address' => 'Karachi Company Commercial Area, G-9 Markaz, Islamabad',
                'city' => 'Islamabad',
                'status' => 'Resolved',
                'priority' => 'Medium',
                'created_at' => Carbon::now()->subDays(5),
                'sla_deadline' => Carbon::now()->subDays(2),
                'resolved_at' => Carbon::now()->subDays(3),
                'resolution_notes' => 'Damaged concrete slabs excavated, sub-base compacted, and fresh interlocking tuff pavers installed along 35 meters.',
                'upvotes' => 3,
            ],
            [
                'tracking' => 'FMC-2026-1013',
                'user' => $citizenHamza,
                'category' => $catMap['Transformer Sparking / Explosion'],
                'title' => 'Pole-Mounted 200kVA Transformer Emitting Sparks at Dusk',
                'description' => 'The neighborhood distribution transformer on Commercial Market lane has been loudly arcing and emitting flashes of sparks and acrid smoke every evening when peak load begins.',
                'image_path' => 'complaints/sparking_transformer.jpg',
                'lat' => 33.6368,
                'lng' => 73.0714,
                'address' => 'B-Block Commercial Market, Satellite Town, Rawalpindi',
                'city' => 'Rawalpindi',
                'status' => 'In Progress',
                'priority' => 'Urgent',
                'created_at' => Carbon::now()->subHours(5),
                'sla_deadline' => Carbon::now()->addHours(7),
                'upvotes' => 5,
            ],
            [
                'tracking' => 'FMC-2026-1014',
                'user' => $citizenAyesha,
                'category' => $catMap['Contaminated Water Supply'],
                'title' => 'Muddy Brownish Foul-Smelling Tap Water in Federal B Area',
                'description' => 'For the past 48 hours, municipal tap water across Block 14 has been running dark brownish-yellow with a strong sewage odor, forcing residents to buy emergency water tankers.',
                'image_path' => 'complaints/contaminated_water.jpg',
                'lat' => 24.9367,
                'lng' => 67.0641,
                'address' => 'Street 9, Block 14, Federal B Area, Karachi',
                'city' => 'Karachi',
                'status' => 'Pending',
                'priority' => 'Urgent',
                'created_at' => Carbon::now()->subHours(22),
                'sla_deadline' => Carbon::now()->subHours(4), // Overdue / SLA Breached
                'upvotes' => 5,
            ],
            [
                'tracking' => 'FMC-2026-1015',
                'user' => $citizenBilal,
                'category' => $catMap['Fallen / Hazardous Tree'],
                'title' => 'Uprooted Banyan Tree Blocking Canal Road Service Lane',
                'description' => 'Last night’s thunderstorm uprooted a massive mature tree onto the service lane near Model Town Link Road, completely blocking two lanes and pulling down telephone wires.',
                'image_path' => 'complaints/fallen_tree.jpg',
                'lat' => 31.4839,
                'lng' => 74.3168,
                'address' => 'Model Town Link Road, Near Canal Bank, Lahore',
                'city' => 'Lahore',
                'status' => 'Resolved',
                'priority' => 'High',
                'created_at' => Carbon::now()->subDays(4),
                'sla_deadline' => Carbon::now()->subDays(3),
                'resolved_at' => Carbon::now()->subDays(3)->subHours(10),
                'resolution_notes' => 'Parks & Horticulture rescue crew sectioned the fallen trunk with chainsaws, cleared debris, and restored full traffic flow.',
                'upvotes' => 4,
            ],
            [
                'tracking' => 'FMC-2026-1016',
                'user' => $citizenDanial,
                'category' => $catMap['Blocked Storm Water Drain'],
                'title' => 'Broken Concrete Storm Drain Culvert Choked with Silt',
                'description' => 'Concrete slab covering the roadside storm water drain has fractured and collapsed inward, trapping plastic waste and threatening severe monsoon flooding in surrounding shops.',
                'image_path' => 'complaints/open_manhole.jpg',
                'lat' => 24.8532,
                'lng' => 67.0189,
                'address' => 'I.I. Chundrigar Road Side Lane, Karachi',
                'city' => 'Karachi',
                'status' => 'In Progress',
                'priority' => 'High',
                'created_at' => Carbon::now()->subHours(16),
                'sla_deadline' => Carbon::now()->addHours(20),
                'upvotes' => 3,
            ],
            [
                'tracking' => 'FMC-2026-1017',
                'user' => $citizenFatima,
                'category' => $catMap['Water Main Pipe Leakage'],
                'title' => 'Corroded Roadside Distribution Valve Leaking Non-Stop',
                'description' => 'A rusted municipal water supply gate valve along Street 22 has been leaking hundreds of gallons of clean drinking water daily into the street gutter for nearly a week.',
                'image_path' => 'complaints/water_pipe_leak.jpg',
                'lat' => 33.6502,
                'lng' => 73.0398,
                'address' => 'Street 22, Sector I-10/2, Islamabad',
                'city' => 'Islamabad',
                'status' => 'Resolved',
                'priority' => 'High',
                'created_at' => Carbon::now()->subDays(6),
                'sla_deadline' => Carbon::now()->subDays(5),
                'resolved_at' => Carbon::now()->subDays(5)->subHours(6),
                'resolution_notes' => 'Replaced corroded 6-inch cast-iron gate valve, installed fresh rubber gasket seals, and pressure-tested line.',
                'upvotes' => 3,
            ],
            [
                'tracking' => 'FMC-2026-1018',
                'user' => $citizenHamza,
                'category' => $catMap['Illegal Trash Dumping'],
                'title' => 'Unauthorized Plastic & Household Waste Dumping in Vacant Plot',
                'description' => 'Commercial haulers have been dumping truckloads of plastic bags, packaging waste, and domestic garbage overnight into the open municipal plot adjacent to residential homes.',
                'image_path' => 'complaints/illegal_dumping_lot.jpg',
                'lat' => 33.5973,
                'lng' => 73.0515,
                'address' => 'Adjacent to Nullah Bridge, Chaklala Scheme III, Rawalpindi',
                'city' => 'Rawalpindi',
                'status' => 'Pending',
                'priority' => 'Medium',
                'created_at' => Carbon::now()->subHours(28),
                'sla_deadline' => Carbon::now()->addHours(20),
                'upvotes' => 4,
            ],
            [
                'tracking' => 'FMC-2026-1019',
                'user' => $citizenBilal,
                'category' => $catMap['Sewage Overflow / Gutter Blockage'],
                'title' => 'Main Sewer Overflow Flooding Johar Town Commercial Lane',
                'description' => 'Blocked underground trunk line has caused foul black sewage to bubble out onto the street outside grocery stores and clinics, making pedestrian access impossible.',
                'image_path' => 'complaints/sewage_backflow.jpg',
                'lat' => 31.4697,
                'lng' => 74.2728,
                'address' => 'G-1 Market Approach Road, Johar Town, Lahore',
                'city' => 'Lahore',
                'status' => 'In Progress',
                'priority' => 'High',
                'created_at' => Carbon::now()->subHours(19),
                'sla_deadline' => Carbon::now()->addHours(5),
                'upvotes' => 4,
            ],
            [
                'tracking' => 'FMC-2026-1020',
                'user' => $citizenDanial,
                'category' => $catMap['Damaged Road / Pothole'],
                'title' => 'Cratered Asphalt Junction near Korangi Industrial Crossing',
                'description' => 'Heavy cargo trailers have pulverized the intersection asphalt into deep wheel ruts and waterlogged craters, causing frequent ambulance and commuter delays.',
                'image_path' => 'complaints/pothole_cluster.jpg',
                'lat' => 24.8345,
                'lng' => 67.1290,
                'address' => 'Korangi Industrial Area Sector 15 Crossing, Karachi',
                'city' => 'Karachi',
                'status' => 'Resolved',
                'priority' => 'High',
                'created_at' => Carbon::now()->subDays(7),
                'sla_deadline' => Carbon::now()->subDays(5),
                'resolved_at' => Carbon::now()->subDays(5)->subHours(12),
                'resolution_notes' => 'Milled damaged 40sqm intersection patch and laid hot-mix bitumen carpeting with roller compaction.',
                'upvotes' => 5,
            ],
            [
                'tracking' => 'FMC-2026-1021',
                'user' => $citizenAyesha,
                'category' => $catMap['Overflowing Garbage Container'],
                'title' => 'Public Park Waste Bin Surrounded by Uncollected Trash Bags',
                'description' => 'The main community litter bin at the park entrance has been overflowing for four days with piled pizza boxes, plastic bottles, and kitchen bags attracting stray animals.',
                'image_path' => 'complaints/trash_bags_dump.jpg',
                'lat' => 24.8012,
                'lng' => 67.0588,
                'address' => 'Nisar Shaheed Park Entrance, DHA Phase 4, Karachi',
                'city' => 'Karachi',
                'status' => 'Resolved',
                'priority' => 'Medium',
                'created_at' => Carbon::now()->subDays(3),
                'sla_deadline' => Carbon::now()->subDays(2),
                'resolved_at' => Carbon::now()->subDays(2)->subHours(9),
                'resolution_notes' => 'Sanitation crew emptied bin, cleared all surrounding litter bags, and placed an additional 240L backup container.',
                'upvotes' => 3,
            ],
            [
                'tracking' => 'FMC-2026-1022',
                'user' => $citizenBilal,
                'category' => $catMap['Illegal Trash Dumping'],
                'title' => 'Unlicensed Construction Debris Skip Blocking Residential Lane',
                'description' => 'A privately rented construction rubble container overflowing with broken masonry, wood scraps, and packaging has been abandoned on the street for two weeks.',
                'image_path' => 'complaints/illegal_dumping.jpg',
                'lat' => 31.4718,
                'lng' => 74.3745,
                'address' => 'Street 6, Y-Block DHA Phase 3, Lahore',
                'city' => 'Lahore',
                'status' => 'Pending',
                'priority' => 'Medium',
                'created_at' => Carbon::now()->subHours(54),
                'sla_deadline' => Carbon::now()->subHours(6), // Overdue / SLA Breached
                'upvotes' => 2,
            ],
            [
                'tracking' => 'FMC-2026-1023',
                'user' => $citizenFatima,
                'category' => $catMap['Missing Manhole Cover'],
                'title' => 'Uncovered Storm Sewer Opening on Main D-Ground Road',
                'description' => 'Cast-iron manhole lid was stolen overnight on a busy commercial road in Peoples Colony. Two motorcyclists nearly fell in during evening rush hour.',
                'image_path' => 'complaints/open_manhole_road.jpg',
                'lat' => 31.4106,
                'lng' => 73.1074,
                'address' => 'D-Ground Commercial Circle, Peoples Colony, Faisalabad',
                'city' => 'Faisalabad',
                'status' => 'In Progress',
                'priority' => 'Urgent',
                'created_at' => Carbon::now()->subHours(7),
                'sla_deadline' => Carbon::now()->addHours(5),
                'upvotes' => 5,
            ],
            [
                'tracking' => 'FMC-2026-1024',
                'user' => $citizenHamza,
                'category' => $catMap['Exposed Overhead Live Wire'],
                'title' => 'Snapped Service Drop Cables Hanging Over Susan Road Footpath',
                'description' => 'A tangle of bare electrical service cables snapped off a wooden cross-arm after a truck clipped them, now dangling dangerously low above pedestrians.',
                'image_path' => 'complaints/dangling_wire.jpg',
                'lat' => 31.4225,
                'lng' => 73.1189,
                'address' => 'Susan Road, Near Madina Town Chowk, Faisalabad',
                'city' => 'Faisalabad',
                'status' => 'Resolved',
                'priority' => 'Urgent',
                'created_at' => Carbon::now()->subDays(4),
                'sla_deadline' => Carbon::now()->subDays(3),
                'resolved_at' => Carbon::now()->subDays(3)->subHours(16),
                'resolution_notes' => 'Feeder temporarily isolated, broken service cables replaced with insulated ABC cabling, and clearance restored to 5.5m.',
                'upvotes' => 4,
            ],
            [
                'tracking' => 'FMC-2026-1025',
                'user' => $citizenBilal,
                'category' => $catMap['Damaged Road / Pothole'],
                'title' => 'Sunken Road Cavity Developing on Bosan Road Near BZU',
                'description' => 'An underground water seepage leak has eroded the road base along Bosan Road, leaving a wide sunken asphalt depression right in the fast lane.',
                'image_path' => 'complaints/road_cave_in.jpg',
                'lat' => 30.2582,
                'lng' => 71.5015,
                'address' => 'Bosan Road, Opposite Chungi No. 9, Multan',
                'city' => 'Multan',
                'status' => 'In Progress',
                'priority' => 'High',
                'created_at' => Carbon::now()->subHours(25),
                'sla_deadline' => Carbon::now()->addHours(23),
                'upvotes' => 3,
            ],
            [
                'tracking' => 'FMC-2026-1026',
                'user' => $citizenFatima,
                'category' => $catMap['Water Main Pipe Leakage'],
                'title' => 'High-Pressure Water Pipe Burst in Multan Cantt Lane',
                'description' => 'Major rupture in the 8-inch supply line running past Cantt Bazaar has flooded nearby storefronts and left upper-floor apartments without water pressure.',
                'image_path' => 'complaints/water_main.jpg',
                'lat' => 30.1912,
                'lng' => 71.4486,
                'address' => 'Saddar Bazaar Main Lane, Multan Cantt, Multan',
                'city' => 'Multan',
                'status' => 'Resolved',
                'priority' => 'Urgent',
                'created_at' => Carbon::now()->subDays(5),
                'sla_deadline' => Carbon::now()->subDays(4),
                'resolved_at' => Carbon::now()->subDays(4)->subHours(10),
                'resolution_notes' => 'Excavated ruptured cast-iron section, installed welded steel collar sleeve, backfilled trench, and restored supply.',
                'upvotes' => 4,
            ],
            [
                'tracking' => 'FMC-2026-1027',
                'user' => $citizenHamza,
                'category' => $catMap['Bridge / Flyover Structural Defect'],
                'title' => 'Cracked Concrete Expansion Joint on University Road Flyover',
                'description' => 'Wide transverse cracks and spalling concrete are visible at the western approach joint of the flyover, causing metal grating to rattle violently under buses.',
                'image_path' => 'complaints/flyover_crack.jpg',
                'lat' => 34.0005,
                'lng' => 71.5018,
                'address' => 'University Road Flyover, Near Tehkal, Peshawar',
                'city' => 'Peshawar',
                'status' => 'Pending',
                'priority' => 'Urgent',
                'created_at' => Carbon::now()->subHours(11),
                'sla_deadline' => Carbon::now()->addHours(13),
                'upvotes' => 4,
            ],
            [
                'tracking' => 'FMC-2026-1028',
                'user' => $citizenFatima,
                'category' => $catMap['Fallen / Hazardous Tree'],
                'title' => 'Storm-Damaged Eucalyptus Tree Blocking Hayatabad Street',
                'description' => 'Heavy gust snapped a 40-foot roadside tree across Street 8 in Phase 4, obstructing morning school vans and knocking down a streetlamp bracket.',
                'image_path' => 'complaints/fallen_tree.jpg',
                'lat' => 33.9845,
                'lng' => 71.4426,
                'address' => 'Sector N-2, Street 8, Hayatabad Phase 4, Peshawar',
                'city' => 'Peshawar',
                'status' => 'Resolved',
                'priority' => 'High',
                'created_at' => Carbon::now()->subDays(6),
                'sla_deadline' => Carbon::now()->subDays(5),
                'resolved_at' => Carbon::now()->subDays(5)->subHours(14),
                'resolution_notes' => 'PDA emergency forestry unit removed the fallen tree, trimmed adjacent overhanging limbs, and cleared the road.',
                'upvotes' => 3,
            ],
            [
                'tracking' => 'FMC-2026-1029',
                'user' => $citizenDanial,
                'category' => $catMap['Public Pathway Encroachment'],
                'title' => 'Permanent Workshop Stall Blocking Shahrah-e-Quaideen Footpath',
                'description' => 'An auto-fabricator has welded metal roofing and placed heavy steel benches across the entire public sidewalk, forcing office commuters onto the main road.',
                'image_path' => 'complaints/shed_encroachment.jpg',
                'lat' => 24.8719,
                'lng' => 67.0472,
                'address' => 'Shahrah-e-Quaideen, PECHS Block 2, Karachi',
                'city' => 'Karachi',
                'status' => 'Resolved',
                'priority' => 'Low',
                'created_at' => Carbon::now()->subDays(8),
                'sla_deadline' => Carbon::now()->subDays(5),
                'resolved_at' => Carbon::now()->subDays(6),
                'resolution_notes' => 'Anti-encroachment squad served notice, dismantled the illegal steel frame, and cleared the pedestrian right-of-way.',
                'upvotes' => 2,
            ],
            [
                'tracking' => 'FMC-2026-1030',
                'user' => $citizenAyesha,
                'category' => $catMap['Broken Footpath / Pavement'],
                'title' => 'Crumbling Pedestrian Sidewalk Outside Shadman Market',
                'description' => 'Broken concrete curbs and sunken paving blocks along Shadman Main Road have created dangerous tripping hazards for shoppers and hospital visitors.',
                'image_path' => 'complaints/broken_footpath.jpg',
                'lat' => 31.5396,
                'lng' => 74.3318,
                'address' => 'Shadman Main Market Frontage, Lahore',
                'city' => 'Lahore',
                'status' => 'In Progress',
                'priority' => 'Medium',
                'is_flagged' => true,
                'flag_reason' => 'Reported by another citizen as potentially duplicate of an earlier pavement repair ticket on the same block.',
                'created_at' => Carbon::now()->subHours(26),
                'sla_deadline' => Carbon::now()->addHours(46),
                'upvotes' => 2,
            ],

            // --- Moderation Queue (Pending Review) Items for Super Admin ---
            [
                'tracking' => 'FMC-2026-1031',
                'user' => $citizenAyesha,
                'category' => $catMap['Transformer Sparking / Explosion'],
                'title' => 'Overloaded Transformer Smoking Near Nazimabad No. 3',
                'description' => 'Oil leaking and intermittent blue sparks observed from the pole-mounted transformer beside the bakery corner. Residents fear a fire if not inspected immediately.',
                'image_path' => 'complaints/sparking_transformer.jpg',
                'lat' => 24.9182,
                'lng' => 67.0324,
                'address' => 'Nazimabad No. 3 Commercial Lane, Karachi',
                'city' => 'Karachi',
                'status' => 'Pending',
                'priority' => 'Urgent',
                'moderation_status' => 'pending_review',
                'created_at' => Carbon::now()->subHours(3),
                'sla_deadline' => Carbon::now()->addHours(9),
                'upvotes' => 1,
            ],
            [
                'tracking' => 'FMC-2026-1032',
                'user' => $citizenBilal,
                'category' => $catMap['Overflowing Garbage Container'],
                'title' => 'Heaping Waste Bin Outside Sector F-10 Markaz Alley',
                'description' => 'Commercial dumpster behind the restaurant strip has overflowed onto the parking bay, emitting a strong foul odor and attracting rodents.',
                'image_path' => 'complaints/garbage_dump.jpg',
                'lat' => 33.6948,
                'lng' => 73.0124,
                'address' => 'Service Lane Behind F-10 Markaz, Islamabad',
                'city' => 'Islamabad',
                'status' => 'Pending',
                'priority' => 'High',
                'moderation_status' => 'pending_review',
                'created_at' => Carbon::now()->subHours(1),
                'sla_deadline' => Carbon::now()->addHours(23),
                'upvotes' => 1,
            ],
            [
                'tracking' => 'FMC-2026-1033',
                'user' => $citizenHamza,
                'category' => $catMap['Contaminated Water Supply'],
                'title' => 'Rust-Colored Smelly Water Supplied to Saddar Quarters',
                'description' => 'Tap water delivered during the morning schedule has turned turbid brown with visible sediment. Several children in the lane have reported stomach illness.',
                'image_path' => 'complaints/contaminated_water.jpg',
                'lat' => 33.5988,
                'lng' => 73.0532,
                'address' => 'Bank Road Residential Quarters, Saddar, Rawalpindi',
                'city' => 'Rawalpindi',
                'status' => 'Pending',
                'priority' => 'Urgent',
                'moderation_status' => 'pending_review',
                'created_at' => Carbon::now()->subMinutes(45),
                'sla_deadline' => Carbon::now()->addHours(18),
                'upvotes' => 1,
            ],

            // --- Rejected Complaints (Showing Unified Single 'Rejected' Status & Read More Modal) ---
            [
                'tracking' => 'FMC-2026-1034',
                'user' => $citizenDanial,
                'category' => $catMap['Blocked Storm Water Drain'],
                'title' => 'Private Courtyard Drain Backup Inside Apartment Building',
                'description' => 'Internal floor drain inside our private residential compound courtyard is backing up after washing cars and needs plumbing maintenance.',
                'image_path' => 'complaints/open_manhole.jpg',
                'lat' => 24.8891,
                'lng' => 67.0744,
                'address' => 'Private Compound, Bahadurabad, Karachi',
                'city' => 'Karachi',
                'status' => 'Rejected',
                'priority' => 'Low',
                'moderation_status' => 'rejected',
                'moderation_reason' => 'This issue is located inside a private apartment compound and falls outside municipal public infrastructure jurisdiction. Please contact your building management committee or a private plumber.',
                'created_at' => Carbon::now()->subDays(2),
                'sla_deadline' => Carbon::now()->subDays(1),
                'upvotes' => 1,
            ],
            [
                'tracking' => 'FMC-2026-1035',
                'user' => $citizenDanial,
                'category' => $catMap['Water Main Pipe Leakage'],
                'title' => 'Minor Garden Hose Leak Near Boundary Wall',
                'description' => 'Neighbor left their outdoor lawn tap dripping near the street boundary wall earlier today.',
                'image_path' => 'complaints/water_pipe_leak.jpg',
                'lat' => 24.9054,
                'lng' => 67.0811,
                'address' => 'Block 4, Gulshan-e-Iqbal, Karachi',
                'city' => 'Karachi',
                'status' => 'Rejected',
                'priority' => 'Low',
                'moderation_status' => 'rejected',
                'moderation_reason' => 'Private domestic tap, not municipal main.',
                'created_at' => Carbon::now()->subDays(1),
                'sla_deadline' => Carbon::now()->addHours(12),
                'upvotes' => 1,
            ],
        ];

        foreach ($seedComplaints as $sc) {
            $cat = $sc['category'];
            $modStatus = $sc['moderation_status'] ?? 'approved';
            $deptOfficer = $deptStaffMap[$cat->department_id] ?? $staffRoads;

            $complaint = Complaint::create([
                'tracking_number' => $sc['tracking'],
                'user_id' => $sc['user']->id,
                'category_id' => $cat->id,
                'department_id' => $cat->department_id,
                'city' => $sc['city'] ?? 'Karachi',
                'title' => $sc['title'],
                'description' => $sc['description'],
                'image_path' => $sc['image_path'] ?? null,
                'latitude' => $sc['lat'],
                'longitude' => $sc['lng'],
                'address' => $sc['address'],
                'status' => $sc['status'],
                'moderation_status' => $modStatus,
                'moderation_reason' => $sc['moderation_reason'] ?? null,
                'moderated_by' => in_array($modStatus, ['approved', 'rejected'], true) ? $superAdminUser->id : null,
                'moderated_at' => in_array($modStatus, ['approved', 'rejected'], true) ? Carbon::parse($sc['created_at'])->addMinutes(30) : null,
                'is_flagged' => $sc['is_flagged'] ?? false,
                'flag_reason' => $sc['flag_reason'] ?? null,
                'priority' => $sc['priority'],
                'sla_deadline' => $sc['sla_deadline'],
                'resolved_at' => $sc['resolved_at'] ?? null,
                'resolution_notes' => $sc['resolution_notes'] ?? null,
                'created_at' => $sc['created_at'],
                'updated_at' => $sc['resolved_at'] ?? $sc['created_at'],
            ]);

            // Status history
            StatusHistory::create([
                'complaint_id' => $complaint->id,
                'old_status' => null,
                'new_status' => 'Pending',
                'changed_by' => $sc['user']->id,
                'notes' => 'Complaint logged and mapped to ' . $cat->department->department_name . ' via state-machine engine.',
                'changed_at' => $sc['created_at'],
                'created_at' => $sc['created_at'],
            ]);

            if ($sc['status'] === 'In Progress' || $sc['status'] === 'Resolved') {
                StatusHistory::create([
                    'complaint_id' => $complaint->id,
                    'old_status' => 'Pending',
                    'new_status' => 'In Progress',
                    'changed_by' => $deptOfficer->id,
                    'notes' => 'Work order generated and ' . $cat->department->department_name . ' field inspection crew dispatched.',
                    'changed_at' => Carbon::parse($sc['created_at'])->addHours(3),
                    'created_at' => Carbon::parse($sc['created_at'])->addHours(3),
                ]);
            }

            if ($sc['status'] === 'Resolved') {
                StatusHistory::create([
                    'complaint_id' => $complaint->id,
                    'old_status' => 'In Progress',
                    'new_status' => 'Resolved',
                    'changed_by' => $deptOfficer->id,
                    'notes' => $sc['resolution_notes'] ?? 'Issue verified and repaired on site.',
                    'changed_at' => $sc['resolved_at'],
                    'created_at' => $sc['resolved_at'],
                ]);
            }

            if ($sc['status'] === 'Rejected') {
                StatusHistory::create([
                    'complaint_id' => $complaint->id,
                    'old_status' => 'Pending',
                    'new_status' => 'Rejected',
                    'changed_by' => $superAdminUser->id,
                    'notes' => 'Complaint rejected during moderation: ' . ($sc['moderation_reason'] ?? 'Out of municipal scope.'),
                    'changed_at' => Carbon::parse($sc['created_at'])->addHours(1),
                    'created_at' => Carbon::parse($sc['created_at'])->addHours(1),
                ]);
            }

            // Upvotes (reporting user + additional distinct citizens up to desired count)
            Upvote::firstOrCreate([
                'complaint_id' => $complaint->id,
                'user_id' => $sc['user']->id,
            ]);

            $targetUpvotes = min((int) ($sc['upvotes'] ?? 1), count($allCitizens));
            $added = 1;
            foreach ($allCitizens as $voter) {
                if ($added >= $targetUpvotes) {
                    break;
                }
                if ($voter->id !== $sc['user']->id) {
                    Upvote::firstOrCreate([
                        'complaint_id' => $complaint->id,
                        'user_id' => $voter->id,
                    ]);
                    $added++;
                }
            }

            // Citizen notification (strictly for the reporting citizen)
            Notification::create([
                'user_id' => $sc['user']->id,
                'complaint_id' => $complaint->id,
                'title' => "Complaint #{$sc['tracking']} Created",
                'message' => "Your complaint has been automatically routed to {$cat->department->department_name}.",
                'type' => 'status_change',
                'created_at' => $sc['created_at'],
            ]);

            // Super Admin notification for pending review complaints
            if ($modStatus === 'pending_review') {
                Notification::create([
                    'user_id' => $superAdminUser->id,
                    'complaint_id' => $complaint->id,
                    'title' => "New Complaint Pending Review #{$complaint->tracking_number}",
                    'message' => "A new complaint '{$complaint->title}' in {$complaint->city} requires moderation review.",
                    'type' => 'moderation_review',
                    'created_at' => $complaint->created_at,
                ]);
            }

            // Authority notification for the matching department officer in that specific city
            if ($modStatus === 'approved') {
                $matchingAuthority = User::where('role', 'authority')
                    ->where('department_id', $complaint->department_id)
                    ->where('city', $complaint->city)
                    ->first();

                if ($matchingAuthority) {
                    Notification::create([
                        'user_id' => $matchingAuthority->id,
                        'complaint_id' => $complaint->id,
                        'title' => "New Assigned Complaint #{$complaint->tracking_number}",
                        'message' => "A new {$complaint->priority} complaint in {$complaint->city} was assigned to your department.",
                        'type' => 'complaint_assigned',
                        'created_at' => $complaint->created_at,
                    ]);
                }
            }
        }
    }
}
