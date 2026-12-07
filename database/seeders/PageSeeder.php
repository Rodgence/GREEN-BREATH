<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $this->homePage();
        $this->aboutPage();
        $this->contactPage();
        $this->legalPages();
        $this->imageCreditsPage();
    }

    protected function createPage(array $attributes): Page
    {
        $page = Page::query()->firstOrNew(['slug' => $attributes['slug']]);
        $page->fill([
            ...$attributes,
            'status' => 'published',
            'published_at' => now(),
            'created_by' => 1,
        ]);
        $page->save();

        $page->sections()->delete();

        return $page;
    }

    protected function addSection(Page $page, string $type, array $content, array $settings = [], ?string $name = null): void
    {
        $page->sections()->create([
            'type' => $type,
            'name' => $name ?? Str::headline($type),
            'content' => $content,
            'settings' => [
                'background' => $settings['background'] ?? 'none',
                'padding' => $settings['padding'] ?? 'md',
                'alignment' => $settings['alignment'] ?? 'left',
                'container' => $settings['container'] ?? 'normal',
            ],
            'sort_order' => (int) $page->sections()->max('sort_order') + 1,
            'is_visible' => true,
        ]);
    }

    protected function homePage(): void
    {
        $page = $this->createPage([
            'slug' => 'home',
            'is_home' => true,
            'title' => ['en' => 'Home', 'sw' => 'Mwanzo'],
            'subtitle' => ['en' => 'Restoring the Land. Renewing Livelihoods.', 'sw' => 'Kurejesha Ardhi. Kuhuisha Maisha.'],
            'meta_title' => ['en' => 'GREEN BREATH - Restoring the Land. Renewing Livelihoods.', 'sw' => 'GREEN BREATH - Kurejesha Ardhi. Kuhuisha Maisha.'],
            'meta_description' => [
                'en' => 'GREEN BREATH restores degraded and overlooked landscapes in Tanzania while improving the livelihoods of the communities that depend on them.',
                'sw' => 'GREEN BREATH hurejesha mandhari zilizoharibika na zilizosahaulika nchini Tanzania huku ikiboresha maisha ya jamii zinazozitegemea.',
            ],
        ]);

        $this->addSection($page, 'hero', [
            'title' => ['en' => 'Restoring the Land. Renewing Livelihoods.', 'sw' => 'Kurejesha Ardhi. Kuhuisha Maisha.'],
            'subtitle' => [
                'en' => 'We restore abandoned mining sites, quarries, borrow pits, dumpsites and damaged riverbanks - turning degraded places into healthy landscapes and thriving communities.',
                'sw' => 'Tunarejesha maeneo yaliyoachwa ya uchimbaji madini, machimbo, mashimo ya udongo, madampo na kingo za mito zilizoharibika - tukigeuza maeneo yaliyoharibika kuwa mandhari zenye afya na jamii zinazostawi.',
            ],
            'image' => 'gallery/hero.jpg',
            'primary_label' => ['en' => 'Donate now', 'sw' => 'Changia sasa'],
            'primary_url' => '/donate',
            'secondary_label' => ['en' => 'Explore our programmes', 'sw' => 'Gundua programu zetu'],
            'secondary_url' => '/programmes',
            'overlay' => true,
        ], ['padding' => 'lg'], 'Hero banner');

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'A Tanzanian environmental organisation with a practical mission', 'sw' => 'Taasisi ya mazingira ya Tanzania yenye dhamira ya vitendo'],
            'body' => [
                'en' => '<p>GREEN BREATH is a registered Tanzanian non-governmental organisation (00NGO/R/10323) based in Mbezi Juu, Kinondoni, Dar es Salaam. We work where degradation is most visible and most overlooked: abandoned mining sites, quarries, borrow pits, dumpsites, damaged riverbanks and abandoned estates.</p><p>Our work connects environmental restoration with livelihoods. Every hectare restored, every tree planted and every waste stream recovered is an opportunity for communities to earn, learn and lead.</p>',
                'sw' => '<p>GREEN BREATH ni taasisi isiyo ya kiserikali ya Tanzania iliyosajiliwa (00NGO/R/10323) yenye makao yake Mbezi Juu, Kinondoni, Dar es Salaam. Tunafanya kazi mahali uharibifu unaonekana zaidi na kupuuzwa zaidi: maeneo yaliyoachwa ya uchimbaji madini, machimbo, mashimo ya udongo, madampo, kingo za mito zilizoharibika na majumba yaliyoachwa.</p><p>Kazi zetu zinaunganisha urejeshaji wa mazingira na maisha ya watu. Kila hekta inayorejeshwa, kila mti unaopandwa na kila taka inayorejeshwa ni fursa kwa jamii kuzalisha, kujifunza na kuongoza.</p>',
            ],
        ], ['background' => 'light']);

        $this->addSection($page, 'stats', [
            'heading' => ['en' => 'Impact at a glance', 'sw' => 'Matokeo kwa muhtasari'],
            'items' => [
                'en' => ['12,500 | Trees planted', '480 | Hectares under restoration', '36 | Communities engaged', '1,200 | Livelihoods supported'],
                'sw' => ['12,500 | Miti iliyopandwa', '480 | Hekta zinazorejeshwa', '36 | Jamii zinazoshiriki', '1,200 | Maisha yaliyoboreshwa'],
            ],
        ], ['background' => 'primary']);

        $this->addSection($page, 'programme_cards', [
            'heading' => ['en' => 'Our six environmental programme areas', 'sw' => 'Maeneo sita ya programu za mazingira'],
            'intro' => [
                'en' => 'We work across six connected programme areas so that restoration creates lasting environmental, social and economic value.',
                'sw' => 'Tunafanya kazi katika maeneo sita ya programu yanayounganishwa ili urejeshaji ulete thamani ya kudumu ya kimazingira, kijamii na kiuchumi.',
            ],
            'limit' => 6,
        ]);

        $this->addSection($page, 'text_image', [
            'heading' => ['en' => 'From degraded land to living landscapes', 'sw' => 'Kutoka ardhi iliyoharibika hadi mandhari hai'],
            'body' => [
                'en' => '<p>We begin with the land itself. Our teams survey the site, stabilise soils, reintroduce native species and work with local users to agree on how the restored landscape will be protected and used.</p><p>Restoration is never only technical. It requires trust, local knowledge, fair benefit sharing and long-term follow-up with the communities who live with the land every day.</p>',
                'sw' => '<p>Tunaanza na ardhi yenyewe. Timu zetu hupima eneo, kutuliza udongo, kurudisha aina za mimea asilia na kushirikiana na watumiaji wa eneo kukubaliana jinsi mandhari itakayorejeshwa italindwa na kutumika.</p><p>Urejeshaji si suala la kiufundi pekee. Unahitaji uaminifu, maarifa ya jamii, mgawanyo wa haki wa faida na ufuatiliaji wa muda mrefu na jamii zinazoishi na ardhi kila siku.</p>',
            ],
            'image' => 'gallery/restoration.jpg',
            'image_position' => 'right',
        ]);

        $this->addSection($page, 'project_cards', [
            'heading' => ['en' => 'Projects on the ground', 'sw' => 'Miradi shambani'],
            'intro' => [
                'en' => 'Explore active restoration sites and community enterprises across Tanzania.',
                'sw' => 'Gundua maeneo hai ya urejeshaji na biashara za jamii kote Tanzania.',
            ],
            'limit' => 3,
        ]);

        $this->addSection($page, 'donation_appeal', [
            'heading' => ['en' => 'Help us restore one more hectare', 'sw' => 'Tusaidie kurejesha hekta moja zaidi'],
            'body' => [
                'en' => 'Your gift plants native trees, stabilises eroded slopes, restores riverbanks and creates paid restoration work for community members. Every contribution is receipted and reported.',
                'sw' => 'Zawadi yako hupanda miti asilia, kutuliza miteremko iliyomomonyoka, kurejesha kingo za mito na kuunda kazi za urejeshaji zenye malipo kwa wanajamii. Kila mchango hupokelewa risiti na kuripotiwa.',
            ],
            'campaign_id' => 1,
            'primary_label' => ['en' => 'Support this campaign', 'sw' => 'Saidia kampeni hii'],
        ], ['background' => 'muted']);

        $this->addSection($page, 'testimonials', [
            'heading' => ['en' => 'Voices from the communities we serve', 'sw' => 'Sauti kutoka kwa jamii tunazozihudumia'],
            'items' => [
                'en' => [
                    'Neema M. | Community nursery group, Mbezi | "The quarry used to be a dangerous hole. Now our group raises seedlings there and the land is coming back."',
                    'Hamisi J. | Village leader, Ngerengere | "We see the riverbank holding again. The training helped us understand why the river matters to all of us."',
                    'Grace T. | Teacher, Wazo | "Our pupils now run a waste collection club. They teach their parents what they learn."',
                ],
                'sw' => [
                    'Neema M. | Kikundi cha kitalu cha jamii, Mbezi | "Chimbo kilikuwa shimo hatari. Sasa kikundi chetu kinakuza miche hapo na ardhi inarejea."',
                    'Hamisi J. | Kiongozi wa kijiji, Ngerengere | "Tunaona kingo za mto zikishikilia tena. Mafunzo yametusaidia kuelewa kwa nini mto ni muhimu kwa sisi sote."',
                    'Grace T. | Mwalimu, Wazo | "Wanafunzi wetu sasa wana klabu ya kukusanya taka. Wanawafundisha wazazi wao kile wanachojifunza."',
                ],
            ],
        ], ['background' => 'light']);

        $this->addSection($page, 'partners', [
            'heading' => ['en' => 'Working in partnership', 'sw' => 'Tunafanya kazi kwa ushirikiano'],
            'intro' => [
                'en' => 'We collaborate with government, development partners, companies, community groups and research institutions.',
                'sw' => 'Tunashirikiana na serikali, washirika wa maendeleo, makampuni, vikundi vya jamii na taasisi za utafiti.',
            ],
        ]);

        $this->addSection($page, 'team', [
            'heading' => ['en' => 'The people behind GREEN BREATH', 'sw' => 'Watu nyuma ya GREEN BREATH'],
            'limit' => 4,
        ]);

        $this->addSection($page, 'gallery', [
            'heading' => ['en' => 'Restoration in pictures', 'sw' => 'Urejeshaji kwa picha'],
            'album_id' => 1,
            'limit' => 6,
        ], ['background' => 'muted']);

        $this->addSection($page, 'latest_news', [
            'heading' => ['en' => 'Latest news and updates', 'sw' => 'Habari na taarifa za hivi karibuni'],
            'intro' => [
                'en' => 'Stories from our sites, community voices and organisational announcements.',
                'sw' => 'Hadithi kutoka maeneo yetu, sauti za jamii na matangazo ya taasisi.',
            ],
            'limit' => 3,
        ]);

        $this->addSection($page, 'cta', [
            'heading' => ['en' => 'Stand with communities restoring their land', 'sw' => 'Simama na jamii zinazorejesha ardhi yao'],
            'body' => [
                'en' => 'Whether you give, volunteer, partner or simply share our work, you help turn degraded places into living landscapes.',
                'sw' => 'Iwe unachangia, unajitolea, unashirikiana nasi au unashiriki kazi yetu, unasaidia kugeuza maeneo yaliyoharibika kuwa mandhari hai.',
            ],
            'primary_label' => ['en' => 'Support our work', 'sw' => 'Saidia kazi yetu'],
            'primary_url' => '/donate',
        ], ['background' => 'primary', 'alignment' => 'center']);
    }

    protected function aboutPage(): void
    {
        $page = $this->createPage([
            'slug' => 'about',
            'is_home' => false,
            'title' => ['en' => 'About Us', 'sw' => 'Kuhusu Sisi'],
            'subtitle' => [
                'en' => 'Who we are, why we exist and how we work.',
                'sw' => 'Sisi ni nani, kwa nini tupo na tunafanya kazi vipi.',
            ],
            'meta_title' => ['en' => 'About GREEN BREATH', 'sw' => 'Kuhusu GREEN BREATH'],
            'meta_description' => [
                'en' => 'Learn about GREEN BREATH, a Tanzanian environmental NGO restoring degraded landscapes and renewing livelihoods.',
                'sw' => 'Jifunze kuhusu GREEN BREATH, taasisi ya mazingira ya Tanzania inayorejesha mandhari zilizoharibika na kuhuisha maisha.',
            ],
        ]);

        $this->addSection($page, 'hero', [
            'title' => ['en' => 'About GREEN BREATH', 'sw' => 'Kuhusu GREEN BREATH'],
            'subtitle' => [
                'en' => 'A Tanzanian environmental organisation restoring degraded and overlooked landscapes while improving community livelihoods.',
                'sw' => 'Taasisi ya mazingira ya Tanzania inayorejesha mandhari zilizoharibika na zilizosahaulika huku ikiboresha maisha ya jamii.',
            ],
            'image' => 'gallery/about.jpg',
            'primary_label' => ['en' => 'Our programmes', 'sw' => 'Programu zetu'],
            'primary_url' => '/programmes',
            'secondary_label' => ['en' => 'Meet the team', 'sw' => 'Kutana na timu'],
            'secondary_url' => '#people',
            'overlay' => true,
        ], ['padding' => 'md'], 'About hero');

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Who we are', 'sw' => 'Sisi ni nani'],
            'body' => [
                'en' => '<p>GREEN BREATH is a Tanzanian non-governmental organisation committed to restoring, protecting, rehabilitating and conserving the environment while improving the livelihoods of communities. We are registered under registration number 00NGO/R/10323 and based in Mbezi Juu, Kinondoni, Dar es Salaam.</p><p>We focus on degraded and overlooked landscapes: abandoned mining sites, quarries, borrow pits, dumpsites, damaged riverbanks and abandoned estates. These are places where environmental damage and community disadvantage reinforce one another - and where practical restoration can change both.</p>',
                'sw' => '<p>GREEN BREATH ni taasisi isiyo ya kiserikali ya Tanzania iliyojitolea kurejesha, kulinda, kurekebisha na kuhifadhi mazingira huku ikiboresha maisha ya jamii. Tumesajiliwa kwa namba 00NGO/R/10323 na tuna makao yetu Mbezi Juu, Kinondoni, Dar es Salaam.</p><p>Tunazingatia mandhari zilizoharibika na zilizosahaulika: maeneo yaliyoachwa ya uchimbaji madini, machimbo, mashimo ya udongo, madampo, kingo za mito zilizoharibika na majumba yaliyoachwa. Haya ni maeneo ambapo uharibifu wa mazingira na umaskini wa jamii huimarishana - na ambapo urejeshaji wa vitendo unaweza kubadilisha yote mawili.</p>',
            ],
        ]);

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Our story', 'sw' => 'Historia yetu'],
            'body' => [
                'en' => '<p>GREEN BREATH grew from a simple observation: the most damaged places in our landscapes were also the most ignored. Communities living beside abandoned quarries, dumpsites and eroded riverbanks carried the health, safety and livelihood costs of degradation, with little support to reverse it.</p><p>We began by working with local groups to stabilise eroded sites, raise native seedlings and clean priority waste streams. That work showed that restoration can be a practical livelihood pathway when it is designed with communities rather than for them. Today we work across six programme areas that connect land, energy, materials, education, health and economic opportunity.</p>',
                'sw' => '<p>GREEN BREATH ilianza kutokana na uchunguzi rahisi: maeneo yaliyoharibika zaidi katika mandhari zetu ndiyo yaliyopuuzwa zaidi. Jamii zinazoishi kando ya machimbo yaliyoachwa, madampo na kingo za mito zilizomomonyoka zilibeba gharama za afya, usalama na maisha ya uharibifu huo, bila msaada wa kutosha kuubadilisha.</p><p>Tulianza kwa kufanya kazi na vikundi vya jamii kutuliza maeneo yaliyomomonyoka, kukuza miche asilia na kusafisha taka za kipaumbele. Kazi hiyo ilionyesha kwamba urejeshaji unaweza kuwa njia ya vitendo ya kujipatia riziki unapoundwa pamoja na jamii badala ya kuifanyia jamii. Leo tunafanya kazi katika maeneo sita ya programu yanayounganisha ardhi, nishati, bidhaa, elimu, afya na fursa za kiuchumi.</p>',
            ],
        ]);

        $this->addSection($page, 'text_image', [
            'heading' => ['en' => 'Our mission', 'sw' => 'Dhamira yetu'],
            'body' => [
                'en' => '<p>To restore, protect, rehabilitate and conserve degraded and overlooked landscapes in Tanzania while improving the livelihoods of the communities that depend on them.</p><p>We pursue this mission through community-led restoration, green enterprise, environmental education, practical partnerships and transparent accountability.</p>',
                'sw' => '<p>Kurejesha, kulinda, kurekebisha na kuhifadhi mandhari zilizoharibika na zilizosahaulika nchini Tanzania huku tukiboresha maisha ya jamii zinazozitegemea.</p><p>Tunafikia dhamira hii kupitia urejeshaji unaoongozwa na jamii, biashara za kijani, elimu ya mazingira, ushirikiano wa vitendo na uwajibikaji wa uwazi.</p>',
            ],
            'image' => 'gallery/mission.jpg',
            'image_position' => 'left',
        ], ['background' => 'light']);

        $this->addSection($page, 'text_image', [
            'heading' => ['en' => 'Our vision', 'sw' => 'Maono yetu'],
            'body' => [
                'en' => '<p>A Tanzania where degraded land is restored to health, where communities live safely with thriving ecosystems, and where environmental care is a source of dignity, employment and shared prosperity.</p>',
                'sw' => '<p>Tanzania ambapo ardhi iliyoharibika inarejeshwa kuwa na afya, ambapo jamii zinaishi kwa usalama na mifumo ikolojia inayostawi, na ambapo utunzaji wa mazingira ni chanzo cha heshima, ajira na ustawi wa pamoja.</p>',
            ],
            'image' => 'gallery/vision.jpg',
            'image_position' => 'right',
        ]);

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Our focus', 'sw' => 'Mtazamo wetu'],
            'body' => [
                'en' => '<p>We prioritise sites where degradation is severe, communities are exposed and conventional investment has not reached. Our six programme areas allow us to respond to the full picture: the land, the water, the air, the local economy and the health of the people who live there.</p><ul><li>Abandoned mining sites, quarries and borrow pits</li><li>Dumpsites and uncontrolled waste streams</li><li>Damaged riverbanks and eroded catchments</li><li>Abandoned estates and neglected public land</li><li>Schools, health facilities and community spaces affected by environmental risk</li></ul>',
                'sw' => '<p>Tunapa kipaumbele maeneo ambapo uharibifu ni mkubwa, jamii zimo hatarini na uwekezaji wa kawaida haujafikia. Maeneo yetu sita ya programu yanaturuhusu kukabiliana na picha kamili: ardhi, maji, hewa, uchumi wa ndani na afya ya watu wanaoishi hapo.</p><ul><li>Maeneo yaliyoachwa ya uchimbaji madini, machimbo na mashimo ya udongo</li><li>Madampo na mitiririko ya taka isiyodhibitiwa</li><li>Kingo za mito zilizoharibika na vyanzo vya maji vilivyomomonyoka</li><li>Majumba yaliyoachwa na ardhi ya umma iliyopuuzwa</li><li>Shule, vituo vya afya na maeneo ya jamii yaliyoathiriwa na hatari za mazingira</li></ul>',
            ],
        ], ['background' => 'muted']);

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Our approach', 'sw' => 'Mbinu zetu'],
            'body' => [
                'en' => '<p><strong>Community first.</strong> Restoration is designed with the people who live with the land. Local groups lead nurseries, monitoring, waste collection and site care.</p><p><strong>Evidence and verification.</strong> We measure what changes. Impact indicators are recorded, reviewed and marked as verified only when supporting evidence exists.</p><p><strong>Livelihoods and enterprise.</strong> Restoration work creates paid opportunities, and green enterprises turn recovered materials and native seedlings into lasting income.</p><p><strong>Partnership and transparency.</strong> We work with government, development partners, companies and research institutions, and we publish clear financial and impact information.</p>',
                'sw' => '<p><strong>Jamii kwanza.</strong> Urejeshaji unaundwa pamoja na watu wanaoishi na ardhi. Vikundi vya jamii vinaongoza vitalu, ufuatiliaji, ukusanyaji wa taka na utunzaji wa maeneo.</p><p><strong>Ushahidi na uthibitisho.</strong> Tunapima kinachobadilika. Viashiria vya matokeo hurekodiwa, kupitiwa na kuwekwa kama vilivyothibitishwa pale tu ushahidi unaotegemea upo.</p><p><strong>Maisha na biashara.</strong> Kazi za urejeshaji huunda fursa zenye malipo, na biashara za kijani hugeuza vifaa vilivyorejeshwa na miche asilia kuwa kipato cha kudumu.</p><p><strong>Ushirikiano na uwazi.</strong> Tunafanya kazi na serikali, washirika wa maendeleo, makampuni na taasisi za utafiti, na tunachapisha taarifa wazi za fedha na matokeo.</p>',
            ],
        ]);

        $this->addSection($page, 'stats', [
            'heading' => ['en' => 'Our organisation at a glance', 'sw' => 'Taasisi yetu kwa muhtasari'],
            'items' => [
                'en' => ['6 | Programme areas', '36 | Communities reached', '480 | Hectares under restoration', '12,500 | Trees planted'],
                'sw' => ['6 | Maeneo ya programu', '36 | Jamii zilizofikiwa', '480 | Hekta zinazorejeshwa', '12,500 | Miti iliyopandwa'],
            ],
        ], ['background' => 'primary']);

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Organisational registration and governance', 'sw' => 'Usajili na utawala wa taasisi'],
            'body' => [
                'en' => '<p>GREEN BREATH is registered with the Tanzanian NGO Coordination Board under registration number <strong>00NGO/R/10323</strong>. The organisation is governed by its constitution and board, and operates under approved policies for finance, procurement, safeguarding, data protection and environmental management.</p><p>Registered office: Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania. Official contact: <a href="mailto:director@greenbreath.org">director@greenbreath.org</a>.</p>',
                'sw' => '<p>GREEN BREATH imesajiliwa na Bodi ya Uratibu wa Taasisi zisizo za Kiserikali Tanzania kwa namba ya usajili <strong>00NGO/R/10323</strong>. Taasisi inaongozwa na katiba yake na bodi, na inafanya kazi chini ya sera zilizoidhinishwa za fedha, ununuzi, ulinzi wa watoto na watu walio hatarini, ulinzi wa data na usimamizi wa mazingira.</p><p>Ofisi iliyosajiliwa: Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania. Mawasiliano rasmi: <a href="mailto:director@greenbreath.org">director@greenbreath.org</a>.</p>',
            ],
        ], ['background' => 'light']);

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Environmental strategies and institutional alignment', 'sw' => 'Mikakati ya mazingira na uwiano wa kitaasisi'],
            'body' => [
                'en' => '<p>Our work is aligned with Tanzania\'s national environmental priorities and international commitments on land restoration, climate resilience, biodiversity and sustainable waste management. We combine site-level restoration with community capacity building and enterprise development so that environmental gains are maintained beyond project cycles.</p><p>We seek partnerships that strengthen institutional capacity, share technical knowledge and support transparent, measurable outcomes.</p>',
                'sw' => '<p>Kazi yetu inaendana na vipaumbele vya kitaifa vya mazingira vya Tanzania na ahadi za kimataifa kuhusu urejeshaji wa ardhi, ustahimilivu wa tabianchi, bioanuwai na usimamizi endelevu wa taka. Tunaunganisha urejeshaji wa eneo maalum na kujenga uwezo wa jamii na maendeleo ya biashara ili faida za mazingira zidumishwe zaidi ya vipindi vya miradi.</p><p>Tunatafuta ushirikiano unaoimarisha uwezo wa kitaasisi, kushirikiana maarifa ya kiufundi na kusaidia matokeo ya uwazi na yanayopimika.</p>',
            ],
        ]);

        $this->addSection($page, 'team', [
            'heading' => ['en' => 'Our people', 'sw' => 'Watu wetu'],
            'limit' => 8,
        ], ['background' => 'muted']);

        $this->addSection($page, 'partners', [
            'heading' => ['en' => 'Partnerships and institutional alignment', 'sw' => 'Ushirikiano na uwiano wa kitaasisi'],
            'intro' => [
                'en' => 'We work with public institutions, development partners, companies and community organisations that share our commitment to restoration and accountable development.',
                'sw' => 'Tunafanya kazi na taasisi za umma, washirika wa maendeleo, makampuni na taasisi za jamii zinazoshiriki dhamira yetu ya urejeshaji na maendeleo yenye uwajibikaji.',
            ],
        ]);
    }

    protected function contactPage(): void
    {
        $page = $this->createPage([
            'slug' => 'contact',
            'title' => ['en' => 'Contact Us', 'sw' => 'Wasiliana Nasi'],
            'subtitle' => [
                'en' => 'Talk to our team about restoration, partnerships, volunteering or donations.',
                'sw' => 'Zungumza na timu yetu kuhusu urejeshaji, ushirikiano, kujitolea au michango.',
            ],
            'meta_title' => ['en' => 'Contact GREEN BREATH', 'sw' => 'Wasiliana na GREEN BREATH'],
            'meta_description' => [
                'en' => 'Contact GREEN BREATH in Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania.',
                'sw' => 'Wasiliana na GREEN BREATH Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania.',
            ],
        ]);

        $this->addSection($page, 'hero', [
            'title' => ['en' => 'Contact Us', 'sw' => 'Wasiliana Nasi'],
            'subtitle' => [
                'en' => 'Our team responds to community restoration enquiries, partnership proposals and media requests.',
                'sw' => 'Timu yetu hujibu maswali ya urejeshaji wa jamii, mapendekezo ya ushirikiano na maombi ya vyombo vya habari.',
            ],
            'primary_label' => ['en' => 'Send a message', 'sw' => 'Tuma ujumbe'],
            'primary_url' => '#contact-form',
            'overlay' => true,
        ], ['padding' => 'md'], 'Contact hero');

        $this->addSection($page, 'contact_form', [
            'heading' => ['en' => 'Send us a message', 'sw' => 'Tutumie ujumbe'],
            'body' => [
                'en' => 'Complete the form and our team will respond during office hours. For urgent safeguarding or environmental incidents, please call the office directly.',
                'sw' => 'Jaza fomu na timu yetu itajibu ndani ya saa za kazi. Kwa dharura za ulinzi au matukio ya mazingira, tafadhali piga simu ofisini moja kwa moja.',
            ],
        ], ['background' => 'light']);
    }

    protected function legalPages(): void
    {
        $pages = [
            'privacy-policy' => [
                'title' => ['en' => 'Privacy Policy', 'sw' => 'Sera ya Faragha'],
                'body' => [
                    'en' => '<p>GREEN BREATH respects your privacy and handles personal information in line with applicable Tanzanian data protection requirements.</p><h3>Information we collect</h3><p>We collect information you provide through our website, including contact details, volunteer applications, partnership enquiries, newsletter subscriptions and donation information. Payment card details and mobile money PINs are never stored by GREEN BREATH.</p><h3>How we use information</h3><p>We use personal information to respond to enquiries, process donations, issue receipts, manage volunteers and partners, send requested updates and meet legal and accounting obligations.</p><h3>Donor information</h3><p>Donor information is restricted to authorised staff and is used for receipting, reconciliation and reporting. We do not sell personal information.</p><h3>Your rights</h3><p>You may request access, correction or deletion of your personal information by contacting <a href="mailto:director@greenbreath.org">director@greenbreath.org</a>.</p><h3>Retention</h3><p>We retain financial records as required by law and retain other information only as long as necessary for the purpose for which it was collected.</p>',
                    'sw' => '<p>GREEN BREATH inaheshimu faragha yako na hushughulikia taarifa binafsi kwa kuzingatia mahitaji ya ulinzi wa data ya Tanzania.</p><h3>Taarifa tunazokusanya</h3><p>Tunakusanya taarifa unazotoa kupitia tovuti yetu, ikiwa ni pamoja na mawasiliano, maombi ya kujitolea, maswali ya ushirikiano, usajili wa jarida na taarifa za michango. Taarifa za kadi za malipo na PIN za pesa za simu hazihifadhiwi na GREEN BREATH.</p><h3>Jinsi tunavyotumia taarifa</h3><p>Tunatumia taarifa binafsi kujibu maswali, kuchakata michango, kutoa risiti, kusimamia wajitoleaji na washirika, kutuma taarifa zilizoombwa na kutimiza wajibu wa kisheria na uhasibu.</p><h3>Taarifa za wafadhili</h3><p>Taarifa za wafadhili zinapatikana kwa wafanyakazi walioidhinishwa pekee na hutumika kwa risiti, upatanisho na ripoti. Hatuuzi taarifa binafsi.</p><h3>Haki zako</h3><p>Unaweza kuomba kupata, kurekebisha au kufuta taarifa zako binafsi kwa kuwasiliana na <a href="mailto:director@greenbreath.org">director@greenbreath.org</a>.</p><h3>Uhifadhi</h3><p>Tunahifadhi kumbukumbu za fedha kama inavyotakiwa na sheria na taarifa nyingine kwa muda unaohitajika kwa madhumuni yaliyokusanywa.</p>',
                ],
            ],
            'terms-of-use' => [
                'title' => ['en' => 'Terms of Use', 'sw' => 'Masharti ya Matumizi'],
                'body' => [
                    'en' => '<p>By using the GREEN BREATH website you agree to these terms.</p><h3>Website content</h3><p>Content is provided for information and may be updated without notice. We aim to keep information accurate but do not guarantee that every page is complete or current.</p><h3>Acceptable use</h3><p>You must not attempt to gain unauthorised access to the administration system, interfere with the website, submit false information or use the site for unlawful purposes.</p><h3>Intellectual property</h3><p>GREEN BREATH content, branding and design are protected. You may share public content with attribution but may not republish it commercially without permission.</p><h3>External links</h3><p>We are not responsible for the content of third-party websites linked from this site.</p><h3>Contact</h3><p>Questions about these terms may be sent to <a href="mailto:director@greenbreath.org">director@greenbreath.org</a>.</p>',
                    'sw' => '<p>Kwa kutumia tovuti ya GREEN BREATH unakubali masharti haya.</p><h3>Maudhui ya tovuti</h3><p>Maudhui yametolewa kwa taarifa na yanaweza kubadilishwa bila taarifa. Tunajitahidi kuweka taarifa sahihi lakini hatuhakikishi kila ukurasa umekamilika au ni wa sasa.</p><h3>Matumizi yanayokubalika</h3><p>Hauruhusiwi kujaribu kufikia mfumo wa usimamizi bila idhini, kuingilia tovuti, kuwasilisha taarifa za uongo au kutumia tovuti kwa madhumuni yasiyo halali.</p><h3>Haki miliki</h3><p>Maudhui, chapa na muundo wa GREEN BREATH vinalindwa. Unaweza kushiriki maudhui ya umma ukitaja chanzo lakini hauwezi kuyachapisha upya kibiashara bila ruhusa.</p><h3>Viungo vya nje</h3><p>Hatuwajibiki kwa maudhui ya tovuti za wahusika wengine zilizounganishwa na tovuti hii.</p><h3>Mawasiliano</h3><p>Maswali kuhusu masharti haya yanaweza kutumwa kwa <a href="mailto:director@greenbreath.org">director@greenbreath.org</a>.</p>',
                ],
            ],
            'donation-refund-policy' => [
                'title' => ['en' => 'Donation & Refund Policy', 'sw' => 'Sera ya Michango na Marejesho'],
                'body' => [
                    'en' => '<p>GREEN BREATH accepts donations in support of its environmental programmes and community work.</p><h3>Receipts</h3><p>A receipt is issued only after a payment has been verified as successful. Pending or failed payments do not generate receipts.</p><h3>Recurring donations</h3><p>Monthly pledges are activated only where the selected payment provider supports recurring billing and the donor has authorised it. Donors may cancel a pledge by contacting us.</p><h3>Refunds</h3><p>Donations are generally non-refundable. Where a donation was made in error, duplicated, or where required by law, contact us within 30 days with the donation reference. Refunds are reviewed by the Finance Officer and recorded in our financial records.</p><h3>Payment security</h3><p>GREEN BREATH does not store card credentials or mobile money PINs. Payments are processed by approved payment providers.</p><h3>Contact</h3><p>Email <a href="mailto:director@greenbreath.org">director@greenbreath.org</a> with your donation reference for any payment enquiry.</p>',
                    'sw' => '<p>GREEN BREATH inakubali michango kwa ajili ya programu zake za mazingira na kazi za jamii.</p><h3>Risiti</h3><p>Risiti hutolewa tu baada ya malipo kuthibitishwa kuwa yamefanikiwa. Malipo yanayosubiri au yaliyoshindikana hayatoi risiti.</p><h3>Michango ya kila mwezi</h3><p>Ahadi za kila mwezi huwashwa tu pale mtoa huduma wa malipo aliyechaguliwa anaposupport malipo ya mara kwa mara na mfadhili ameidhinisha. Wafadhili wanaweza kusitisha ahadi kwa kuwasiliana nasi.</p><h3>Marejesho</h3><p>Michango kwa ujumla hairejeshwi. Pale mchango ulitolewa kwa makosa, ulirudiwa, au inapotakiwa na sheria, wasiliana nasi ndani ya siku 30 ukiwa na kumbukumbu ya mchango. Marejesho hupitiwa na Afisa Fedha na kurekodiwa katika kumbukumbu zetu za fedha.</p><h3>Usalama wa malipo</h3><p>GREEN BREATH haihifadhi taarifa za kadi au PIN za pesa za simu. Malipo huchakatwa na watoa huduma wa malipo walioidhinishwa.</p><h3>Mawasiliano</h3><p>Tuma barua pepe kwa <a href="mailto:director@greenbreath.org">director@greenbreath.org</a> ukiwa na kumbukumbu ya mchango kwa swali lolote la malipo.</p>',
                ],
            ],
            'cookie-policy' => [
                'title' => ['en' => 'Cookie Policy', 'sw' => 'Sera ya Vidakuzi'],
                'body' => [
                    'en' => '<p>This website uses cookies and similar technologies to operate securely and remember your preferences.</p><h3>Essential cookies</h3><p>Essential cookies support security, session management and form protection. The website cannot function correctly without them.</p><h3>Preference cookies</h3><p>We use a preference cookie to remember your chosen language (English or Kiswahili).</p><h3>Analytics</h3><p>Where analytics are enabled, aggregated usage information helps us improve the website. We do not use cookies to sell personal information.</p><h3>Managing cookies</h3><p>You can control cookies through your browser settings. Disabling essential cookies may prevent parts of the website from working.</p>',
                    'sw' => '<p>Tovuti hii hutumia vidakuzi na teknolojia zinazofanana ili kufanya kazi kwa usalama na kukumbuka mapendeleo yako.</p><h3>Vidakuzi muhimu</h3><p>Vidakuzi muhimu husaidia usalama, usimamizi wa kipindi na ulinzi wa fomu. Tovuti haiwezi kufanya kazi vizuri bila hivyo.</p><h3>Vidakuzi vya mapendeleo</h3><p>Tunatumia kidakuzi cha mapendeleo kukumbuka lugha uliyochagua (Kiingereza au Kiswahili).</p><h3>Uchanganuzi</h3><p>Pale uchanganuzi unapowashwa, taarifa za matumizi kwa jumla hutusaidia kuboresha tovuti. Hatutumii vidakuzi kuuza taarifa binafsi.</p><h3>Kudhibiti vidakuzi</h3><p>Unaweza kudhibiti vidakuzi kupitia mipangilio ya kivinjari chako. Kuzima vidakuzi muhimu kunaweza kuzuia sehemu za tovuti kufanya kazi.</p>',
                ],
            ],
            'accessibility' => [
                'title' => ['en' => 'Accessibility', 'sw' => 'Ufikivu'],
                'body' => [
                    'en' => '<p>GREEN BREATH is committed to making this website accessible to as many people as possible, with a target of WCAG 2.2 AA.</p><h3>What we do</h3><ul><li>Use semantic HTML and clear heading structures</li><li>Provide alternative text for meaningful images</li><li>Support keyboard navigation and visible focus states</li><li>Design responsive layouts for small and large screens</li><li>Use accessible form labels and validation messages</li><li>Maintain appropriate colour contrast</li></ul><h3>Feedback</h3><p>If you encounter an accessibility barrier, please contact <a href="mailto:director@greenbreath.org">director@greenbreath.org</a> so we can address it.</p>',
                    'sw' => '<p>GREEN BREATH imejitolea kufanya tovuti hii ifikike kwa watu wengi iwezekanavyo, kwa lengo la WCAG 2.2 AA.</p><h3>Tunachofanya</h3><ul><li>Tunatumia HTML yenye maana na muundo wazi wa vichwa</li><li>Tunatoa maandishi mbadala kwa picha zenye maana</li><li>Tunasaidia urambazaji wa kibodi na hali wazi za kuzingatia</li><li>Tunabuni mipangilio inayojibadilisha kwa skrini ndogo na kubwa</li><li>Tunatumia lebo za fomu na jumbe za uthibitisho zinazofikika</li><li>Tunadumisha utofautishaji wa rangi unaofaa</li></ul><h3>Maoni</h3><p>Ikiwa unakutana na kikwazo cha ufikivu, tafadhali wasiliana na <a href="mailto:director@greenbreath.org">director@greenbreath.org</a> ili tuweze kukishughulikia.</p>',
                ],
            ],
        ];

        foreach ($pages as $slug => $data) {
            $page = $this->createPage([
                'slug' => $slug,
                'title' => $data['title'],
                'meta_title' => $data['title'],
                'meta_description' => $data['title'],
            ]);

            $this->addSection($page, 'rich_text', [
                'heading' => $data['title'],
                'body' => $data['body'],
            ]);
        }
    }

    protected function imageCreditsPage(): void
    {
        $creditsPath = database_path('seeders/assets/images/credits.json');
        $credits = is_file($creditsPath)
            ? (json_decode((string) file_get_contents($creditsPath), true) ?: [])
            : [];

        $items = collect($credits)->map(function (array $credit) {
            $title = str_replace(['File:', '_'], ['', ' '], pathinfo((string) ($credit['title'] ?? ''), PATHINFO_FILENAME));
            $author = e((string) ($credit['author'] ?? 'Unknown'));
            $license = e((string) ($credit['license'] ?? 'See source'));
            $page = e((string) ($credit['page'] ?? 'https://commons.wikimedia.org'));

            return '<li><strong>'.e($title).'</strong> - '.$author.' - '.$license
                .' - <a href="'.$page.'" target="_blank" rel="noreferrer">Wikimedia Commons</a></li>';
        })->implode('');

        $page = $this->createPage([
            'slug' => 'image-credits',
            'title' => ['en' => 'Image Credits', 'sw' => 'Sifa za Picha'],
            'subtitle' => [
                'en' => 'Photography sources and licences for images used on this website.',
                'sw' => 'Vyanzo na leseni za picha zinazotumika kwenye tovuti hii.',
            ],
            'meta_title' => ['en' => 'Image Credits', 'sw' => 'Sifa za Picha'],
            'meta_description' => [
                'en' => 'Photography credits and licences for images used on the GREEN BREATH website.',
                'sw' => 'Sifa na leseni za picha zinazotumika kwenye tovuti ya GREEN BREATH.',
            ],
        ]);

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Photography credits', 'sw' => 'Sifa za picha'],
            'body' => [
                'en' => '<p>GREEN BREATH uses photographs of Tanzanian landscapes, communities and environmental activities sourced from Wikimedia Commons. The images below are used under the licences shown. Administrators can replace any image through the CMS media library.</p><ul>'.$items.'</ul><p>Where a licence requires attribution, the photographer and licence are listed above and linked to the original source. Please contact <a href="mailto:director@greenbreath.org">director@greenbreath.org</a> with any image enquiries.</p>',
                'sw' => '<p>GREEN BREATH inatumia picha za mandhari, jamii na shughuli za mazingira za Tanzania zilizopatikana kutoka Wikimedia Commons. Picha zilizo hapa chini zinatumika chini ya leseni zilizoonyeshwa. Wasimamizi wanaweza kubadilisha picha yoyote kupitia maktaba ya media kwenye CMS.</p><p>Kwa maswali kuhusu picha, wasiliana na <a href="mailto:director@greenbreath.org">director@greenbreath.org</a>.</p>',
            ],
        ]);
    }
}
