<?php

namespace Database\Seeders;

use App\Models\Programme;
use Illuminate\Database\Seeder;

class ProgrammeSeeder extends Seeder
{
    public function run(): void
    {
        $programmes = [
            [
                'slug' => 'green-restoration-forestry',
                'icon' => 'TreePine',
                'color' => '#2F9E44',
                'image' => 'gallery/restoration.jpg',
                'is_featured' => true,
                'title' => ['en' => 'Green Restoration & Forestry', 'sw' => 'Urejeshaji wa Mazingira na Misitu'],
                'tagline' => ['en' => 'Rebuilding living landscapes from degraded ground.', 'sw' => 'Kujenga upya mandhari hai kutoka ardhi iliyoharibika.'],
                'description' => [
                    'en' => 'Our flagship programme restores abandoned mining sites, quarries, borrow pits, dumpsites, damaged riverbanks and neglected estates. We stabilise degraded ground, reintroduce native and useful species, protect water sources and put local communities at the centre of long-term site care.',
                    'sw' => 'Programu yetu kuu inarejesha maeneo yaliyoachwa ya uchimbaji madini, machimbo, mashimo ya udongo, madampo, kingo za mito zilizoharibika na majumba yaliyopuuzwa. Tunatuliza ardhi iliyoharibika, kurudisha aina za mimea asilia na zenye manufaa, kulinda vyanzo vya maji na kuweka jamii za wenyeji katikati ya utunzaji wa maeneo kwa muda mrefu.',
                ],
                'objectives' => [
                    'en' => [
                        'Restore degraded sites using native and locally useful species.',
                        'Stabilise soils, reduce erosion and protect water sources.',
                        'Establish community nurseries and trained restoration teams.',
                        'Monitor tree survival, canopy recovery and landscape health.',
                    ],
                    'sw' => [
                        'Kurejesha maeneo yaliyoharibika kwa kutumia aina asilia na zenye manufaa kwa wenyeji.',
                        'Kutuliza udongo, kupunguza mmomonyoko na kulinda vyanzo vya maji.',
                        'Kuanzisha vitalu vya jamii na timu za urejeshaji zilizofunzwa.',
                        'Kufuatilia uhai wa miti, urejeshaji wa kivuli na afya ya mandhari.',
                    ],
                ],
                'activities' => [
                    'en' => [
                        'Participatory site assessment and restoration planning.',
                        'Native seedling production in community nurseries.',
                        'Soil stabilisation, contouring and erosion control.',
                        'Community planting days and long-term maintenance agreements.',
                        'Survival and growth monitoring with site photographs.',
                    ],
                    'sw' => [
                        'Tathmini shirikishi ya maeneo na upangaji wa urejeshaji.',
                        'Uzalishaji wa miche asilia katika vitalu vya jamii.',
                        'Kutuliza udongo, kupanga mitaro na kudhibiti mmomonyoko.',
                        'Siku za upandaji wa jamii na makubaliano ya utunzaji wa muda mrefu.',
                        'Ufuatiliaji wa uhai na ukuaji kwa picha za eneo.',
                    ],
                ],
                'outcomes' => [
                    'en' => [
                        'Hectares of degraded land under active restoration.',
                        'Higher tree survival and expanding canopy cover.',
                        'Reduced erosion and improved water retention.',
                        'Paid restoration work and skills for community members.',
                    ],
                    'sw' => [
                        'Hekta za ardhi iliyoharibika zinazorejeshwa kwa vitendo.',
                        'Uhai mkubwa wa miti na kivuli kinachopanuka.',
                        'Mmomonyoko uliopungua na uhifadhi bora wa maji.',
                        'Kazi za urejeshaji zenye malipo na ujuzi kwa wanajamii.',
                    ],
                ],
            ],
            [
                'slug' => 'green-energy',
                'icon' => 'Sun',
                'color' => '#F59E0B',
                'image' => 'gallery/project-solar.jpg',
                'is_featured' => true,
                'title' => ['en' => 'Green Energy', 'sw' => 'Nishati Safi'],
                'tagline' => ['en' => 'Clean, affordable energy for communities and institutions.', 'sw' => 'Nishati safi na nafuu kwa jamii na taasisi.'],
                'description' => [
                    'en' => 'We expand access to clean and affordable energy in communities affected by environmental degradation. Our work includes solar lighting for schools and health facilities, efficient cookstoves, bio-briquettes and practical energy awareness that reduces pressure on forests and improves indoor air quality.',
                    'sw' => 'Tunapanua upatikanaji wa nishati safi na nafuu katika jamii zilizoathiriwa na uharibifu wa mazingira. Kazi zetu zinajumuisha taa za jua kwa shule na vituo vya afya, jiko bora, briketi za kibaiolojia na uhamasishaji wa vitendo kuhusu nishati unaopunguza shinikizo kwa misitu na kuboresha ubora wa hewa ndani.',
                ],
                'objectives' => [
                    'en' => [
                        'Increase access to reliable clean energy for community institutions.',
                        'Reduce dependence on charcoal and unsustainably harvested firewood.',
                        'Improve indoor air quality and household safety.',
                        'Support local clean-energy enterprises and technicians.',
                    ],
                    'sw' => [
                        'Kuongeza upatikanaji wa nishati safi ya kuaminika kwa taasisi za jamii.',
                        'Kupunguza utegemezi wa mkaa na kuni zinazovunwa bila endelevu.',
                        'Kuboresha ubora wa hewa ndani na usalama wa kaya.',
                        'Kusaidia biashara za ndani za nishati safi na mafundi.',
                    ],
                ],
                'activities' => [
                    'en' => [
                        'Solar installation for schools, clinics and community centres.',
                        'Distribution and training for efficient cookstoves.',
                        'Bio-briquette production and business support.',
                        'Energy audits and community awareness sessions.',
                    ],
                    'sw' => [
                        'Ufungaji wa jua kwa shule, zahanati na vituo vya jamii.',
                        'Usambazaji na mafunzo ya jiko bora.',
                        'Uzalishaji wa briketi za kibaiolojia na msaada wa biashara.',
                        'Ukaguzi wa nishati na vikao vya uhamasishaji wa jamii.',
                    ],
                ],
                'outcomes' => [
                    'en' => [
                        'Institutions with reliable clean energy.',
                        'Lower household fuel costs and reduced smoke exposure.',
                        'Local jobs in installation, maintenance and briquette production.',
                        'Reduced pressure on nearby forests.',
                    ],
                    'sw' => [
                        'Taasisi zenye nishati safi ya kuaminika.',
                        'Gharama ndogo za mafuta ya kaya na moshi uliopungua.',
                        'Ajira za ndani katika ufungaji, matengenezo na uzalishaji wa briketi.',
                        'Shinikizo lililopungua kwa misitu iliyo karibu.',
                    ],
                ],
            ],
            [
                'slug' => 'green-products-sustainable-materials',
                'icon' => 'Recycle',
                'color' => '#0EA5A4',
                'image' => 'gallery/project-briquette.jpg',
                'is_featured' => true,
                'title' => ['en' => 'Green Products & Sustainable Materials', 'sw' => 'Bidhaa za Kijani na Vifaa Endelevu'],
                'tagline' => ['en' => 'Turning recovered materials into useful, local value.', 'sw' => 'Kugeuza vifaa vilivyorejeshwa kuwa thamani muhimu ya ndani.'],
                'description' => [
                    'en' => 'This programme builds circular local economies. We recover useful materials from waste streams, support composting and recycling, develop eco-briquettes and sustainable construction products, and help community enterprises reach reliable markets.',
                    'sw' => 'Programu hii hujenga uchumi wa ndani wa mzunguko. Tunarejesha vifaa muhimu kutoka mitiririko ya taka, kusaidia mboji na urejelezaji, kuendeleza briketi za kibaiolojia na bidhaa endelevu za ujenzi, na kusaidia biashara za jamii kufikia masoko ya kuaminika.',
                ],
                'objectives' => [
                    'en' => [
                        'Reduce waste sent to dumpsites and open burning.',
                        'Create green products from recovered and local materials.',
                        'Strengthen community enterprises and market access.',
                        'Promote sustainable construction and packaging choices.',
                    ],
                    'sw' => [
                        'Kupunguza taka zinazopelekwa madampo na kuchomwa wazi.',
                        'Kuunda bidhaa za kijani kutoka vifaa vilivyorejeshwa na vya ndani.',
                        'Kuimarisha biashara za jamii na upatikanaji wa masoko.',
                        'Kukuza uchaguzi endelevu wa ujenzi na vifungashio.',
                    ],
                ],
                'activities' => [
                    'en' => [
                        'Waste characterisation and recovery systems.',
                        'Organic composting and community recycling.',
                        'Eco-briquette and sustainable product development.',
                        'Enterprise training in quality, pricing and marketing.',
                    ],
                    'sw' => [
                        'Utambuzi wa taka na mifumo ya kurejesha.',
                        'Mboji ya kikaboni na urejelezaji wa jamii.',
                        'Maendeleo ya briketi za kibaiolojia na bidhaa endelevu.',
                        'Mafunzo ya biashara kuhusu ubora, bei na masoko.',
                    ],
                ],
                'outcomes' => [
                    'en' => [
                        'Less waste and cleaner public spaces.',
                        'New green products sold by local enterprises.',
                        'Additional income for collectors, producers and retailers.',
                        'Stronger circular economy skills in communities.',
                    ],
                    'sw' => [
                        'Taka chache na maeneo ya umma safi.',
                        'Bidhaa mpya za kijani zinazouzwa na biashara za ndani.',
                        'Kipato cha ziada kwa wakusanyaji, wazalishaji na wauzaji.',
                        'Ujuzi imara wa uchumi wa mzunguko katika jamii.',
                    ],
                ],
            ],
            [
                'slug' => 'green-education-environmental-awareness',
                'icon' => 'GraduationCap',
                'color' => '#2563EB',
                'image' => 'gallery/gallery-4.jpg',
                'is_featured' => true,
                'title' => ['en' => 'Green Education & Environmental Awareness', 'sw' => 'Elimu ya Mazingira na Uhamasishaji'],
                'tagline' => ['en' => 'Knowledge that changes how communities see and use land.', 'sw' => 'Maarifa yanayobadilisha jinsi jamii inavyoona na kutumia ardhi.'],
                'description' => [
                    'en' => 'We build environmental understanding in schools, community groups and local institutions. Through school clubs, practical training, public campaigns and media, we connect everyday decisions to the health of land, water and air.',
                    'sw' => 'Tunajenga uelewa wa mazingira shuleni, vikundi vya jamii na taasisi za ndani. Kupitia klabu za shule, mafunzo ya vitendo, kampeni za umma na vyombo vya habari, tunaunganisha maamuzi ya kila siku na afya ya ardhi, maji na hewa.',
                ],
                'objectives' => [
                    'en' => [
                        'Strengthen environmental literacy in schools and communities.',
                        'Promote practical waste, water and energy habits.',
                        'Support young environmental leaders and school clubs.',
                        'Increase public understanding of restoration and its benefits.',
                    ],
                    'sw' => [
                        'Kuimarisha elimu ya mazingira shuleni na katika jamii.',
                        'Kukuza tabia za vitendo za taka, maji na nishati.',
                        'Kusaidia viongozi vijana wa mazingira na klabu za shule.',
                        'Kuongeza uelewa wa umma kuhusu urejeshaji na faida zake.',
                    ],
                ],
                'activities' => [
                    'en' => [
                        'School environmental clubs and teacher training.',
                        'Community workshops on waste, water and restoration.',
                        'Public campaigns, radio features and digital content.',
                        'Youth-led monitoring and reporting projects.',
                    ],
                    'sw' => [
                        'Klabu za mazingira shuleni na mafunzo kwa walimu.',
                        'Warsha za jamii kuhusu taka, maji na urejeshaji.',
                        'Kampeni za umma, vipindi vya redio na maudhui ya kidijitali.',
                        'Miradi ya ufuatiliaji na utoaji ripoti inayoongozwa na vijana.',
                    ],
                ],
                'outcomes' => [
                    'en' => [
                        'Active school clubs with practical environmental projects.',
                        'Improved waste separation and water care at participating sites.',
                        'Young people confident to lead environmental action.',
                        'Greater community support for restoration sites.',
                    ],
                    'sw' => [
                        'Klabu hai za shule zenye miradi ya vitendo ya mazingira.',
                        'Utenganishaji bora wa taka na utunzaji wa maji katika maeneo yanayoshiriki.',
                        'Vijana wenye ujasiri wa kuongoza hatua za mazingira.',
                        'Msaada mkubwa wa jamii kwa maeneo ya urejeshaji.',
                    ],
                ],
            ],
            [
                'slug' => 'health-environment',
                'icon' => 'HeartPulse',
                'color' => '#DC2626',
                'image' => 'gallery/project-dumpsite.jpg',
                'is_featured' => true,
                'title' => ['en' => 'Health & Environment', 'sw' => 'Afya na Mazingira'],
                'tagline' => ['en' => 'Reducing environmental risks to human health.', 'sw' => 'Kupunguza hatari za mazingira kwa afya ya binadamu.'],
                'description' => [
                    'en' => 'Environmental damage is a health issue. We reduce exposure to waste, smoke, contaminated water and unsafe sites, and we support communities to prevent disease and injury linked to degraded environments.',
                    'sw' => 'Uharibifu wa mazingira ni suala la afya. Tunapunguza mfiduo wa taka, moshi, maji yaliyochafuliwa na maeneo yasiyo salama, na tunasaidia jamii kuzuia magonjwa na majeraha yanayohusiana na mazingira yaliyoharibika.',
                ],
                'objectives' => [
                    'en' => [
                        'Reduce health risks from dumpsites and polluted sites.',
                        'Improve safe water and hygiene practices in target communities.',
                        'Lower household smoke exposure through clean energy.',
                        'Strengthen community environmental health awareness.',
                    ],
                    'sw' => [
                        'Kupunguza hatari za kiafya kutoka madampo na maeneo yaliyochafuliwa.',
                        'Kuboresha maji salama na tabia za usafi katika jamii lengwa.',
                        'Kupunguza mfiduo wa moshi majumbani kwa nishati safi.',
                        'Kuimarisha uelewa wa afya ya mazingira katika jamii.',
                    ],
                ],
                'activities' => [
                    'en' => [
                        'Site risk assessments and safe closure of hazardous areas.',
                        'Waste collection, drainage and vector-control campaigns.',
                        'Hygiene promotion and safe water support.',
                        'Health-focused environmental education with local facilities.',
                    ],
                    'sw' => [
                        'Tathmini za hatari za maeneo na ufungaji salama wa maeneo hatarishi.',
                        'Kampeni za ukusanyaji taka, mifereji na udhibiti wa wadudu.',
                        'Kukuza usafi na msaada wa maji salama.',
                        'Elimu ya mazingira inayolenga afya kwa kushirikiana na vituo vya afya vya ndani.',
                    ],
                ],
                'outcomes' => [
                    'en' => [
                        'Fewer uncontrolled waste burning and dumping sites.',
                        'Safer public spaces and reduced injury risk.',
                        'Better hygiene and water handling practices.',
                        'Stronger coordination between environmental and health actors.',
                    ],
                    'sw' => [
                        'Uchomaji na utupaji taka usiodhibitiwa uliopungua.',
                        'Maeneo ya umma salama na hatari ndogo ya majeraha.',
                        'Tabia bora za usafi na utunzaji wa maji.',
                        'Uratibu imara kati ya wahusika wa mazingira na afya.',
                    ],
                ],
            ],
            [
                'slug' => 'economy-environment',
                'icon' => 'TrendingUp',
                'color' => '#7C3AED',
                'image' => 'gallery/gallery-8.jpg',
                'is_featured' => true,
                'title' => ['en' => 'Economy & Environment', 'sw' => 'Uchumi na Mazingira'],
                'tagline' => ['en' => 'Livelihoods that protect the land they depend on.', 'sw' => 'Riziki zinazolinda ardhi zinazoitegemea.'],
                'description' => [
                    'en' => 'We connect restoration to local economic opportunity. Community members gain paid work, enterprise skills, savings groups and market linkages in restoration, renewable energy, recycling and sustainable products. The goal is simple: environmental care should be a viable livelihood.',
                    'sw' => 'Tunaunganisha urejeshaji na fursa za kiuchumi za ndani. Wanajamii hupata kazi zenye malipo, ujuzi wa biashara, vikundi vya kuweka na kukopa na viungo vya masoko katika urejeshaji, nishati jadidifu, urejelezaji na bidhaa endelevu. Lengo ni rahisi: utunzaji wa mazingira uwe riziki inayowezekana.',
                ],
                'objectives' => [
                    'en' => [
                        'Create paid work through restoration and green enterprise.',
                        'Build business, savings and financial management skills.',
                        'Link community enterprises to reliable buyers and partners.',
                        'Demonstrate that environmental care strengthens local economies.',
                    ],
                    'sw' => [
                        'Kuunda kazi zenye malipo kupitia urejeshaji na biashara za kijani.',
                        'Kujenga ujuzi wa biashara, kuweka akiba na usimamizi wa fedha.',
                        'Kuunganisha biashara za jamii na wanunuzi na washirika wa kuaminika.',
                        'Kuonyesha kwamba utunzaji wa mazingira huimarisha uchumi wa ndani.',
                    ],
                ],
                'activities' => [
                    'en' => [
                        'Green enterprise incubation and mentorship.',
                        'Community savings groups and financial literacy.',
                        'Market assessments and buyer linkages.',
                        'Fair payment systems for restoration workers.',
                    ],
                    'sw' => [
                        'Ukuaji wa biashara za kijani na ushauri nasaha.',
                        'Vikundi vya akiba vya jamii na elimu ya fedha.',
                        'Tathmini za masoko na viungo vya wanunuzi.',
                        'Mifumo ya haki ya malipo kwa wafanyakazi wa urejeshaji.',
                    ],
                ],
                'outcomes' => [
                    'en' => [
                        'Additional household income from restoration and green products.',
                        'New and stronger community enterprises.',
                        'Increased savings and financial confidence.',
                        'Local economic support for long-term site maintenance.',
                    ],
                    'sw' => [
                        'Kipato cha ziada cha kaya kutoka urejeshaji na bidhaa za kijani.',
                        'Biashara mpya na imara za jamii.',
                        'Akiba iliyoongezeka na imani ya kifedha.',
                        'Msaada wa uchumi wa ndani kwa utunzaji wa maeneo kwa muda mrefu.',
                    ],
                ],
            ],
        ];

        foreach ($programmes as $index => $programme) {
            Programme::query()->updateOrCreate(
                ['slug' => $programme['slug']],
                [
                    ...$programme,
                    'objectives' => collect($programme['objectives'])->map(fn ($items) => $items)->all(),
                    'activities' => collect($programme['activities'])->map(fn ($items) => $items)->all(),
                    'outcomes' => collect($programme['outcomes'])->map(fn ($items) => $items)->all(),
                    'status' => 'published',
                    'sort_order' => $index + 1,
                ],
            );
        }
    }
}
