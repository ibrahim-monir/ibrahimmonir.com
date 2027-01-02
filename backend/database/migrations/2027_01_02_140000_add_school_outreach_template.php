<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('outreach_templates')->where('name', 'BN — School / Kindergarten')->exists()) {
            return;
        }

        DB::table('outreach_templates')->insert([
            'name' => 'BN — School / Kindergarten',
            'language' => 'bn',
            'segment' => 'school',
            'subject' => '{business_name}-এর জন্য ওয়েবসাইট ও অনলাইন ভর্তি সিস্টেম',
            'body' => <<<'BODY'
আসসালামু আলাইকুম,

আমি Ibrahim Monir, ঢাকার ফুল-স্ট্যাক ডেভেলপার (2016 সাল থেকে, 450+ প্রজেক্ট)। {business_name}-এর খোঁজ নিতে গিয়ে দেখলাম {website_issue}। এখন অভিভাবকরা সন্তান ভর্তির আগে সবার আগে অনলাইনে প্রতিষ্ঠান সম্পর্কে জানতে চান — ওয়েবসাইট না থাকলে বা পুরনো হলে অনেক অভিভাবকই অন্য প্রতিষ্ঠান বেছে নেন।

আমি শিক্ষা প্রতিষ্ঠানের জন্য তৈরি করি:
• প্রফেশনাল ওয়েবসাইট — শিক্ষক পরিচিতি, গ্যালারি, নোটিশ ও রেজাল্ট পেজসহ
• অনলাইন ভর্তি ফর্ম — অভিভাবক বাসা থেকেই আবেদন করতে পারবেন
• WhatsApp বাটন — অভিভাবকের সরাসরি যোগাযোগের জন্য
• Google-এ খুঁজে পাওয়ার ব্যবস্থা (SEO)

প্যাকেজ শুরু {price_from} থেকে, ধাপে ধাপে পেমেন্টের সুবিধাসহ।

{business_name}-এর জন্য সাজানো প্রস্তাবটি (প্যাকেজ ও মূল্যসহ) এখানে রেখেছি:
{proposal_url}

2 মিনিট দেখলেই বুঝতে পারবেন। আগ্রহী হলে রিপ্লাই করুন বা WhatsApp করুন — 10 মিনিটের কলেই সব পরিষ্কার করে দেব, কোনো চাপ ছাড়াই।

ধন্যবাদান্তে,
Ibrahim Monir
BODY,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('outreach_templates')->where('name', 'BN — School / Kindergarten')->delete();
    }
};
