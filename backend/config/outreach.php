<?php

return [
    /*
    | Outreach (cold email) settings. Sender lives on the outreach subdomain so
    | the main domain's reputation stays protected. Set the env values on live
    | once SPF/DKIM/DMARC for outreach.ibrahimmonir.com are in place.
    */
    'from_address' => env('OUTREACH_FROM_ADDRESS', 'hello@outreach.ibrahimmonir.com'),
    'from_name' => env('OUTREACH_FROM_NAME', 'Ibrahim Monir'),
    'reply_to' => env('OUTREACH_REPLY_TO', 'hello@ibrahimmonir.com'),

    // Warm-up cap: max outreach emails sent per calendar day. An empty or
    // invalid env value (e.g. OUTREACH_DAILY_CAP= left blank in .env) must
    // never silently become 0 and block every send — fall back to 10.
    'daily_cap' => ($cap = (int) env('OUTREACH_DAILY_CAP', 10)) > 0 ? $cap : 10,

    // Public base URL of THIS backend (tracking pixel / click / unsubscribe
    // links in emails point here). Defaults to APP_URL.
    'tracking_base_url' => rtrim(env('OUTREACH_TRACKING_BASE_URL', env('APP_URL', 'http://localhost')), '/'),

    // Personalized proposal page on the public site (static shell, ?t=token).
    'proposal_base_url' => rtrim(env('OUTREACH_PROPOSAL_BASE_URL', 'https://ibrahimmonir.com/proposal'), '/'),

    // WhatsApp number for proposal CTA (international format, digits only,
    // e.g. 8801XXXXXXXXX). Null hides the WhatsApp CTA.
    'whatsapp' => env('OUTREACH_WHATSAPP'),

    // "Price from" shown in emails + proposal API, by lead country.
    'price_from' => [
        'BDT' => (int) env('OUTREACH_PRICE_FROM_BDT', 25000),
        'USD' => (int) env('OUTREACH_PRICE_FROM_USD', 499),
    ],
];
