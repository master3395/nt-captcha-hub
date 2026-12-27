<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_provider_mcaptcha() {
    return array(
        'id'           => 'mcaptcha',
        'label'        => 'mCaptcha',
        'token_fields' => array( 'mcaptcha__token' ),
        'ready'        => 'nt_captcha_hub_mcaptcha_ready',
        'verify'       => 'nt_captcha_hub_mcaptcha_verify',
        'probe'        => 'nt_captcha_hub_mcaptcha_probe',
        'widget'       => 'nt_captcha_hub_mcaptcha_widget',
        'scripts'      => 'nt_captcha_hub_mcaptcha_scripts',
    );
}

function nt_captcha_hub_mcaptcha_instance( array $settings ) {
    $url = rtrim( (string) $settings['mcaptcha_instance'], '/' );
    if ( $url === '' || !nt_captcha_hub_str_starts_with( $url, 'https://' ) ) {
        return '';
    }
    $parts = parse_url( $url );
    if ( !is_array( $parts ) || empty( $parts['host'] ) ) {
        return '';
    }
    return $url;
}

function nt_captcha_hub_mcaptcha_ready( array $settings ) {
    return $settings['site_key'] !== '' && $settings['secret'] !== '' && nt_captcha_hub_mcaptcha_instance( $settings ) !== '';
}

function nt_captcha_hub_mcaptcha_siteverify( $token, array $settings ) {
    $instance = nt_captcha_hub_mcaptcha_instance( $settings );
    if ( $instance === '' ) {
        return array( 'ok' => false, 'status' => 0, 'body' => '', 'error' => 'missing_instance' );
    }
    return nt_captcha_hub_http_post(
        $instance . '/api/v1/pow/siteverify',
        array(
            'token'  => $token,
            'key'    => $settings['site_key'],
            'secret' => $settings['secret'],
        ),
        array(),
        true
    );
}

function nt_captcha_hub_mcaptcha_verify( $token, $surface, array $settings ) {
    if ( !nt_captcha_hub_token_ok( $token, 4096 ) ) {
        return false;
    }
    $response = nt_captcha_hub_mcaptcha_siteverify( $token, $settings );
    if ( empty( $response['ok'] ) ) {
        return false;
    }
    $answer = nt_captcha_hub_json_body( $response );
    return is_array( $answer ) && ( $answer['valid'] ?? false ) === true;
}

function nt_captcha_hub_mcaptcha_probe( array $settings ) {
    $response = nt_captcha_hub_mcaptcha_siteverify( 'nt-captcha-hub-dummy-token', $settings );
    $answer   = nt_captcha_hub_json_body( $response );
    if ( (int) $response['status'] === 401 || (int) $response['status'] === 403 ) {
        return array( 'ok' => false, 'message' => 'mCaptcha rejected the stored secret.' );
    }
    if ( is_array( $answer ) && array_key_exists( 'valid', $answer ) && $answer['valid'] === false ) {
        return array( 'ok' => true, 'message' => 'mCaptcha accepted the stored secret. A real widget token is still required on forms.' );
    }
    if ( empty( $answer ) ) {
        return array( 'ok' => false, 'message' => 'Could not reach the mCaptcha verify endpoint.' );
    }
    return array( 'ok' => false, 'message' => 'mCaptcha test did not return the expected dummy-token result.' );
}

function nt_captcha_hub_mcaptcha_widget( array $settings, $surface ) {
    $instance = nt_captcha_hub_mcaptcha_instance( $settings );
    $widget   = $instance . '/widget/?sitekey=' . rawurlencode( $settings['site_key'] );
    $id       = 'nt-captcha-hub-mcaptcha-' . preg_replace( '/[^a-z0-9_-]/i', '', (string) $surface );
    return '<div class="nt-captcha-hub-widget nt-captcha-hub-mcaptcha" id="' . yourls_esc_attr( $id ) . '" data-widget="' . yourls_esc_attr( $widget ) . '">'
        . '<input type="hidden" name="mcaptcha__token" value="">'
        . '</div>';
}

function nt_captcha_hub_mcaptcha_scripts( array $settings = null ) {
    $asset = yourls_plugin_url( dirname( __DIR__ ) ) . '/assets/hub-mcaptcha.js?v=' . rawurlencode( NT_CAPTCHA_HUB_VERSION );
    return '<script src="' . yourls_esc_attr( $asset ) . '" defer data-nt-captcha-provider="mcaptcha"></script>';
}
