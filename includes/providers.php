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
    $id = isset( $settings['provider'] ) ? (string) $settings['provider'] : '';
    if ( function_exists( 'nt_captcha_hub_resolve_verify_provider' ) ) {
        $resolved = nt_captcha_hub_resolve_verify_provider( $settings );
        if ( $resolved !== '' ) {
            $id = $resolved;
        }
    }
    $provider = nt_captcha_hub_provider( $id );
    if ( $provider === null || empty( $provider['verify'] ) ) {
        return false;
    }
    $overlay = nt_captcha_hub_settings_for_provider( $id, $settings );
    if ( !nt_captcha_hub_provider_configured( $id, $settings ) ) {
        return false;
    }
    if ( $token === '' ) {
        $token = nt_captcha_hub_read_token( $provider );
    }
    return (bool) call_user_func( $provider['verify'], $token, $surface, $overlay );
}

function nt_captcha_hub_probe_secret( $provider_id = '', array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $id = (string) $provider_id;
    if ( $id === '' ) {
        $usable = nt_captcha_hub_usable_provider_ids( $settings );
        $id     = !empty( $usable ) ? $usable[0] : (string) $settings['provider'];
    }
    $provider = nt_captcha_hub_provider( $id );
    if ( $provider === null || empty( $provider['probe'] ) ) {
        return array( 'ok' => false, 'message' => 'This provider cannot be tested.' );
    }
    if ( !nt_captcha_hub_provider_configured( $id, $settings ) ) {
        return array( 'ok' => false, 'message' => 'Save a site key and secret before testing.' );
    }
    $overlay = nt_captcha_hub_settings_for_provider( $id, $settings );
    return call_user_func( $provider['probe'], $overlay );
}
