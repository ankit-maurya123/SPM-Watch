<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialDataSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // ---------------- Admins ----------------
        $this->db->table('admins')->insert([
            'name'          => 'Super Admin',
            'email'         => 'admin@bangaloreweb.local',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'role'          => 'super',
            'is_active'     => 1,
            'created_at'    => $now,
        ]);

        // ---------------- Plans ----------------
        $plans = [
            ['Free',    0,    30,  "Create profile|Browse profiles|Send 5 interests / month",                                          0, 1],
            ['Silver',  999,  90,  "Everything in Free|Unlimited interests|Chat with accepted matches|Photo verification badge",       0, 2],
            ['Gold',    1999, 180, "Everything in Silver|See who viewed your profile|Priority listing in search|Horoscope matching",  1, 3],
            ['Diamond', 3499, 365, "Everything in Gold|Dedicated relationship manager|Verified by us badge|Highlight in homepage",     0, 4],
        ];
        foreach ($plans as $p) {
            $this->db->table('plans')->insert([
                'name'          => $p[0],
                'price'         => $p[1],
                'duration_days' => $p[2],
                'features'      => $p[3],
                'is_popular'    => $p[4],
                'sort_order'    => $p[5],
                'is_active'     => 1,
                'created_at'    => $now,
            ]);
        }

        // ---------------- Sample Profiles ----------------
        $firstM = ['Aarav', 'Vihaan', 'Arjun', 'Karthik', 'Rohan', 'Nikhil', 'Pranav', 'Manish', 'Suresh', 'Rahul', 'Vikram', 'Aditya', 'Sandeep', 'Harish', 'Naveen'];
        $firstF = ['Aanya', 'Ananya', 'Diya', 'Ishita', 'Kavya', 'Meera', 'Neha', 'Pooja', 'Priya', 'Ritu', 'Sneha', 'Swathi', 'Divya', 'Lakshmi', 'Shreya'];
        $lasts  = ['Sharma', 'Reddy', 'Iyer', 'Rao', 'Hegde', 'Naidu', 'Gowda', 'Nair', 'Kulkarni', 'Shetty', 'Bhat', 'Pai', 'Acharya', 'Murthy', 'Pillai'];
        $religions = ['Hindu', 'Hindu', 'Hindu', 'Christian', 'Muslim', 'Sikh', 'Jain'];
        $castes    = ['Brahmin', 'Lingayat', 'Vokkaliga', 'Iyer', 'Reddy', 'Kayastha', 'Nair', 'Kshatriya', 'Vaishya', 'Other'];
        $tongues   = ['Kannada', 'Tamil', 'Telugu', 'Malayalam', 'Hindi', 'Marathi', 'Tulu', 'Konkani'];
        $educ      = ['B.E / B.Tech', 'M.B.A', 'M.E / M.Tech', 'B.Sc', 'M.Sc', 'M.B.B.S', 'C.A', 'B.Com', 'M.Com', 'Ph.D'];
        $occs      = ['Software Engineer', 'Doctor', 'Architect', 'Banker', 'Teacher', 'Civil Servant', 'Designer', 'Entrepreneur', 'Marketing Manager', 'Consultant'];
        $incomes   = ['Below 3 Lakh', '3-6 Lakh', '6-10 Lakh', '10-15 Lakh', '15-25 Lakh', '25-50 Lakh', '50 Lakh+'];
        $cities    = ['Bangalore', 'Bangalore', 'Bangalore', 'Mysore', 'Mangalore', 'Hubli', 'Belgaum'];
        $bodyTypes = ['Slim', 'Average', 'Athletic', 'Heavy'];
        $complex   = ['Very Fair', 'Fair', 'Wheatish', 'Wheatish Brown', 'Dark'];

        for ($i = 1; $i <= 30; $i++) {
            $isMale = $i <= 15;
            $first  = $isMale ? $firstM[($i - 1) % count($firstM)] : $firstF[($i - 16) % count($firstF)];
            $last   = $lasts[array_rand($lasts)];
            $name   = $first . ' ' . $last;
            $email  = strtolower($first . '.' . $last . $i) . '@example.com';
            $age    = rand(23, 35);
            $dob    = date('Y-m-d', strtotime("-{$age} years -" . rand(0, 364) . " days"));
            $religion = $religions[array_rand($religions)];
            $caste    = $castes[array_rand($castes)];
            $tongue   = $tongues[array_rand($tongues)];

            $this->db->table('users')->insert([
                'profile_code'  => 'BW' . str_pad((string) (1000 + $i), 5, '0', STR_PAD_LEFT),
                'name'          => $name,
                'email'         => $email,
                'phone'         => '+91-9' . rand(100000000, 999999999),
                'password_hash' => password_hash('demo1234', PASSWORD_DEFAULT),
                'gender'        => $isMale ? 'male' : 'female',
                'dob'           => $dob,
                'profile_for'   => 'self',
                'religion'      => $religion,
                'caste'         => $caste,
                'mother_tongue' => $tongue,
                'marital_status'=> 'never_married',
                'city'          => $cities[array_rand($cities)],
                'state'         => 'Karnataka',
                'country'       => 'India',
                'is_verified'   => rand(0, 1),
                'is_premium'    => $i % 4 === 0 ? 1 : 0,
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
            $userId = $this->db->insertID();

            $this->db->table('profiles')->insert([
                'user_id'           => $userId,
                'about'             => 'Looking for a kind, family-oriented life partner. Originally from ' . $tongue . '-speaking family, currently settled in Bangalore. Enjoys travel, music and weekend getaways.',
                'height_cm'         => $isMale ? rand(165, 185) : rand(150, 170),
                'weight_kg'         => $isMale ? rand(60, 85) : rand(45, 65),
                'body_type'         => $bodyTypes[array_rand($bodyTypes)],
                'complexion'        => $complex[array_rand($complex)],
                'physical_status'   => 'Normal',
                'eating_habits'     => rand(0, 1) ? 'Vegetarian' : 'Non-Vegetarian',
                'drinking_habits'   => 'No',
                'smoking_habits'    => 'No',
                'education'         => $educ[array_rand($educ)],
                'education_detail'  => 'Graduated from a reputed Bangalore university',
                'occupation'        => $occs[array_rand($occs)],
                'employed_in'       => rand(0, 1) ? 'Private' : 'Government',
                'annual_income'     => $incomes[array_rand($incomes)],
                'family_type'       => rand(0, 1) ? 'Nuclear' : 'Joint',
                'family_status'     => rand(0, 1) ? 'Middle Class' : 'Upper Middle Class',
                'family_values'     => 'Traditional',
                'father_occupation' => 'Retired',
                'mother_occupation' => 'Homemaker',
                'brothers'          => rand(0, 2),
                'sisters'           => rand(0, 2),
                'profile_views'     => rand(0, 200),
                'updated_at'        => $now,
            ]);

            $this->db->table('partner_preferences')->insert([
                'user_id'        => $userId,
                'age_min'        => $isMale ? max(21, $age - 6) : $age - 2,
                'age_max'        => $isMale ? $age - 2 : $age + 6,
                'height_min_cm'  => $isMale ? 150 : 165,
                'height_max_cm'  => $isMale ? 170 : 190,
                'religion'       => $religion,
                'mother_tongue'  => $tongue,
                'marital_status' => 'never_married',
                'city'           => 'Bangalore',
                'country'        => 'India',
                'about'          => 'Seeking a well-educated, family-oriented partner with traditional values.',
                'updated_at'     => $now,
            ]);

            $this->db->table('horoscope')->insert([
                'user_id'         => $userId,
                'time_of_birth'   => sprintf('%02d:%02d', rand(0, 23), rand(0, 59)),
                'place_of_birth'  => $cities[array_rand($cities)],
                'gotra'           => 'Bharadwaj',
                'star'            => 'Rohini',
                'raasi'           => 'Vrishabha',
                'manglik'         => ['no', 'no', 'no', 'partial', 'unknown'][array_rand([0,1,2,3,4])],
                'horoscope_match' => 'good_to_have',
                'updated_at'      => $now,
            ]);
        }

        // ---------------- Testimonials ----------------
        $tests = [
            ['Anjali & Rohit',  'Bangalore', 'We met on BangaloreWeb in 2025 and got married last month. The matches were genuinely well-suited to our families.'],
            ['Pooja & Karthik', 'Mysore',    'Loved how easy it was to filter by mother tongue and community. Found my soulmate within 3 months.'],
            ['Divya & Arjun',   'Bangalore', 'The horoscope matching feature gave our parents the confidence they needed. Highly recommended.'],
            ['Sneha & Vikram',  'Mangalore', 'Polite verified profiles, no spam. The relationship manager helped my parents through the entire process.'],
        ];
        foreach ($tests as $i => $t) {
            $this->db->table('testimonials')->insert([
                'couple'     => $t[0],
                'city'       => $t[1],
                'quote'      => $t[2],
                'sort_order' => $i,
                'is_active'  => 1,
                'created_at' => $now,
            ]);
        }

        // ---------------- Blog posts (SEO) ----------------
        $posts = [
            [
                'Top 10 Wedding Venues in Bangalore for 2026',
                'Discover the best wedding venues in Bangalore — from royal palace halls to garden lawns and luxury hotels. Capacity, pricing and tips inside.',
                "Bangalore offers everything from heritage palace banquet halls to modern garden lawns. In this guide we cover the top 10 wedding venues, their capacity, vegetarian / non-vegetarian catering options, and what kind of weddings each is best suited for.\n\n1. Bangalore Palace Grounds — perfect for grand 1000+ guest weddings.\n2. Taj West End — elegant garden venue.\n3. The Leela Palace — 5-star luxury weddings.\n4. ITC Gardenia — premium central location.\n5. Sheraton Grand Whitefield — convenient for the IT corridor.\n\n…and 5 more. Pick the venue that matches your budget, guest count and theme.",
            ],
            [
                'How to Create a Strong Matrimonial Profile (with Examples)',
                'A step-by-step guide to writing a matrimonial profile that gets genuine interests. Photos, bio, family details and partner preferences explained.',
                "A great matrimonial profile is honest, specific and warm. Avoid generic phrases like \"simple and caring\" — instead describe the values and lifestyle you actually live. Add a clear daytime photo, mention your education and work briefly, and write 3–4 lines about your family. Most importantly, be specific in your partner preferences — vague preferences attract irrelevant matches.",
            ],
            [
                'Kannada Brahmin Matrimony in Bangalore — Complete Guide',
                'Everything you need to know about Kannada Brahmin matrimonial searches in Bangalore — sub-castes, gotras, customs and how to find verified profiles.',
                "Kannada Brahmin marriages have rich traditions including the muhurtam, kashi yatra, and saptapadi. When searching for matches it helps to filter by sub-community (Smartha, Madhwa, Hoysala Karnataka), gotra, and star to ensure horoscope compatibility. BangaloreWeb supports all of these filters.",
            ],
            [
                '5 Things to Discuss Before Saying Yes to a Match',
                'Before fixing the wedding, talk openly about these 5 topics — career goals, finances, family roles, kids and lifestyle. Examples included.',
                "Marriage is a life decision. Before committing, sit down (with or without family) and talk through: 1) career and relocation plans, 2) financial expectations and savings habits, 3) the role of in-laws and family responsibilities, 4) views on having children, and 5) day-to-day lifestyle (food, travel, screen time, faith). Couples who align on these tend to have happier early years.",
            ],
            [
                'Horoscope Matching — Is It Still Relevant in 2026?',
                'A balanced look at horoscope matching in modern Indian marriages — the 36 gunas, manglik dosha, and how to handle parents who insist on it.',
                "Horoscope matching remains important for many Indian families. The traditional 36 guna system covers compatibility across temperament, family, health and progeny. Even if you personally don’t believe in astrology, having a horoscope ready makes parental conversations smoother.",
            ],
            [
                'Inter-Caste Marriages in Karnataka — A Practical Guide',
                'Legal status, family conversations, registration process and counselling resources for inter-caste couples in Karnataka.',
                "Inter-caste marriages are legal across India and Karnataka offers a financial incentive scheme for inter-caste couples. The key is open family conversations — give parents time, involve a trusted elder, and consider a court registration first to lock in legal protection.",
            ],
        ];
        foreach ($posts as $p) {
            $slug = url_title($p[0], '-', true);
            $this->db->table('blog_posts')->insert([
                'title'            => $p[0],
                'slug'             => $slug,
                'excerpt'          => $p[1],
                'body'             => $p[2],
                'meta_title'       => $p[0] . ' | BangaloreWeb Matrimony',
                'meta_description' => $p[1],
                'meta_keywords'    => 'matrimony bangalore, ' . strtolower($p[0]),
                'author'           => 'Editorial Team',
                'is_published'     => 1,
                'published_at'     => $now,
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
        }

        // ---------------- Site Settings ----------------
        $settings = [
            ['hero_title',       'Find Your Perfect Life Partner in Bangalore'],
            ['hero_subtitle',    'Trusted matrimonial service for Brides & Grooms across all communities. Lakhs of verified profiles. Privacy first.'],
            ['hero_cta',         'Register Free'],
            ['stats_couples',    '12,540'],
            ['stats_weddings',   '3,820'],
            ['stats_verified',   '98%'],
            ['stats_cities',     '45'],
            ['about_intro',      'BangaloreWeb Matrimony was founded with a simple mission — make finding a life partner safe, transparent and respectful for Indian families. We focus on Bangalore and Karnataka but welcome profiles from across India and the diaspora.'],
            ['contact_email',    'support@bangaloreweb.local'],
            ['contact_phone',    '+91-90000-00000'],
            ['contact_address',  'Level 4, MG Road, Bangalore, Karnataka 560001'],
            ['social_facebook',  '#'],
            ['social_instagram', '#'],
            ['social_youtube',   '#'],
        ];
        foreach ($settings as $s) {
            $this->db->table('site_settings')->insert([
                'key_name'   => $s[0],
                'value_text' => $s[1],
                'updated_at' => $now,
            ]);
        }
    }
}
