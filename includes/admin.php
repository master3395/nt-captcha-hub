<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

yourls_add_action( 'plugins_loaded', 'nt_captcha_hub_register_page' );

function nt_captcha_hub_register_page() {
    yourls_register_plugin_page( 'nt_captcha_hub', 'Captcha Hub', 'nt_captcha_hub_admin_page' );
}

function nt_captcha_hub_admin_page() {
    if ( !yourls_is_private() || !defined( 'YOURLS_USER' ) || (string) YOURLS_USER === '' ) {
        yourls_die( 'You must be logged in as an admin to change captcha settings.', 'Error', 403 );
    }

    $notice = '';
    if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) === 'POST' && isset( $_POST['nt_captcha_hub_save'] ) ) {
        $notice = nt_captcha_hub_admin_save();
    } elseif ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) === 'POST' && isset( $_POST['nt_captcha_hub_test'] ) ) {
        $notice = nt_captcha_hub_admin_test();
    }

    $settings  = nt_captcha_hub_settings();
    $providers = nt_captcha_hub_providers();
    $nonce     = yourls_create_nonce( 'nt_captcha_hub' );
    $masked    = nt_captcha_hub_mask_secret( $settings['secret'] );
    $ready     = nt_captcha_hub_provider_ready( $settings );

    echo '<div class="wrap" id="nt-captcha-hub-admin">';
    echo '<h2>Captcha Hub</h2>';
    echo '<p>Choose one captcha provider for admin login, public shorten, and upload. Secrets stay on the server and are never shown in full.</p>';
    if ( $notice !== '' ) {
        echo $notice;
    }
    echo '<p>Current provider: <strong>' . yourls_esc_html( $providers[ $settings['provider'] ]['label'] ?? $settings['provider'] ) . '</strong>. ';
    echo $ready ? 'Provider keys are configured.' : 'Provider keys are incomplete, so protected forms fail closed after legacy captcha is turned off.';
    echo '</p>';

    echo '<form method="post" action="">';
    echo '<input type="hidden" name="nonce" value="' . yourls_esc_attr( $nonce ) . '">';
    echo '<p><label for="nt-provider">Provider</label><br><select id="nt-provider" name="provider">';
    foreach ( $providers as $id => $provider ) {
        $sel = $settings['provider'] === $id ? ' selected' : '';
        echo '<option value="' . yourls_esc_attr( $id ) . '"' . $sel . '>' . yourls_esc_html( $provider['label'] ) . '</option>';
    }
    echo '</select></p>';

    echo '<p><label for="nt-site-key">Site key</label><br>';
    echo '<input type="text" id="nt-site-key" name="site_key" value="' . yourls_esc_attr( $settings['site_key'] ) . '" size="60" autocomplete="off"></p>';

    echo '<p><label for="nt-secret">Secret key</label><br>';
    echo '<input type="password" id="nt-secret" name="secret" value="" size="60" autocomplete="new-password" placeholder="' . yourls_esc_attr( $masked !== '' ? $masked : 'Paste a new secret' ) . '">';
    echo '<br><small>Leave blank to keep the stored secret. Current value: ' . yourls_esc_html( $masked !== '' ? $masked : 'not set' ) . '</small></p>';

    echo '<p><label><input type="checkbox" name="protect_admin" value="1"' . ( $settings['protect_admin'] === '1' ? ' checked' : '' ) . '> Protect admin login</label><br>';
    echo '<label><input type="checkbox" name="protect_shorten" value="1"' . ( $settings['protect_shorten'] === '1' ? ' checked' : '' ) . '> Protect public shorten</label><br>';
    echo '<label><input type="checkbox" name="protect_upload" value="1"' . ( $settings['protect_upload'] === '1' ? ' checked' : '' ) . '> Protect upload and shorten</label></p>';

    echo '<p><label for="nt-v3-score">reCAPTCHA v3 minimum score</label><br>';
    echo '<input type="text" id="nt-v3-score" name="recaptcha_v3_score" value="' . yourls_esc_attr( $settings['recaptcha_v3_score'] ) . '" size="6"></p>';

    echo '<p><label for="nt-frc">Friendly Captcha endpoint</label><br><select id="nt-frc" name="friendly_endpoint">';
    echo '<option value="global"' . ( $settings['friendly_endpoint'] === 'global' ? ' selected' : '' ) . '>Global</option>';
    echo '<option value="eu"' . ( $settings['friendly_endpoint'] === 'eu' ? ' selected' : '' ) . '>EU</option>';
    echo '</select></p>';

    echo '<p><label for="nt-mcaptcha">mCaptcha instance URL</label><br>';
    echo '<input type="url" id="nt-mcaptcha" name="mcaptcha_instance" value="' . yourls_esc_attr( $settings['mcaptcha_instance'] ) . '" size="60" placeholder="https://mcaptcha.example"></p>';

    echo '<p><label for="nt-hosts">Turnstile hostnames</label><br>';
    echo '<input type="text" id="nt-hosts" name="turnstile_hosts" value="' . yourls_esc_attr( $settings['turnstile_hosts'] ) . '" size="60">';
    echo '<br><small>Comma-separated production hostnames. localhost is ignored.</small></p>';

    echo '<p><button type="submit" name="nt_captcha_hub_save" value="1">Save settings</button> ';
    echo '<button type="submit" name="nt_captcha_hub_test" value="1">Test stored secret</button></p>';
    echo '</form>';
    echo '<p>Turnstile, Friendly Captcha, reCAPTCHA, and mCaptcha stay unused until you paste their keys here. The live site stays on hCaptcha until those keys exist.</p>';
    echo '</div>';
}

