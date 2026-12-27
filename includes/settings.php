<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_known_provider_ids() {
    return array( 'turnstile', 'recaptcha_v2', 'recaptcha_v3', 'hcaptcha', 'friendly', 'mcaptcha' );
}

function nt_captcha_hub_default_order() {
    return array( 'hcaptcha', 'turnstile', 'recaptcha_v2', 'recaptcha_v3', 'friendly', 'mcaptcha' );
}

function nt_captcha_hub_empty_keys() {
    $keys = array();
    foreach ( nt_captcha_hub_known_provider_ids() as $id ) {
        $keys[ $id ] = array(
            'site_key' => '',
            'secret'   => '',
        );
    }
    return $keys;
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
        'provider_order'     => nt_captcha_hub_default_order(),
        'provider_enabled'   => array(),
        'keys'               => nt_captcha_hub_empty_keys(),
    );
}

function nt_captcha_hub_sanitize_order( $order ) {
    $known = nt_captcha_hub_known_provider_ids();
    $clean = array();
    if ( is_string( $order ) ) {
        $order = preg_split( '/\s*,\s*/', $order );
    }
    if ( !is_array( $order ) ) {
        $order = array();
    }
    foreach ( $order as $id ) {
        $id = (string) $id;
        if ( in_array( $id, $known, true ) && !in_array( $id, $clean, true ) ) {
            $clean[] = $id;
        }
    }
    foreach ( nt_captcha_hub_default_order() as $id ) {
        if ( !in_array( $id, $clean, true ) ) {
            $clean[] = $id;
        }
    }
    return $clean;
}

function nt_captcha_hub_sanitize_enabled( $enabled ) {
    $clean = array();
    foreach ( nt_captcha_hub_known_provider_ids() as $id ) {
        $on = true;
        if ( is_array( $enabled ) && array_key_exists( $id, $enabled ) ) {
            $val = $enabled[ $id ];
            $on  = ( $val === '1' || $val === 1 || $val === true || $val === 'on' );
        }
        $clean[ $id ] = $on ? '1' : '0';
    }
    return $clean;
}

function nt_captcha_hub_sanitize_keys( $keys, array $legacy ) {
    $clean = nt_captcha_hub_empty_keys();
    if ( is_array( $keys ) ) {
        foreach ( $clean as $id => $pair ) {
            if ( !isset( $keys[ $id ] ) || !is_array( $keys[ $id ] ) ) {
                continue;
            }
            $clean[ $id ]['site_key'] = isset( $keys[ $id ]['site_key'] ) ? trim( (string) $keys[ $id ]['site_key'] ) : '';
            $clean[ $id ]['secret']   = isset( $keys[ $id ]['secret'] ) ? trim( (string) $keys[ $id ]['secret'] ) : '';
        }
    }
    $legacy_provider = isset( $legacy['provider'] ) ? (string) $legacy['provider'] : 'hcaptcha';
    if ( !in_array( $legacy_provider, nt_captcha_hub_known_provider_ids(), true ) ) {
        $legacy_provider = 'hcaptcha';
    }
    $legacy_site   = isset( $legacy['site_key'] ) ? trim( (string) $legacy['site_key'] ) : '';
    $legacy_secret = isset( $legacy['secret'] ) ? trim( (string) $legacy['secret'] ) : '';
    if ( $clean[ $legacy_provider ]['site_key'] === '' && $legacy_site !== '' ) {
        $clean[ $legacy_provider ]['site_key'] = $legacy_site;
    }
    if ( $clean[ $legacy_provider ]['secret'] === '' && $legacy_secret !== '' ) {
        $clean[ $legacy_provider ]['secret'] = $legacy_secret;
    }
    return $clean;
}

