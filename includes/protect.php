<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_boot() {
    if ( nt_captcha_hub_is_public_home() ) {
        nt_captcha_hub_handle_public_posts();
        ob_start();
        $GLOBALS['nt_captcha_hub_ob_level'] = ob_get_level();
        register_shutdown_function( 'nt_captcha_hub_flush_home' );
    }
}

function nt_captcha_hub_is_public_home() {
    if ( defined( 'YOURLS_ADMIN' ) && YOURLS_ADMIN ) {
        return false;
    }
    $script = isset( $_SERVER['SCRIPT_NAME'] ) ? (string) $_SERVER['SCRIPT_NAME'] : '';
    $uri    = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
    $path   = (string) parse_url( $uri, PHP_URL_PATH );
    if ( $path === '' ) {
        $path = '/';
    }
    if ( nt_captcha_hub_str_contains( $script, '/admin/' ) ) {
        return false;
    }
    return $path === '/' || $path === '/index.php' || substr( $script, -10 ) === '/index.php';
}

function nt_captcha_hub_legacy_covers( $surface ) {
    if ( $surface === 'admin' || $surface === 'login' ) {
        return function_exists( 'yourls_is_active_plugin' ) && yourls_is_active_plugin( 'yourls-hcaptcha-master/plugin.php' );
    }
    if ( $surface === 'shorten' && function_exists( 'sleekier_options' ) ) {
        $options = sleekier_options();
        $captcha = isset( $options['captcha'] ) ? (string) $options['captcha'] : 'none';
        return $captcha !== '' && $captcha !== 'none';
    }
    return false;
}

function nt_captcha_hub_should_protect( $surface ) {
    if ( !nt_captcha_hub_surface_enabled( $surface ) ) {
        return false;
    }
    if ( nt_captcha_hub_legacy_covers( $surface ) ) {
        return false;
    }
    return nt_captcha_hub_provider_ready();
}

function nt_captcha_hub_handle_public_posts() {
    if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' ) {
        return;
    }
    $is_upload = ( ( $_POST['frontend_upload'] ?? '' ) === '1' );
    if ( $is_upload ) {
        nt_captcha_hub_guard_upload_post();
        return;
    }
    if ( isset( $_POST['url'] ) ) {
        nt_captcha_hub_guard_shorten_post();
    }
}

function nt_captcha_hub_current_token() {
    $settings = nt_captcha_hub_settings();
    $provider = nt_captcha_hub_provider( $settings['provider'] );
    if ( $provider === null ) {
        return '';
    }
    return nt_captcha_hub_read_token( $provider );
}

function nt_captcha_hub_guard_shorten_post() {
    if ( !nt_captcha_hub_surface_enabled( 'shorten' ) ) {
        return;
    }
    if ( nt_captcha_hub_legacy_covers( 'shorten' ) ) {
        return;
    }
    if ( !nt_captcha_hub_provider_ready() ) {
        yourls_die( 'Captcha Hub is enabled for public shorten, but the selected provider is not fully configured.', 'Captcha required', 403 );
    }
    $token = nt_captcha_hub_current_token();
    if ( !nt_captcha_hub_verify_token( $token, 'shorten' ) ) {
        yourls_die( 'The captcha check did not succeed. Please go back and try again.', 'Captcha required', 403 );
    }
}

function nt_captcha_hub_guard_upload_post() {
    if ( !nt_captcha_hub_surface_enabled( 'upload' ) ) {
        return;
    }
    if ( !nt_captcha_hub_provider_ready() ) {
        $_POST['frontend_upload'] = '0';
        $GLOBALS['nt_captcha_hub_upload_error'] = 'Captcha Hub is enabled for upload, but the selected provider is not fully configured.';
        return;
    }
    $token = nt_captcha_hub_current_token();
    if ( !nt_captcha_hub_verify_token( $token, 'upload' ) ) {
        $_POST['frontend_upload'] = '0';
        $GLOBALS['nt_captcha_hub_upload_error'] = 'The captcha check did not succeed. Please try the upload again.';
    }
}

function nt_captcha_hub_verify_admin_login() {
    if ( !nt_captcha_hub_surface_enabled( 'admin' ) ) {
        return;
    }
    if ( nt_captcha_hub_legacy_covers( 'admin' ) ) {
        return;
    }
    if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' ) {
        return;
    }
    if ( !isset( $_POST['username'], $_POST['password'] ) ) {
        return;
    }
    if ( !nt_captcha_hub_provider_ready() ) {
        yourls_do_action( 'login_failed' );
        yourls_login_screen( 'Captcha Hub is enabled for admin login, but the selected provider is not fully configured.' );
        exit;
    }
    $token = nt_captcha_hub_current_token();
    if ( !nt_captcha_hub_verify_token( $token, 'admin' ) ) {
        yourls_do_action( 'login_failed' );
        yourls_login_screen( 'Please complete the captcha challenge before logging in.' );
        exit;
    }
}

function nt_captcha_hub_flush_home() {
    if ( empty( $GLOBALS['nt_captcha_hub_ob_level'] ) ) {
        return;
    }
    $level = (int) $GLOBALS['nt_captcha_hub_ob_level'];
    $GLOBALS['nt_captcha_hub_ob_level'] = 0;
    if ( ob_get_level() < $level ) {
        return;
    }
    while ( ob_get_level() > $level ) {
        ob_end_flush();
    }
    $html = ob_get_clean();
    if ( !is_string( $html ) ) {
        $html = '';
    }
    echo nt_captcha_hub_inject_home( $html );
}