function nt_captcha_hub_admin_nonce_ok() {
    $nonce = isset( $_POST['nonce'] ) && is_string( $_POST['nonce'] ) ? $_POST['nonce'] : '';
    return hash_equals( yourls_create_nonce( 'nt_captcha_hub' ), $nonce );
}

function nt_captcha_hub_admin_save() {
    if ( !nt_captcha_hub_admin_nonce_ok() ) {
        return yourls_notice_box( 'The settings form expired. Please try again.' );
    }
    $current = nt_captcha_hub_settings();
    $next    = $current;
    $next['provider'] = isset( $_POST['provider'] ) && is_string( $_POST['provider'] ) ? $_POST['provider'] : $current['provider'];
    $next['site_key'] = isset( $_POST['site_key'] ) && is_string( $_POST['site_key'] ) ? trim( $_POST['site_key'] ) : '';
    $posted_secret    = isset( $_POST['secret'] ) && is_string( $_POST['secret'] ) ? trim( $_POST['secret'] ) : '';
    if ( $posted_secret !== '' ) {
        $next['secret'] = $posted_secret;
    }
    $next['protect_admin']      = !empty( $_POST['protect_admin'] ) ? '1' : '0';
    $next['protect_shorten']    = !empty( $_POST['protect_shorten'] ) ? '1' : '0';
    $next['protect_upload']     = !empty( $_POST['protect_upload'] ) ? '1' : '0';
    $next['recaptcha_v3_score'] = isset( $_POST['recaptcha_v3_score'] ) && is_string( $_POST['recaptcha_v3_score'] ) ? $_POST['recaptcha_v3_score'] : '0.5';
    $next['friendly_endpoint']  = isset( $_POST['friendly_endpoint'] ) && is_string( $_POST['friendly_endpoint'] ) ? $_POST['friendly_endpoint'] : 'global';
    $next['mcaptcha_instance']  = isset( $_POST['mcaptcha_instance'] ) && is_string( $_POST['mcaptcha_instance'] ) ? $_POST['mcaptcha_instance'] : '';
    $next['turnstile_hosts']    = isset( $_POST['turnstile_hosts'] ) && is_string( $_POST['turnstile_hosts'] ) ? $_POST['turnstile_hosts'] : $current['turnstile_hosts'];
    $_POST['secret'] = '';
    nt_captcha_hub_save_settings( $next );
    return yourls_notice_box( 'Captcha Hub settings saved.' );
}

function nt_captcha_hub_admin_test() {
    if ( !nt_captcha_hub_admin_nonce_ok() ) {
        return yourls_notice_box( 'The settings form expired. Please try again.' );
    }
    $result = nt_captcha_hub_probe_secret();
    $ok     = !empty( $result['ok'] );
    $msg    = isset( $result['message'] ) ? (string) $result['message'] : 'Test finished.';
    return yourls_notice_box( ( $ok ? 'Test passed. ' : 'Test failed. ' ) . yourls_esc_html( $msg ) );
}
