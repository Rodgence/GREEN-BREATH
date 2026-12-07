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

        $this->addSection($page, 'partners', [
            'heading' => ['en' => 'Working in partnership', 'sw' => 'Tunafanya kazi kwa ushirikiano'],
            'intro' => [
                'en' => 'We collaborate with government, development partners, companies, community groups and research institutions.',
                'sw' => 'Tunashirikiana na serikali, washirika wa maendeleo, makampuni, vikundi vya jamii na taasisi za utafiti.',
            ],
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
            'title' => ['en' => 'About Us', 'sw' => 'Kuhusu Sisi'],
            'subtitle' => ['en' => 'Who we are, why we exist and how we restore the landscapes others leave behind.'],
            'meta_title' => ['en' => 'About GREEN BREATH'],
            'meta_description' => ['en' => 'GREEN BREATH is a Tanzanian environmental NGO restoring, protecting and conserving the environment while creating livelihoods for communities.'],
        ]);

        $this->addSection($page, 'hero', [
            'title' => ['en' => 'About GREEN BREATH', 'sw' => 'Kuhusu GREEN BREATH'],
            'subtitle' => ['en' => 'A Tanzanian environmental non-governmental organisation restoring, protecting and conserving the environment while helping communities earn a living from caring for it.'],
            'image' => 'gallery/about.jpg',
            'primary_label' => ['en' => 'Our programmes'],
            'primary_url' => '/programmes',
            'secondary_label' => ['en' => 'Work with us'],
            'secondary_url' => '/contact',
            'overlay' => true,
        ], ['padding' => 'md'], 'About hero');

        $whoWeAre = <<<'HTML'
<p>GREEN BREATH is a Tanzanian environmental non-governmental organisation that works to restore, protect and conserve the environment. We also help the communities who depend on that land earn a living from caring for it.</p>
<p>We are registered under the NGO Act (Registration No. 00NGO/R/10323) and based in Mbezi Juu, Kinondoni, Dar es Salaam. Our work reaches communities across Tanzania.</p>
HTML;

        $ourStory = <<<'HTML'
<p>GREEN BREATH started in the field before it existed on paper. Our founding team volunteered with an environmental group in Muheza, Tanga, encouraging farmers to grow bamboo for an established processor. There we saw land can recover when people have a reason to restore it. A single bamboo field can hold soil in place, provide materials, and give a family a regular income.</p>
<p>That experience shaped our founding idea: environmental restoration lasts when it also pays the people doing it. GREEN BREATH was formally registered in September 2026 to take that idea further.</p>
HTML;

        $ourFocus = <<<'HTML'
<p>Most conservation funding goes to landscapes that are still fairly healthy. We focus on the places that get overlooked:</p>
<ul>
<li>old mining sites and quarries</li>
<li>borrow pits and dumpsites</li>
<li>riverbeds and banks damaged by sand mining</li>
<li>abandoned estates</li>
</ul>
<p>We call these orphaned landscapes. Few organisations work on them, and they are often where restoration can change the most.</p>
HTML;

        $mission = <<<'HTML'
<p>To restore, rehabilitate, protect and conserve Tanzania's environment, to raise awareness of climate change, and to create income and livelihoods for communities through the restoration process.</p>
HTML;

        $vision = <<<'HTML'
<p>A Tanzania where degraded land becomes productive again, and where every community has a stake in a healthy environment and benefits from it.</p>
HTML;

        $whatWeDo = <<<'HTML'
<p>We organise our work around six programme areas.</p>
<ul>
<li>🌱 <strong>Green Restoration &amp; Forestry</strong> — We rebuild degraded land through agroforestry, tree and bamboo nurseries, riverbank restoration and environmental assessments.</li>
<li>⚡ <strong>Green Energy</strong> — We promote cleaner alternatives to firewood and traditional charcoal, including biomass energy, green charcoal and research into sustainable energy.</li>
<li>♻️ <strong>Green Products &amp; Sustainable Materials</strong> — We turn waste into value, for example organic fertiliser from household food waste and greener construction materials such as bamboo-based products.</li>
<li>📚 <strong>Green Education &amp; Environmental Awareness</strong> — We build environmental awareness through community clean-ups, workshops, training, conferences and environmental clubs for children.</li>
<li>❤️ <strong>Health &amp; Environment</strong> — We work on the links between a clean environment and community health, including better waste handling, cleaner air and safer water sources.</li>
<li>💼 <strong>Economy &amp; Environment</strong> — We show that protecting the environment can drive economic development. Bamboo and agroforestry value chains, ecosystem services and carbon finance can all bring income to communities.</li>
</ul>
HTML;

        $approach = <<<'HTML'
<p>Our approach follows a simple pathway: bamboo → agroforestry → clean-energy alternatives.</p>
<ul>
<li>Bamboo grows fast, stabilises damaged soil and riverbanks, and can be harvested year after year.</li>
<li>Agroforestry builds on that cover, bringing back biodiversity and giving farmers more than one source of income.</li>
<li>Clean-energy alternatives cut the pressure on forests that comes from cooking fuel. That stops the cycle of degradation where it starts.</li>
</ul>
<p>We work with communities, local government, the private sector and development partners. Our work is aligned with national and regional frameworks, including the AFR100 initiative and Tanzania's National Biodiversity Strategy and Action Plan (NBDSAP 2023–2031).</p>
HTML;

        $ourPeople = <<<'HTML'
<p>GREEN BREATH is led by a Board of Directors and run by a management team of Tanzanian professionals in environment, finance, operations and community development. They bring hands-on experience from bamboo value chains, land restoration and enterprise.</p>
HTML;

        $workWithUs = <<<'HTML'
<p>Whatever your role, there is a place for you in GREEN BREATH:</p>
<ul>
<li><strong>Communities:</strong> become restoration partners.</li>
<li><strong>Donors and development partners:</strong> fund lasting change.</li>
<li><strong>Companies:</strong> meet your environmental obligations.</li>
<li><strong>Volunteers:</strong> give your time and skills.</li>
</ul>
<p>Mbezi Juu, Kinondoni, Dar es Salaam, Tanzania<br>
Email: <a href="mailto:director@greenbreath.org">director@greenbreath.org</a><br>
Website: <a href="https://greenbreath.org">greenbreath.org</a></p>
HTML;

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Who We Are'],
            'body' => ['en' => $whoWeAre],
        ]);

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Our Story'],
            'body' => ['en' => $ourStory],
        ]);

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Our Focus: Landscapes Others Leave Behind'],
            'body' => ['en' => $ourFocus],
        ], ['background' => 'muted']);

        $this->addSection($page, 'text_image', [
            'heading' => ['en' => 'Our Mission'],
            'body' => ['en' => $mission],
            'image' => 'gallery/mission.jpg',
            'image_position' => 'right',
        ]);

        $this->addSection($page, 'text_image', [
            'heading' => ['en' => 'Our Vision'],
            'body' => ['en' => $vision],
            'image' => 'gallery/vision.jpg',
            'image_position' => 'left',
        ], ['background' => 'light']);

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'What We Do'],
            'body' => ['en' => $whatWeDo],
        ]);

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Our Approach'],
            'body' => ['en' => $approach],
        ], ['background' => 'light']);

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Our People'],
            'body' => ['en' => $ourPeople],
        ]);

        $this->addSection($page, 'rich_text', [
            'heading' => ['en' => 'Work With Us'],
            'body' => ['en' => $workWithUs],
        ], ['background' => 'muted']);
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
