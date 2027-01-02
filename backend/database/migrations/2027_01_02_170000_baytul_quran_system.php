<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Quran Academy — Online Quran Learning Platform (demo system).
 *
 * Creates bq_* tables (teachers, courses, lessons, enrollments, payments,
 * lesson progress), seeds editable Bangla demo teachers/courses/lessons and
 * registers the system in the products table (slug: quran-academy) so it shows
 * on the portfolio with a live-demo CTA.
 *
 * Idempotent: hasTable guards everywhere; seed rows are matched by name/slug
 * and never overwritten once they exist (admin edits are preserved).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('bq_teachers')) {
            Schema::create('bq_teachers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('name');
                $table->string('title')->nullable();
                $table->text('bio')->nullable();
                $table->string('expertise')->nullable();
                $table->string('photo')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('bq_courses')) {
            Schema::create('bq_courses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('teacher_id')->nullable()->constrained('bq_teachers')->nullOnDelete();
                $table->string('slug')->unique();
                $table->string('title_bn');
                $table->string('title_en')->nullable();
                $table->string('subtitle')->nullable();
                $table->longText('description')->nullable();
                $table->string('category')->nullable();
                $table->string('level')->nullable();
                $table->decimal('price', 10, 2)->default(0);
                $table->decimal('old_price', 10, 2)->nullable();
                $table->string('duration_label')->nullable();
                $table->string('total_hours_label')->nullable();
                $table->text('features')->nullable(); // one feature per line
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('bq_lessons')) {
            Schema::create('bq_lessons', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained('bq_courses')->cascadeOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('video_url')->nullable();
                $table->unsignedInteger('duration_min')->default(0);
                $table->boolean('is_free')->default(false);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('bq_enrollments')) {
            Schema::create('bq_enrollments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('course_id')->constrained('bq_courses')->cascadeOnDelete();
                $table->string('student_name');
                $table->string('phone');
                $table->string('email');
                $table->string('guardian_name')->nullable();
                $table->unsignedInteger('age')->nullable();
                $table->string('address')->nullable();
                $table->string('schedule')->nullable();
                // pending | active | completed | cancelled
                $table->string('status')->default('pending')->index();
                $table->decimal('amount', 10, 2)->default(0);
                $table->timestamps();
                $table->unique(['user_id', 'course_id']);
            });
        }

        if (! Schema::hasTable('bq_payments')) {
            Schema::create('bq_payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('enrollment_id')->constrained('bq_enrollments')->cascadeOnDelete();
                // bkash | nagad | rocket | cod | bank
                $table->string('method');
                $table->string('txn_id')->nullable();
                $table->decimal('amount', 10, 2)->default(0);
                // pending | verified | rejected
                $table->string('status')->default('pending')->index();
                $table->string('note')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('bq_lesson_progress')) {
            Schema::create('bq_lesson_progress', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('lesson_id')->constrained('bq_lessons')->cascadeOnDelete();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'lesson_id']);
            });
        }

        $this->seedDemoData();
        $this->seedProductRow();
    }

    /**
     * Demo teachers/courses/lessons (Bangla). Clearly marked demo and fully
     * editable from Filament admin → Quran Academy. Existing rows (matched by
     * teacher name / course slug / lesson title within course) are left
     * untouched, so re-running never duplicates or overwrites admin edits.
     */
    private function seedDemoData(): void
    {
        $now = now();

        $teachers = [
            [
                'name' => 'হাফেজ মাওলানা আব্দুল্লাহ আল মামুন',
                'title' => 'প্রধান শিক্ষক (তাজবিদ ও হিফজ)',
                'bio' => 'ডেমো প্রোফাইল — অ্যাডমিন থেকে নিজের তথ্য দিয়ে এডিট করুন। দীর্ঘদিন ধরে তাজবিদ ও হিফজ পড়ানোর অভিজ্ঞতা রয়েছে।',
                'expertise' => 'তাজবিদ, হিফজ, কিরাত',
                'sort_order' => 1,
            ],
            [
                'name' => 'মুফতি সাইফুল ইসলাম',
                'title' => 'ইসলামিক স্টাডিজ শিক্ষক',
                'bio' => 'ডেমো প্রোফাইল — অ্যাডমিন থেকে নিজের তথ্য দিয়ে এডিট করুন। আকিদা, ফিকহ ও সিরাত বিষয়ে পড়ান।',
                'expertise' => 'আকিদা, ফিকহ, সিরাত',
                'sort_order' => 2,
            ],
            [
                'name' => 'উস্তাজা ফাতিমা খাতুন',
                'title' => 'শিশুদের নূরানী কায়দা শিক্ষিকা',
                'bio' => 'ডেমো প্রোফাইল — অ্যাডমিন থেকে নিজের তথ্য দিয়ে এডিট করুন। শিশুদের আরবি হরফ ও নূরানী কায়দা শেখানোয় বিশেষজ্ঞ।',
                'expertise' => 'নূরানী কায়দা, শিশু শিক্ষা',
                'sort_order' => 3,
            ],
        ];

        $teacherIds = [];
        foreach ($teachers as $teacher) {
            $existing = DB::table('bq_teachers')->where('name', $teacher['name'])->first();
            if ($existing) {
                $teacherIds[$teacher['name']] = $existing->id;
                continue;
            }
            $teacherIds[$teacher['name']] = DB::table('bq_teachers')->insertGetId(array_merge($teacher, [
                'user_id' => null,
                'photo' => null,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }

        $courses = [
            [
                'slug' => 'quran-tilawat-tajwid',
                'teacher' => 'হাফেজ মাওলানা আব্দুল্লাহ আল মামুন',
                'title_bn' => 'কুরআন তিলাওয়াত ও তাজবিদ',
                'title_en' => 'Quran Tilawat & Tajwid',
                'subtitle' => 'সহীহ-শুদ্ধভাবে কুরআন তিলাওয়াত শিখুন ধাপে ধাপে',
                'description' => 'এই কোর্সে মাখরাজ, সিফাত ও তাজবিদের মূল নিয়মগুলো সহজ বাংলায় শেখানো হবে। প্রতিটি নিয়ম উদাহরণসহ অনুশীলন করে শুদ্ধ তিলাওয়াতের অভ্যাস গড়ে তোলা হবে। নতুন ও মাঝারি শিক্ষার্থী — সবার জন্য উপযোগী।',
                'category' => 'তিলাওয়াত',
                'level' => 'সকল স্তর',
                'price' => 2500,
                'old_price' => 4000,
                'duration_label' => '৩ মাস',
                'total_hours_label' => '৩৬+ ঘণ্টা',
                'features' => "লাইভ ক্লাস ও রেকর্ডেড লেসন\nমাখরাজ ও সিফাতের বিস্তারিত অনুশীলন\nপ্রতি সপ্তাহে তিলাওয়াত শুনিয়ে সংশোধন\nকোর্স শেষে সার্টিফিকেট",
                'is_featured' => 0,
                'sort_order' => 1,
                'lessons' => [
                    ['পরিচিতি ও তাজবিদ কেন জরুরি', 12, 1],
                    ['আরবি হরফ ও মাখরাজ পরিচিতি', 25, 0],
                    ['নূন সাকিন ও তানভিনের নিয়ম', 30, 0],
                    ['মীম সাকিনের নিয়ম', 22, 0],
                    ['মদের নিয়ম (মদ্দ)', 28, 0],
                    ['ওয়াকফ ও ইবতিদা', 20, 0],
                    ['সূরা ফাতিহা ও ছোট সূরার অনুশীলন', 35, 0],
                ],
            ],
            [
                'slug' => 'quran-hifz-program',
                'teacher' => 'হাফেজ মাওলানা আব্দুল্লাহ আল মামুন',
                'title_bn' => 'কুরআন হিফজ প্রোগ্রাম',
                'title_en' => 'Quran Hifz Program',
                'subtitle' => 'পরিকল্পিত মুখস্থ ও নিয়মিত রিভিশনের মাধ্যমে হিফজ',
                'description' => 'সবক, সাত সবক ও আমুখতা — হিফজের প্রমাণিত পদ্ধতিতে প্রতিদিনের লক্ষ্য নির্ধারণ করে এগিয়ে যাওয়া হবে। শিক্ষকের কাছে নিয়মিত শুনানো ও ভুল সংশোধনের মাধ্যমে মজবুত হিফজ গড়ে উঠবে।',
                'category' => 'হিফজ',
                'level' => 'মাঝারি',
                'price' => 4500,
                'old_price' => 6000,
                'duration_label' => '৬ মাস',
                'total_hours_label' => '৭২+ ঘণ্টা',
                'features' => "ব্যক্তিগত হিফজ পরিকল্পনা\nপ্রতিদিন সবক শুনানো ও সংশোধন\nসাপ্তাহিক রিভিশন ও পরীক্ষা\nঅভিভাবকের জন্য অগ্রগতি রিপোর্ট",
                'is_featured' => 1,
                'sort_order' => 2,
                'lessons' => [
                    ['হিফজের প্রস্তুতি ও নিয়ত', 15, 1],
                    ['মুখস্থ করার কার্যকর পদ্ধতি', 26, 0],
                    ['সবক, সাত সবক ও আমুখতা বোঝা', 24, 0],
                    ['ভুলে যাওয়া রোধে রিভিশন কৌশল', 22, 0],
                    ['জুজ আম্মা হিফজ অনুশীলন', 40, 0],
                    ['শুনানো ও ভুল সংশোধন সেশন', 30, 0],
                    ['হিফজ ধরে রাখার দীর্ঘমেয়াদি পরিকল্পনা', 18, 0],
                ],
            ],
            [
                'slug' => 'noorani-qaida-kids',
                'teacher' => 'উস্তাজা ফাতিমা খাতুন',
                'title_bn' => 'শিশুদের নূরানী কায়দা',
                'title_en' => 'Noorani Qaida for Kids',
                'subtitle' => 'খেলার ছলে শিশুদের আরবি হরফ ও কায়দা শেখা',
                'description' => '৪–১০ বছর বয়সী শিশুদের জন্য মজার ও সহজ পদ্ধতিতে আরবি হরফ, হরকত ও শব্দ গঠন শেখানো হবে। ছোট ছোট লেসন ও নিয়মিত অনুশীলনে শিশুরা কুরআন পড়ার ভিত্তি তৈরি করবে।',
                'category' => 'শিশু',
                'level' => 'শিক্ষানবিশ',
                'price' => 1500,
                'old_price' => null,
                'duration_label' => '২ মাস',
                'total_hours_label' => '২৪+ ঘণ্টা',
                'features' => "শিশুবান্ধব সহজ পদ্ধতি\nছোট ছোট লেসন ও অনুশীলন\nঅভিভাবকের জন্য গাইডলাইন\nমাসিক অগ্রগতি রিপোর্ট",
                'is_featured' => 0,
                'sort_order' => 3,
                'lessons' => [
                    ['আরবি হরফ চেনা (আলিফ–জীম)', 14, 1],
                    ['হরফ চেনা (হা–সীন)', 16, 0],
                    ['হরফ চেনা (শীন–ইয়া)', 16, 0],
                    ['হরকত: যবর, যের, পেশ', 20, 0],
                    ['তানভিন ও জযম', 18, 0],
                    ['শব্দ গঠন ও পড়া অনুশীলন', 22, 0],
                ],
            ],
            [
                'slug' => 'islamic-studies',
                'teacher' => 'মুফতি সাইফুল ইসলাম',
                'title_bn' => 'ইসলামিক স্টাডিজ',
                'title_en' => 'Islamic Studies',
                'subtitle' => 'আকিদা, ফিকহ, সিরাত ও দৈনন্দিন মাসআলা',
                'description' => 'ইসলামের মৌলিক জ্ঞান — আকিদা, নামাজ-রোজার ফিকহ, রাসূলুল্লাহ (সা.)-এর সিরাত ও দৈনন্দিন জীবনের মাসআলা সহজ বাংলায় ধারাবাহিকভাবে আলোচনা করা হবে।',
                'category' => 'ইসলামিক স্টাডিজ',
                'level' => 'সকল স্তর',
                'price' => 2000,
                'old_price' => null,
                'duration_label' => '৪ মাস',
                'total_hours_label' => '৪৮+ ঘণ্টা',
                'features' => "ধারাবাহিক বিষয়ভিত্তিক লেসন\nপ্রশ্নোত্তর সেশন\nনোট ও রেফারেন্স উপকরণ\nকোর্স শেষে সার্টিফিকেট",
                'is_featured' => 0,
                'sort_order' => 4,
                'lessons' => [
                    ['ঈমান ও আকিদার মূলনীতি', 28, 1],
                    ['পবিত্রতা ও অজুর মাসআলা', 24, 0],
                    ['নামাজের ফরজ, ওয়াজিব ও সুন্নাত', 32, 0],
                    ['রোজা ও যাকাতের বিধান', 30, 0],
                    ['সিরাত: মক্কী জীবন', 35, 0],
                    ['সিরাত: মাদানী জীবন ও শিক্ষা', 35, 0],
                ],
            ],
        ];

        foreach ($courses as $course) {
            $lessons = $course['lessons'];
            $teacherName = $course['teacher'];
            unset($course['lessons'], $course['teacher']);

            $existing = DB::table('bq_courses')->where('slug', $course['slug'])->first();
            if ($existing) {
                $courseId = $existing->id;
            } else {
                $courseId = DB::table('bq_courses')->insertGetId(array_merge($course, [
                    'teacher_id' => $teacherIds[$teacherName] ?? null,
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }

            foreach ($lessons as $i => [$title, $durationMin, $isFree]) {
                $lessonExists = DB::table('bq_lessons')
                    ->where('course_id', $courseId)
                    ->where('title', $title)
                    ->exists();
                if ($lessonExists) {
                    continue;
                }
                DB::table('bq_lessons')->insert([
                    'course_id' => $courseId,
                    'title' => $title,
                    'description' => null,
                    // Demo lessons ship without video; admin adds real video
                    // URLs from Filament → Quran Academy → Lessons.
                    'video_url' => null,
                    'duration_min' => $durationMin,
                    'is_free' => $isFree,
                    'sort_order' => $i + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    /**
     * Register Quran Academy in the products table so it appears on the
     * portfolio / products landing with a live-demo CTA. Idempotent by slug;
     * an existing row is never overwritten — only empty fields are filled.
     */
    private function seedProductRow(): void
    {
        if (! Schema::hasTable('products')) {
            return;
        }

        $now = now();

        $data = [
            'title' => 'Quran Academy — Online Quran Learning Platform',
            'slug' => 'quran-academy',
            'category' => 'system',
            'short_desc' => 'Complete online Quran learning platform: courses, teachers, student enrollment with bKash/Nagad payment, locked lessons, progress tracking, teacher dashboard and a full Filament admin.',
            'description' => '<p>Quran Academy (কুরআন একাডেমি) is a complete platform for online Quran education — tilawat &amp; tajwid, hifz, Noorani Qaida for kids and Islamic studies courses with Bangla course pages, teacher profiles and free preview lessons.</p><p>Students enroll online and pay via bKash, Nagad, Rocket, bank or cash on delivery; lessons stay locked until the admin verifies payment and activates the enrollment. Students track lesson progress, teachers manage their courses and students from a teacher dashboard, and everything — courses, lessons, teachers, students, enrollments and payments — is managed from the Filament admin panel with revenue and pending-payment KPIs.</p>',
            'image' => '/quran-academy/banner.svg',
            'logo' => '/quran-academy/logo.svg',
            'preview_url' => 'https://ibrahimmonir.com/quran-academy',
            'demo_url' => 'https://ibrahimmonir.com/quran-academy',
            'price' => 0,
            'price_label' => 'Live Demo',
            'cta_label' => 'Live Demo দেখুন',
            'cta_url' => '/quran-academy',
            'cta_type' => 'demo',
            'tags' => 'Laravel, Filament, LMS, Quran, Education',
            'features' => "Bangla course catalog with teachers & free preview lessons\nOnline enrollment with bKash / Nagad / Rocket / bank / COD\nLessons locked until payment is verified & enrollment activated\nStudent dashboard with lesson progress tracking\nTeacher dashboard — own courses, students & revenue\nFilament admin: courses, lessons, teachers, students, payments\nRevenue, pending payment & enrollment KPIs",
            'faqs' => "Is this a live working system?|Yes — open the live demo, browse courses and enroll as a student to see the full flow.\nCan it be customized for my madrasa or institute?|Yes — courses, teachers, prices and payment methods are all managed from the admin panel, and the design can be branded for your institute.\nHow do students pay?|bKash, Nagad, Rocket, bank transfer or cash on delivery; the admin verifies the transaction and activates the enrollment.",
            'sort_order' => 2,
            'is_featured' => 1,
            'is_active' => 1,
        ];

        // Only write columns that actually exist on this install.
        $data = array_filter(
            $data,
            fn ($key) => Schema::hasColumn('products', $key),
            ARRAY_FILTER_USE_KEY
        );

        $existing = DB::table('products')->where('slug', 'quran-academy')->first();

        if ($existing) {
            $fill = [];
            foreach ($data as $field => $value) {
                if ($field === 'slug') {
                    continue;
                }
                if (empty($existing->{$field}) && ! empty($value)) {
                    $fill[$field] = $value;
                }
            }
            if ($fill) {
                if (Schema::hasColumn('products', 'updated_at')) {
                    $fill['updated_at'] = $now;
                }
                DB::table('products')->where('id', $existing->id)->update($fill);
            }

            return;
        }

        if (Schema::hasColumn('products', 'downloads')) {
            $data['downloads'] = 0;
        }
        if (Schema::hasColumn('products', 'created_at')) {
            $data['created_at'] = $now;
        }
        if (Schema::hasColumn('products', 'updated_at')) {
            $data['updated_at'] = $now;
        }

        DB::table('products')->insert($data);
    }

    public function down(): void
    {
        Schema::dropIfExists('bq_lesson_progress');
        Schema::dropIfExists('bq_payments');
        Schema::dropIfExists('bq_enrollments');
        Schema::dropIfExists('bq_lessons');
        Schema::dropIfExists('bq_courses');
        Schema::dropIfExists('bq_teachers');
        // The products row (slug: quran-academy) is intentionally left in
        // place so portfolio content survives a rollback; delete it from
        // admin → Products if it should go away.
    }
};
