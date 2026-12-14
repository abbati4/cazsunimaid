<?php

namespace Database\Seeders;

use App\Models\Partner;
use App\Models\Post;
use App\Models\Project;
use App\Models\Publication;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // NOTE: all content below is SAMPLE placeholder content for demonstration.
        // Staff should replace it with real content through the admin panel.

        $director = TeamMember::create([
            'name' => 'Professor S.B. Adamu',
            'position' => 'Director',
            'is_director' => true,
            'sort_order' => 0,
            'bio' => 'Professor of Arid Zone Studies and Director of the Centre.',
        ]);

        TeamMember::insert([
            ['name' => 'Dr. Amina Yusuf', 'position' => 'Deputy Director (Research)', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dr. Ibrahim Musa', 'position' => 'Research Fellow, Dryland Agriculture', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dr. Fatima Bukar', 'position' => 'Research Fellow, Water Resources', 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Malam Umar Shettima', 'position' => 'Administrative Secretary', 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $partners = collect([
            ['name' => 'International Crops Research Institute for the Semi-Arid Tropics', 'type' => 'international', 'country' => 'India / Nigeria', 'website' => 'https://www.icrisat.org', 'description' => '<p>Collaboration on drought-tolerant crop varieties and dryland farming systems research.</p>'],
            ['name' => 'Lake Chad Basin Commission', 'type' => 'international', 'country' => 'Regional', 'website' => 'https://www.cblt.org', 'description' => '<p>Joint programmes on transboundary water resources management in the Lake Chad Basin.</p>'],
            ['name' => 'United Nations Development Programme', 'type' => 'international', 'country' => 'Nigeria', 'website' => 'https://www.undp.org', 'description' => '<p>Partnership on climate resilience and livelihood recovery programmes in north-east Nigeria.</p>'],
            ['name' => 'Action Against Hunger', 'type' => 'ngo', 'country' => 'Nigeria', 'website' => 'https://www.actionagainsthunger.org', 'description' => '<p>Field collaboration on food security, nutrition-sensitive agriculture and community resilience.</p>'],
            ['name' => 'National Agency for the Great Green Wall', 'type' => 'government', 'country' => 'Nigeria', 'website' => 'https://www.ggw.gov.ng', 'description' => '<p>Desertification control, reforestation and sand dune stabilization programmes across the frontline states.</p>'],
            ['name' => 'Borno State Ministry of Environment', 'type' => 'government', 'country' => 'Nigeria', 'description' => '<p>State-level collaboration on environmental policy, afforestation and land restoration.</p>'],
            ['name' => 'Ahmadu Bello University, Zaria', 'type' => 'academic', 'country' => 'Nigeria', 'website' => 'https://www.abu.edu.ng', 'description' => '<p>Joint research supervision, staff exchange and collaborative dryland research programmes.</p>'],
            ['name' => 'Environmental Development Initiative', 'type' => 'ngo', 'country' => 'Nigeria', 'description' => '<p>Community-based natural resource management and environmental education in Borno State.</p>'],
        ])->map(fn ($p) => Partner::create(array_merge($p, ['slug' => Str::slug($p['name'])])));

        $projects = [
            [
                'title' => 'Great Green Wall Community Reforestation Initiative',
                'theme' => 'Desertification Control',
                'status' => 'ongoing',
                'funder' => 'TETFund',
                'is_featured' => true,
                'start_date' => '2023-03-01',
                'summary' => 'Supporting frontline communities in Borno and Yobe States to establish shelterbelts, woodlots and sand dune stabilization corridors as part of Nigeria\'s Great Green Wall programme.',
                'description' => '<p>This flagship initiative works with farming and pastoralist communities along the desertification frontline to plant and protect millions of trees, stabilize mobile sand dunes and restore degraded farmlands.</p><p>The project combines indigenous knowledge of dryland species with modern reforestation science, and creates income for participating households through seedling production and forest product value chains.</p><h3>Key activities</h3><ul><li>Community tree nurseries in 12 local government areas</li><li>Sand dune fixation using drought-adapted species</li><li>Training of community forest management committees</li><li>Monitoring of survival rates and vegetation cover using remote sensing</li></ul>',
            ],
            [
                'title' => 'Climate-Smart Agriculture for Dryland Farmers',
                'theme' => 'Dryland Agriculture',
                'status' => 'ongoing',
                'funder' => 'TETFund / UNDP',
                'is_featured' => true,
                'start_date' => '2024-01-15',
                'summary' => 'Developing and disseminating climate-smart crop varieties, water-efficient irrigation and soil management practices for smallholder farmers in the semi-arid zone.',
                'description' => '<p>Smallholder farmers in the arid zone face declining and erratic rainfall. This project tests and scales climate-smart practices — including drought-tolerant millet and sorghum varieties, zai pits, half-moon water harvesting and small-scale drip irrigation — through farmer field schools and on-farm demonstration plots.</p><h3>Key activities</h3><ul><li>On-farm variety trials with 400 participating farmers</li><li>Farmer field schools in 20 communities</li><li>Soil moisture conservation technology demonstrations</li><li>Training of agricultural extension agents</li></ul>',
            ],
            [
                'title' => 'Lake Chad Basin Groundwater Assessment',
                'theme' => 'Water Resources',
                'status' => 'ongoing',
                'funder' => 'TETFund',
                'is_featured' => true,
                'start_date' => '2023-09-01',
                'summary' => 'Mapping and monitoring groundwater resources across the Nigerian portion of the Lake Chad Basin to guide sustainable water development for communities and irrigation.',
                'description' => '<p>As surface water in the Lake Chad Basin becomes increasingly unreliable, groundwater is the lifeline of dryland communities. This project assesses aquifer distribution, recharge rates and water quality across the basin, producing the first comprehensive groundwater atlas for the region.</p><h3>Key activities</h3><ul><li>Hydrogeological surveys and borehole logging</li><li>Water quality analysis across 150 sampling points</li><li>Development of a groundwater information system</li><li>Policy briefs for state water agencies</li></ul>',
            ],
            [
                'title' => 'Drought Early Warning System for North-East Nigeria',
                'theme' => 'Climate Change Adaptation',
                'status' => 'completed',
                'funder' => 'UNDP',
                'start_date' => '2021-06-01',
                'end_date' => '2023-12-31',
                'summary' => 'Developed a localized drought early warning system combining satellite data, weather station records and community observations to help farmers and herders prepare for dry spells.',
                'description' => '<p>This completed project established a drought monitoring and early warning system for the north-east, integrating remote sensing data with community-level reporting. The system now informs seasonal advisories issued to farmers, pastoralists and state emergency agencies.</p>',
            ],
            [
                'title' => 'Solar Energy for Off-Grid Rural Institutions',
                'theme' => 'Renewable Energy',
                'status' => 'ongoing',
                'funder' => 'TETFund',
                'start_date' => '2024-06-01',
                'summary' => 'Piloting solar-powered water pumping, lighting and cold storage for rural schools, clinics and markets in off-grid arid zone communities.',
                'description' => '<p>The arid zone receives some of the highest solar radiation in the world, yet most rural institutions lack electricity. This project designs, installs and evaluates solar systems for schools, primary health centres and community markets, while training local technicians in maintenance.</p>',
            ],
            [
                'title' => 'Pastoralist Livelihoods and Conflict Mitigation Study',
                'theme' => 'Livelihoods & Pastoralism',
                'status' => 'completed',
                'funder' => 'TETFund',
                'start_date' => '2020-01-01',
                'end_date' => '2022-08-31',
                'summary' => 'Examined the changing livelihood strategies of pastoralist households and the drivers of farmer-herder conflict, producing policy recommendations adopted by state governments.',
                'description' => '<p>This landmark study documented how pastoralist livelihoods are adapting to shrinking grazing lands, climate variability and insecurity. Its findings informed state-level policies on grazing reserves, transhumance corridors and conflict mediation mechanisms.</p>',
            ],
            [
                'title' => 'Sahel Biodiversity and Rangeland Ecology Survey',
                'theme' => 'Biodiversity & Ecology',
                'status' => 'upcoming',
                'funder' => 'TETFund',
                'start_date' => '2025-06-01',
                'summary' => 'A planned multi-year survey of plant and animal biodiversity across Sahelian rangelands, establishing baselines for conservation and rangeland management.',
                'description' => '<p>This upcoming project will document the biodiversity of Sahelian rangelands in the face of land degradation and climate change, establishing ecological baselines and identifying priority areas for conservation and sustainable grazing management.</p>',
            ],
        ];

        foreach ($projects as $i => $data) {
            $project = Project::create(array_merge($data, ['slug' => Str::slug($data['title'])]));
            if ($i === 0) {
                $project->partners()->attach([
                    $partners[4]->id => ['role' => 'Implementing partner'],
                    $partners[7]->id => ['role' => 'Community mobilization'],
                ]);
            } elseif ($i === 1) {
                $project->partners()->attach([
                    $partners[0]->id => ['role' => 'Technical partner'],
                    $partners[2]->id => ['role' => 'Co-funder'],
                    $partners[3]->id => ['role' => 'Field partner'],
                ]);
            } elseif ($i === 2) {
                $project->partners()->attach([
                    $partners[1]->id => ['role' => 'Regional partner'],
                    $partners[6]->id => ['role' => 'Research collaborator'],
                ]);
            }
        }

        Post::insert([
            [
                'title' => 'Centre Hosts Regional Workshop on Desertification Control',
                'slug' => 'centre-hosts-regional-workshop-on-desertification-control',
                'category' => 'Events',
                'excerpt' => 'Researchers, government officials and NGO partners from across the Lake Chad Basin gathered at the University of Maiduguri for a three-day workshop on scaling up desertification control efforts.',
                'body' => '<p>The Centre for Arid Zone Studies hosted a regional workshop on desertification control, bringing together over 120 participants from Nigeria, Niger, Chad and Cameroon.</p><p>Opening the workshop, the Director of the Centre, Professor S.B. Adamu, emphasized the urgency of coordinated action: "Desertification does not respect national boundaries. Our response must be equally borderless — built on shared research, shared data and shared commitment."</p><p>The workshop produced a communique calling for expanded community reforestation programmes and deeper collaboration between research institutions and implementing agencies.</p>',
                'published_at' => now()->subDays(12),
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'CAZS Signs Memorandum of Understanding with International Partners',
                'slug' => 'cazs-signs-mou-with-international-partners',
                'category' => 'News',
                'excerpt' => 'The Centre has formalized partnerships with international research and development organizations to expand joint research on dryland agriculture and water resources.',
                'body' => '<p>The Centre for Arid Zone Studies has signed memoranda of understanding with partner organizations covering joint research, staff and student exchange, and collaborative funding applications.</p><p>The agreements strengthen the Centre\'s position as a hub for arid zone research in West Africa and open new opportunities for postgraduate students and early-career researchers.</p>',
                'published_at' => now()->subDays(30),
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Call for Applications: Postgraduate Research Fellowships in Arid Zone Studies',
                'slug' => 'call-for-applications-postgraduate-research-fellowships',
                'category' => 'Announcements',
                'excerpt' => 'The Centre invites applications from qualified candidates for its postgraduate research fellowship programme in arid zone studies for the forthcoming academic session.',
                'body' => '<p>The Centre for Arid Zone Studies invites applications for its postgraduate research fellowship programme. Fellowships support MSc and PhD research aligned with the Centre\'s thematic areas: desertification control, dryland agriculture, water resources, climate change adaptation, renewable energy and livelihoods.</p><p>Successful candidates will receive research funding, fieldwork support and supervision by the Centre\'s fellows. Details of eligibility and application procedures are available from the Centre\'s secretariat.</p>',
                'published_at' => now()->subDays(45),
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Farmers Adopt Drought-Tolerant Varieties in Pilot Communities',
                'slug' => 'farmers-adopt-drought-tolerant-varieties-in-pilot-communities',
                'category' => 'News',
                'excerpt' => 'Early results from the Climate-Smart Agriculture project show strong uptake of improved millet and sorghum varieties among participating farmers.',
                'body' => '<p>Field monitoring under the Centre\'s Climate-Smart Agriculture project shows that over 70% of participating farmers have adopted improved drought-tolerant crop varieties on at least part of their farmland.</p><p>Farmers reported yield improvements of up to 40% compared with local varieties in the same season, alongside better performance under dry spells. The project team will scale up seed multiplication and farmer training in the coming season.</p>',
                'published_at' => now()->subDays(60),
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        Publication::insert([
            [
                'title' => 'Trends in Vegetation Cover Loss in the Nigerian Sahel: A 30-Year Remote Sensing Analysis',
                'authors' => 'Adamu, S.B., Yusuf, A. & Musa, I.',
                'year' => 2024,
                'journal' => 'Journal of Arid Environments',
                'type' => 'journal_article',
                'link' => null, 'file' => null,
                'abstract' => 'This study analyses three decades of satellite imagery to quantify vegetation cover trends across the Nigerian Sahel, identifying hotspots of degradation and recovery associated with rainfall variability and land use change.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Adoption Determinants of Drought-Tolerant Millet Varieties among Smallholder Farmers in Borno State',
                'authors' => 'Musa, I., Bukar, F. & Adamu, S.B.',
                'year' => 2024,
                'journal' => 'African Journal of Agricultural Research',
                'type' => 'journal_article',
                'link' => null, 'file' => null,
                'abstract' => 'Using survey data from 400 farm households, this paper identifies the socio-economic and institutional factors driving adoption of improved drought-tolerant millet varieties in the semi-arid zone of north-east Nigeria.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Groundwater Recharge Estimation in the Chad Basin: Implications for Sustainable Abstraction',
                'authors' => 'Bukar, F. & Adamu, S.B.',
                'year' => 2023,
                'journal' => 'Hydrogeology Journal',
                'type' => 'journal_article',
                'link' => null, 'file' => null,
                'abstract' => 'This paper presents new estimates of groundwater recharge in the Nigerian portion of the Lake Chad Basin using chloride mass balance and water table fluctuation methods, and discusses implications for sustainable groundwater management.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Pastoralism under Pressure: Livelihood Adaptation in the Lake Chad Basin',
                'authors' => 'Adamu, S.B. & Yusuf, A.',
                'year' => 2022,
                'journal' => 'Nomadic Peoples',
                'type' => 'journal_article',
                'link' => null, 'file' => null,
                'abstract' => 'Drawing on household surveys and oral histories, this article documents how pastoralist households in the Lake Chad Basin are adapting their livelihoods to environmental change, insecurity and shifting markets.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Desertification Control in Nigeria: Policy Review and the Role of the Great Green Wall',
                'authors' => 'Centre for Arid Zone Studies',
                'year' => 2023,
                'journal' => null,
                'link' => null,
                'file' => null,
                'type' => 'policy_brief',
                'abstract' => 'A policy brief reviewing Nigeria\'s desertification control framework and offering evidence-based recommendations for strengthening the Great Green Wall programme at federal and state levels.',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}
