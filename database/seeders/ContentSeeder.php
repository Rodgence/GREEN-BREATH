<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Partner;
use App\Models\Publication;
use App\Models\TeamMember;
use App\Models\VolunteerOpportunity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->categories();
        $this->team();
        $this->partners();
        $this->publications();
        $this->articles();
        $this->opportunities();
    }

    protected function categories(): void
    {
        $categories = [
            ['slug' => 'project-updates', 'name' => ['en' => 'Project updates', 'sw' => 'Taarifa za miradi']],
            ['slug' => 'environmental-news', 'name' => ['en' => 'Environmental news', 'sw' => 'Habari za mazingira']],
            ['slug' => 'community-stories', 'name' => ['en' => 'Community stories', 'sw' => 'Hadithi za jamii']],
            ['slug' => 'announcements', 'name' => ['en' => 'Announcements', 'sw' => 'Matangazo']],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [...$category, 'type' => 'article', 'description' => null],
            );
        }
    }

    protected function team(): void
    {
        $team = [
            [
                'name' => 'Dr. Amina Mwinyi',
                'role' => ['en' => 'Executive Director', 'sw' => 'Mkurugenzi Mtendaji'],
                'bio' => [
                    'en' => 'Amina leads GREEN BREATH\'s strategy, partnerships and accountability. She has worked on community-led land restoration and environmental governance in Tanzania for over fifteen years.',
                    'sw' => 'Amina anaongoza mkakati, ushirikiano na uwajibikaji wa GREEN BREATH. Amefanya kazi kuhusu urejeshaji wa ardhi unaoongozwa na jamii na utawala wa mazingira nchini Tanzania kwa zaidi ya miaka kumi na mitano.',
                ],
                'photo' => null,
                'email' => 'director@greenbreath.org',
            ],
            [
                'name' => 'Joseph Mwakalinga',
                'role' => ['en' => 'Programmes Manager', 'sw' => 'Meneja wa Programu'],
                'bio' => [
                    'en' => 'Joseph coordinates field programmes, restoration planning and impact monitoring across programme areas and project sites.',
                    'sw' => 'Joseph anaratibu programu za uwandani, upangaji wa urejeshaji na ufuatiliaji wa matokeo katika maeneo ya programu na maeneo ya miradi.',
                ],
                'photo' => null,
                'email' => 'projects@greenbreath.org',
            ],
            [
                'name' => 'Fatuma Salehe',
                'role' => ['en' => 'Finance & Compliance Officer', 'sw' => 'Afisa Fedha na Uzingatiaji'],
                'bio' => [
                    'en' => 'Fatuma manages financial controls, donation reconciliation, procurement compliance and transparent reporting.',
                    'sw' => 'Fatuma anasimamia udhibiti wa fedha, upatanisho wa michango, uzingatiaji wa ununuzi na utoaji ripoti wa uwazi.',
                ],
                'photo' => null,
                'email' => 'finance@greenbreath.org',
            ],
            [
                'name' => 'Baraka Nyerere',
                'role' => ['en' => 'Volunteer & Community Coordinator', 'sw' => 'Mratibu wa Wajitoleaji na Jamii'],
                'bio' => [
                    'en' => 'Baraka works with community groups, volunteers and schools to organise restoration activities and local learning.',
                    'sw' => 'Baraka anafanya kazi na vikundi vya jamii, wajitoleaji na shule kuratibu shughuli za urejeshaji na kujifunza kwa jamii.',
                ],
                'photo' => null,
                'email' => 'volunteers@greenbreath.org',
            ],
        ];

        foreach ($team as $index => $member) {
            TeamMember::query()->updateOrCreate(
                ['name' => $member['name']],
                [...$member, 'sort_order' => $index + 1, 'is_active' => true],
            );
        }
    }

    protected function partners(): void
    {
        $partners = [
            ['name' => 'Kinondoni Municipal Council', 'category' => 'Government', 'website' => null],
            ['name' => 'Tanzania Forest Services', 'category' => 'Government', 'website' => null],
            ['name' => 'Green Future Foundation', 'category' => 'Development partner', 'website' => null],
            ['name' => 'Coastal Communities Network', 'category' => 'Community organisation', 'website' => null],
            ['name' => 'Eastland Energy Ltd', 'category' => 'Corporate', 'website' => null],
            ['name' => 'University of Dar es Salaam - Environmental Studies', 'category' => 'Research', 'website' => null],
        ];

        foreach ($partners as $index => $partner) {
            Partner::query()->updateOrCreate(
                ['slug' => Str::slug($partner['name'])],
                [
                    ...$partner,
                    'description' => [
                        'en' => 'A valued partner supporting GREEN BREATH restoration, knowledge and community programmes.',
                        'sw' => 'Mshirika muhimu anayesaidia programu za urejeshaji, maarifa na jamii za GREEN BREATH.',
                    ],
                    'is_public' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }

    protected function publications(): void
    {
        Storage::disk('public')->makeDirectory('publications');

        $publications = [
            [
                'slug' => 'green-breath-annual-report-2025',
                'title' => ['en' => 'GREEN BREATH Annual Report 2025', 'sw' => 'Ripoti ya Mwaka ya GREEN BREATH 2025'],
                'description' => [
                    'en' => 'Programme results, financial summary and organisational highlights for 2025.',
                    'sw' => 'Matokeo ya programu, muhtasari wa fedha na mambo makuu ya taasisi kwa 2025.',
                ],
                'type' => 'annual_report',
                'file' => 'annual-report-2025.html',
            ],
            [
                'slug' => 'restoration-field-guide',
                'title' => ['en' => 'Community Restoration Field Guide', 'sw' => 'Mwongozo wa Uwandani wa Urejeshaji wa Jamii'],
                'description' => [
                    'en' => 'Practical guidance for site assessment, native species selection and survival monitoring.',
                    'sw' => 'Mwongozo wa vitendo wa tathmini ya eneo, uchaguzi wa aina asilia na ufuatiliaji wa uhai.',
                ],
                'type' => 'research',
                'file' => 'restoration-field-guide.html',
            ],
            [
                'slug' => 'waste-to-value-policy-brief',
                'title' => ['en' => 'Waste to Value: Policy Brief', 'sw' => 'Taka kuwa Thamani: Muhtasari wa Sera'],
                'description' => [
                    'en' => 'Recommendations for safer, fairer community waste recovery in urban Tanzania.',
                    'sw' => 'Mapendekezo ya urejeshaji taka salama na wa haki katika maeneo ya mijini Tanzania.',
                ],
                'type' => 'policy',
                'file' => 'waste-to-value-policy-brief.html',
            ],
        ];

        foreach ($publications as $index => $publication) {
            $path = 'publications/'.$publication['file'];
            Storage::disk('public')->put($path, $this->publicationHtml($publication['title']['en'], $publication['description']['en']));

            Publication::query()->updateOrCreate(
                ['slug' => $publication['slug']],
                [
                    'title' => $publication['title'],
                    'description' => $publication['description'],
                    'type' => $publication['type'],
                    'file_path' => $path,
                    'cover_image' => 'gallery/gallery-5.jpg',
                    'published_at' => now()->subMonths($index + 1)->toDateString(),
                    'is_public' => true,
                ],
            );
        }
    }

    protected function publicationHtml(string $title, string $description): string
    {
        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{$title}</title>
    <style>
        body { font-family: Georgia, serif; max-width: 720px; margin: 48px auto; color: #10291f; line-height: 1.7; padding: 0 24px; }
        h1 { color: #0b3d2e; }
        .brand { letter-spacing: 4px; font-family: Arial, sans-serif; font-size: 12px; color: #2f9e44; }
        footer { margin-top: 48px; border-top: 1px solid #d7e3da; padding-top: 16px; font-family: Arial, sans-serif; font-size: 12px; color: #5b7065; }
    </style>
</head>
<body>
    <p class="brand">GREEN BREATH</p>
    <h1>{$title}</h1>
    <p><strong>{$description}</strong></p>
    <p>This publication is part of GREEN BREATH's commitment to transparent reporting and shared learning. It summarises programme approaches, verified results and lessons from our restoration sites and community partnerships.</p>
    <p>GREEN BREATH is a Tanzanian environmental NGO registered as 00NGO/R/10323, based in Mbezi Juu, Kinondoni, Dar es Salaam.</p>
    <footer>Restoring the Land. Renewing Livelihoods. · director@greenbreath.org</footer>
</body>
</html>
HTML;
    }

    protected function articles(): void
    {
        $categories = Category::query()->pluck('id', 'slug');

        $articles = [
            [
                'slug' => 'mbezi-quarry-comes-back-to-life',
                'category' => 'project-updates',
                'title' => ['en' => 'Mbezi quarry comes back to life', 'sw' => 'Chimbo la Mbezi larejea uhai'],
                'excerpt' => [
                    'en' => 'Eight months after stabilisation began, native seedlings and community teams are transforming an abandoned quarry.',
                    'sw' => 'Miezi minane baada ya utulizaji kuanza, miche asilia na timu za jamii zinabadilisha chimbo lililoachwa.',
                ],
                'body' => [
                    'en' => '<p>When restoration work began at the Mbezi quarry, the site was steep, unstable and used for illegal dumping. Today, contour lines, erosion controls and a community nursery are visible from the road.</p><p>"We used to avoid this place," says Neema, a member of the nursery group. "Now we come here every morning. The seedlings are ours and the site is becoming useful again."</p><p>The next phase focuses on survival monitoring and expanding native planting along the upper slope.</p>',
                    'sw' => '<p>Kazi ya urejeshaji ilipoanza katika chimbo la Mbezi, eneo lilikuwa na miteremko mikali, lisilo imara na lilitumika kwa utupaji taka haramu. Leo, mistari ya kontua, udhibiti wa mmomonyoko na kitalu cha jamii vinaonekana kutoka barabara.</p><p>"Tulikuwa tukiepuka eneo hili," anasema Neema, mwanachama wa kikundi cha kitalu. "Sasa tunakuja kila asubuhi. Miche ni yetu na eneo linakuwa na matumizi tena."</p><p>Awamu inayofuata inazingatia ufuatiliaji wa uhai na kupanua upandaji wa mimea asilia kwenye mteremko wa juu.</p>',
                ],
                'image' => 'gallery/project-quarry.jpg',
                'tags' => ['restoration', 'Mbezi', 'quarry'],
                'featured' => true,
                'days_ago' => 5,
            ],
            [
                'slug' => 'why-riverbanks-matter-for-everyone',
                'category' => 'environmental-news',
                'title' => ['en' => 'Why riverbanks matter for everyone downstream', 'sw' => 'Kwa nini kingo za mito ni muhimu kwa kila mtu chini ya mto'],
                'excerpt' => [
                    'en' => 'Healthy riverbanks protect farms, water quality and homes. Restoring them is a shared responsibility.',
                    'sw' => 'Kingo zenye afya hulinda mashamba, ubora wa maji na nyumba. Kuzirejesha ni jukumu la pamoja.',
                ],
                'body' => [
                    'en' => '<p>Riverbanks are the interface between land and water. When they erode, soil enters the river, water quality declines and the land beside it becomes less stable.</p><p>Native vegetation holds soil together, slows flood flows and creates habitat. Community buffer zones give those functions room to work.</p><p>Our Ngerengere project is testing a practical model: stabilise priority sections, replant native species and agree with riverside users on how the buffer will be protected.</p>',
                    'sw' => '<p>Kingo za mito ni sehemu ya makutano kati ya ardhi na maji. Zinapomomonyoka, udongo unaingia mtoni, ubora wa maji unapungua na ardhi iliyo kando inakuwa isiyo imara.</p><p>Mimea asilia hushikilia udongo pamoja, hupunguza kasi ya mafuriko na huunda makazi ya viumbe. Maeneo ya hifadhi ya jamii hutoa nafasi kwa kazi hizo kufanya kazi.</p><p>Mradi wetu wa Ngerengere unajaribu mfano wa vitendo: tuliza sehemu za kipaumbele, panda mimea asilia na kukubaliana na watumiaji wa kando ya mto jinsi eneo la hifadhi litakavyolindwa.</p>',
                ],
                'image' => 'gallery/project-river.jpg',
                'tags' => ['rivers', 'erosion', 'water'],
                'featured' => true,
                'days_ago' => 18,
            ],
            [
                'slug' => 'volunteers-plant-3000-trees',
                'category' => 'community-stories',
                'title' => ['en' => 'Volunteers plant 3,000 trees in a single season', 'sw' => 'Wajitoleaji wapanda miti 3,000 katika msimu mmoja'],
                'excerpt' => [
                    'en' => 'School clubs, youth groups and local volunteers joined forces across three restoration sites.',
                    'sw' => 'Klabu za shule, vikundi vya vijana na wajitoleaji wa ndani waliungana katika maeneo matatu ya urejeshaji.',
                ],
                'body' => [
                    'en' => '<p>More than 200 volunteers took part in this season\'s planting days, contributing over 3,000 native seedlings across three sites.</p><p>Volunteers received practical training in planting, mulching and early survival checks. School clubs will continue monitoring the trees closest to their campuses.</p><p>If you would like to join the next planting season, register through our volunteer page.</p>',
                    'sw' => '<p>Zaidi ya wajitoleaji 200 walishiriki katika siku za upandaji za msimu huu, wakichangia miche asilia zaidi ya 3,000 katika maeneo matatu.</p><p>Wajitoleaji walipata mafunzo ya vitendo ya upandaji, uwekaji matandazo na ukaguzi wa mapema wa uhai. Klabu za shule zitaendelea kufuatilia miti iliyo karibu na shule zao.</p><p>Ikiwa ungependa kujiunga na msimu ujao wa upandaji, jisajili kupitia ukurasa wetu wa kujitolea.</p>',
                ],
                'image' => 'gallery/gallery-6.jpg',
                'tags' => ['volunteers', 'tree planting'],
                'featured' => false,
                'days_ago' => 32,
            ],
            [
                'slug' => 'green-breath-annual-report-2025-released',
                'category' => 'announcements',
                'title' => ['en' => 'GREEN BREATH Annual Report 2025 released', 'sw' => 'Ripoti ya Mwaka ya GREEN BREATH 2025 imetolewa'],
                'excerpt' => [
                    'en' => 'Our latest annual report presents verified impact, financial results and lessons from the year.',
                    'sw' => 'Ripoti yetu mpya ya mwaka inawasilisha matokeo yaliyothibitishwa, matokeo ya fedha na masomo ya mwaka.',
                ],
                'body' => [
                    'en' => '<p>The 2025 annual report is now available in the publications section. It covers programme results, verified impact indicators, financial performance and organisational developments.</p><p>We are committed to transparent reporting. Financial figures in the report are derived from verified donation records and reconciled statements.</p>',
                    'sw' => '<p>Ripoti ya mwaka 2025 sasa inapatikana katika sehemu ya machapisho. Inashughulikia matokeo ya programu, viashiria vya matokeo vilivyothibitishwa, utendaji wa fedha na maendeleo ya taasisi.</p><p>Tumejitolea kwa utoaji ripoti wa uwazi. Takwimu za fedha katika ripoti zinatokana na kumbukumbu za michango zilizothibitishwa na taarifa zilizopatanishwa.</p>',
                ],
                'image' => 'gallery/gallery-5.jpg',
                'tags' => ['annual report', 'transparency'],
                'featured' => false,
                'days_ago' => 54,
            ],
            [
                'slug' => 'wazo-waste-collection-begins',
                'category' => 'project-updates',
                'title' => ['en' => 'Separated waste collection begins in Wazo', 'sw' => 'Ukusanyaji wa taka zilizotenganishwa waanza Wazo'],
                'excerpt' => [
                    'en' => 'The first 150 households are now served by a new separated collection route.',
                    'sw' => 'Kaya 150 za kwanza sasa zinahudumiwa na njia mpya ya ukusanyaji zilizotenganishwa.',
                ],
                'body' => [
                    'en' => '<p>A new waste collection route has begun serving the first 150 households around the Wazo dumpsite. Organic waste is being directed to composting, while plastics and metals are sorted for recovery.</p><p>The project team is working with waste pickers to ensure safer conditions and fairer prices for recovered materials.</p>',
                    'sw' => '<p>Njia mpya ya ukusanyaji taka imeanza kuhudumia kaya 150 za kwanza karibu na dampo la Wazo. Taka za kikaboni zinaelekezwa kwenye mboji, wakati plastiki na metali zinatenganishwa kwa urejeshaji.</p><p>Timu ya mradi inafanya kazi na wakusanyaji taka kuhakikisha mazingira salama na bei za haki kwa vifaa vilivyorejeshwa.</p>',
                ],
                'image' => 'gallery/gallery-3.jpg',
                'tags' => ['waste', 'Wazo', 'health'],
                'featured' => false,
                'days_ago' => 73,
            ],
        ];

        foreach ($articles as $data) {
            Article::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id' => $categories[$data['category']] ?? null,
                    'author_id' => 5,
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'body' => $data['body'],
                    'image' => $data['image'],
                    'tags' => $data['tags'],
                    'status' => 'published',
                    'is_featured' => $data['featured'],
                    'published_at' => now()->subDays($data['days_ago']),
                ],
            );
        }
    }

    protected function opportunities(): void
    {
        $opportunities = [
            [
                'title' => ['en' => 'Tree planting volunteer', 'sw' => 'Mjitoleaji wa upandaji miti'],
                'description' => [
                    'en' => 'Join community planting days at Mbezi and Ngerengere. Training, tools and transport are provided.',
                    'sw' => 'Jiunge na siku za upandaji za jamii Mbezi na Ngerengere. Mafunzo, zana na usafiri vinatolewa.',
                ],
                'location' => 'Dar es Salaam / Morogoro',
                'commitment' => 'One Saturday per month',
                'slots' => 40,
            ],
            [
                'title' => ['en' => 'School environmental club mentor', 'sw' => 'Mshauri wa klabu ya mazingira shuleni'],
                'description' => [
                    'en' => 'Support a school club with practical activities, monitoring and environmental learning.',
                    'sw' => 'Saidia klabu ya shule kwa shughuli za vitendo, ufuatiliaji na kujifunza kuhusu mazingira.',
                ],
                'location' => 'Kinondoni',
                'commitment' => 'Two afternoons per month',
                'slots' => 12,
            ],
            [
                'title' => ['en' => 'Community waste data volunteer', 'sw' => 'Mjitoleaji wa data za taka za jamii'],
                'description' => [
                    'en' => 'Help record collection data and support the Wazo waste-to-value team.',
                    'sw' => 'Saidia kurekodi data za ukusanyaji na kusaidia timu ya Wazo ya taka kuwa thamani.',
                ],
                'location' => 'Wazo, Dar es Salaam',
                'commitment' => 'Flexible weekday mornings',
                'slots' => 6,
            ],
        ];

        foreach ($opportunities as $opportunity) {
            VolunteerOpportunity::query()->updateOrCreate(
                ['title->en' => $opportunity['title']['en']],
                [...$opportunity, 'is_open' => true],
            );
        }
    }
}
