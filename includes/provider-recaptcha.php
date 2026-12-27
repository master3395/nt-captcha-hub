<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_provider_recaptcha_v2() {
    return array(
        'id'           => 'recaptcha_v2',
        'label'        => 'Google reCAPTCHA v2 checkbox',
        'token_fields' => array( 'g-recaptcha-response' ),
        'ready'        => 'nt_captcha_hub_recaptcha_ready',
        'verify'       => 'nt_captcha_hub_recaptcha_v2_verify',
        'probe'        => 'nt_captcha_hub_recaptcha_probe',
        'widget'       => 'nt_captcha_hub_recaptcha_v2_widget',
        'scripts'      => 'nt_captcha_hub_recaptcha_v2_scripts',
    );
}

function nt_captcha_hub_provider_recaptcha_v3() {
    return array(
        'id'           => 'recaptcha_v3',
        'label'        => 'Google reCAPTCHA v3',
        'token_fields' => array( 'g-recaptcha-response' ),
        'ready'        => 'nt_captcha_hub_recaptcha_ready',
        'verify'       => 'nt_captcha_hub_recaptcha_v3_verify',
        'probe'        => 'nt_captcha_hub_recaptcha_probe',
        'widget'       => 'nt_captcha_hub_recaptcha_v3_widget',
        'scripts'      => 'nt_captcha_hub_recaptcha_v3_scripts',
    );
}

function nt_captcha_hub_recaptcha_ready( array $settings ) {
    return $settings['site_key'] !== '' && $settings['secret'] !== '';
}

function nt_captcha_hub_recaptcha_siteverify( $token, array $settings ) {
    return nt_captcha_hub_http_post(
        'https://www.google.com/recaptcha/api/siteverify',
        array(
            'secret'   => $settings['secret'],
            'response' => $token,
            'remoteip' => nt_captcha_hub_client_ip(),
        )
    );
}

function nt_captcha_hub_recaptcha_v2_verify( $token, $surface, array $settings ) {
    if ( !nt_captcha_hub_token_ok( $token, 4096 ) ) {
        return false;
    }
    $response = nt_captcha_hub_recaptcha_siteverify( $token, $settings );
    if ( empty( $response['ok'] ) ) {
        return false;
    }
    $answer = nt_captcha_hub_json_body( $response );
    return is_array( $answer ) && ( $answer['success'] ?? false ) === true;
}

function nt_captcha_hub_recaptcha_v3_action( $surface ) {
    $map = array(
        'admin'   => 'login',
        'login'   => 'login',
        'shorten' => 'shorten',
        'upload'  => 'upload',
    );
    return isset( $map[ $surface ] ) ? $map[ $surface ] : 'shorten';
}

function nt_captcha_hub_recaptcha_v3_verify( $token, $surface, array $settings ) {
    if ( !nt_captcha_hub_token_ok( $token, 4096 ) ) {
        return false;
    }
    $response = nt_captcha_hub_recaptcha_siteverify( $token, $settings );
    if ( empty( $response['ok'] ) ) {
        return false;
    }
    $answer = nt_captcha_hub_json_body( $response );
    if ( !is_array( $answer ) || ( $answer['success'] ?? false ) !== true ) {
        return false;
    }
    $expected = nt_captcha_hub_recaptcha_v3_action( $surface );
    $action   = isset( $answer['action'] ) ? (string) $answer['action'] : '';
    if ( $action === '' || !hash_equals( $expected, $action ) ) {
        return false;
    }
    $score = isset( $answer['score'] ) ? (float) $answer['score'] : 0.0;
    $min   = (float) $settings['recaptcha_v3_score'];
    return $score >= $min;
}

function nt_captcha_hub_recaptcha_probe( array $settings ) {
    $response = nt_captcha_hub_recaptcha_siteverify( 'nt-captcha-hub-dummy-token', $settings );
    $answer   = nt_captcha_hub_json_body( $response );
    $codes    = is_array( $answer ) && isset( $answer['error-codes'] ) && is_array( $answer['error-codes'] ) ? $answer['error-codes'] : array();
    if ( in_array( 'invalid-input-secret', $codes, true ) || in_array( 'missing-input-secret', $codes, true ) ) {
        return array( 'ok' => false, 'message' => 'reCAPTCHA rejected the stored secret.' );
    }
    if ( is_array( $answer ) && ( $answer['success'] ?? true ) === false ) {
        return array( 'ok' => true, 'message' => 'reCAPTCHA accepted the stored secret. A real widget token is still required on forms.' );
    }
    if ( empty( $response['ok'] ) && empty( $answer ) ) {
        return array( 'ok' => false, 'message' => 'Could not reach the reCAPTCHA verify endpoint.' );
    }
    return array( 'ok' => false, 'message' => 'reCAPTCHA test did not return the expected dummy-token result.' );
}

function nt_captcha_hub_recaptcha_v2_widget( array $settings, $surface ) {
    return '<div class="nt-captcha-hub-widget g-recaptcha" data-sitekey="' . yourls_esc_attr( $settings['site_key'] ) . '"></div>';
}

function nt_captcha_hub_recaptcha_v2_scripts( array $settings = null ) {
    return '<script src="https://www.google.com/recaptcha/api.js" async defer data-nt-captcha-provider="recaptcha_v2"></script>';
}

function nt_captcha_hub_recaptcha_v3_widget( array $settings, $surface ) {
    $action = nt_captcha_hub_recaptcha_v3_action( $surface );
    return '<input type="hidden" name="g-recaptcha-response" class="nt-captcha-hub-v3" data-sitekey="' . yourls_esc_attr( $settings['site_key'] ) . '" data-action="' . yourls_esc_attr( $action ) . '">';
}

function nt_captcha_hub_recaptcha_v3_scripts( array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings_for_provider( 'recaptcha_v3' );
    }
    $src      = 'https://www.google.com/recaptcha/api.js?render=' . rawurlencode( $settings['site_key'] );
    $asset    = yourls_plugin_url( dirname( __DIR__ ) ) . '/assets/hub-v3.js?v=' . rawurlencode( NT_CAPTCHA_HUB_VERSION );
    return '<script src="' . yourls_esc_attr( $src ) . '" data-nt-captcha-provider="recaptcha_v3"></script><script src="' . yourls_esc_attr( $asset ) . '" defer></script>';
}
