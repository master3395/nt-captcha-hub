<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_providers() {
    $providers = array(
        'turnstile'     => nt_captcha_hub_provider_turnstile(),
        'recaptcha_v2'  => nt_captcha_hub_provider_recaptcha_v2(),
        'recaptcha_v3'  => nt_captcha_hub_provider_recaptcha_v3(),
        'hcaptcha'      => nt_captcha_hub_provider_hcaptcha(),
        'friendly'      => nt_captcha_hub_provider_friendly(),
        'mcaptcha'      => nt_captcha_hub_provider_mcaptcha(),
    );
    return $providers;
}

function nt_captcha_hub_provider_ids() {
    return array_keys( nt_captcha_hub_providers() );
}

function nt_captcha_hub_provider( $id ) {
    $providers = nt_captcha_hub_providers();
    $id        = (string) $id;
    return isset( $providers[ $id ] ) ? $providers[ $id ] : null;
}

function nt_captcha_hub_read_token( array $provider ) {
    $fields = isset( $provider['token_fields'] ) ? (array) $provider['token_fields'] : array();
    foreach ( $fields as $field ) {
        if ( isset( $_POST[ $field ] ) && is_string( $_POST[ $field ] ) ) {
            $token = trim( $_POST[ $field ] );
            if ( $token !== '' ) {
                return $token;
            }
        }
    }
    return '';
}

function nt_captcha_hub_verify_token( $token, $surface, array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $provider = nt_captcha_hub_provider( $settings['provider'] );
    if ( $provider === null || empty( $provider['verify'] ) ) {
        return false;
    }
    if ( !nt_captcha_hub_provider_ready( $settings ) ) {
        return false;
    }
    return (bool) call_user_func( $provider['verify'], $token, $surface, $settings );
}

function nt_captcha_hub_probe_secret( array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $provider = nt_captcha_hub_provider( $settings['provider'] );
    if ( $provider === null || empty( $provider['probe'] ) ) {
        return array( 'ok' => false, 'message' => 'This provider cannot be tested.' );
    }
    if ( !nt_captcha_hub_provider_ready( $settings ) ) {
        return array( 'ok' => false, 'message' => 'Save a site key and secret before testing.' );
    }
    return call_user_func( $provider['probe'], $settings );
}
