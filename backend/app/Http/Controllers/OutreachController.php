<?php

namespace App\Http\Controllers;

use App\Models\OutreachEvent;
use App\Models\OutreachLead;
use App\Models\OutreachMessage;
use App\Models\OutreachSuppression;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Public, token-based outreach endpoints: unsubscribe, open pixel, click.
 * Tokens are unguessable (48 chars); unknown tokens 404 / return a pixel
 * without leaking anything.
 */
class OutreachController extends Controller
{
    public function unsubscribeForm(string $token)
    {
        $lead = OutreachLead::where('token', $token)->firstOrFail();

        return view('outreach.unsubscribe', [
            'lead' => $lead,
            'done' => $lead->status === 'unsubscribed',
        ]);
    }

    public function unsubscribe(Request $request, string $token)
    {
        $lead = OutreachLead::where('token', $token)->firstOrFail();

        OutreachSuppression::suppress($lead->email, 'unsubscribe');
        if ($lead->status !== 'unsubscribed') {
            $lead->update(['status' => 'unsubscribed']);
            OutreachEvent::create([
                'lead_id' => $lead->id,
                'type' => 'unsubscribe',
                'ip' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
            ]);
        }

        // One-click POSTs (List-Unsubscribe-Post) just need a 200.
        if ($request->expectsJson() || $request->has('List-Unsubscribe')) {
            return response()->json(['ok' => true]);
        }

        return view('outreach.unsubscribe', ['lead' => $lead, 'done' => true]);
    }

    public function open(Request $request, string $token): Response
    {
        $message = OutreachMessage::where('token', $token)->first();

        if ($message) {
            OutreachEvent::create([
                'message_id' => $message->id,
                'lead_id' => $message->lead_id,
                'type' => 'open',
                'ip' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
            ]);
            if (! $message->opened_at) {
                $message->update(['opened_at' => now()]);
            }
        }

        // 1x1 transparent GIF, always — even for unknown tokens.
        $gif = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');

        return response($gif, 200, [
            'Content-Type' => 'image/gif',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Content-Length' => strlen($gif),
        ]);
    }

    public function click(Request $request, string $token)
    {
        $message = OutreachMessage::with('lead')->where('token', $token)->firstOrFail();

        OutreachEvent::create([
            'message_id' => $message->id,
            'lead_id' => $message->lead_id,
            'type' => 'click',
            'url' => $message->lead->proposalUrl(),
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);
        if (! $message->clicked_at) {
            $message->update(['clicked_at' => now()]);
        }

        return redirect()->away($message->lead->proposalUrl());
    }
}
