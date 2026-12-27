<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_provider_hcaptcha() {
    return array(
        'id'           => 'hcaptcha',
        'label'        => 'hCaptcha',
        'token_fields' => array( 'h-captcha-response', 'g-recaptcha-response' ),
        'ready'        => 'nt_captcha_hub_hcaptcha_ready',
        'verify'       => 'nt_captcha_hub_hcaptcha_verify',
        'probe'        => 'nt_captcha_hub_hcaptcha_probe',
        'widget'       => 'nt_captcha_hub_hcaptcha_widget',
        'scripts'      => 'nt_captcha_hub_hcaptcha_scripts',
    );
}

function nt_captcha_hub_hcaptcha_ready( array $settings ) {
    return $settings['site_key'] !== '' && $settings['secret'] !== '';
}

function nt_captcha_hub_hcaptcha_siteverify( $token, array $settings ) {
    return nt_captcha_hub_http_post(
        'https://api.hcaptcha.com/siteverify',
        array(
            'secret'   => $settings['secret'],
            'response' => $token,
            'remoteip' => nt_captcha_hub_client_ip(),
            'sitekey'  => $settings['site_key'],
        )
    );
}

function nt_captcha_hub_hcaptcha_verify( $token, $surface, array $settings ) {
    if ( !nt_captcha_hub_token_ok( $token, 4096 ) ) {
        return false;
    }
    $response = nt_captcha_hub_hcaptcha_siteverify( $token, $settings );
    if ( empty( $response['ok'] ) ) {
        return false;
    }
    $answer = nt_captcha_hub_json_body( $response );
    return is_array( $answer ) && ( $answer['success'] ?? false ) === true;
}

function nt_captcha_hub_hcaptcha_probe( array $settings ) {
    $response = nt_captcha_hub_hcaptcha_siteverify( 'nt-captcha-hub-dummy-token', $settings );
    $answer   = nt_captcha_hub_json_body( $response );
    $codes    = is_array( $answer ) && isset( $answer['error-codes'] ) && is_array( $answer['error-codes'] ) ? $answer['error-codes'] : array();
    if ( in_array( 'invalid-input-secret', $codes, true ) || in_array( 'missing-input-secret', $codes, true ) ) {
        return array( 'ok' => false, 'message' => 'hCaptcha rejected the stored secret.' );
    }
    if ( is_array( $answer ) && ( $answer['success'] ?? true ) === false ) {
        return array( 'ok' => true, 'message' => 'hCaptcha accepted the stored secret. A real widget token is still required on forms.' );
    }
    if ( empty( $response['ok'] ) && empty( $answer ) ) {
        return array( 'ok' => false, 'message' => 'Could not reach the hCaptcha verify endpoint.' );
    }
    return array( 'ok' => false, 'message' => 'hCaptcha test did not return the expected dummy-token result.' );
}

function nt_captcha_hub_hcaptcha_widget( array $settings, $surface ) {
    return '<div class="nt-captcha-hub-widget h-captcha" data-sitekey="' . yourls_esc_attr( $settings['site_key'] ) . '"></div>';
}

function nt_captcha_hub_hcaptcha_scripts( array $settings = null ) {
    return '<script src="https://js.hcaptcha.com/1/api.js" async defer data-nt-captcha-provider="hcaptcha"></script>';
}
