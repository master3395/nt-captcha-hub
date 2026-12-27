<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_defaults() {
    return array(
        'provider'           => 'hcaptcha',
        'site_key'           => '',
        'secret'             => '',
        'protect_admin'      => '1',
        'protect_shorten'    => '1',
        'protect_upload'     => '1',
        'recaptcha_v3_score' => '0.5',
        'friendly_endpoint'  => 'global',
        'mcaptcha_instance'  => '',
        'turnstile_hosts'    => 'yourls.newstargeted.com',
        'migrated_hcaptcha'  => '0',
    );
}

function nt_captcha_hub_settings() {
    $saved = yourls_get_option( NT_CAPTCHA_HUB_OPTION, array() );
    if ( !is_array( $saved ) ) {
        $saved = array();
    }
    return array_merge( nt_captcha_hub_defaults(), $saved );
}

function nt_captcha_hub_save_settings( array $settings ) {
    $clean = nt_captcha_hub_defaults();
    foreach ( $clean as $key => $default ) {
        if ( array_key_exists( $key, $settings ) ) {
            $clean[ $key ] = is_string( $settings[ $key ] ) ? $settings[ $key ] : (string) $settings[ $key ];
        }
    }
    $providers = nt_captcha_hub_provider_ids();
    if ( !in_array( $clean['provider'], $providers, true ) ) {
        $clean['provider'] = 'hcaptcha';
    }
    $clean['protect_admin']   = $clean['protect_admin'] === '1' ? '1' : '0';
    $clean['protect_shorten'] = $clean['protect_shorten'] === '1' ? '1' : '0';
    $clean['protect_upload']  = $clean['protect_upload'] === '1' ? '1' : '0';
    $score = (float) $clean['recaptcha_v3_score'];
    if ( $score < 0.1 || $score > 0.9 ) {
        $score = 0.5;
    }
    $clean['recaptcha_v3_score'] = (string) $score;
    if ( !in_array( $clean['friendly_endpoint'], array( 'global', 'eu' ), true ) ) {
        $clean['friendly_endpoint'] = 'global';
    }
    $clean['site_key']          = trim( $clean['site_key'] );
    $clean['secret']            = trim( $clean['secret'] );
    $clean['mcaptcha_instance'] = rtrim( trim( $clean['mcaptcha_instance'] ), '/' );
    $clean['turnstile_hosts']   = trim( $clean['turnstile_hosts'] );
    return yourls_update_option( NT_CAPTCHA_HUB_OPTION, $clean );
}

function nt_captcha_hub_mask_secret( $secret ) {
    $secret = (string) $secret;
    $len    = strlen( $secret );
    if ( $len === 0 ) {
        return '';
    }
    if ( $len <= 4 ) {
        return str_repeat( '*', $len );
    }
    return str_repeat( '*', max( 8, $len - 4 ) ) . substr( $secret, -4 );
}

function nt_captcha_hub_provider_ready( array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $provider = nt_captcha_hub_provider( $settings['provider'] );
    if ( $provider === null ) {
        return false;
    }
    return !empty( $provider['ready'] ) && call_user_func( $provider['ready'], $settings );
}

function nt_captcha_hub_surface_enabled( $surface, array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $map = array(
        'admin'   => 'protect_admin',
        'shorten' => 'protect_shorten',
        'upload'  => 'protect_upload',
        'login'   => 'protect_admin',
    );
    if ( !isset( $map[ $surface ] ) ) {
        return false;
    }
    return $settings[ $map[ $surface ] ] === '1';
}
