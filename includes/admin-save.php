<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_admin_nonce_ok() {
    $nonce = isset( $_POST['nonce'] ) && is_string( $_POST['nonce'] ) ? $_POST['nonce'] : '';
    return hash_equals( yourls_create_nonce( 'nt_captcha_hub' ), $nonce );
}

function nt_captcha_hub_admin_apply_shared_post( array $current ) {
    $next = $current;
    if ( isset( $_POST['provider_order'] ) && is_string( $_POST['provider_order'] ) ) {
        $next['provider_order'] = nt_captcha_hub_sanitize_order( $_POST['provider_order'] );
    }
    $enabled = array();
    foreach ( nt_captcha_hub_known_provider_ids() as $id ) {
        $enabled[ $id ] = ( isset( $_POST['enabled'][ $id ] ) && (string) $_POST['enabled'][ $id ] === '1' ) ? '1' : '0';
    }
    $next['provider_enabled'] = $enabled;
    $next['protect_admin']    = !empty( $_POST['protect_admin'] ) ? '1' : '0';
    $next['protect_shorten']  = !empty( $_POST['protect_shorten'] ) ? '1' : '0';
    $next['protect_upload']   = !empty( $_POST['protect_upload'] ) ? '1' : '0';
    return $next;
}

function nt_captcha_hub_admin_save() {
    if ( !nt_captcha_hub_admin_nonce_ok() ) {
        return yourls_notice_box( 'The settings form expired. Please try again.' );
    }
    $current = nt_captcha_hub_settings();
    $next    = nt_captcha_hub_admin_apply_shared_post( $current );
    nt_captcha_hub_save_settings( $next );
    $usable = nt_captcha_hub_usable_provider_ids();
    if ( empty( $usable ) ) {
        return yourls_notice_box( 'Captcha Hub settings saved. No enabled provider has keys yet, so protected forms stay blocked.' );
    }
    return yourls_notice_box( 'Captcha Hub order and protection settings saved.' );
}

function nt_captcha_hub_admin_save_provider() {
    if ( !nt_captcha_hub_admin_nonce_ok() ) {
        return yourls_notice_box( 'The settings form expired. Please try again.' );
    }
    $id = isset( $_POST['nt_captcha_hub_save_provider'] ) && is_string( $_POST['nt_captcha_hub_save_provider'] ) ? $_POST['nt_captcha_hub_save_provider'] : '';
    if ( !in_array( $id, nt_captcha_hub_known_provider_ids(), true ) ) {
        return yourls_notice_box( 'Unknown captcha provider.' );
    }
    $current = nt_captcha_hub_settings();
    $next    = nt_captcha_hub_admin_apply_shared_post( $current );
    $site    = isset( $_POST['provider_site_key'] ) && is_string( $_POST['provider_site_key'] ) ? trim( $_POST['provider_site_key'] ) : '';
    $secret  = isset( $_POST['provider_secret'] ) && is_string( $_POST['provider_secret'] ) ? trim( $_POST['provider_secret'] ) : '';
    $next['keys'][ $id ]['site_key'] = $site;
    if ( $secret !== '' ) {
        $next['keys'][ $id ]['secret'] = $secret;
    }
    if ( $id === 'turnstile' && isset( $_POST['turnstile_hosts'] ) && is_string( $_POST['turnstile_hosts'] ) ) {
        $next['turnstile_hosts'] = trim( $_POST['turnstile_hosts'] );
    }
    if ( $id === 'recaptcha_v3' && isset( $_POST['recaptcha_v3_score'] ) && is_string( $_POST['recaptcha_v3_score'] ) ) {
        $next['recaptcha_v3_score'] = $_POST['recaptcha_v3_score'];
    }
    if ( $id === 'friendly' && isset( $_POST['friendly_endpoint'] ) && is_string( $_POST['friendly_endpoint'] ) ) {
        $next['friendly_endpoint'] = $_POST['friendly_endpoint'];
    }
    if ( $id === 'mcaptcha' && isset( $_POST['mcaptcha_instance'] ) && is_string( $_POST['mcaptcha_instance'] ) ) {
        $next['mcaptcha_instance'] = $_POST['mcaptcha_instance'];
    }
    $_POST['provider_secret'] = '';
    nt_captcha_hub_save_settings( $next );
    $label = nt_captcha_hub_provider( $id );
    $name  = is_array( $label ) && isset( $label['label'] ) ? $label['label'] : $id;
    return yourls_notice_box( yourls_esc_html( $name ) . ' settings saved.' );
}

function nt_captcha_hub_admin_test() {
    if ( !nt_captcha_hub_admin_nonce_ok() ) {
        return yourls_notice_box( 'The settings form expired. Please try again.' );
    }
    $id = isset( $_POST['test_provider'] ) && is_string( $_POST['test_provider'] ) ? $_POST['test_provider'] : '';
    $result = nt_captcha_hub_probe_secret( $id );
    $ok     = !empty( $result['ok'] );
    $msg    = isset( $result['message'] ) ? (string) $result['message'] : 'Test finished.';
    return yourls_notice_box( ( $ok ? 'Test passed. ' : 'Test failed. ' ) . yourls_esc_html( $msg ) );
}
