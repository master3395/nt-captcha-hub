<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_posted_provider_id() {
    if ( !isset( $_POST['nt_captcha_hub_provider'] ) || !is_string( $_POST['nt_captcha_hub_provider'] ) ) {
        return '';
    }
    return trim( $_POST['nt_captcha_hub_provider'] );
}

function nt_captcha_hub_resolve_verify_provider( array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $usable = nt_captcha_hub_usable_provider_ids( $settings );
    if ( empty( $usable ) ) {
        return '';
    }
    $posted = nt_captcha_hub_posted_provider_id();
    if ( $posted !== '' && in_array( $posted, $usable, true ) ) {
        return $posted;
    }
    if ( $posted === '' && count( $usable ) === 1 ) {
        return $usable[0];
    }
    return '';
}

function nt_captcha_hub_verify_posted( $surface, array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $id = nt_captcha_hub_resolve_verify_provider( $settings );
    if ( $id === '' ) {
        return false;
    }
    $provider = nt_captcha_hub_provider( $id );
    if ( $provider === null || empty( $provider['verify'] ) ) {
        return false;
    }
    $overlay = nt_captcha_hub_settings_for_provider( $id, $settings );
    if ( !nt_captcha_hub_provider_configured( $id, $settings ) ) {
        return false;
    }
    $token = nt_captcha_hub_read_token( $provider );
    return (bool) call_user_func( $provider['verify'], $token, $surface, $overlay );
}

function nt_captcha_hub_client_chain( array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $chain = array();
    foreach ( nt_captcha_hub_usable_provider_ids( $settings ) as $id ) {
        $provider = nt_captcha_hub_provider( $id );
        if ( $provider === null || empty( $provider['widget'] ) || empty( $provider['scripts'] ) ) {
            continue;
        }
        $overlay = nt_captcha_hub_settings_for_provider( $id, $settings );
        $chain[] = array(
            'id'      => $id,
            'widget'  => call_user_func( $provider['widget'], $overlay, 'failover' ),
            'scripts' => call_user_func( $provider['scripts'], $overlay ),
        );
    }
    return $chain;
}

function nt_captcha_hub_chain_for_surface( $surface, array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $chain = array();
    foreach ( nt_captcha_hub_usable_provider_ids( $settings ) as $id ) {
        $provider = nt_captcha_hub_provider( $id );
        if ( $provider === null || empty( $provider['widget'] ) || empty( $provider['scripts'] ) ) {
            continue;
        }
        $overlay = nt_captcha_hub_settings_for_provider( $id, $settings );
        $chain[] = array(
            'id'      => $id,
            'widget'  => call_user_func( $provider['widget'], $overlay, $surface ),
            'scripts' => call_user_func( $provider['scripts'], $overlay ),
        );
    }
    return $chain;
}
