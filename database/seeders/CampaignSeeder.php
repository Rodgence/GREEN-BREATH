<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Project;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::query()->pluck('id', 'code');

        $campaigns = [
            [
                'slug' => 'restore-a-hectare',
                'title' => ['en' => 'Restore a Hectare', 'sw' => 'Rejesha Hekta Moja'],
                'summary' => [
                    'en' => 'Fund the stabilisation, planting and one-year care of a hectare of degraded land.',
                    'sw' => 'Fadhili utulizaji, upandaji na utunzaji wa mwaka mmoja wa hekta moja ya ardhi iliyoharibika.',
                ],
                'description' => [
                    'en' => '<p>One hectare of degraded land can become a living landscape within a year. Your donation covers site preparation, native seedlings, planting, erosion control and the community maintenance that gives young trees a real chance to survive.</p><p>We report on every hectare: where it is, what was planted, survival rates and the community team responsible for its care.</p>',
                    'sw' => '<p>Hekta moja ya ardhi iliyoharibika inaweza kuwa mandhari hai ndani ya mwaka mmoja. Mchango wako unagharimia maandalizi ya eneo, miche asilia, upandaji, udhibiti wa mmomonyoko na utunzaji wa jamii unaotoa miti michanga nafasi halisi ya kuishi.</p><p>Tunatoa taarifa kwa kila hekta: iko wapi, nini kilipandwa, viwango vya uhai na timu ya jamii inayosimamia utunzaji wake.</p>',
                ],
                'image' => 'gallery/restoration.jpg',
                'goal_amount' => 50000000,
                'project_code' => 'GBR-001',
                'presets' => [10000, 25000, 50000, 100000, 250000],
                'is_featured' => true,
            ],
            [
                'slug' => 'trees-for-mbezi-schools',
                'title' => ['en' => 'Trees for Mbezi Schools', 'sw' => 'Miti kwa Shule za Mbezi'],
                'summary' => [
                    'en' => 'Shade, fruit and learning gardens for schools beside restored landscapes.',
                    'sw' => 'Kivuli, matunda na bustani za kujifunza kwa shule zilizo karibu na mandhari zinazorejeshwa.',
                ],
                'description' => [
                    'en' => '<p>This campaign establishes school orchards and shade trees, supports environmental clubs and gives pupils practical experience of nursery work, planting and monitoring.</p><p>Each participating school receives seedlings, tools, training and a simple monitoring kit.</p>',
                    'sw' => '<p>Kampeni hii inaanzisha bustani za shule na miti ya kivuli, inasaidia klabu za mazingira na kuwapa wanafunzi uzoefu wa vitendo wa kazi ya kitalu, upandaji na ufuatiliaji.</p><p>Kila shule inayoshiriki hupata miche, zana, mafunzo na vifaa rahisi vya ufuatiliaji.</p>',
                ],
                'image' => 'gallery/gallery-4.jpg',
                'goal_amount' => 20000000,
                'project_code' => 'GBR-001',
                'presets' => [5000, 10000, 25000, 50000],
                'is_featured' => true,
            ],
            [
                'slug' => 'clean-rivers-initiative',
                'title' => ['en' => 'Clean Rivers Initiative', 'sw' => 'Mpango wa Mito Safi'],
                'summary' => [
                    'en' => 'Stabilise eroded riverbanks and protect community water sources.',
                    'sw' => 'Tuliza kingo za mito zilizomomonyoka na linda vyanzo vya maji vya jamii.',
                ],
                'description' => [
                    'en' => '<p>Riverbank erosion threatens farms, homes and water quality. This campaign supports native replanting, erosion control and community agreements that protect buffer zones along priority stretches of the Ngerengere river.</p>',
                    'sw' => '<p>Mmomonyoko wa kingo za mito unatishia mashamba, nyumba na ubora wa maji. Kampeni hii inasaidia upandaji wa mimea asilia, udhibiti wa mmomonyoko na makubaliano ya jamii yanayolinda maeneo ya hifadhi kando ya sehemu za kipaumbele za mto Ngerengere.</p>',
                ],
                'image' => 'gallery/project-river.jpg',
                'goal_amount' => 30000000,
                'project_code' => 'GBR-002',
                'presets' => [10000, 25000, 50000, 100000],
                'is_featured' => true,
            ],
            [
                'slug' => 'wazo-waste-to-value',
                'title' => ['en' => 'Wazo: Waste to Value', 'sw' => 'Wazo: Taka kuwa Thamani'],
                'summary' => [
                    'en' => 'Support safer waste recovery, cleaner public space and new income for collectors.',
                    'sw' => 'Saidia urejeshaji salama wa taka, maeneo safi ya umma na kipato kipya kwa wakusanyaji.',
                ],
                'description' => [
                    'en' => '<p>Help close an uncontrolled dumpsite and build a safer, fairer waste recovery system with the people who depend on it for income. Funds support protective equipment, collection equipment, training and market linkages for recovered materials.</p>',
                    'sw' => '<p>Saidia kufunga dampo lisilodhibitiwa na kujenga mfumo salama na wa haki wa urejeshaji taka pamoja na watu wanaoutegemea kwa kipato. Fedha zinasaidia vifaa vya kinga, zana za ukusanyaji, mafunzo na viungo vya masoko kwa vifaa vilivyorejeshwa.</p>',
                ],
                'image' => 'gallery/project-dumpsite.jpg',
                'goal_amount' => 15000000,
                'project_code' => 'GBR-003',
                'presets' => [5000, 10000, 25000, 50000],
                'is_featured' => false,
            ],
        ];

        foreach ($campaigns as $index => $data) {
            $values = $data;
            $projectId = $projects[$values['project_code']] ?? null;
            unset($values['project_code']);

            Campaign::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    ...$values,
                    'project_id' => $projectId,
                    'currency' => 'TZS',
                    'starts_at' => now()->subMonths(4)->toDateString(),
                    'ends_at' => now()->addMonths(8)->toDateString(),
                    'is_active' => true,
                ],
            );
        }
    }
}
