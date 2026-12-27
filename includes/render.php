<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_asset( $file ) {
    return yourls_plugin_url( dirname( __DIR__ ) ) . '/assets/' . $file . '?v=' . rawurlencode( NT_CAPTCHA_HUB_VERSION );
}

function nt_captcha_hub_json_attr( $data ) {
    $json = json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
    if ( !is_string( $json ) ) {
        $json = '[]';
    }
    return yourls_esc_attr( $json );
}

function nt_captcha_hub_widget_html( $surface, array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $chain = nt_captcha_hub_chain_for_surface( $surface, $settings );
    if ( empty( $chain ) ) {
        return '';
    }
    $first  = $chain[0];
    $css    = '<link rel="stylesheet" href="' . yourls_esc_attr( nt_captcha_hub_asset( 'hub.css' ) ) . '">';
    $html   = $css . '<div class="nt-captcha-hub" data-surface="' . yourls_esc_attr( $surface ) . '" data-index="0" data-ready="0" data-blocked="0" data-chain="' . nt_captcha_hub_json_attr( $chain ) . '">';
    $html  .= '<input type="hidden" name="nt_captcha_hub_provider" value="' . yourls_esc_attr( $first['id'] ) . '">';
    $html  .= '<div class="nt-captcha-hub-slot">' . $first['widget'] . '</div>';
    $html  .= '<p class="nt-captcha-hub-fallback-msg" hidden>The captcha challenge could not be loaded. Please refresh the page and try again.</p>';
    $html  .= '</div>';
    return $html;
}

function nt_captcha_hub_scripts_html( array $settings = null ) {
    if ( $settings === null ) {
        $settings = nt_captcha_hub_settings();
    }
    $chain = nt_captcha_hub_chain_for_surface( 'shorten', $settings );
    if ( empty( $chain ) ) {
        return '';
    }
    $scripts  = $chain[0]['scripts'];
    $scripts .= '<script src="' . yourls_esc_attr( nt_captcha_hub_asset( 'hub-failover.js' ) ) . '" defer></script>';
    return $scripts;
}

function nt_captcha_hub_login_widget() {
    if ( !nt_captcha_hub_should_protect( 'admin' ) ) {
        return;
    }
    echo nt_captcha_hub_widget_html( 'admin' );
    echo nt_captcha_hub_scripts_html();
}

function nt_captcha_hub_inject_home( $html ) {
    $html = (string) $html;
    if ( $html === '' ) {
        return $html;
    }
    $settings = nt_captcha_hub_settings();
    $need_scripts = false;

    if ( nt_captcha_hub_should_protect( 'shorten' ) && nt_captcha_hub_str_contains( $html, 'id="shorten"' ) && !nt_captcha_hub_form_has_widget( $html, 'shorten' ) ) {
        $widget = nt_captcha_hub_widget_html( 'shorten', $settings );
        $replaced = preg_replace( '/(<form[^>]*id="shorten"[\s\S]*?)(<\/form>)/i', '$1' . $widget . '$2', $html, 1 );
        if ( is_string( $replaced ) ) {
            $html = $replaced;
            $need_scripts = true;
        }
    }

    if ( nt_captcha_hub_should_protect( 'upload' ) && nt_captcha_hub_str_contains( $html, 'frontend_upload' ) && !nt_captcha_hub_form_has_widget( $html, 'upload' ) ) {
        $widget = nt_captcha_hub_widget_html( 'upload', $settings );
        $replaced = preg_replace( '/(<form[^>]*enctype="multipart\/form-data"[\s\S]*?name="frontend_upload"[\s\S]*?)(<\/form>)/i', '$1' . $widget . '$2', $html, 1 );
        if ( is_string( $replaced ) && $replaced !== $html ) {
            $html = $replaced;
            $need_scripts = true;
        } else {
            $replaced = preg_replace( '/(<section class="nt-upload[\s\S]*?<form[\s\S]*?)(<\/form>)/i', '$1' . $widget . '$2', $html, 1 );
            if ( is_string( $replaced ) ) {
                $html = $replaced;
                $need_scripts = true;
            }
        }
    }

    if ( $need_scripts ) {
        $scripts = nt_captcha_hub_scripts_html( $settings );
        if ( $scripts !== '' && !nt_captcha_hub_str_contains( $html, 'nt-captcha-hub-scripts' ) ) {
            $html = preg_replace( '/<\/body>/i', '<span class="nt-captcha-hub-scripts" hidden></span>' . $scripts . '</body>', $html, 1 ) ?? $html;
        }
    }

    if ( !empty( $GLOBALS['nt_captcha_hub_upload_error'] ) ) {
        $msg = yourls_esc_html( (string) $GLOBALS['nt_captcha_hub_upload_error'] );
        $box = '<div class="nt-err nt-captcha-hub-error">' . $msg . '</div>';
        $html = preg_replace( '/(<section class="nt-upload[^"]*"[^>]*>)/i', '$1' . $box, $html, 1 ) ?? $html;
    }

    return $html;
}

function nt_captcha_hub_form_has_widget( $html, $surface ) {
    if ( $surface === 'shorten' ) {
        if ( preg_match( '/<form[^>]*id="shorten"[\s\S]*?<\/form>/i', $html, $m ) ) {
            return nt_captcha_hub_markup_has_challenge( $m[0] );
        }
        return false;
    }
    if ( preg_match( '/<section class="nt-upload[\s\S]*?<\/section>/i', $html, $m ) ) {
        return nt_captcha_hub_markup_has_challenge( $m[0] );
    }
    return false;
}

function nt_captcha_hub_markup_has_challenge( $markup ) {
    $needles = array( 'h-captcha', 'g-recaptcha', 'cf-turnstile', 'frc-captcha', 'nt-captcha-hub-widget', 'nt-captcha-hub-v3', 'mcaptcha__token', 'nt-captcha-hub' );
    foreach ( $needles as $needle ) {
        if ( nt_captcha_hub_str_contains( $markup, $needle ) ) {
            return true;
        }
    }
    return false;
}
