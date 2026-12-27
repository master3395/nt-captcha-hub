<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_provider_turnstile() {
    return array(
        'id'           => 'turnstile',
        'label'        => 'Cloudflare Turnstile',
        'token_fields' => array( 'cf-turnstile-response' ),
        'ready'        => 'nt_captcha_hub_turnstile_ready',
        'verify'       => 'nt_captcha_hub_turnstile_verify',
        'probe'        => 'nt_captcha_hub_turnstile_probe',
        'widget'       => 'nt_captcha_hub_turnstile_widget',
        'scripts'      => 'nt_captcha_hub_turnstile_scripts',
    );
}

function nt_captcha_hub_turnstile_ready( array $settings ) {
    return $settings['site_key'] !== '' && $settings['secret'] !== '';
}

function nt_captcha_hub_turnstile_hosts( array $settings ) {
    $hosts = array();
    foreach ( explode( ',', (string) $settings['turnstile_hosts'] ) as $host ) {
        $host = strtolower( trim( $host ) );
        if ( $host !== '' && $host !== 'localhost' && $host !== '127.0.0.1' ) {
            $hosts[ $host ] = true;
        }
    }
    return $hosts;
}

function nt_captcha_hub_turnstile_action( $surface ) {
    $map = array(
        'admin'   => 'login',
        'login'   => 'login',
        'shorten' => 'shorten',
        'upload'  => 'upload',
    );
    return isset( $map[ $surface ] ) ? $map[ $surface ] : 'shorten';
}

function nt_captcha_hub_turnstile_siteverify( $token, array $settings ) {
    return nt_captcha_hub_http_post(
        'https://challenges.cloudflare.com/turnstile/v0/siteverify',
        array(
            'secret'   => $settings['secret'],
            'response' => $token,
            'remoteip' => nt_captcha_hub_client_ip(),
        )
    );
}

function nt_captcha_hub_turnstile_verify( $token, $surface, array $settings ) {
    if ( !nt_captcha_hub_token_ok( $token, 2048 ) ) {
        return false;
    }
    $hosts = nt_captcha_hub_turnstile_hosts( $settings );
    if ( empty( $hosts ) ) {
        return false;
    }
    $response = nt_captcha_hub_turnstile_siteverify( $token, $settings );
    if ( empty( $response['ok'] ) ) {
        return false;
    }
    $answer = nt_captcha_hub_json_body( $response );
    if ( !is_array( $answer ) || ( $answer['success'] ?? false ) !== true ) {
        return false;
    }
    $expected = nt_captcha_hub_turnstile_action( $surface );
    $action   = isset( $answer['action'] ) ? (string) $answer['action'] : '';
    if ( $action !== '' && !hash_equals( $expected, $action ) ) {
        return false;
    }
    $hostname = isset( $answer['hostname'] ) ? strtolower( (string) $answer['hostname'] ) : '';
    return $hostname !== '' && isset( $hosts[ $hostname ] );
}

function nt_captcha_hub_turnstile_probe( array $settings ) {
    $response = nt_captcha_hub_turnstile_siteverify( 'XXXX.DUMMY.TOKEN.XXXX', $settings );
    $answer   = nt_captcha_hub_json_body( $response );
    $codes    = is_array( $answer ) && isset( $answer['error-codes'] ) && is_array( $answer['error-codes'] ) ? $answer['error-codes'] : array();
    if ( in_array( 'invalid-input-secret', $codes, true ) ) {
        return array( 'ok' => false, 'message' => 'Turnstile rejected the stored secret.' );
    }
    if ( is_array( $answer ) && ( $answer['success'] ?? true ) === false && in_array( 'invalid-input-response', $codes, true ) ) {
        return array( 'ok' => true, 'message' => 'Turnstile accepted the stored secret. A real widget token is still required on forms.' );
    }
    if ( empty( $response['ok'] ) && empty( $answer ) ) {
        return array( 'ok' => false, 'message' => 'Could not reach the Turnstile verify endpoint.' );
    }
    return array( 'ok' => false, 'message' => 'Turnstile test did not return the expected dummy-token result.' );
}

function nt_captcha_hub_turnstile_widget( array $settings, $surface ) {
    $action = nt_captcha_hub_turnstile_action( $surface );
    return '<div class="nt-captcha-hub-widget cf-turnstile" data-sitekey="' . yourls_esc_attr( $settings['site_key'] ) . '" data-action="' . yourls_esc_attr( $action ) . '"></div>';
}

function nt_captcha_hub_turnstile_scripts( array $settings = null ) {
    return '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer data-nt-captcha-provider="turnstile"></script>';
}
