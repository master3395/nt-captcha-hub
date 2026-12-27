<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

/**
 * Static provider catalog for admin Info and release dates.
 * Dates are stored in this plugin. They are not fetched on admin page load.
 *
 * Sources:
 * - Cloudflare Turnstile 2022-09-28:
 *   https://blog.cloudflare.com/turnstile-private-captcha-alternative/
 * - Google reCAPTCHA v2 2014-12-03:
 *   https://security.googleblog.com/2014/12/are-you-robot-introducing-no-captcha.html
 * - Google reCAPTCHA v3 2018-10-29:
 *   https://security.googleblog.com/2018/10/introducing-recaptcha-v3-new-way-to.html
 * - Friendly Captcha v2 2024-10-07:
 *   https://developer.friendlycaptcha.com/blog/launching-v2
 *   https://developer.friendlycaptcha.com/blog/archive
 * - hCaptcha: Unknown. Official about, blog, and docs pages checked did not publish a full original release date.
 * - mCaptcha: Unknown. Official site, docs, and GitHub did not publish a verified original public release date.
 *   The current GitHub repo history starts with a move from an earlier monorepo, so that date is not used.
 */
function nt_captcha_hub_provider_info_catalog() {
    return array(
        'turnstile'    => array(
            'released'      => '2022-09-28',
            'released_note' => 'Cloudflare Turnstile public announcement.',
            'source'        => 'https://blog.cloudflare.com/turnstile-private-captcha-alternative/',
            'summary'       => 'Cloudflare Turnstile is a privacy-focused check that tries to confirm a visitor is human, often without a puzzle.',
            'origin'        => 'Made by Cloudflare.',
            'keys_help'     => 'Create a Turnstile widget in the Cloudflare dashboard, then paste the site key and secret key here. Add yourls.newstargeted.com as a hostname.',
            'links'         => array(
                array( 'label' => 'Official homepage', 'url' => 'https://www.cloudflare.com/application-services/products/turnstile/' ),
                array( 'label' => 'Documentation', 'url' => 'https://developers.cloudflare.com/turnstile/get-started/' ),
                array( 'label' => 'Where to get keys', 'url' => 'https://dash.cloudflare.com/?to=/:account/turnstile' ),
            ),
        ),
        'recaptcha_v2' => array(
            'released'      => '2014-12-03',
            'released_note' => 'Google public announcement of the checkbox No CAPTCHA reCAPTCHA.',
            'source'        => 'https://security.googleblog.com/2014/12/are-you-robot-introducing-no-captcha.html',
            'summary'       => 'Google reCAPTCHA v2 shows the familiar checkbox. Some visitors are asked to complete an extra challenge.',
            'origin'        => 'Made by Google.',
            'keys_help'     => 'Create a reCAPTCHA v2 Checkbox site in the Google reCAPTCHA admin console, then paste the site key and secret key here.',
            'links'         => array(
                array( 'label' => 'Official homepage', 'url' => 'https://www.google.com/recaptcha/about/' ),
                array( 'label' => 'Documentation', 'url' => 'https://developers.google.com/recaptcha/docs/display' ),
                array( 'label' => 'Where to get keys', 'url' => 'https://www.google.com/recaptcha/admin' ),
            ),
        ),
        'recaptcha_v3' => array(
            'released'      => '2018-10-29',
            'released_note' => 'Google public announcement of reCAPTCHA v3.',
            'source'        => 'https://security.googleblog.com/2018/10/introducing-recaptcha-v3-new-way-to.html',
            'summary'       => 'Google reCAPTCHA v3 runs in the background and returns a score. It does not show a checkbox.',
            'origin'        => 'Made by Google.',
            'keys_help'     => 'Create a reCAPTCHA v3 site in the Google reCAPTCHA admin console, then paste the site key and secret key here. v2 keys are not v3 keys.',
            'links'         => array(
                array( 'label' => 'Official homepage', 'url' => 'https://www.google.com/recaptcha/about/' ),
                array( 'label' => 'Documentation', 'url' => 'https://developers.google.com/recaptcha/docs/v3' ),
                array( 'label' => 'Where to get keys', 'url' => 'https://www.google.com/recaptcha/admin' ),
            ),
        ),
        'hcaptcha'     => array(
            'released'      => '',
            'released_note' => 'No full original public release date was verified from an official or well-known source.',
            'source'        => '',
            'summary'       => 'hCaptcha is a privacy-focused captcha. Visitors may see a checkbox or an image challenge.',
            'origin'        => 'Made by Intuition Machines. hCaptcha is a service of Intuition Machines, Inc.',
            'keys_help'     => 'Create a site in the hCaptcha dashboard, then paste the site key and secret key here.',
            'links'         => array(
                array( 'label' => 'Official homepage', 'url' => 'https://www.hcaptcha.com/' ),
                array( 'label' => 'Documentation', 'url' => 'https://docs.hcaptcha.com/' ),
                array( 'label' => 'Where to get keys', 'url' => 'https://dashboard.hcaptcha.com/' ),
            ),
        ),
        'friendly'     => array(
            'released'      => '2024-10-07',
            'released_note' => 'Friendly Captcha v2 public launch. This plugin uses Friendly Captcha v2.',
            'source'        => 'https://developer.friendlycaptcha.com/blog/launching-v2',
            'summary'       => 'Friendly Captcha is a privacy-first check. It usually runs a quiet proof-of-work task instead of a picture puzzle.',
            'origin'        => 'Made by Friendly Captcha GmbH.',
            'keys_help'     => 'Create an application in the Friendly Captcha dashboard, then paste the site key and API key here. Choose Global or EU to match the application.',
            'links'         => array(
                array( 'label' => 'Official homepage', 'url' => 'https://friendlycaptcha.com/' ),
                array( 'label' => 'Documentation', 'url' => 'https://developer.friendlycaptcha.com/docs/v2/getting-started/' ),
                array( 'label' => 'Where to get keys', 'url' => 'https://app.friendlycaptcha.com/' ),
            ),
        ),
        'mcaptcha'     => array(
            'released'      => '',
            'released_note' => 'No full original public release date was verified from an official or well-known source.',
            'source'        => '',
            'summary'       => 'mCaptcha is an open-source captcha. It is usually self-hosted, so this site must point at your own mCaptcha instance.',
            'origin'        => 'mCaptcha is an open-source project. The public homepage is mcaptcha.org.',
            'keys_help'     => 'Run or use an mCaptcha instance, create a captcha site there, then save the instance URL, site key, and secret key. There is no single public key signup like the hosted captcha services.',
            'links'         => array(
                array( 'label' => 'Official homepage', 'url' => 'https://mcaptcha.org/' ),
                array( 'label' => 'Documentation', 'url' => 'https://mcaptcha.org/docs' ),
                array( 'label' => 'Where to get keys', 'url' => 'https://mcaptcha.org/docs' ),
            ),
        ),
    );
}

function nt_captcha_hub_provider_info( $id ) {
    $catalog = nt_captcha_hub_provider_info_catalog();
    $id      = (string) $id;
    return isset( $catalog[ $id ] ) ? $catalog[ $id ] : null;
}

function nt_captcha_hub_provider_release_date( $id ) {
    $info = nt_captcha_hub_provider_info( $id );
    if ( !is_array( $info ) ) {
        return '';
    }
    $date = isset( $info['released'] ) ? trim( (string) $info['released'] ) : '';
    if ( $date === '' || !preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
        return '';
    }
    return $date;
}

function nt_captcha_hub_provider_release_label( $id ) {
    $date = nt_captcha_hub_provider_release_date( $id );
    return $date !== '' ? $date : 'Unknown';
}

function nt_captcha_hub_protection_note() {
    return 'Current protection depends on the provider, keys, and server-side verification.';
}
