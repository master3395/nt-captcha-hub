<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

/**
 * Static provider catalog for admin Info dates and links.
 * Dates are stored in this plugin. They are not fetched on admin page load.
 *
 * Sources:
 * - Cloudflare Turnstile Released 2022-09-28:
 *   https://blog.cloudflare.com/turnstile-private-captcha-alternative/
 * - Cloudflare Turnstile Latest updated 2026-11-13:
 *   https://developers.cloudflare.com/turnstile/changelog/
 * - Google reCAPTCHA v2 Released 2014-12-03:
 *   https://security.googleblog.com/2014/12/are-you-robot-introducing-no-captcha.html
 * - Google reCAPTCHA v3 Released 2018-10-29:
 *   https://security.googleblog.com/2018/10/introducing-recaptcha-v3-new-way-to.html
 * - Google reCAPTCHA Latest updated 2026-12-16:
 *   https://cloud.google.com/recaptcha/docs/release-notes
 * - hCaptcha Released 2018-06-01:
 *   official Medium post Announcing hCaptcha.com, linked from the 2018 hcaptcha.com homepage
 *   https://medium.com/@hCaptcha/announcing-hcaptcha-com-4c5854c5dd5
 * - hCaptcha Latest updated 2026-12-26:
 *   https://github.com/hCaptcha/hcaptcha-python/releases/tag/1.0.1
 *   react-hcaptcha v2.2.1 was published 2026-10-13 and is not the newest official GitHub release
 * - Friendly Captcha Released 2020:
 *   official v2 beta post says Friendly Captcha launched in 2020; exact day was not published
 *   https://developer.friendlycaptcha.com/blog/archive
 * - Friendly Captcha Latest updated 2026-11-11:
 *   npm @friendlycaptcha/sdk 1.1.5
 * - mCaptcha Released 2021-05-26:
 *   https://mcaptcha.org/blog/say-hello-to-mcaptcha/
 * - mCaptcha Latest updated 2025-10-07:
 *   latest public commit on https://github.com/mCaptcha/mCaptcha
 *
 * Pricing labels are stored from official pages. They are not fetched live.
 * - hCaptcha Free tier: https://www.hcaptcha.com/pricing
 * - Cloudflare Turnstile Free tier: https://developers.cloudflare.com/turnstile/plans/
 * - Google reCAPTCHA Free tier: https://cloud.google.com/security/products/recaptcha
 * - Friendly Captcha Free and paid: https://friendlycaptcha.com/
 * - mCaptcha Self-hosted: https://mcaptcha.org/
 */
