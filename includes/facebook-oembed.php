<?php
/**
 * Facebook oEmbed lookup.
 *
 * Used by the admin page to auto-fill a thumbnail when you paste a
 * video URL. This is deliberately NOT the Graph API "list all videos
 * on my Page" endpoint — that one requires Meta App Review. oEmbed
 * only needs an APP access token (App ID + App Secret concatenated)
 * and works immediately after creating a Meta App, no review needed,
 * because you're looking up one already-public URL at a time rather
 * than bulk-reading Page content.
 *
 * ------------------------------------------------------------------
 * SETUP
 * ------------------------------------------------------------------
 * 1. Create a Meta App: https://developers.facebook.com/apps
 * 2. Copy its App ID and App Secret (App Settings > Basic)
 * 3. Set these as real environment variables on your server:
 *      FB_APP_ID
 *      FB_APP_SECRET
 *    Do not hardcode the secret in this file or commit it to git.
 */

require_once __DIR__ . '/../config/config.php';

define('FB_APP_ID', getenv('FB_APP_ID') ?: '');
define('FB_APP_SECRET', getenv('FB_APP_SECRET') ?: '');

/**
 * Returns ['title' => ?string, 'thumbnail_url' => ?string] or null if
 * the lookup isn't configured or fails. Never throws — the admin form
 * still works without it, the video just saves without a thumbnail.
 */
function gf_facebook_oembed(string $videoUrl): ?array
{
    if (FB_APP_ID === '' || FB_APP_SECRET === '') {
        return null;
    }

    $endpoint = 'https://graph.facebook.com/v19.0/oembed_video'
        . '?url=' . urlencode($videoUrl)
        . '&access_token=' . urlencode(FB_APP_ID . '|' . FB_APP_SECRET);

    $response = gf_oembed_curl_get($endpoint);
    if ($response === null) {
        return null;
    }

    $data = json_decode($response, true);
    if (!is_array($data) || isset($data['error'])) {
        return null;
    }

    return [
        'title'         => $data['title'] ?? null,
        'thumbnail_url' => $data['thumbnail_url'] ?? null,
    ];
}

function gf_oembed_curl_get(string $url): ?string
{
    if (!function_exists('curl_init')) {
        return null;
    }
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 8,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $response = curl_exec($ch);
    $status   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $status >= 400) {
        return null;
    }
    return $response;
}
