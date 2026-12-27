<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_provider_friendly() {
    return array(
        'id'           => 'friendly',
        'label'        => 'Friendly Captcha',
        'token_fields' => array( 'frc-captcha-response' ),
        'ready'        => 'nt_captcha_hub_friendly_ready',
        'verify'       => 'nt_captcha_hub_friendly_verify',
        'probe'        => 'nt_captcha_hub_friendly_probe',
        'widget'       => 'nt_captcha_hub_friendly_widget',
        'scripts'      => 'nt_captcha_hub_friendly_scripts',
    );
}

function nt_captcha_hub_friendly_ready( array $settings ) {
    return $settings['site_key'] !== '' && $settings['secret'] !== '';
}

function nt_captcha_hub_friendly_endpoint( array $settings ) {
    if ( $settings['friendly_endpoint'] === 'eu' ) {
        return 'https://eu.frcapi.com/api/v2/captcha/siteverify';
    }
    return 'https://global.frcapi.com/api/v2/captcha/siteverify';
}

function nt_captcha_hub_friendly_siteverify( $token, array $settings ) {
    return nt_captcha_hub_http_post(
        nt_captcha_hub_friendly_endpoint( $settings ),
        array(
            'response' => $token,
            'sitekey'  => $settings['site_key'],
        ),
        array( 'X-API-Key: ' . $settings['secret'] ),
        true
    );
}

function nt_captcha_hub_friendly_verify( $token, $surface, array $settings ) {
    if ( !nt_captcha_hub_token_ok( $token, 8192 ) ) {
        return false;
    }
    $response = nt_captcha_hub_friendly_siteverify( $token, $settings );
    $answer   = nt_captcha_hub_json_body( $response );
    if ( !is_array( $answer ) ) {
        return false;
    }
    return ( $answer['success'] ?? false ) === true;
}

function nt_captcha_hub_friendly_probe( array $settings ) {
    $response = nt_captcha_hub_friendly_siteverify( 'nt-captcha-hub-dummy-token', $settings );
    $answer   = nt_captcha_hub_json_body( $response );
    $code     = is_array( $answer ) && isset( $answer['error']['error_code'] ) ? (string) $answer['error']['error_code'] : '';
    if ( $response['status'] === 401 || $code === 'auth_invalid' || $code === 'auth_required' ) {
        return array( 'ok' => false, 'message' => 'Friendly Captcha rejected the stored API key.' );
    }
    if ( is_array( $answer ) && ( $answer['success'] ?? true ) === false ) {
        return array( 'ok' => true, 'message' => 'Friendly Captcha accepted the stored API key. A real widget token is still required on forms.' );
    }
    if ( empty( $answer ) ) {
        return array( 'ok' => false, 'message' => 'Could not reach the Friendly Captcha verify endpoint.' );
    }
    return array( 'ok' => false, 'message' => 'Friendly Captcha test did not return the expected dummy-token result.' );
}

function nt_captcha_hub_friendly_widget( array $settings, $surface ) {
    return '<div class="nt-captcha-hub-widget frc-captcha" data-sitekey="' . yourls_esc_attr( $settings['site_key'] ) . '"></div>';
}

function nt_captcha_hub_friendly_scripts( array $settings = null ) {
    return '<script type="module" src="https://cdn.jsdelivr.net/npm/@friendlycaptcha/sdk@1.1.5/site.min.js" async defer data-nt-captcha-provider="friendly"></script>'
        . '<script nomodule src="https://cdn.jsdelivr.net/npm/@friendlycaptcha/sdk@1.1.5/site.compat.min.js" async defer data-nt-captcha-provider="friendly"></script>';
}
