<?php

namespace Database\Seeders;

use App\Models\OutreachTemplate;
use Illuminate\Database\Seeder;

/**
 * Default outreach templates. Standalone + idempotent — run explicitly:
 *   php artisan db:seed --class=OutreachTemplateSeeder
 * (Deliberately NOT wired into DatabaseSeeder; never auto-seed on live.)
 *
 * Variables: {business_name} {niche} {website_issue} {service}
 *            {price_from} {proposal_url}
 * The unsubscribe footer is added by the mail view, not the body.
 */
class OutreachTemplateSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->templates() as $template) {
            OutreachTemplate::updateOrCreate(
                ['name' => $template['name']],
                $template + ['is_active' => true],
            );
        }
    }

    private function templates(): array
    {
        return [
            [
                'name' => 'BN — No Website',
                'language' => 'bn',
                'segment' => 'no-website',
                'subject' => '{business_name}-এর জন্য একটি প্রফেশনাল ওয়েবসাইট?',
                'body' => <<<'BODY'
আসসালামু আলাইকুম,

আমি Ibrahim Monir, ঢাকা থেকে ওয়েব ডেভেলপার (2016 সাল থেকে, 450+ প্রজেক্ট)। {business_name}-এর খোঁজ নিতে গিয়ে দেখলাম {website_issue} — অথচ {niche} খাতে কাস্টমাররা এখন সবার আগে অনলাইনে খোঁজে।

আমি আপনাদের জন্য মোবাইল-ফ্রেন্ডলি, দ্রুত লোড হয় এমন একটি প্রফেশনাল {service} তৈরি করে দিতে পারি — সার্ভিস/প্রোডাক্ট পেজ, WhatsApp অর্ডার বাটন, Google Map ও SEO সহ। প্যাকেজ শুরু {price_from} থেকে।

আপনাদের ব্যবসার জন্য সাজানো একটি ছোট প্রস্তাব এখানে রেখেছি:
{proposal_url}

2 মিনিট দেখলেই বুঝতে পারবেন। আগ্রহী হলে এই ইমেইলে রিপ্লাই করুন, বাকিটা আমি সামলে নেব।

ধন্যবাদান্তে,
Ibrahim Monir
BODY,
            ],
            [
                'name' => 'BN — Outdated Redesign',
                'language' => 'bn',
                'segment' => 'redesign',
                'subject' => '{business_name}-এর ওয়েবসাইটটি নতুন করে সাজানো যায়',
                'body' => <<<'BODY'
আসসালামু আলাইকুম,

আমি Ibrahim Monir, ঢাকার ওয়েব ডেভেলপার (2016 সাল থেকে, 450+ প্রজেক্ট)। {business_name}-এর ওয়েবসাইটটি দেখলাম — {website_issue}, আর মোবাইলে অভিজ্ঞতাটা কাস্টমারের জন্য কঠিন। ভালো ব্যবসার ক্ষেত্রে এই প্রথম ইমপ্রেশনটাই অনেক অর্ডার হারিয়ে দেয়।

আমি WordPress/WooCommerce বা Laravel/Next.js দিয়ে সাইটটি আধুনিক ডিজাইন, দ্রুত স্পিড আর সহজ অর্ডার/যোগাযোগের ব্যবস্থাসহ নতুন করে তৈরি করে দিতে পারি। {service} প্যাকেজ শুরু {price_from} থেকে।

আপনাদের জন্য নির্দিষ্ট প্রস্তাবটি এখানে:
{proposal_url}

চাইলে আমি ফ্রি-তে 3-4টি নির্দিষ্ট উন্নতির পয়েন্টও পাঠিয়ে দিতে পারি — শুধু রিপ্লাই করুন।

ধন্যবাদান্তে,
Ibrahim Monir
BODY,
            ],
            [
                'name' => 'BN — E-commerce',
                'language' => 'bn',
                'segment' => 'ecommerce',
                'subject' => '{business_name}-এর জন্য অনলাইন অর্ডার সিস্টেম',
                'body' => <<<'BODY'
আসসালামু আলাইকুম,

আমি Ibrahim Monir (ঢাকা, 2016 সাল থেকে ওয়েব ডেভেলপমেন্টে, 450+ প্রজেক্ট)। {business_name} দেখে মনে হলো {website_issue} — ফলে Facebook/WhatsApp-এর বাইরের কাস্টমাররা আপনাদের পাচ্ছে না, আর অর্ডার ম্যানেজ করতেও সময় যাচ্ছে।

আমি WooCommerce দিয়ে সম্পূর্ণ {service} তৈরি করি: প্রোডাক্ট ক্যাটালগ, bKash/ক্যাশ অন ডেলিভারি, কুরিয়ার ইন্টিগ্রেশন, অর্ডার ট্র্যাকিং আর সহজ অ্যাডমিন প্যানেলসহ। প্যাকেজ শুরু {price_from} থেকে।

বিস্তারিত প্রস্তাব এখানে সাজিয়ে রেখেছি:
{proposal_url}

একবার দেখে জানাবেন কেমন লাগলো — প্রশ্ন থাকলে রিপ্লাই করলেই হবে।

ধন্যবাদান্তে,
Ibrahim Monir
BODY,
            ],
            [
                'name' => 'BN — Business System',
                'language' => 'bn',
                'segment' => 'business-system',
                'subject' => '{business_name}-এর হিসাব/স্টক ম্যানেজমেন্ট সহজ করা যায়',
                'body' => <<<'BODY'
আসসালামু আলাইকুম,

আমি Ibrahim Monir, ঢাকার ফুল-স্ট্যাক ডেভেলপার (2016 সাল থেকে, 450+ প্রজেক্ট)। {niche} ব্যবসায় খাতা-কলম বা Excel দিয়ে স্টক, বিক্রি আর বাকির হিসাব রাখতে গিয়ে ভুল আর সময় দুটোই নষ্ট হয় — {business_name}-এর ক্ষেত্রেও নিশ্চয়ই এমন হয়।

আমি Laravel দিয়ে আপনাদের কাজের ধরন অনুযায়ী কাস্টম {service} তৈরি করি: POS বিলিং, ইনভেন্টরি, কাস্টমার/সাপ্লায়ার লেজার, রিপোর্ট ও স্টাফ পারমিশনসহ। প্যাকেজ শুরু {price_from} থেকে, ধাপে ধাপে করা যায়।

আপনাদের জন্য প্রস্তাবটি এখানে:
{proposal_url}

10 মিনিটের একটি কলেই বুঝতে পারব আপনাদের ঠিক কী লাগবে — রিপ্লাই করুন, সময় ঠিক করে নিই।

ধন্যবাদান্তে,
Ibrahim Monir
BODY,
            ],
            [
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
            ],
            [
                'name' => 'EN — Agency White-Label Full-Stack',
                'language' => 'en',
                'segment' => 'agency',
                'subject' => 'White-label full-stack developer for {business_name} overflow work',
                'body' => <<<'BODY'
Hi team,

I'm Ibrahim Monir, a full-stack developer based in Dhaka, Bangladesh — building since 2016, 450+ projects delivered. I help agencies ship client work under their own brand when their in-house team is at capacity.

Stack: WordPress/WooCommerce, Laravel, Next.js, SaaS products, REST APIs and custom business systems (POS, CRM, inventory). Clean code, daily updates, your branding, your client relationship — I stay invisible.

Engagements start from {price_from} per project, or a monthly retainer if you have steady overflow. A short overview for {business_name} is here:
{proposal_url}

Worth a 15-minute intro call this week? Just reply and I'll send times.

Best regards,
Ibrahim Monir
BODY,
            ],
            [
                'name' => 'EN — SaaS / MVP',
                'language' => 'en',
                'segment' => 'saas',
                'subject' => 'Building the {business_name} MVP — Laravel + Next.js',
                'body' => <<<'BODY'
Hi,

I'm Ibrahim Monir, a full-stack developer in Dhaka (since 2016, 450+ projects). I noticed {business_name} is working in {niche} — if a web product or customer portal is on your roadmap, I can help you ship a lean MVP fast.

I build with Laravel + Next.js: auth, subscriptions/billing, dashboards, APIs and admin panels — production-ready, not a throwaway prototype. MVP engagements start from {price_from}.

I put together a short proposal outline for you:
{proposal_url}

Open to a brief call to scope version one? Reply here and I'll suggest a few times.

Best regards,
Ibrahim Monir
BODY,
            ],
            [
                'name' => 'BN — Follow-up 1',
                'language' => 'bn',
                'segment' => 'followup-1',
                'subject' => 'Re: {business_name}-এর জন্য প্রস্তাবটি দেখেছেন?',
                'body' => <<<'BODY'
আসসালামু আলাইকুম,

কয়েকদিন আগে {business_name}-এর জন্য একটি {service} প্রস্তাব পাঠিয়েছিলাম — হয়তো ব্যস্ততায় চোখ এড়িয়ে গেছে। সংক্ষেপে: প্রফেশনাল ওয়েব উপস্থিতি, শুরু {price_from} থেকে, সবকিছু আমিই সামলাবো।

প্রস্তাবটি আবার দিলাম:
{proposal_url}

আগ্রহ না থাকলে কোনো সমস্যা নেই — শুধু জানিয়ে দিলেই আর বিরক্ত করব না। আর আগ্রহ থাকলে একটি রিপ্লাই-ই যথেষ্ট।

ধন্যবাদান্তে,
Ibrahim Monir
BODY,
            ],
            [
                'name' => 'EN — Follow-up 1',
                'language' => 'en',
                'segment' => 'followup-1',
                'subject' => 'Re: quick follow-up for {business_name}',
                'body' => <<<'BODY'
Hi,

Just floating my earlier note back to the top of your inbox. In short: I help businesses like {business_name} with {service} work — WordPress/WooCommerce, Laravel, Next.js and custom systems, starting from {price_from}.

The short proposal is here:
{proposal_url}

If the timing isn't right, no worries at all — a one-line reply helps me close the loop. If it is, I'd love a brief call.

Best regards,
Ibrahim Monir
BODY,
            ],
            [
                'name' => 'BN — Follow-up 2',
                'language' => 'bn',
                'segment' => 'followup-2',
                'subject' => 'শেষবারের মতো — {business_name}',
                'body' => <<<'BODY'
আসসালামু আলাইকুম,

এটাই আমার শেষ ফলো-আপ, কথা দিচ্ছি। {business_name}-এর অনলাইন উপস্থিতি নিয়ে ভাবলে প্রস্তাবটি এখানে রইল:
{proposal_url}

ভবিষ্যতে কখনো ওয়েবসাইট, ই-কমার্স বা ব্যবসার সফটওয়্যার লাগলে আমাকে মনে রাখবেন — ibrahimmonir.com-এ আমার কাজ দেখতে পারবেন।

ভালো থাকবেন,
Ibrahim Monir
BODY,
            ],
            [
                'name' => 'EN — Follow-up 2',
                'language' => 'en',
                'segment' => 'followup-2',
                'subject' => 'Last note from me — {business_name}',
                'body' => <<<'BODY'
Hi,

Last follow-up from me, promise. If {service} support ever becomes a priority for {business_name}, the proposal stays here:
{proposal_url}

And if you ever need a reliable full-stack partner (WordPress/WooCommerce, Laravel, Next.js, SaaS), my work is at ibrahimmonir.com.

All the best,
Ibrahim Monir
BODY,
            ],
        ];
    }
}