function nt_captcha_hub_provider_info_catalog() {
    return array(
        'turnstile'    => array(
            'released'      => '2022-09-28',
            'released_note' => 'Cloudflare Turnstile public announcement.',
            'updated'       => '2026-11-13',
            'updated_note'  => 'Latest dated entry on the official Cloudflare Turnstile changelog.',
            'source'        => 'https://blog.cloudflare.com/turnstile-private-captcha-alternative/',
            'updated_source'=> 'https://developers.cloudflare.com/turnstile/changelog/',
            'pricing'       => 'Free tier',
            'pricing_note'  => 'Cloudflare lists a Free plan and a paid Enterprise plan. The Free plan covers most production applications, with limits such as 20 widgets per account.',
            'pricing_url'   => 'https://developers.cloudflare.com/turnstile/plans/',
            'summary'       => 'Cloudflare Turnstile is a privacy-focused check that tries to confirm a visitor is human, often without a puzzle.',
            'origin'        => 'Made by Cloudflare.',
            'keys_help'     => 'Create a Turnstile widget in the Cloudflare dashboard, then paste the site key and secret key here. Add yourls.newstargeted.com as a hostname.',
            'links'         => array(
                array( 'label' => 'Official homepage', 'url' => 'https://www.cloudflare.com/application-services/products/turnstile/' ),
                array( 'label' => 'Documentation', 'url' => 'https://developers.cloudflare.com/turnstile/get-started/' ),
                array( 'label' => 'Where to get keys', 'url' => 'https://dash.cloudflare.com/?to=/:account/turnstile' ),
                array( 'label' => 'Pricing', 'url' => 'https://developers.cloudflare.com/turnstile/plans/' ),
            ),
        ),
        'recaptcha_v2' => array(
            'released'      => '2014-12-03',
            'released_note' => 'Google public announcement of the checkbox No CAPTCHA reCAPTCHA.',
            'updated'       => '2026-12-16',
            'updated_note'  => 'Latest dated entry on the official Google reCAPTCHA release notes.',
            'source'        => 'https://security.googleblog.com/2014/12/are-you-robot-introducing-no-captcha.html',
            'updated_source'=> 'https://cloud.google.com/recaptcha/docs/release-notes',
            'pricing'       => 'Free tier',
            'pricing_note'  => 'Google reCAPTCHA Essentials is free up to 10,000 assessments per organization each month. Premium and Enterprise are paid after that free amount.',
            'pricing_url'   => 'https://cloud.google.com/security/products/recaptcha',
            'summary'       => 'Google reCAPTCHA v2 shows the familiar checkbox. Some visitors are asked to complete an extra challenge.',
            'origin'        => 'Made by Google.',
            'keys_help'     => 'Create a reCAPTCHA v2 Checkbox site in the Google reCAPTCHA admin console, then paste the site key and secret key here.',
            'links'         => array(
                array( 'label' => 'Official homepage', 'url' => 'https://www.google.com/recaptcha/about/' ),
                array( 'label' => 'Documentation', 'url' => 'https://developers.google.com/recaptcha/docs/display' ),
                array( 'label' => 'Where to get keys', 'url' => 'https://www.google.com/recaptcha/admin' ),
                array( 'label' => 'Pricing', 'url' => 'https://cloud.google.com/security/products/recaptcha' ),
            ),
        ),
        'recaptcha_v3' => array(
            'released'      => '2018-10-29',
            'released_note' => 'Google public announcement of reCAPTCHA v3.',
            'updated'       => '2026-12-16',
            'updated_note'  => 'Latest dated entry on the official Google reCAPTCHA release notes.',
            'source'        => 'https://security.googleblog.com/2018/10/introducing-recaptcha-v3-new-way-to.html',
            'updated_source'=> 'https://cloud.google.com/recaptcha/docs/release-notes',
            'pricing'       => 'Free tier',
            'pricing_note'  => 'Google reCAPTCHA Essentials is free up to 10,000 assessments per organization each month. Premium and Enterprise are paid after that free amount.',
            'pricing_url'   => 'https://cloud.google.com/security/products/recaptcha',
            'summary'       => 'Google reCAPTCHA v3 runs in the background and returns a score. It does not show a checkbox.',
            'origin'        => 'Made by Google.',
            'keys_help'     => 'Create a reCAPTCHA v3 site in the Google reCAPTCHA admin console, then paste the site key and secret key here. v2 keys are not v3 keys.',
            'links'         => array(
                array( 'label' => 'Official homepage', 'url' => 'https://www.google.com/recaptcha/about/' ),
                array( 'label' => 'Documentation', 'url' => 'https://developers.google.com/recaptcha/docs/v3' ),
                array( 'label' => 'Where to get keys', 'url' => 'https://www.google.com/recaptcha/admin' ),
                array( 'label' => 'Pricing', 'url' => 'https://cloud.google.com/security/products/recaptcha' ),
            ),
        ),
        'hcaptcha'     => array(
            'released'      => '2018-06-01',
            'released_note' => 'Official hCaptcha announcement of hCaptcha.com. The 2018 homepage linked this post.',
            'updated'       => '2026-12-26',
            'updated_note'  => 'Newest verified official hCaptcha GitHub release: hcaptcha-python 1.0.1. react-hcaptcha v2.2.1 was published on 2026-10-13.',
            'source'        => 'https://medium.com/@hCaptcha/announcing-hcaptcha-com-4c5854c5dd5',
            'updated_source'=> 'https://github.com/hCaptcha/hcaptcha-python/releases/tag/1.0.1',
            'pricing'       => 'Free tier',
            'pricing_note'  => 'hCaptcha Basic is free. Pro and Enterprise are paid plans.',
            'pricing_url'   => 'https://www.hcaptcha.com/pricing',
            'summary'       => 'hCaptcha is a privacy-focused captcha. Visitors may see a checkbox or an image challenge.',
            'origin'        => 'Made by Intuition Machines. hCaptcha is a service of Intuition Machines, Inc.',
            'keys_help'     => 'Create a site in the hCaptcha dashboard, then paste the site key and secret key here.',
            'links'         => array(
                array( 'label' => 'Official homepage', 'url' => 'https://www.hcaptcha.com/' ),
                array( 'label' => 'Documentation', 'url' => 'https://docs.hcaptcha.com/' ),
                array( 'label' => 'Where to get keys', 'url' => 'https://dashboard.hcaptcha.com/' ),
                array( 'label' => 'GitHub releases', 'url' => 'https://github.com/hCaptcha' ),
                array( 'label' => 'Pricing', 'url' => 'https://www.hcaptcha.com/pricing' ),
            ),
        ),
        'friendly'     => array(
            'released'      => '2020',
            'released_note' => 'Official Friendly Captcha docs say the product launched in 2020. The exact day was not published. This plugin uses Friendly Captcha v2, which launched on 2024-10-07.',
            'updated'       => '2026-11-11',
            'updated_note'  => 'Latest official @friendlycaptcha/sdk package release, version 1.1.5.',
            'source'        => 'https://developer.friendlycaptcha.com/blog/archive',
            'updated_source'=> 'https://www.npmjs.com/package/@friendlycaptcha/sdk',
            'pricing'       => 'Free and paid',
            'pricing_note'  => 'Friendly Captcha offers paid monthly plans, a free 30-day trial, and a free plan for non-commercial websites with low traffic.',
            'pricing_url'   => 'https://friendlycaptcha.com/',
            'summary'       => 'Friendly Captcha is a privacy-first check. It usually runs a quiet proof-of-work task instead of a picture puzzle.',
            'origin'        => 'Made by Friendly Captcha GmbH.',
            'keys_help'     => 'Create an application in the Friendly Captcha dashboard, then paste the site key and API key here. Choose Global or EU to match the application.',
            'links'         => array(
                array( 'label' => 'Official homepage', 'url' => 'https://friendlycaptcha.com/' ),
                array( 'label' => 'Documentation', 'url' => 'https://developer.friendlycaptcha.com/docs/v2/getting-started/' ),
                array( 'label' => 'Where to get keys', 'url' => 'https://app.friendlycaptcha.com/' ),
                array( 'label' => 'Pricing', 'url' => 'https://friendlycaptcha.com/' ),
            ),
        ),
        'mcaptcha'     => array(
            'released'      => '2021-05-26',
            'released_note' => 'Official mCaptcha blog post introducing the project.',
            'updated'       => '2025-10-07',
            'updated_note'  => 'Latest public commit on the official mCaptcha GitHub repository.',
            'source'        => 'https://mcaptcha.org/blog/say-hello-to-mcaptcha/',
            'updated_source'=> 'https://github.com/mCaptcha/mCaptcha',
            'pricing'       => 'Self-hosted',
            'pricing_note'  => 'mCaptcha is libre software. The official site says it will always be free. You run your own instance, so hosting cost depends on where you deploy it.',
            'pricing_url'   => 'https://mcaptcha.org/',
            'summary'       => 'mCaptcha is an open-source captcha. It is usually self-hosted, so this site must point at your own mCaptcha instance.',
            'origin'        => 'mCaptcha is an open-source project. The public homepage is mcaptcha.org.',
            'keys_help'     => 'Run or use an mCaptcha instance, create a captcha site there, then save the instance URL, site key, and secret key. There is no single public key signup like the hosted captcha services.',
            'links'         => array(
                array( 'label' => 'Official homepage', 'url' => 'https://mcaptcha.org/' ),
                array( 'label' => 'Documentation', 'url' => 'https://mcaptcha.org/docs' ),
                array( 'label' => 'Where to get keys', 'url' => 'https://mcaptcha.org/docs' ),
                array( 'label' => 'Pricing', 'url' => 'https://mcaptcha.org/' ),
            ),
        ),
    );
}

