<?php

namespace Tests\Feature;

use App\Jobs\SendOutreachMessage;
use App\Mail\OutreachMail;
use App\Models\OutreachEvent;
use App\Models\OutreachLead;
use App\Models\OutreachMessage;
use App\Models\OutreachSuppression;
use App\Models\OutreachTemplate;
use App\Services\OutreachImporter;
use Database\Seeders\OutreachTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OutreachTest extends TestCase
{
    use RefreshDatabase;

    private function makeLead(array $attrs = []): OutreachLead
    {
        return OutreachLead::create(array_merge([
            'business_name' => 'Example Traders',
            'niche' => 'retail',
            'country' => 'Bangladesh',
            'website_status' => 'none',
            'email' => 'hello@example.com',
            'suggested_service' => 'website',
            'priority' => 'high',
        ], $attrs));
    }

    private function makeTemplate(): OutreachTemplate
    {
        return OutreachTemplate::create([
            'name' => 'Test BN',
            'language' => 'bn',
            'segment' => 'no-website',
            'subject' => '{business_name} — প্রস্তাব',
            'body' => "আসসালামু আলাইকুম {business_name},\n\n{website_issue}. {service} শুরু {price_from} থেকে।\n\n{proposal_url}",
            'is_active' => true,
        ]);
    }

    public function test_csv_import_dedupes_and_skips_suppressed(): void
    {
        OutreachSuppression::suppress('blocked@example.com', 'unsubscribe');
        $this->makeLead(['email' => 'existing@example.com']);

        $csv = implode("\n", [
            'business_name,niche,country,website_status,email,suggested_service,priority',
            'Alpha Shop,retail,Bangladesh,none,alpha@example.com,website,high',
            'Alpha Again,retail,Bangladesh,none,ALPHA@example.com,website,high',
            'Existing Co,retail,Bangladesh,none,existing@example.com,website,low',
            'Blocked Co,retail,Bangladesh,none,blocked@example.com,website,low',
            'No Email Co,retail,Bangladesh,none,not-an-email,website,low',
            'Beta Agency,agency,United States,ok,beta@example.com,white-label,medium',
        ]);
        $path = tempnam(sys_get_temp_dir(), 'leads') . '.csv';
        file_put_contents($path, $csv);

        $counts = app(OutreachImporter::class)->importFromPath($path);
        @unlink($path);

        $this->assertSame(
            ['total' => 6, 'imported' => 2, 'duplicates' => 2, 'suppressed' => 1, 'invalid' => 1],
            $counts,
        );
        $this->assertDatabaseHas('outreach_leads', ['email' => 'alpha@example.com', 'status' => 'new']);
        $this->assertDatabaseMissing('outreach_leads', ['email' => 'blocked@example.com']);
        $this->assertNotEmpty(OutreachLead::where('email', 'alpha@example.com')->value('token'));
    }

    public function test_send_job_sends_marks_contacted_and_records_event(): void
    {
        Mail::fake();
        $lead = $this->makeLead();
        $template = $this->makeTemplate();

        (new SendOutreachMessage($lead->id, $template->id))->handle();

        Mail::assertSent(OutreachMail::class, fn ($mail) => $mail->hasTo('hello@example.com'));
        $message = OutreachMessage::firstOrFail();
        $this->assertSame('sent', $message->status);
        $this->assertNotNull($message->sent_at);
        $this->assertStringContainsString('Example Traders', $message->subject);
        $this->assertStringContainsString('/outreach/c/' . $message->token, $message->body_snapshot);

        $lead->refresh();
        $this->assertSame('contacted', $lead->status);
        $this->assertNotNull($lead->last_contacted_at);
        $this->assertDatabaseHas('outreach_events', ['lead_id' => $lead->id, 'type' => 'sent']);
    }

    public function test_outreach_mail_views_actually_render(): void
    {
        // Mail::fake() never renders views, so a Blade compile error in the
        // html/text templates would only surface as a failed live send.
        config(['outreach.whatsapp' => '8801928835756']);
        $lead = $this->makeLead();
        $message = OutreachMessage::create([
            'lead_id' => $lead->id,
            'subject' => 'Test subject',
            'status' => 'queued',
            'body_snapshot' => "আসসালামু আলাইকুম,\n\nআপনার প্রস্তাব:\n\nhttps://ibrahimmonir.com/proposal?t=test\n\nধন্যবাদান্তে\nIbrahim Monir",
        ]);

        $html = (new OutreachMail($message->fresh(['lead'])))->render();
        $this->assertStringContainsString('আপনার প্রস্তাবটি দেখুন', $html);
        $this->assertStringContainsString('wa.me/8801928835756', $html);

        $text = view('emails.outreach-text', [
            'bodyText' => $message->body_snapshot,
            'unsubscribeUrl' => 'https://ibrahimmonir.com/outreach/unsubscribe/' . $lead->token,
        ])->render();
        $this->assertStringContainsString('+8801928835756 (WhatsApp)', $text);
        $this->assertStringNotContainsString('@if', $text);
        $this->assertStringNotContainsString('@endif', $text);
    }

    public function test_suppression_blocks_send_job(): void
    {
        Mail::fake();
        $lead = $this->makeLead();
        $template = $this->makeTemplate();
        OutreachSuppression::suppress($lead->email, 'manual');

        (new SendOutreachMessage($lead->id, $template->id))->handle();

        Mail::assertNothingSent();
        $this->assertSame('failed', OutreachMessage::firstOrFail()->status);
        $this->assertSame('suppressed', OutreachMessage::firstOrFail()->error);
        $this->assertSame('new', $lead->fresh()->status);
    }

    public function test_daily_cap_is_respected(): void
    {
        Mail::fake();
        config(['outreach.daily_cap' => 1]);
        $template = $this->makeTemplate();
        $a = $this->makeLead(['email' => 'a@example.com']);
        $b = $this->makeLead(['email' => 'b@example.com', 'business_name' => 'Beta Co']);

        (new SendOutreachMessage($a->id, $template->id))->handle();
        (new SendOutreachMessage($b->id, $template->id))->handle();

        Mail::assertSentCount(1);
        $this->assertSame(1, OutreachMessage::where('status', 'sent')->count());
        $this->assertSame('daily_cap_reached',
            OutreachMessage::where('lead_id', $b->id)->value('error'));
    }

    public function test_zero_daily_cap_config_falls_back_to_warmup_cap(): void
    {
        // Regression: empty OUTREACH_DAILY_CAP in .env parsed to 0 and
        // blocked every send ("Daily cap: 0", nothing queued).
        config(['outreach.daily_cap' => 0]);
        $this->assertSame(10, OutreachMessage::dailyCap());
        $this->assertSame(10, OutreachMessage::remainingToday());

        Mail::fake();
        $lead = $this->makeLead(['business_name' => '', 'niche' => null,
            'suggested_service' => null, 'country' => null]);
        (new SendOutreachMessage($lead->id, $this->makeTemplate()->id))->handle();
        Mail::assertSentCount(1);
        $this->assertSame('sent', OutreachMessage::firstOrFail()->status);
    }

    public function test_unsubscribe_flow_suppresses_and_marks_lead(): void
    {
        $lead = $this->makeLead();

        $this->get('/outreach/unsubscribe/' . $lead->token)
            ->assertOk()
            ->assertSee('Example Traders');

        $this->post('/outreach/unsubscribe/' . $lead->token)
            ->assertOk()
            ->assertSee('unsubscribed');

        $this->assertSame('unsubscribed', $lead->fresh()->status);
        $this->assertTrue(OutreachSuppression::isSuppressed($lead->email));
        $this->assertDatabaseHas('outreach_events', ['lead_id' => $lead->id, 'type' => 'unsubscribe']);

        $this->get('/outreach/unsubscribe/not-a-real-token')->assertNotFound();
    }

    public function test_open_pixel_and_click_redirect_record_events(): void
    {
        Mail::fake();
        $lead = $this->makeLead();
        $template = $this->makeTemplate();
        (new SendOutreachMessage($lead->id, $template->id))->handle();
        $message = OutreachMessage::firstOrFail();

        $this->get('/outreach/o/' . $message->token)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/gif');
        $this->assertNotNull($message->fresh()->opened_at);
        $this->assertSame(1, OutreachEvent::where('type', 'open')->count());

        // Unknown token still returns a pixel, records nothing.
        $this->get('/outreach/o/unknown-token')->assertOk();
        $this->assertSame(1, OutreachEvent::where('type', 'open')->count());

        $this->get('/outreach/c/' . $message->token)
            ->assertRedirect('https://ibrahimmonir.com/proposal?t=' . $lead->token);
        $this->assertNotNull($message->fresh()->clicked_at);
        $this->assertSame(1, OutreachEvent::where('type', 'click')->count());

        $this->get('/outreach/c/unknown-token')->assertNotFound();
    }

    public function test_proposal_api_by_token_and_currency(): void
    {
        $bd = $this->makeLead();
        $us = $this->makeLead([
            'email' => 'agency@example.com', 'business_name' => 'US Agency',
            'country' => 'United States', 'suggested_service' => 'white-label',
        ]);

        $this->getJson('/api/proposal/' . $bd->token)
            ->assertOk()
            ->assertJsonPath('business_name', 'Example Traders')
            ->assertJsonPath('currency', 'BDT')
            ->assertJsonPath('suggested_service', 'website')
            ->assertJsonMissing(['email' => 'hello@example.com']);

        $this->getJson('/api/proposal/' . $us->token)
            ->assertOk()
            ->assertJsonPath('currency', 'USD')
            ->assertJsonPath('price_from', config('outreach.price_from.USD'));

        $this->getJson('/api/proposal/not-a-real-token')->assertNotFound();
    }

    public function test_template_seeder_is_idempotent(): void
    {
        $this->seed(OutreachTemplateSeeder::class);
        $this->seed(OutreachTemplateSeeder::class);

        $this->assertSame(10, OutreachTemplate::count());
        $this->assertDatabaseHas('outreach_templates', ['name' => 'BN — No Website', 'language' => 'bn']);
        $this->assertDatabaseHas('outreach_templates', ['name' => 'EN — Agency White-Label Full-Stack']);
    }

    public function test_content_sync_excludes_outreach_tables(): void
    {
        $this->makeLead();
        $path = tempnam(sys_get_temp_dir(), 'content') . '.json';

        $this->artisan('content:export', ['--path' => $path])->assertSuccessful();
        $exported = json_decode(file_get_contents($path), true);
        foreach (array_keys($exported['tables'] ?? []) as $table) {
            $this->assertStringStartsNotWith('outreach_', $table);
        }

        // Even if a stale file contains outreach rows, import must skip them.
        file_put_contents($path, json_encode(['tables' => [
            'outreach_leads' => [['id' => 999, 'business_name' => 'Injected', 'email' => 'x@example.com', 'token' => 't']],
        ]]));
        $this->artisan('content:import', ['--path' => $path])->assertSuccessful();
        $this->assertDatabaseMissing('outreach_leads', ['email' => 'x@example.com']);
        @unlink($path);
    }

    public function test_job_reuses_precreated_message_row(): void
    {
        Mail::fake();
        $lead = $this->makeLead(); $template = $this->makeTemplate();
        $message = OutreachMessage::create(['lead_id' => $lead->id, 'template_id' => $template->id, 'subject' => $template->subject, 'status' => 'queued']);
        (new SendOutreachMessage($lead->id, $template->id, null, $message->id))->handle();
        $this->assertSame(1, OutreachMessage::count());
        $this->assertSame('sent', $message->fresh()->status);
    }
}
