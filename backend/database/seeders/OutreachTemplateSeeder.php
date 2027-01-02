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
            // Alternate subject (rotate): {business_name}-এর অনলাইন পরিচিতি আরও সুন্দর করার সুযোগ
            [
                'name' => 'BN — Primary School',
                'language' => 'bn',
                'segment' => 'primary-school',
                'subject' => 'আপনার বিদ্যালয়ের জন্য একটি প্রফেশনাল ওয়েবসাইটের প্রস্তাব',
                'body' => <<<'BODY'
আসসালামু আলাইকুম,

আমি Ibrahim Monir, একজন Web Developer & Tech Entrepreneur। ২০১৬ সাল থেকে ওয়েব ডেভেলপমেন্টে কাজ করছি এবং ইতোমধ্যে ৪৫০+ প্রজেক্ট সম্পন্ন করার অভিজ্ঞতা রয়েছে।

আপনাদের {business_name} সম্পর্কে জানতে গিয়ে দেখলাম, প্রতিষ্ঠানের জন্য একটি নিজস্ব প্রফেশনাল ওয়েবসাইটের সুযোগ রয়েছে।

বর্তমানে অনেক অভিভাবক সন্তানকে প্রাথমিক বিদ্যালয়ে ভর্তি করানোর আগে অনলাইনে স্কুলের পরিবেশ, শিক্ষাব্যবস্থা, শিক্ষক, সুযোগ-সুবিধা এবং ভর্তি সংক্রান্ত তথ্য জানতে চান।

একটি সুন্দর ওয়েবসাইটের মাধ্যমে আপনাদের বিদ্যালয়ের পরিচিতি ও কার্যক্রম অভিভাবকদের কাছে আরও সহজে তুলে ধরা সম্ভব।

আমি আপনাদের বিদ্যালয়ের জন্য একটি আধুনিক, মোবাইল-ফ্রেন্ডলি ও দ্রুতগতির ওয়েবসাইট তৈরি করে দিতে পারি। এতে থাকবে:
- বিদ্যালয়ের পরিচিতি ও ইতিহাস
- শ্রেণি ও শিক্ষাব্যবস্থার বিস্তারিত
- শিক্ষক ও কর্মচারীদের পরিচিতি
- ছবি ও কার্যক্রমের গ্যালারি
- ভর্তি সংক্রান্ত তথ্য ও Admission Inquiry Form
- নোটিশ ও গুরুত্বপূর্ণ ঘোষণা
- Google Maps ও WhatsApp যোগাযোগ
- Google SEO Setup

ওয়েবসাইট তৈরির প্যাকেজ শুরু ৳২৫,০০০ থেকে।

আপনাদের বিদ্যালয়ের জন্য একটি ছোট Personalized Proposal তৈরি করেছি। এখানে দেখতে পারেন:

{proposal_url}

প্রস্তাবটি দেখে ভালো লাগলে এই ইমেইলে রিপ্লাই করতে পারেন। পরবর্তী পরিকল্পনা ও ডেভেলপমেন্টের দায়িত্ব আমি সামলে নেব।

শুভেচ্ছান্তে,
BODY,
            ],
            // Alternate subject (rotate): আপনাদের শিক্ষা কার্যক্রম অনলাইনে তুলে ধরার প্রস্তাব
            [
                'name' => 'BN — High School',
                'language' => 'bn',
                'segment' => 'high-school',
                'subject' => '{business_name}-এর জন্য একটি আধুনিক ডিজিটাল প্ল্যাটফর্ম',
                'body' => <<<'BODY'
আসসালামু আলাইকুম,

আমি Ibrahim Monir, একজন Web Developer & Tech Entrepreneur। ২০১৬ সাল থেকে ওয়েব ডেভেলপমেন্টে কাজ করছি এবং ৪৫০+ প্রজেক্ট সম্পন্ন করার অভিজ্ঞতা রয়েছে।

আপনাদের {business_name} সম্পর্কে জানতে গিয়ে মনে হলো, প্রতিষ্ঠানটির শিক্ষা কার্যক্রম, অর্জন ও সুযোগ-সুবিধাগুলো অনলাইনে আরও সুন্দরভাবে উপস্থাপনের সুযোগ রয়েছে।

বর্তমানে শিক্ষার্থী ও অভিভাবকরা বিদ্যালয় নির্বাচন, ভর্তি এবং একাডেমিক তথ্য জানার জন্য অনলাইনের ওপর অনেকটাই নির্ভর করেন।

একটি প্রফেশনাল ওয়েবসাইটের মাধ্যমে আপনাদের বিদ্যালয়ের পরিচিতি, শিক্ষার মান, একাডেমিক কার্যক্রম এবং বিভিন্ন অর্জন সহজেই তুলে ধরা সম্ভব।

আপনাদের প্রতিষ্ঠানের জন্য আমি একটি আধুনিক ওয়েবসাইট তৈরি করে দিতে পারি, যেখানে থাকবে:
- School Profile ও প্রতিষ্ঠানের ইতিহাস
- Academic Information ও Class Details
- শিক্ষক ও প্রশাসনিক টিমের পরিচিতি
- ভর্তি সংক্রান্ত তথ্য ও অনলাইন Inquiry
- পরীক্ষার ফলাফল ও একাডেমিক আপডেট প্রকাশের ব্যবস্থা
- নোটিশ বোর্ড ও ইভেন্ট আপডেট
- ছবি ও ভিডিও গ্যালারি
- যোগাযোগ ও Google Maps
- Mobile-Friendly Design ও Google SEO

ওয়েবসাইট তৈরির প্যাকেজ শুরু ৳২৫,০০০ থেকে।

আপনাদের বিদ্যালয়ের জন্য একটি বিশেষ প্রস্তাব তৈরি করেছি। বিস্তারিত এখানে দেখতে পারেন:

{proposal_url}

মাত্র ২ মিনিট সময় নিয়ে প্রস্তাবটি দেখার অনুরোধ রইল। আগ্রহী হলে এই ইমেইলে রিপ্লাই করবেন।

শুভেচ্ছান্তে,
BODY,
            ],
            // Alternate subject (rotate): অভিভাবকদের কাছে আপনাদের স্কুলকে আরও সুন্দরভাবে উপস্থাপন
            [
                'name' => 'BN — Kindergarten',
                'language' => 'bn',
                'segment' => 'kindergarten',
                'subject' => '{business_name}-এর জন্য একটি আকর্ষণীয় ওয়েবসাইট',
                'body' => <<<'BODY'
আসসালামু আলাইকুম,

আমি Ibrahim Monir, একজন Web Developer & Tech Entrepreneur। ২০১৬ সাল থেকে ওয়েব ডেভেলপমেন্টে কাজ করছি এবং ৪৫০+ প্রজেক্ট সম্পন্ন করার অভিজ্ঞতা রয়েছে।

আপনাদের {business_name} সম্পর্কে জানতে গিয়ে দেখলাম, প্রতিষ্ঠানের জন্য একটি নিজস্ব প্রফেশনাল ওয়েবসাইট তৈরি করার ভালো সুযোগ রয়েছে।

ছোট শিশুদের জন্য স্কুল নির্বাচন করার সময় অভিভাবকরা সাধারণত স্কুলের পরিবেশ, নিরাপত্তা, শিক্ষক, খেলাধুলা, শেখার পদ্ধতি এবং শিশুদের যত্ন সম্পর্কে বিস্তারিত জানতে চান।

একটি সুন্দর ও শিশুবান্ধব ওয়েবসাইটের মাধ্যমে এসব বিষয় অভিভাবকদের কাছে আকর্ষণীয়ভাবে তুলে ধরা সম্ভব।

আমি আপনাদের Kindergarten-এর জন্য একটি Colorful, Modern ও Mobile-Friendly ওয়েবসাইট তৈরি করে দিতে পারি। এতে থাকবে:
- স্কুল পরিচিতি ও আমাদের সম্পর্কে
- শিশুদের ক্লাস ও শেখার কার্যক্রম
- শিক্ষক ও কেয়ারগিভার পরিচিতি
- শিশুদের কার্যক্রম ও স্কুল পরিবেশের ফটো গ্যালারি
- ভর্তি সংক্রান্ত তথ্য ও Admission Inquiry Form
- স্কুলের অনুষ্ঠান ও ইভেন্ট আপডেট
- অভিভাবকদের জন্য যোগাযোগের ব্যবস্থা
- WhatsApp ও Google Maps Integration
- Google SEO Setup

ওয়েবসাইট তৈরির প্যাকেজ শুরু ৳২৫,০০০ থেকে।

আপনাদের Kindergarten-এর জন্য একটি ছোট Personalized Proposal তৈরি করেছি।

{proposal_url}

প্রস্তাবটি দেখে ভালো লাগলে এই ইমেইলে রিপ্লাই করবেন। আপনাদের প্রয়োজন অনুযায়ী পরবর্তী পরিকল্পনা নিয়ে আলোচনা করতে পারব।

শুভেচ্ছান্তে,
BODY,
            ],
            // Alternate subject (rotate): আপনাদের মাদরাসার শিক্ষা কার্যক্রম অনলাইনে তুলে ধরার প্রস্তাব
            [
                'name' => 'BN — Madrasa',
                'language' => 'bn',
                'segment' => 'madrasa',
                'subject' => '{business_name}-এর জন্য একটি প্রফেশনাল ওয়েবসাইট',
                'body' => <<<'BODY'
আসসালামু আলাইকুম ওয়া রহমাতুল্লাহ,

আমি Ibrahim Monir, একজন Web Developer & Tech Entrepreneur। ২০১৬ সাল থেকে ওয়েব ডেভেলপমেন্টে কাজ করছি এবং ৪৫০+ প্রজেক্ট সম্পন্ন করার অভিজ্ঞতা রয়েছে।

আপনাদের {business_name} সম্পর্কে জানতে গিয়ে মনে হলো, মাদরাসার শিক্ষা কার্যক্রম, বিভাগ, সুযোগ-সুবিধা এবং ভর্তি সংক্রান্ত তথ্য অনলাইনে আরও সুন্দরভাবে উপস্থাপনের সুযোগ রয়েছে।

বর্তমানে অনেক অভিভাবক সন্তানকে মাদরাসায় ভর্তি করানোর আগে প্রতিষ্ঠানের পরিচিতি, শিক্ষাব্যবস্থা, শিক্ষক, আবাসিক সুবিধা এবং অন্যান্য গুরুত্বপূর্ণ তথ্য জানতে চান।

একটি প্রফেশনাল ওয়েবসাইটের মাধ্যমে আপনাদের মাদরাসার শিক্ষা কার্যক্রম ও প্রতিষ্ঠানের পরিচিতি আরও সহজে সবার কাছে পৌঁছে দেওয়া সম্ভব।

আমি আপনাদের মাদরাসার জন্য একটি আধুনিক ও মোবাইল-ফ্রেন্ডলি ওয়েবসাইট তৈরি করে দিতে পারি। এতে থাকবে:
- মাদরাসার পরিচিতি ও প্রতিষ্ঠার ইতিহাস
- বিভাগ, জামাত ও পাঠ্যক্রমের বিস্তারিত
- শিক্ষক ও মুহতামিম পরিচিতি
- ভর্তি সংক্রান্ত তথ্য ও Admission Inquiry
- আবাসিক ও অনাবাসিক সুবিধার বিবরণ
- নোটিশ ও গুরুত্বপূর্ণ ঘোষণা
- মাদরাসার কার্যক্রম ও ছবি গ্যালারি
- যোগাযোগ ও Google Maps
- WhatsApp Integration ও Google SEO

ওয়েবসাইট তৈরির প্যাকেজ শুরু ৳২৫,০০০ থেকে।

আপনাদের মাদরাসার জন্য একটি ছোট Personalized Proposal তৈরি করেছি। এখানে দেখতে পারেন:

{proposal_url}

প্রস্তাবটি দেখে ভালো লাগলে এই ইমেইলে রিপ্লাই করবেন। আপনাদের প্রয়োজন অনুযায়ী পরবর্তী পরিকল্পনা নিয়ে আলোচনা করতে আগ্রহী।

জাযাকাল্লাহু খাইরান।

শুভেচ্ছান্তে,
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
