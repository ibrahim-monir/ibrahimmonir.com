<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outreach_leads', function (Blueprint $table) {
            $table->id();
            $table->string('business_name');
            $table->string('niche')->nullable()->index();
            $table->string('country')->nullable()->index();
            $table->string('city')->nullable();
            $table->string('website')->nullable();
            // none | outdated | slow | no_ecommerce | ok
            $table->string('website_status')->nullable();
            $table->string('email')->unique();
            $table->string('email_source_url')->nullable();
            $table->string('phone_whatsapp')->nullable();
            $table->string('social_url')->nullable();
            $table->text('relevance_note')->nullable();
            $table->string('suggested_service')->nullable();
            $table->string('priority')->default('medium')->index(); // high|medium|low
            // new|contacted|replied|meeting|proposal_sent|won|lost|unsubscribed|bounced
            $table->string('status')->default('new')->index();
            $table->unsignedInteger('score')->default(0);
            $table->timestamp('last_contacted_at')->nullable();
            $table->timestamp('next_followup_at')->nullable();
            $table->text('notes')->nullable();
            $table->string('token', 64)->unique();
            $table->timestamps();
        });

        Schema::create('outreach_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('language', 5)->default('bn'); // bn|en
            $table->string('segment')->nullable();
            $table->string('subject');
            $table->text('body');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('outreach_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('template_id')->nullable()->constrained('outreach_templates')->nullOnDelete();
            $table->json('filters')->nullable(); // niche/country/priority/status
            $table->unsignedInteger('daily_limit')->default(20);
            $table->timestamp('scheduled_at')->nullable();
            $table->string('status')->default('draft'); // draft|running|paused|done
            $table->json('stats')->nullable();
            $table->timestamps();
        });

        Schema::create('outreach_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('outreach_leads')->cascadeOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained('outreach_campaigns')->nullOnDelete();
            $table->foreignId('template_id')->nullable()->constrained('outreach_templates')->nullOnDelete();
            $table->string('subject');
            $table->text('body_snapshot')->nullable();
            $table->string('status')->default('queued')->index(); // queued|sent|delivered|bounced|failed
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('clicked_at')->nullable();
            $table->string('provider_message_id')->nullable();
            $table->text('error')->nullable();
            $table->string('token', 64)->unique(); // unguessable tracking token
            $table->timestamps();
        });

        Schema::create('outreach_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_id')->nullable()->constrained('outreach_messages')->cascadeOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained('outreach_leads')->cascadeOnDelete();
            // sent|open|click|unsubscribe|bounce|complaint|reply
            $table->string('type')->index();
            $table->string('url')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('outreach_suppressions', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('reason')->default('manual'); // unsubscribe|bounce|complaint|manual
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outreach_events');
        Schema::dropIfExists('outreach_messages');
        Schema::dropIfExists('outreach_campaigns');
        Schema::dropIfExists('outreach_suppressions');
        Schema::dropIfExists('outreach_templates');
        Schema::dropIfExists('outreach_leads');
    }
};
