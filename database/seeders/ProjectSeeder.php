<?php

namespace Database\Seeders;

use App\Models\ImpactIndicator;
use App\Models\Milestone;
use App\Models\Programme;
use App\Models\Project;
use App\Models\ProjectUpdate;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Demo projects are intentionally disabled until GREEN BREATH publishes real projects.
        return;

        $projects = [
            [
                'code' => 'GBR-001',
                'programme_slug' => 'green-restoration-forestry',
                'slug' => 'mbezi-quarry-restoration',
                'title' => ['en' => 'Mbezi Quarry Restoration', 'sw' => 'Urejeshaji wa Chimbo la Mbezi'],
                'summary' => [
                    'en' => 'Rehabilitating an abandoned quarry into a safe, productive community landscape with native trees and a seedling enterprise.',
                    'sw' => 'Kurekebisha chimbo lililoachwa kuwa mandhari salama na yenye tija kwa jamii, lenye miti asilia na biashara ya miche.',
                ],
                'description' => [
                    'en' => '<p>The Mbezi quarry was abandoned after years of informal extraction, leaving steep unstable slopes, stagnant water and a site used for illegal dumping. Working with the surrounding community, GREEN BREATH is stabilising the slopes, establishing a native tree nursery and creating safe access paths.</p><p>The site is now a demonstration of how degraded extraction sites can be returned to community use while generating local employment in nursery production, planting and site maintenance.</p>',
                    'sw' => '<p>Chimbo la Mbezi liliachwa baada ya miaka ya uchimbaji usio rasmi, likiacha miteremko mikali isiyo imara, maji yaliyotuama na eneo lililotumika kwa utupaji taka haramu. Kwa kushirikiana na jamii iliyozunguka, GREEN BREATH inatuliza miteremko, kuanzisha kitalu cha miti asilia na kuunda njia salama za kupita.</p><p>Eneo hili sasa ni mfano wa jinsi maeneo ya uchimbaji yaliyoharibika yanaweza kurejeshwa kwa matumizi ya jamii huku yakizalisha ajira za ndani katika uzalishaji wa miche, upandaji na utunzaji wa eneo.</p>',
                ],
                'objectives' => [
                    'en' => ['Stabilise unstable quarry slopes.', 'Establish a community native seedling nursery.', 'Plant 10,000 native and useful trees.', 'Create safe access and community use areas.'],
                    'sw' => ['Kutuliza miteremko isiyo imara ya chimbo.', 'Kuanzisha kitalu cha miche asilia cha jamii.', 'Kupanda miti 10,000 asilia na yenye manufaa.', 'Kuunda njia salama na maeneo ya matumizi ya jamii.'],
                ],
                'location' => 'Mbezi Juu',
                'district' => 'Kinondoni',
                'region' => 'Dar es Salaam',
                'start_date' => '2024-03-01',
                'end_date' => '2026-12-31',
                'status' => 'active',
                'beneficiaries' => 850,
                'beneficiary_description' => [
                    'en' => 'Residents of Mbezi Juu and nearby streets, including youth nursery workers, women\'s groups and school children.',
                    'sw' => 'Wakazi wa Mbezi Juu na mitaa iliyo karibu, ikiwa ni pamoja na vijana wanaofanya kazi kitaluni, vikundi vya wanawake na watoto wa shule.',
                ],
                'budget' => 180000000,
                'funding_source' => [
                    'en' => 'Institutional grants, corporate partnership and individual donations.',
                    'sw' => 'Ruzuku za kitaasisi, ushirikiano wa makampuni na michango ya watu binafsi.',
                ],
                'image' => 'gallery/project-quarry.jpg',
                'gallery' => ['gallery/project-quarry.jpg', 'gallery/gallery-1.jpg', 'gallery/gallery-5.jpg', 'gallery/gallery-6.jpg'],
                'is_featured' => true,
            ],
            [
                'code' => 'GBR-002',
                'programme_slug' => 'green-restoration-forestry',
                'slug' => 'ngerengere-riverbank-restoration',
                'title' => ['en' => 'Ngerengere Riverbank Restoration', 'sw' => 'Urejeshaji wa Kingo za Mto Ngerengere'],
                'summary' => [
                    'en' => 'Stabilising eroded riverbanks, restoring native vegetation and reducing sedimentation in a priority catchment.',
                    'sw' => 'Kutuliza kingo za mto zilizomomonyoka, kurejesha mimea asilia na kupunguza mchanga katika bonde la kipaumbele.',
                ],
                'description' => [
                    'en' => '<p>Uncontrolled sand extraction and riverside cultivation have accelerated erosion along the Ngerengere river. GREEN BREATH is working with riverside farmers and local leaders to stabilise priority sections, replant native vegetation and agree on buffer zones that protect both the river and community livelihoods.</p>',
                    'sw' => '<p>Uchimbaji wa mchanga usiodhibitiwa na kilimo kando ya mto vimeongeza mmomonyoko wa kingo za Ngerengere. GREEN BREATH inafanya kazi na wakulima wa kando ya mto na viongozi wa ndani kutuliza sehemu za kipaumbele, kupanda mimea asilia na kukubaliana maeneo ya hifadhi yanayolinda mto na riziki za jamii.</p>',
                ],
                'objectives' => [
                    'en' => ['Stabilise 6 km of priority riverbank.', 'Replant native riverine species.', 'Reduce sedimentation in the watercourse.', 'Agree and mark community buffer zones.'],
                    'sw' => ['Kutuliza kilomita 6 za kingo za kipaumbele.', 'Kupanda aina asilia za mimea ya mto.', 'Kupunguza mchanga unaoingia kwenye mkondo wa maji.', 'Kukubaliana na kuweka alama za maeneo ya hifadhi ya jamii.'],
                ],
                'location' => 'Ngerengere',
                'district' => 'Morogoro',
                'region' => 'Morogoro',
                'start_date' => '2024-09-01',
                'end_date' => '2027-06-30',
                'status' => 'active',
                'beneficiaries' => 1200,
                'beneficiary_description' => [
                    'en' => 'Riverside farming households, fishermen and downstream water users.',
                    'sw' => 'Kaya za wakulima wa kando ya mto, wavuvi na watumiaji wa maji wa chini ya mto.',
                ],
                'budget' => 240000000,
                'funding_source' => [
                    'en' => 'Restoration grant funding and partner co-financing.',
                    'sw' => 'Ufadhili wa ruzuku za urejeshaji na ufadhili wa pamoja wa washirika.',
                ],
                'image' => 'gallery/project-river.jpg',
                'gallery' => ['gallery/project-river.jpg', 'gallery/gallery-2.jpg', 'gallery/gallery-9.jpg'],
                'is_featured' => true,
            ],
            [
                'code' => 'GBR-003',
                'programme_slug' => 'health-environment',
                'slug' => 'wazo-dumpsite-rehabilitation',
                'title' => ['en' => 'Wazo Dumpsite Rehabilitation', 'sw' => 'Urekebishaji wa Dampo la Wazo'],
                'summary' => [
                    'en' => 'Closing an uncontrolled dumpsite, reducing health risks and creating a community waste recovery system.',
                    'sw' => 'Kufunga dampo lisilodhibitiwa, kupunguza hatari za kiafya na kuunda mfumo wa jamii wa kurejesha taka.',
                ],
                'description' => [
                    'en' => '<p>The Wazo dumpsite has exposed nearby households and a primary school to smoke, pests and contaminated runoff. The project is progressively closing the site, introducing separated waste collection and supporting waste pickers to move into safer, better-paid recovery work.</p>',
                    'sw' => '<p>Dampo la Wazo limeweka kaya za karibu na shule ya msingi katika mfiduo wa moshi, wadudu na maji yaliyochafuliwa. Mradi unafunga eneo hatua kwa hatua, kuanzisha ukusanyaji wa taka zilizotenganishwa na kusaidia wakusanyaji taka kuhamia kazi salama na zenye malipo bora.</p>',
                ],
                'objectives' => [
                    'en' => ['Safely close the dumpsite.', 'Introduce separated waste collection for 500 households.', 'Reduce smoke, pests and contaminated runoff.', 'Support formal recovery work for waste pickers.'],
                    'sw' => ['Kufunga dampo kwa usalama.', 'Kuanzisha ukusanyaji wa taka zilizotenganishwa kwa kaya 500.', 'Kupunguza moshi, wadudu na maji yaliyochafuliwa.', 'Kusaidia kazi rasmi za urejeshaji kwa wakusanyaji taka.'],
                ],
                'location' => 'Wazo',
                'district' => 'Kinondoni',
                'region' => 'Dar es Salaam',
                'start_date' => '2025-01-15',
                'end_date' => '2026-09-30',
                'status' => 'active',
                'beneficiaries' => 1500,
                'beneficiary_description' => [
                    'en' => 'Households near the dumpsite, primary school pupils and informal waste pickers.',
                    'sw' => 'Kaya zilizo karibu na dampo, wanafunzi wa shule ya msingi na wakusanyaji taka wa kawaida.',
                ],
                'budget' => 95000000,
                'funding_source' => [
                    'en' => 'Municipal partnership and philanthropic grants.',
                    'sw' => 'Ushirikiano wa manispaa na ruzuku za hisani.',
                ],
                'image' => 'gallery/project-dumpsite.jpg',
                'gallery' => ['gallery/project-dumpsite.jpg', 'gallery/gallery-3.jpg'],
                'is_featured' => true,
            ],
            [
                'code' => 'GBR-004',
                'programme_slug' => 'green-restoration-forestry',
                'slug' => 'kunduchi-borrow-pit-regeneration',
                'title' => ['en' => 'Kunduchi Borrow Pit Regeneration', 'sw' => 'Urejeshaji wa Shimo la Udongo la Kunduchi'],
                'summary' => [
                    'en' => 'A planned regeneration of a large roadside borrow pit into a safe green buffer and community orchard.',
                    'sw' => 'Mpango wa kurejesha shimo kubwa la udongo kando ya barabara kuwa eneo salama la kijani na bustani ya jamii.',
                ],
                'description' => [
                    'en' => '<p>This planned project will reshape and stabilise a large roadside borrow pit, establish a community orchard and create a green buffer that reduces dust and accident risk. Community consultation and site surveys are underway.</p>',
                    'sw' => '<p>Mradi huu uliopangwa utabadilisha na kutuliza shimo kubwa la udongo kando ya barabara, kuanzisha bustani ya jamii na kuunda eneo la kijani linalopunguza vumbi na hatari ya ajali. Ushauri wa jamii na upimaji wa eneo unaendelea.</p>',
                ],
                'objectives' => [
                    'en' => ['Reshape and stabilise the pit.', 'Establish a community fruit and shade orchard.', 'Create a safe roadside green buffer.'],
                    'sw' => ['Kubadilisha na kutuliza shimo.', 'Kuanzisha bustani ya matunda na kivuli ya jamii.', 'Kuunda eneo salama la kijani kando ya barabara.'],
                ],
                'location' => 'Kunduchi',
                'district' => 'Kinondoni',
                'region' => 'Dar es Salaam',
                'start_date' => '2026-01-01',
                'end_date' => '2027-12-31',
                'status' => 'planned',
                'beneficiaries' => 600,
                'beneficiary_description' => [
                    'en' => 'Nearby residents, road users and local youth groups.',
                    'sw' => 'Wakazi wa karibu, watumiaji wa barabara na vikundi vya vijana vya ndani.',
                ],
                'budget' => 120000000,
                'funding_source' => [
                    'en' => 'Pending grant approval and corporate sponsorship.',
                    'sw' => 'Ruzuku inayosubiri idhini na udhamini wa makampuni.',
                ],
                'image' => 'gallery/project-borrowpit.jpg',
                'gallery' => ['gallery/project-borrowpit.jpg'],
                'is_featured' => false,
            ],
            [
                'code' => 'GBR-005',
                'programme_slug' => 'green-energy',
                'slug' => 'solar-for-schools',
                'title' => ['en' => 'Solar for Schools', 'sw' => 'Nishati ya Jua kwa Shule'],
                'summary' => [
                    'en' => 'Solar lighting and clean energy training for rural schools, improving study conditions and reducing energy costs.',
                    'sw' => 'Taa za jua na mafunzo ya nishati safi kwa shule za vijijini, kuboresha mazingira ya kusoma na kupunguza gharama za nishati.',
                ],
                'description' => [
                    'en' => '<p>Four schools receive solar lighting for classrooms and administrative spaces, alongside energy awareness sessions and a trained local technician for maintenance. The project reduces reliance on kerosene and disposable batteries while improving evening study options.</p>',
                    'sw' => '<p>Shule nne zinapata taa za jua kwa madarasa na maeneo ya utawala, pamoja na vikao vya uhamasishaji wa nishati na fundi wa ndani aliyefunzwa kwa matengenezo. Mradi unapunguza utegemezi wa mafuta ya taa na betri za kutupwa huku ukiboresha fursa za kusoma jioni.</p>',
                ],
                'objectives' => [
                    'en' => ['Install reliable solar lighting in four schools.', 'Train local technicians for maintenance.', 'Reduce school energy costs and kerosene use.'],
                    'sw' => ['Kufunga taa za jua za kuaminika katika shule nne.', 'Kufunza mafundi wa ndani kwa matengenezo.', 'Kupunguza gharama za nishati za shule na matumizi ya mafuta ya taa.'],
                ],
                'location' => 'Kisarawe',
                'district' => 'Kisarawe',
                'region' => 'Pwani',
                'start_date' => '2025-04-01',
                'end_date' => '2026-03-31',
                'status' => 'active',
                'beneficiaries' => 2400,
                'beneficiary_description' => [
                    'en' => 'Primary and secondary school pupils, teachers and school support staff.',
                    'sw' => 'Wanafunzi wa shule za msingi na sekondari, walimu na wafanyakazi wa shule.',
                ],
                'budget' => 75000000,
                'funding_source' => [
                    'en' => 'Corporate energy partnership.',
                    'sw' => 'Ushirikiano wa kampuni ya nishati.',
                ],
                'image' => 'gallery/project-solar.jpg',
                'gallery' => ['gallery/project-solar.jpg', 'gallery/gallery-4.jpg'],
                'is_featured' => true,
            ],
            [
                'code' => 'GBR-006',
                'programme_slug' => 'green-products-sustainable-materials',
                'slug' => 'eco-briquette-enterprise',
                'title' => ['en' => 'Eco-Briquette Enterprise', 'sw' => 'Biashara ya Briketi za Kibaiolojia'],
                'summary' => [
                    'en' => 'A completed community enterprise turning agricultural and organic waste into affordable cooking briquettes.',
                    'sw' => 'Biashara ya jamii iliyokamilika inayogeuza taka za kilimo na kikaboni kuwa briketi nafuu za kupikia.',
                ],
                'description' => [
                    'en' => '<p>The eco-briquette enterprise was established with a community youth group and is now producing affordable cooking fuel from agricultural residues and organic waste. The project reduced open burning, created local jobs and demonstrated a viable circular-economy model.</p>',
                    'sw' => '<p>Biashara ya briketi za kibaiolojia ilianzishwa na kikundi cha vijana wa jamii na sasa inazalisha mafuta nafuu ya kupikia kutoka mabaki ya kilimo na taka za kikaboni. Mradi ulipunguza uchomaji wazi, ukaunda ajira za ndani na kuonyesha mfano unaowezekana wa uchumi wa mzunguko.</p>',
                ],
                'objectives' => [
                    'en' => ['Establish a community briquette enterprise.', 'Reduce open burning of organic waste.', 'Create local employment and affordable fuel.'],
                    'sw' => ['Kuanzisha biashara ya briketi ya jamii.', 'Kupunguza uchomaji wazi wa taka za kikaboni.', 'Kuunda ajira za ndani na mafuta nafuu.'],
                ],
                'location' => 'Mbezi Juu',
                'district' => 'Kinondoni',
                'region' => 'Dar es Salaam',
                'start_date' => '2023-06-01',
                'end_date' => '2025-06-30',
                'status' => 'completed',
                'beneficiaries' => 320,
                'beneficiary_description' => [
                    'en' => 'Youth producers, waste collectors and low-income households.',
                    'sw' => 'Vijana wazalishaji, wakusanyaji taka na kaya za kipato cha chini.',
                ],
                'budget' => 45000000,
                'funding_source' => [
                    'en' => 'Seed grant and community enterprise loan.',
                    'sw' => 'Ruzuku ya kuanzia na mkopo wa biashara ya jamii.',
                ],
                'image' => 'gallery/project-briquette.jpg',
                'gallery' => ['gallery/project-briquette.jpg', 'gallery/gallery-8.jpg'],
                'is_featured' => false,
            ],
        ];

        $programmeIds = Programme::query()->pluck('id', 'slug');

        foreach ($projects as $index => $data) {
            $values = $data;
            $programmeId = $programmeIds[$values['programme_slug']] ?? null;
            unset($values['programme_slug'], $values['sort_order']);

            $project = Project::query()->updateOrCreate(
                ['code' => $data['code']],
                [
                    ...$values,
                    'programme_id' => $programmeId,
                    'manager_id' => 4,
                    'currency' => 'TZS',
                    'published_at' => now(),
                ],
            );

            Milestone::query()->where('project_id', $project->id)->delete();
            ProjectUpdate::query()->where('project_id', $project->id)->delete();
            ImpactIndicator::query()->where('project_id', $project->id)->delete();

            if (in_array($project->code, ['GBR-001', 'GBR-002', 'GBR-005'], true)) {
                $milestones = [
                    [
                        'title' => ['en' => 'Community consultation and site assessment', 'sw' => 'Ushauri wa jamii na tathmini ya eneo'],
                        'status' => 'completed',
                        'due_date' => '2024-06-30',
                        'completed_at' => '2024-06-20',
                    ],
                    [
                        'title' => ['en' => 'Site stabilisation and nursery establishment', 'sw' => 'Kutuliza eneo na kuanzisha kitalu'],
                        'status' => 'completed',
                        'due_date' => '2025-03-31',
                        'completed_at' => '2025-03-15',
                    ],
                    [
                        'title' => ['en' => 'Large-scale planting and community training', 'sw' => 'Upandaji mkubwa na mafunzo ya jamii'],
                        'status' => 'in_progress',
                        'due_date' => '2026-06-30',
                        'completed_at' => null,
                    ],
                    [
                        'title' => ['en' => 'Survival monitoring and handover plan', 'sw' => 'Ufuatiliaji wa uhai na mpango wa makabidhiano'],
                        'status' => 'pending',
                        'due_date' => '2026-12-31',
                        'completed_at' => null,
                    ],
                ];

                foreach ($milestones as $order => $milestone) {
                    Milestone::create([
                        'project_id' => $project->id,
                        ...$milestone,
                        'description' => [
                            'en' => 'Recorded in the project monitoring plan.',
                            'sw' => 'Imerekodiwa katika mpango wa ufuatiliaji wa mradi.',
                        ],
                        'sort_order' => $order + 1,
                    ]);
                }

                ProjectUpdate::create([
                    'project_id' => $project->id,
                    'title' => ['en' => 'Planting season progress', 'sw' => 'Maendeleo ya msimu wa upandaji'],
                    'body' => [
                        'en' => '<p>Community teams have completed the first planting cycle for this season. Survival checks are underway and additional seedlings are being raised to replace losses.</p>',
                        'sw' => '<p>Timu za jamii zimekamilisha mzunguko wa kwanza wa upandaji wa msimu huu. Ukaguzi wa uhai unaendelea na miche ya ziada inakuza ili kuchukua nafasi ya iliyopotea.</p>',
                    ],
                    'image' => $project->image,
                    'author_id' => 4,
                    'published_at' => now()->subDays(12),
                ]);
            }

            $indicators = match ($project->code) {
                'GBR-001' => [
                    ['name' => ['en' => 'Trees planted', 'sw' => 'Miti iliyopandwa'], 'unit' => 'trees', 'target' => 10000, 'achieved' => 7200, 'verified' => true],
                    ['name' => ['en' => 'Land under restoration', 'sw' => 'Ardhi inayorejeshwa'], 'unit' => 'hectares', 'target' => 12, 'achieved' => 8.5, 'verified' => true],
                    ['name' => ['en' => 'Nursery workers employed', 'sw' => 'Wafanyakazi wa kitalu walioajiriwa'], 'unit' => 'people', 'target' => 25, 'achieved' => 22, 'verified' => false],
                ],
                'GBR-002' => [
                    ['name' => ['en' => 'Riverbank stabilised', 'sw' => 'Kingo za mto zilizotulizwa'], 'unit' => 'km', 'target' => 6, 'achieved' => 2.4, 'verified' => true],
                    ['name' => ['en' => 'Native trees planted', 'sw' => 'Miti asilia iliyopandwa'], 'unit' => 'trees', 'target' => 15000, 'achieved' => 6100, 'verified' => false],
                ],
                'GBR-003' => [
                    ['name' => ['en' => 'Households with separated waste collection', 'sw' => 'Kaya zenye ukusanyaji wa taka zilizotenganishwa'], 'unit' => 'households', 'target' => 500, 'achieved' => 310, 'verified' => true],
                    ['name' => ['en' => 'Waste diverted from dumpsite', 'sw' => 'Taka zilizoelekezwa mbali na dampo'], 'unit' => 'tonnes', 'target' => 300, 'achieved' => 145, 'verified' => false],
                ],
                'GBR-005' => [
                    ['name' => ['en' => 'Schools with solar lighting', 'sw' => 'Shule zenye taa za jua'], 'unit' => 'schools', 'target' => 4, 'achieved' => 4, 'verified' => true],
                    ['name' => ['en' => 'Pupils benefiting', 'sw' => 'Wanafunzi wanaonufaika'], 'unit' => 'pupils', 'target' => 2400, 'achieved' => 2380, 'verified' => true],
                ],
                'GBR-006' => [
                    ['name' => ['en' => 'Briquettes produced', 'sw' => 'Briketi zilizozalishwa'], 'unit' => 'tonnes', 'target' => 120, 'achieved' => 138, 'verified' => true],
                    ['name' => ['en' => 'Jobs created', 'sw' => 'Ajira zilizoundwa'], 'unit' => 'jobs', 'target' => 15, 'achieved' => 18, 'verified' => true],
                ],
                default => [],
            };

            foreach ($indicators as $indicator) {
                ImpactIndicator::create([
                    'project_id' => $project->id,
                    'programme_id' => $project->programme_id,
                    'name' => $indicator['name'],
                    'unit' => $indicator['unit'],
                    'target_value' => $indicator['target'],
                    'achieved_value' => $indicator['achieved'],
                    'is_verified' => $indicator['verified'],
                    'verified_at' => $indicator['verified'] ? now()->subDays(20) : null,
                    'verified_by' => $indicator['verified'] ? 1 : null,
                    'notes' => [
                        'en' => $indicator['verified'] ? 'Verified through field monitoring records.' : 'Awaiting field verification.',
                        'sw' => $indicator['verified'] ? 'Imethibitishwa kupitia kumbukumbu za ufuatiliaji wa uwandani.' : 'Inasubiri uthibitisho wa uwandani.',
                    ],
                ]);
            }
        }
    }
}
