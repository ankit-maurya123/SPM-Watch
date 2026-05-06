<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminPanelSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // ============ Categories ============
        $categories = [
            ['name'=>'VIP Escorts',         'slug'=>'vip-escorts',      'description'=>'High-profile, hand-selected companions for premium clients.', 'icon'=>'crown',   'color'=>'red',     'sort_order'=>1, 'status'=>'active', 'created_at'=>$now, 'updated_at'=>$now],
            ['name'=>'Russian Escorts',     'slug'=>'russian-escorts',  'description'=>'Stunning European companions in Bangalore — blonde, brunette, tall.', 'icon'=>'globe', 'color'=>'amber',   'sort_order'=>2, 'status'=>'active', 'created_at'=>$now, 'updated_at'=>$now],
            ['name'=>'Housewife / Bhabhi',  'slug'=>'housewife-bhabhi', 'description'=>'Sensual, experienced and discreet.', 'icon'=>'heart',   'color'=>'rose',    'sort_order'=>3, 'status'=>'active', 'created_at'=>$now, 'updated_at'=>$now],
            ['name'=>'Air Hostess',         'slug'=>'air-hostess',      'description'=>'Glamorous, well-travelled flight crew.', 'icon'=>'plane', 'color'=>'sky',     'sort_order'=>4, 'status'=>'active', 'created_at'=>$now, 'updated_at'=>$now],
            ['name'=>'Model Escorts',       'slug'=>'model-escorts',    'description'=>'Runway, print and stunning figures.', 'icon'=>'star',  'color'=>'amber',   'sort_order'=>5, 'status'=>'active', 'created_at'=>$now, 'updated_at'=>$now],
            ['name'=>'Genuine / Verified',  'slug'=>'genuine-verified', 'description'=>'ID-checked, real photos, no fakes.', 'icon'=>'shield','color'=>'emerald', 'sort_order'=>6, 'status'=>'active', 'created_at'=>$now, 'updated_at'=>$now],
        ];
        foreach ($categories as $c) $this->db->table('admin_categories')->insert($c);

        // ============ Locations ============
        $locations = [
            ['name'=>'Whitefield',     'slug'=>'whitefield',     'zone'=>'east'],
            ['name'=>'Indiranagar',    'slug'=>'indiranagar',    'zone'=>'central'],
            ['name'=>'Koramangala',    'slug'=>'koramangala',    'zone'=>'south'],
            ['name'=>'MG Road',        'slug'=>'mg-road',        'zone'=>'central'],
            ['name'=>'HSR Layout',     'slug'=>'hsr-layout',     'zone'=>'east'],
            ['name'=>'Marathahalli',   'slug'=>'marathahalli',   'zone'=>'east'],
            ['name'=>'Electronic City','slug'=>'electronic-city','zone'=>'south'],
            ['name'=>'JP Nagar',       'slug'=>'jp-nagar',       'zone'=>'south'],
            ['name'=>'Bellandur',      'slug'=>'bellandur',      'zone'=>'east'],
            ['name'=>'Brigade Road',   'slug'=>'brigade-road',   'zone'=>'central'],
            ['name'=>'UB City',        'slug'=>'ub-city',        'zone'=>'central'],
            ['name'=>'Hebbal',         'slug'=>'hebbal',         'zone'=>'north'],
            ['name'=>'Jayanagar',      'slug'=>'jayanagar',      'zone'=>'south'],
            ['name'=>'Sarjapur',       'slug'=>'sarjapur',       'zone'=>'east'],
            ['name'=>'Frazer Town',    'slug'=>'frazer-town',    'zone'=>'central'],
            ['name'=>'Lavelle Road',   'slug'=>'lavelle-road',   'zone'=>'central'],
            ['name'=>'Yelahanka',      'slug'=>'yelahanka',      'zone'=>'north'],
            ['name'=>'BTM Layout',     'slug'=>'btm-layout',     'zone'=>'south'],
            ['name'=>'Banashankari',   'slug'=>'banashankari',   'zone'=>'south'],
            ['name'=>'Rajajinagar',    'slug'=>'rajajinagar',    'zone'=>'west'],
            ['name'=>'Malleshwaram',   'slug'=>'malleshwaram',   'zone'=>'west'],
            ['name'=>'Vijayanagar',    'slug'=>'vijayanagar',    'zone'=>'west'],
            ['name'=>'Cunningham Road','slug'=>'cunningham-road','zone'=>'central'],
            ['name'=>'Ulsoor',         'slug'=>'ulsoor',         'zone'=>'central'],
        ];
        $i = 1;
        foreach ($locations as $l) {
            $l['sort_order'] = $i++;
            $l['status']     = 'active';
            $l['created_at'] = $now;
            $l['updated_at'] = $now;
            $this->db->table('admin_locations')->insert($l);
        }

        // Read back IDs for FK linking
        $catIds = [];
        foreach ($this->db->table('admin_categories')->get()->getResultArray() as $r) $catIds[$r['slug']] = (int) $r['id'];
        $locIds = [];
        foreach ($this->db->table('admin_locations')->get()->getResultArray() as $r) $locIds[$r['slug']] = (int) $r['id'];

        // ============ Profiles (20 with images) ============
        $profiles = [
            ['n'=>'Priya Sharma','a'=>26,'cat'=>'vip-escorts',     'loc'=>'whitefield',     'tone'=>'red',    'badge'=>'NEW'],
            ['n'=>'Anjali Nair', 'a'=>27,'cat'=>'model-escorts',   'loc'=>'indiranagar',    'tone'=>'amber',  'badge'=>'TOP'],
            ['n'=>'Natalia',     'a'=>24,'cat'=>'russian-escorts', 'loc'=>'koramangala',    'tone'=>'rose',   'badge'=>'NEW'],
            ['n'=>'Kavitha Iyer','a'=>28,'cat'=>'air-hostess',     'loc'=>'mg-road',        'tone'=>'red',    'badge'=>'none'],
            ['n'=>'Divya Krishna','a'=>26,'cat'=>'housewife-bhabhi','loc'=>'jayanagar',     'tone'=>'orange', 'badge'=>'VIP'],
            ['n'=>'Ananya Pillai','a'=>27,'cat'=>'model-escorts',  'loc'=>'hsr-layout',     'tone'=>'amber',  'badge'=>'none'],
            ['n'=>'Sneha Menon', 'a'=>25,'cat'=>'vip-escorts',     'loc'=>'marathahalli',   'tone'=>'red',    'badge'=>'NEW'],
            ['n'=>'Shruti Rao',  'a'=>29,'cat'=>'air-hostess',     'loc'=>'brigade-road',   'tone'=>'amber',  'badge'=>'TOP'],
            ['n'=>'Sofia',       'a'=>23,'cat'=>'russian-escorts', 'loc'=>'ub-city',        'tone'=>'rose',   'badge'=>'VIP'],
            ['n'=>'Meera Reddy', 'a'=>30,'cat'=>'housewife-bhabhi','loc'=>'btm-layout',     'tone'=>'orange', 'badge'=>'none'],
            ['n'=>'Aishwarya',   'a'=>26,'cat'=>'model-escorts',   'loc'=>'frazer-town',    'tone'=>'amber',  'badge'=>'NEW'],
            ['n'=>'Riya Khanna', 'a'=>24,'cat'=>'vip-escorts',     'loc'=>'lavelle-road',   'tone'=>'red',    'badge'=>'TOP'],
            ['n'=>'Elena',       'a'=>25,'cat'=>'russian-escorts', 'loc'=>'cunningham-road','tone'=>'rose',   'badge'=>'none'],
            ['n'=>'Pooja Verma', 'a'=>28,'cat'=>'air-hostess',     'loc'=>'sarjapur',       'tone'=>'amber',  'badge'=>'NEW'],
            ['n'=>'Tanvi Joshi', 'a'=>27,'cat'=>'vip-escorts',     'loc'=>'hebbal',         'tone'=>'red',    'badge'=>'none'],
            ['n'=>'Maya Singh',  'a'=>29,'cat'=>'housewife-bhabhi','loc'=>'bellandur',      'tone'=>'orange', 'badge'=>'VIP'],
            ['n'=>'Kareena B',   'a'=>26,'cat'=>'model-escorts',   'loc'=>'jp-nagar',       'tone'=>'amber',  'badge'=>'TOP'],
            ['n'=>'Ishita',      'a'=>25,'cat'=>'genuine-verified','loc'=>'electronic-city','tone'=>'red',    'badge'=>'NEW'],
            ['n'=>'Anastasia',   'a'=>23,'cat'=>'russian-escorts', 'loc'=>'ulsoor',         'tone'=>'rose',   'badge'=>'VIP'],
            ['n'=>'Sanya Gupta', 'a'=>28,'cat'=>'genuine-verified','loc'=>'yelahanka',      'tone'=>'red',    'badge'=>'none'],
        ];
        $i = 1;
        foreach ($profiles as $p) {
            $slug = url_title($p['n'], '-', true);
            $this->db->table('admin_profiles')->insert([
                'name'        => $p['n'],
                'slug'        => $slug,
                'age'         => $p['a'],
                'category_id' => $catIds[$p['cat']] ?? null,
                'location_id' => $locIds[$p['loc']] ?? null,
                'phone'       => '+91 9' . random_int(100000000, 999999999),
                'whatsapp'    => '91' . random_int(7000000000, 9999999999),
                'image'       => 'uploads/profiles/profile-' . $i . '.jpg',
                'badge'       => $p['badge'],
                'tone'        => $p['tone'],
                'description' => 'Genuine, friendly, and discreet. Available for incall in ' . ucwords(str_replace('-', ' ', $p['loc'])) . ' and outcall to nearby hotels. Verified within the last 30 days.',
                'height'      => "5'" . random_int(3, 9) . '"',
                'ethnicity'   => $p['cat'] === 'russian-escorts' ? 'Russian / European' : 'Indian',
                'rate'        => '₹' . random_int(8, 25) . ',000 / hour',
                'is_featured' => in_array($p['badge'], ['TOP', 'VIP'], true) ? 1 : 0,
                'is_verified' => 1,
                'sort_order'  => $i,
                'views'       => random_int(50, 2000),
                'status'      => 'active',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
            $i++;
        }

        // ============ Blog posts ============
        $blogs = [
            ['title'=>"A discreet evening in Bangalore — the concierge's guide.", 'slug'=>'discreet-evening-bangalore-guide', 'excerpt'=>"From the right hotel to the right neighbourhood, here's how locals plan an evening that stays exactly as private as you want it.", 'category'=>'Concierge Guide', 'mins'=>6, 'featured'=>1, 'status'=>'published', 'image'=>'uploads/blog/featured.jpg'],
            ['title'=>'Five Bangalore hotels that respect your privacy.',         'slug'=>'private-hotels-bangalore',         'excerpt'=>'Where you stay matters as much as who you meet. These five hotels are known for their discretion and clean check-in policy.', 'category'=>'Hotels',         'mins'=>4, 'featured'=>0, 'status'=>'published', 'image'=>'uploads/blog/01.jpg'],
            ['title'=>'How we verify every profile — and why it matters.',         'slug'=>'profile-verification-process',     'excerpt'=>'Behind every "verified" badge is a 7-step check we run before a profile goes live. Here is exactly what that looks like.', 'category'=>'Verification',  'mins'=>5, 'featured'=>0, 'status'=>'published', 'image'=>'uploads/blog/02.jpg'],
            ['title'=>"The etiquette: do's and don'ts of a first booking.",        'slug'=>'first-booking-etiquette',          'excerpt'=>'A few simple things to know before your first booking that make the evening easier for both sides.', 'category'=>'Etiquette',     'mins'=>3, 'featured'=>0, 'status'=>'published', 'image'=>'uploads/blog/03.jpg'],
            ['title'=>'Outcall vs incall — which one suits you?',                  'slug'=>'outcall-vs-incall-guide',          'excerpt'=>'Different evenings call for different setups. A short comparison to help you pick.', 'category'=>'Guide',         'mins'=>3, 'featured'=>0, 'status'=>'draft',     'image'=>null],
        ];
        $now2 = date('Y-m-d H:i:s', strtotime('-1 day'));
        foreach ($blogs as $b) {
            $this->db->table('admin_blogs')->insert([
                'title'        => $b['title'],
                'slug'         => $b['slug'],
                'excerpt'      => $b['excerpt'],
                'content'      => '<p>' . esc($b['excerpt']) . '</p><p>Sample article body — replace with full content from the editor.</p>',
                'image'        => $b['image'],
                'category'     => $b['category'],
                'mins_read'    => $b['mins'],
                'is_featured'  => $b['featured'],
                'status'       => $b['status'],
                'published_at' => $b['status'] === 'published' ? $now2 : null,
                'created_at'   => $now2,
                'updated_at'   => $now2,
            ]);
        }

        // ============ Meta Tags ============
        $metas = [
            ['key'=>'home',     'title'=>'Home',         'url'=>'/',                          'meta_t'=>'BangaloreWeb · Verified Escorts in Bangalore — VIP, Russian, Model · 24/7',                          'desc'=>"240+ verified escort profiles across 24+ Bangalore areas. VIP, Russian, Housewife, Air Hostess and Model escorts. Discreet, real photos, available 24/7."],
            ['key'=>'gallery',  'title'=>'Gallery',      'url'=>'/gallery',                   'meta_t'=>'Gallery · Verified Bangalore Escorts · BangaloreWeb',                                                'desc'=>'Browse 240+ verified profiles. Filter by category, area, and availability. Fresh photos updated every 30 days.'],
            ['key'=>'location', 'title'=>'Location',    'url'=>'/location',                  'meta_t'=>'Bangalore Escort Locations — Whitefield, Indiranagar, MG Road · BangaloreWeb',                       'desc'=>'24+ Bangalore areas covered: Whitefield, Indiranagar, Koramangala, MG Road, HSR Layout and more. Incall or outcall in 30 minutes.'],
            ['key'=>'category', 'title'=>'Category',    'url'=>'/category',                  'meta_t'=>'Escort Categories · VIP, Russian, Model, Air Hostess · BangaloreWeb',                                'desc'=>'Pick your category — VIP Escorts, Russian Escorts, Housewife/Bhabhi, Air Hostess, Model Escorts, and Verified profiles.'],
            ['key'=>'services', 'title'=>'Services',    'url'=>'/services',                  'meta_t'=>'Services · BangaloreWeb',                                                                            'desc'=>'Premium escort services in Bangalore — discreet, verified, available 24/7.'],
            ['key'=>'blog',     'title'=>'Blog',        'url'=>'/blog',                      'meta_t'=>"Blog & Guides · The Concierge's Notes · BangaloreWeb",                                              'desc'=>"Hotels, etiquette, verification — guides to a discreet evening in Bangalore."],
            ['key'=>'contact',  'title'=>'Contact',     'url'=>'/contact',                   'meta_t'=>'Contact Us · BangaloreWeb',                                                                          'desc'=>'WhatsApp anytime. Real availability, fast replies, custom matches in 5 minutes.'],
            ['key'=>'vip',      'title'=>'VIP Escorts', 'url'=>'/category/vip-escorts',      'meta_t'=>'VIP Escorts in Bangalore · Hand-Picked, Elite Tier · BangaloreWeb',                                  'desc'=>'High-profile, hand-selected VIP companions for premium clients. Discreet, verified, available city-wide.'],
            ['key'=>'russian',  'title'=>'Russian',     'url'=>'/category/russian-escorts',  'meta_t'=>'Russian Escorts in Bangalore · Stunning European Beauties · BangaloreWeb',                            'desc'=>'Tall, blonde, brunette — stunning Russian and European companions in Bangalore. Verified, real photos, 24/7.'],
        ];
        foreach ($metas as $m) {
            $this->db->table('admin_meta_tags')->insert([
                'page_key'         => $m['key'],
                'page_title'       => $m['title'],
                'page_url'         => $m['url'],
                'meta_title'       => $m['meta_t'],
                'meta_description' => $m['desc'],
                'meta_keywords'    => 'bangalore, escorts, ' . strtolower($m['title']) . ', vip, russian, verified',
                'canonical_url'    => null,
                'robots'           => 'index, follow',
                'status'           => 'active',
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
        }

        // ============ Settings ============
        $settings = [
            'site_name'       => 'BangaloreWeb',
            'tagline'         => "Bangalore's most trusted directory for verified companions.",
            'phone'           => '+91 90000 00000',
            'whatsapp'        => '919999999999',
            'email'           => 'support@bangaloreweb.local',
            'address'         => 'MG Road, Bangalore, Karnataka 560001',
            'instagram'       => 'https://instagram.com/bangaloreweb',
            'facebook'        => 'https://facebook.com/bangaloreweb',
            'twitter'         => 'https://twitter.com/bangaloreweb',
            'telegram'        => 'https://t.me/bangaloreweb',
            'seo_description' => "Bangalore's most trusted escort directory — 240+ verified profiles, 24+ areas, discreet 24/7.",
            'seo_keywords'    => 'bangalore, escorts, vip, russian, housewife, air hostess, model, verified',
        ];
        foreach ($settings as $k => $v) {
            $this->db->table('admin_panel_settings')->insert([
                'setting_key'   => $k,
                'setting_value' => $v,
                'type'          => 'string',
                'group_name'    => 'general',
                'updated_at'    => $now,
            ]);
        }

        // ============ Sample inquiries ============
        $inquiries = [
            ['name'=>'Rohan K.',      'phone'=>'+91 9012345678', 'email'=>'rohan@example.com',    'subject'=>'Inquiry about VIP profile',    'message'=>"Hi, I'd like to know about the availability of Priya for tomorrow evening at JW Marriott Whitefield. Approx 8pm to midnight. Please share rates and confirmation.", 'status'=>'new'],
            ['name'=>'Akhil M.',      'phone'=>'+91 8800123456', 'email'=>null,                   'subject'=>'Russian escort — Indiranagar', 'message'=>"Looking for a Russian companion this Saturday. Outcall to my hotel in Indiranagar. Please confirm availability and rates.",                                          'status'=>'read'],
            ['name'=>'Vikram S.',     'phone'=>'+91 7777889900', 'email'=>'vs@example.com',       'subject'=>null,                          'message'=>'Need recommendation for housewife profile. First-time client. Discretion is critical.',                                                                                  'status'=>'replied'],
        ];
        $now3 = strtotime($now);
        foreach ($inquiries as $idx => $iq) {
            $this->db->table('admin_inquiries')->insert([
                'name'       => $iq['name'],
                'phone'      => $iq['phone'],
                'email'      => $iq['email'],
                'subject'    => $iq['subject'],
                'message'    => $iq['message'],
                'status'     => $iq['status'],
                'created_at' => date('Y-m-d H:i:s', $now3 - $idx * 3600),
                'updated_at' => date('Y-m-d H:i:s', $now3 - $idx * 3600),
            ]);
        }
    }
}