function nt_captcha_hub_normalize_settings( array $saved ) {
    $clean = nt_captcha_hub_defaults();
    foreach ( $clean as $key => $default ) {
        if ( !array_key_exists( $key, $saved ) ) {
            continue;
        }
        if ( in_array( $key, array( 'provider_order', 'provider_enabled', 'keys' ), true ) ) {
            $clean[ $key ] = $saved[ $key ];
            continue;
        }
        $clean[ $key ] = is_string( $saved[ $key ] ) ? $saved[ $key ] : ( is_scalar( $saved[ $key ] ) ? (string) $saved[ $key ] : $default );
    }
    $known = nt_captcha_hub_known_provider_ids();
    if ( !in_array( $clean['provider'], $known, true ) ) {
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
    $clean['provider_order']    = nt_captcha_hub_sanitize_order( $clean['provider_order'] );
    $clean['provider_enabled']  = nt_captcha_hub_sanitize_enabled( $clean['provider_enabled'] );
    $clean['keys']              = nt_captcha_hub_sanitize_keys( $clean['keys'], $clean );
    $first                      = nt_captcha_hub_first_usable_id( $clean );
    if ( $first !== '' ) {
        $clean['provider'] = $first;
        $clean['site_key'] = $clean['keys'][ $first ]['site_key'];
        $clean['secret']   = $clean['keys'][ $first ]['secret'];
    }
    return $clean;
}

function nt_captcha_hub_settings() {
    $saved = yourls_get_option( NT_CAPTCHA_HUB_OPTION, array() );
    if ( !is_array( $saved ) ) {
        $saved = array();
    }
    return nt_captcha_hub_normalize_settings( $saved );
}

function nt_captcha_hub_save_settings( array $settings ) {
    $clean = nt_captcha_hub_normalize_settings( $settings );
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

function nt_captcha_hub_settings_for_provider( $id, array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $id = (string) $id;
    $overlay = $settings;
    $overlay['provider'] = $id;
    $overlay['site_key'] = '';
    $overlay['secret']   = '';
    if ( isset( $settings['keys'][ $id ] ) && is_array( $settings['keys'][ $id ] ) ) {
        $overlay['site_key'] = isset( $settings['keys'][ $id ]['site_key'] ) ? (string) $settings['keys'][ $id ]['site_key'] : '';
        $overlay['secret']   = isset( $settings['keys'][ $id ]['secret'] ) ? (string) $settings['keys'][ $id ]['secret'] : '';
    }
    return $overlay;
}

function nt_captcha_hub_provider_enabled( $id, array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $id = (string) $id;
    return isset( $settings['provider_enabled'][ $id ] ) && $settings['provider_enabled'][ $id ] === '1';
}

function nt_captcha_hub_provider_configured( $id, array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $overlay  = nt_captcha_hub_settings_for_provider( $id, $settings );
    $provider = function_exists( 'nt_captcha_hub_provider' ) ? nt_captcha_hub_provider( $id ) : null;
    if ( $provider === null || empty( $provider['ready'] ) ) {
        return $overlay['site_key'] !== '' && $overlay['secret'] !== '';
    }
    return (bool) call_user_func( $provider['ready'], $overlay );
}

function nt_captcha_hub_usable_provider_ids( array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $usable = array();
    foreach ( $settings['provider_order'] as $id ) {
        if ( !nt_captcha_hub_provider_enabled( $id, $settings ) ) {
            continue;
        }
        if ( !nt_captcha_hub_provider_configured( $id, $settings ) ) {
            continue;
        }
        $usable[] = $id;
    }
    return $usable;
}

function nt_captcha_hub_first_usable_id( array $settings ) {
    if ( empty( $settings['provider_order'] ) || !is_array( $settings['provider_order'] ) ) {
        return '';
    }
    if ( empty( $settings['keys'] ) || !is_array( $settings['keys'] ) ) {
        return '';
    }
    foreach ( $settings['provider_order'] as $id ) {
        $enabled = !isset( $settings['provider_enabled'][ $id ] ) || $settings['provider_enabled'][ $id ] === '1';
        if ( !$enabled ) {
            continue;
        }
        $site   = isset( $settings['keys'][ $id ]['site_key'] ) ? (string) $settings['keys'][ $id ]['site_key'] : '';
        $secret = isset( $settings['keys'][ $id ]['secret'] ) ? (string) $settings['keys'][ $id ]['secret'] : '';
        if ( $site === '' || $secret === '' ) {
            continue;
        }
        if ( $id === 'mcaptcha' ) {
            $instance = isset( $settings['mcaptcha_instance'] ) ? (string) $settings['mcaptcha_instance'] : '';
            if ( $instance === '' || !nt_captcha_hub_str_starts_with( $instance, 'https://' ) ) {
                continue;
            }
        }
        return (string) $id;
    }
    return '';
}

function nt_captcha_hub_provider_ready( array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    if ( isset( $settings['provider'] ) && function_exists( 'nt_captcha_hub_provider' ) ) {
        $usable = nt_captcha_hub_usable_provider_ids( $settings );
        if ( !empty( $usable ) ) {
            return true;
        }
        $provider = nt_captcha_hub_provider( $settings['provider'] );
        if ( $provider !== null && !empty( $provider['ready'] ) ) {
            return (bool) call_user_func( $provider['ready'], $settings );
        }
    }
    return nt_captcha_hub_first_usable_id( $settings ) !== '';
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
