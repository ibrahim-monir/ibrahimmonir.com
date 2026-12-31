<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OutreachLead;
use Illuminate\Http\JsonResponse;

/**
 * Personalized proposal data for the static /proposal page (?t=token).
 * Returns only this lead's own fields — never the email or other leads.
 */
class ProposalController extends Controller
{
    public function show(string $token): JsonResponse
    {
        $lead = OutreachLead::where('token', $token)->first();

        if (! $lead) {
            return response()->json(['message' => 'Proposal not found.'], 404);
        }

        return response()->json([
            'business_name' => $lead->business_name,
            'niche' => $lead->niche,
            'country' => $lead->country,
            'city' => $lead->city,
            'website_status' => $lead->website_status,
            'suggested_service' => $lead->suggested_service,
            'price_from' => $lead->priceFrom(),
            'price_from_formatted' => $lead->priceFromFormatted(),
            'currency' => $lead->currency(),
            'cta' => [
                'whatsapp' => config('outreach.whatsapp') ? 'https://wa.me/' . config('outreach.whatsapp') : null,
                'email' => config('outreach.reply_to'),
                'website' => 'https://ibrahimmonir.com',
            ],
            'sender' => [
                'name' => 'Ibrahim Monir',
                'title' => 'Web Developer, Tech Entrepreneur',
                'location' => 'Dhaka, Bangladesh',
                'since' => 2016,
                'projects' => '450+',
            ],
        ]);
    }
}