function nt_captcha_hub_provider_info( $id ) {
    $catalog = nt_captcha_hub_provider_info_catalog();
    $id      = (string) $id;
    if ( !isset( $catalog[ $id ] ) ) {
        return null;
    }
    $info          = $catalog[ $id ];
    $info['tiers'] = function_exists( 'nt_captcha_hub_provider_tiers' ) ? nt_captcha_hub_provider_tiers( $id ) : array();
    return $info;
}

function nt_captcha_hub_provider_date_value( $id, $field ) {
    $info = nt_captcha_hub_provider_info( $id );
    if ( !is_array( $info ) ) {
        return '';
    }
    $date = isset( $info[ $field ] ) ? trim( (string) $info[ $field ] ) : '';
    if ( $date === '' || !preg_match( '/^\d{4}(?:-\d{2}(?:-\d{2})?)?$/', $date ) ) {
        return '';
    }
    return $date;
}

function nt_captcha_hub_provider_release_date( $id ) {
    return nt_captcha_hub_provider_date_value( $id, 'released' );
}

function nt_captcha_hub_provider_updated_date( $id ) {
    return nt_captcha_hub_provider_date_value( $id, 'updated' );
}

function nt_captcha_hub_provider_release_label( $id ) {
    $date = nt_captcha_hub_provider_release_date( $id );
    return $date !== '' ? $date : 'Unknown';
}

function nt_captcha_hub_provider_updated_label( $id ) {
    $date = nt_captcha_hub_provider_updated_date( $id );
    return $date !== '' ? $date : 'Unknown';
}

function nt_captcha_hub_provider_pricing_label( $id ) {
    $info = nt_captcha_hub_provider_info( $id );
    if ( !is_array( $info ) ) {
        return '';
    }
    $label = isset( $info['pricing'] ) ? trim( (string) $info['pricing'] ) : '';
    return $label;
}

function nt_captcha_hub_protection_note() {
    return 'Current protection depends on the provider, keys, and server-side verification.';
}
