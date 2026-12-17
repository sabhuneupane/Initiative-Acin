<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\CompanyStatistic;
use App\Models\GalleryImage;
use App\Models\Project;
use App\Models\Publication;
use App\Models\Sector;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdmin();
        $this->seedContent();
    }

    private function seedAdmin(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if ($email && $password) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => env('ADMIN_NAME', 'ACIN Admin'),
                    'password' => Hash::make($password),
                    'is_admin' => true,
                    'email_verified_at' => now(),
                ]
            );
        }
    }

    private function seedContent(): void
    {
        foreach ([['50+', 'Projects'], ['15+', 'Sectors'], ['100+', 'Publications']] as $i => [$value, $label]) {
            CompanyStatistic::updateOrCreate(['label' => $label], ['value' => $value, 'sort_order' => $i]);
        }

        $services = [['fa-search', 'Research and Studies', 'Evidence-based research and analytical studies for informed decision-making.'], ['fa-check-square', 'Monitoring & Evaluation', 'Comprehensive M&E systems for project effectiveness and accountability.'], ['fa-file-alt', 'Development Planning', 'Strategic planning and development frameworks for sustainable growth.'], ['fa-briefcase', 'Project Development', 'End-to-end project design, implementation and management support.'], ['fa-users', 'Training & Capacity Building', 'Capacity development and institutional strengthening.'], ['fa-chart-bar', 'Data Management & Analysis', 'Data systems, analysis and evidence-based insights.'], ['fa-shield-alt', 'Governance & Accountability', 'Governance systems and accountability frameworks.'], ['fa-cog', 'Technical Consultancy', 'Specialized technical advisory for complex development challenges.'], ['fa-coins', 'Revenue Improvement Action Plan', 'Orientation on local-level taxation and revenue resources, revenue potential studies, field surveys of major revenue sources, and preparation of Revenue Improvement Action Plans for municipalities.'], ['fa-map', 'Periodic Plan Preparation', 'Plan formulation with sectoral committees, technical support to committees, workshops with political parties, municipal executives, officials and line agencies, and long-term vision, five-year strategies, goals, programmes and budgeting.'], ['fa-venus-mars', 'Gender Equality and Social Inclusion (GESI) Audit', 'Document review and analysis of gender and inclusion, assessment of gender representation in the municipality, consultation with municipal authorities, and findings sharing with recommendations.'], ['fa-graduation-cap', 'Capacity Development Plan', 'Document review, checklists and interviews, assessment of institutional capacities, and preparation and sharing of capacity development plans.'], ['fa-id-card', 'Profile Preparation', 'Survey design and enumerator training, data collection, tabulation and chart preparation, and municipal and institutional profile preparation and updating.'], ['fa-bullhorn', 'Public Hearing', 'Document review and issue identification, consultation with line agencies and authorities, exit polls and citizen report cards, public hearing facilitation and reporting.'], ['fa-clipboard-check', 'Social Audit', 'Design of modules and checklists, review of progress reports, baseline analysis, interviews and focus group discussions, recommendations and mass-meeting sharing.'], ['fa-search-dollar', 'Revenue Potential Study', 'Orientation on decentralization and revenue sources, field surveys of major revenue sources, and findings sharing with local governments.']];
        foreach ($services as $i => [$icon, $name, $description]) {
            Service::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'icon' => $icon, 'description' => $description, 'published' => true, 'sort_order' => $i]
            );
        }

        $sectors = [['fa-hands-helping', 'Social Accountability', 'Social audit, public hearing, community score cards, citizen report cards and public audit.'], ['fa-drafting-compass', 'Participatory Planning', 'Periodic planning, strategic planning and master planning with local governments and communities.'], ['fa-search', 'Research & Assessment', 'Baseline and feasibility studies, impact assessment, perception studies and social research.'], ['fa-users-cog', 'Capacity Development', 'Training, orientation and mentoring, organizational development planning and profile preparation.'], ['fa-landmark', 'Governance & Public Administration', 'Governance systems, organization and management surveys, and policy and guideline preparation.'], ['fa-coins', 'Local Revenue & Finance', 'Revenue improvement action plans, revenue potential studies and financial management support.'], ['fa-leaf', 'Environment', 'Initial Environmental Examination (IEE), Environmental Impact Assessment (EIA) and natural resource mapping.'], ['fa-chart-line', 'Data, Monitoring & Evaluation', 'Data management and analysis, monitoring systems, project evaluation and plan review.'], ['fa-venus-mars', 'Gender & Social Inclusion', 'Gender audit, GESI audit, DAG and poverty mapping, and inclusion analysis.']];
        foreach ($sectors as $i => [$icon, $name, $description]) {
            Sector::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'icon' => $icon, 'description' => $description, 'published' => true, 'sort_order' => $i]
            );
        }

        $projects = [['2014–2024', 'Periodic Plan', 'Municipalities including Shivaraj, Malika, Icchyakamana, Parwanipur, Palungtar, Manahari, Birgunj Metropolitan City, Nijgadh and Nagarjun'], ['2023–2024', 'Organization and Management Survey', 'Bhanu, Devchuli, Tarakeshwor and Ratnanagar Municipalities'], ['2015–2024', 'Capacity Development Plan Preparation', 'Municipalities including Byas, Bharatpur and Birgunj Metropolitan Cities, Baglung, Ratnanagar, Kawasoti and Pokhara Metropolitan City'], ['2015–2024', 'Public Hearing', 'Lalitpur, Birgunj, Byas and Bharatpur Metropolitan Cities'], ['2015–2023', 'Revenue Improvement Action Plan', 'Municipalities across Nepal, including Bharatpur and Hetauda Sub-Metropolitan Cities, Gaidakot, Thaha, Hariwon, Birgunj, Parsagadhi, Lalbandi, Tokha, Godawari, Chandrapur, Paterwa Sughauli, Bishrampur, Jeetpur Simara and Kawasoti'], ['2013–2024', 'Gender Equality and Social Inclusion (GESI) Audit', 'Municipalities including Khairahani, Myagde, Madhyabindu, Lalitpur Metropolitan City, Byas, Shivaraj, Budhanilkantha and Bharatpur Metropolitan City'], ['2014–2016', 'Profile Preparation', 'Parwanipur, Byas and Birgunj Metropolitan City'], ['2012–2016', 'Social Audits', 'Municipalities including Nepalganj, Byas, Kamalaimai, Ratnanagar, Rajbiraj, Bharatpur Metropolitan City, Gadimai, Bandipur and Gaur'], ['2022–2023', 'Local Economic Development Plan', 'Ministry of Federal Affairs & General Administration; Aanbukhaireni Rural Municipality'], ['2020–2023', 'Scrap Yard Revenue Projection', 'Kathmandu and Lalitpur Metropolitan Cities'], ['2013–2015', 'District Profile Preparation', 'District Development Committees of Bara, Bardiya, Rolpa and Chitwan'], ['2013–2015', 'Revenue Potential Study', 'District Development Committees and municipalities including Parsa, Humla, Kailali, Nepalgunj, Ramgram, Birgunj and Guleria'], ['2014', 'Initial Environmental Examination (IEE)', 'Slaughterhouse building, Kalaiya Municipality; Babai, Mankhola and Duduwa rivers, Bardiya'], ['2016', 'Minimum Conditions and Performance Measures Analysis', 'LGCDP / Ministry of Federal Affairs and Local Development'], ['2013–2015', 'Tracer Study and Labour Market Survey', 'Council for Technical Education and Vocational Training (CTEVT)'], ['2015', 'Tourism Plan of Pokhara', 'Pokhara Sub-Metropolitan City']];
        foreach ($projects as $i => [$years, $title, $client]) {
            Project::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'client_organization' => $client,
                    'description' => $years,
                    'status' => 'completed',
                    'published' => true,
                    'featured' => $i < 6,
                    'sort_order' => $i,
                ]
            );
        }

        $clients = [['Metropolitan & Sub-Metropolitan Cities', 'Kathmandu, Lalitpur, Bharatpur, Birgunj and Pokhara Metropolitan Cities, and Hetauda Sub-Metropolitan City.'], ['Municipalities & Rural Municipalities', 'Municipalities including Shivaraj, Palungtar, Nagarjun, Nijgadh, Bhanu, Devchuli, Tarakeshwor, Ratnanagar, Gaidakot, Thaha, Tokha, Godawari, Kawasoti, Khairahani, Budhanilkantha, Byas and Bandipur; rural municipalities including Malika, Icchyakamana, Manahari and Aanbukhaireni.'], ['Government Agencies', 'Ministry of Federal Affairs & General Administration; Ministry of Economic Affairs, Government of Gandaki Province; Provincial Policy and Planning Commission; CTEVT; and District Development Committees.'], ['Development Partners & Civil Society', 'Development partners, NGOs, private sector organizations, consumer committees and community organizations.']];
        foreach ($clients as $i => [$name, $description]) {
            Client::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description, 'published' => true, 'sort_order' => $i]
            );
        }

        $publications = [['fa-map', 'Periodic & Strategic Plans', 'Municipal periodic plans with long-term vision, five-year strategies, programmes and budgeting.'], ['fa-coins', 'Revenue Improvement Action Plans', 'Revenue potential studies and action plans to strengthen local government revenue.'], ['fa-venus-mars', 'GESI Audit Reports', 'Gender equality and social inclusion audit findings and recommendations for municipalities.'], ['fa-clipboard-check', 'Social Audit & Public Hearing Reports', 'Findings, citizen feedback and recommendations from social audits and public hearings.'], ['fa-id-card', 'Municipal & District Profiles', 'Resource, district and municipal profiles prepared from field data collection and analysis.'], ['fa-graduation-cap', 'Capacity Development Plans', 'Institutional capacity assessments and capacity development plans for local governments.'], ['fa-leaf', 'Environmental Studies', 'Initial Environmental Examination (IEE) and environmental assessment reports.'], ['fa-chart-bar', 'Research & Survey Reports', 'Baseline, tracer, labour market and perception studies, and policy and guideline documents.']];
        foreach ($publications as $i => [$icon, $title, $description]) {
            Publication::updateOrCreate(
                ['slug' => Str::slug($title)],
                ['title' => $title, 'description' => $description, 'published' => true, 'sort_order' => $i]
            );
        }

        $team = [['Dr. Shesh Raman Neupane', 'PhD in Sociology, with 20+ years of expertise in good governance, local-level planning, social accountability, GESI audit, local development, organizational development and social research.'], ['Dr. Mana Hari Dhakal', 'PhD in Sociology, with 20+ years of expertise in social research, grant making, socio-cultural analysis, DAG mapping and gender analysis.'], ['Ms. Chandra Neupane', 'MA in Nepali and Rural Development, with 15 years of experience in community development, trainings, communication, and health and nutrition.'], ['Mr. Maniram Singh Mahat', '25 years in urban development, with strong knowledge of city planning, public administration, municipal governance, coordination and research.'], ['Mr. Krishna Prasad Bhandari', 'Master in Finance, with 30 years of experience in finance management, community mobilization, evaluation and monitoring.'], ['Mr. Surendra Wagle', 'MA in Anthropology, with 20+ years of experience in nature conservation, local-level planning, digital profiling, supervision, environment, social accountability and impact studies.'], ['Mr. Pravakar Pandit', 'MBA and MA in Sociology, with 15 years of experience in accountability, road and infrastructure, community development, third-party monitoring and statistical analysis.'], ['Ms. Seema Rajouria', 'Expertise in communication and conflict management, with 15 years of experience in the field.'], ['Mr. Mahesh Ghimire', 'MPhil in Administration Management, with 15 years of experience in feasibility studies, research, management, assessment and revenue studies.'], ['Ms. Sawar Basnet Thapa', 'LLM, local governance expert with 12+ years of insights and advocacy experience at national and local level.'], ['Mrs. Krishna Maya Rijal', 'MA in Sociology, specializing in sociology and gender studies, with 15+ years of experience in monitoring and evaluation of social accountability tools, project management and capacity development for local government officials.'], ['Mr. Pramod Bhattarai', 'PhD candidate in Political Sociology, with 10+ years of expertise in local government and planning, social research and analysis, reporting, design, human trafficking and corruption.'], ['Mr. Umesh Adhikari', 'MA in Sociology, with expertise in project management, peace reconciliation and reconstruction, and 10+ years of experience.'], ['Mrs. Sangita Pokharel Bastakoti', 'MA in Sociology and Anthropology, with 12+ years of experience in partnership management, programme planning, management, monitoring and evaluation, and sustainability.'], ['Mr. Chay Garde', 'Qualified urban planner with an MA in Environment (Sustainable Cities and Regions), and 10+ years of international experience in local government, project management, research and development, urban design, DRR and GIS.'], ['Ms. Sabhyata Neupane', 'ACCA finalist and MBA student, with about 5 years of experience in the financial and audit sector. She oversees general functions of the company related to contract agreements, human resources, finance and accounts.']];
        foreach ($team as $i => [$name, $bio]) {
            TeamMember::updateOrCreate(
                ['name' => $name],
                ['bio' => $bio, 'published' => true, 'featured' => $i < 6, 'sort_order' => $i]
            );
        }

        GalleryImage::updateOrCreate(
            ['path' => 'images/homepage.jpg'],
            ['caption' => 'ACIN consultancy work in Nepal', 'published' => true, 'sort_order' => 0]
        );
        GalleryImage::updateOrCreate(
            ['path' => 'images/logo.png'],
            ['caption' => 'Accountability Initiative Pvt. Ltd.', 'published' => true, 'sort_order' => 1]
        );
    }
}
