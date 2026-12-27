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
    if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) === 'POST' && isset( $_POST['nt_captcha_hub_save_provider'] ) ) {
        $notice = nt_captcha_hub_admin_save_provider();
    } elseif ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) === 'POST' && isset( $_POST['nt_captcha_hub_save'] ) ) {
        $notice = nt_captcha_hub_admin_save();
    } elseif ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) === 'POST' && isset( $_POST['nt_captcha_hub_test'] ) ) {
        $notice = nt_captcha_hub_admin_test();
    }

    $settings  = nt_captcha_hub_settings();
    $providers = nt_captcha_hub_providers();
    $nonce     = yourls_create_nonce( 'nt_captcha_hub' );
    $usable    = nt_captcha_hub_usable_provider_ids( $settings );
    $first     = !empty( $usable ) ? $usable[0] : '';

    echo '<link rel="stylesheet" href="' . yourls_esc_attr( nt_captcha_hub_asset( 'hub.css' ) ) . '">';
    echo '<div class="wrap" id="nt-captcha-hub-admin">';
    echo '<h2>Captcha Hub</h2>';
    echo '<p>Drag providers to set fallback order. Edit a row to change that provider only. Each row shows whether the provider is free, paid, or self-hosted. Info shows origin, docs, where to get keys, Released, Latest updated, pricing, and the official tiers. If a widget fails to load, Captcha Hub tries the next enabled provider that has keys.</p>';
    echo '<p>' . yourls_esc_html( nt_captcha_hub_protection_note() ) . ' A newer release date does not by itself mean stronger protection.</p>';
    if ( $notice !== '' ) {
        echo $notice;
    }
    if ( $first !== '' ) {
        echo '<p>First usable provider: <strong>' . yourls_esc_html( $providers[ $first ]['label'] ?? $first ) . '</strong>. Unconfigured providers are skipped.</p>';
    } else {
        echo '<p>No enabled provider has keys yet, so protected forms fail closed.</p>';
    }

    echo '<form method="post" action="" id="nt-captcha-hub-form">';
    echo '<input type="hidden" name="nonce" value="' . yourls_esc_attr( $nonce ) . '">';
    echo '<input type="hidden" name="provider_order" id="nt-provider-order" value="' . yourls_esc_attr( implode( ',', $settings['provider_order'] ) ) . '">';

    echo '<ul id="nt-hub-provider-list" class="nt-hub-provider-list">';
    foreach ( $settings['provider_order'] as $id ) {
        if ( !isset( $providers[ $id ] ) ) {
            continue;
        }
        $configured = nt_captcha_hub_provider_configured( $id, $settings );
        $enabled    = nt_captcha_hub_provider_enabled( $id, $settings );
        echo '<li class="nt-hub-row" draggable="true" data-id="' . yourls_esc_attr( $id ) . '">';
        echo '<span class="nt-hub-drag" title="Drag to reorder" aria-hidden="true">&#9776;</span>';
        echo '<strong class="nt-hub-name">' . yourls_esc_html( $providers[ $id ]['label'] ) . '</strong>';
        echo '<span class="nt-hub-pricing">' . yourls_esc_html( nt_captcha_hub_provider_pricing_label( $id ) ) . '</span>';
        echo '<label class="nt-hub-enabled"><input type="checkbox" name="enabled[' . yourls_esc_attr( $id ) . ']" value="1"' . ( $enabled ? ' checked' : '' ) . '> Enabled</label>';
        echo '<span class="nt-hub-keys' . ( $configured ? ' is-ready' : '' ) . '">' . ( $configured ? 'Keys configured' : 'Keys missing' ) . '</span>';
        echo '<span class="nt-hub-moves">';
        echo '<button type="button" class="nt-hub-up" aria-label="Move up">Up</button> ';
        echo '<button type="button" class="nt-hub-down" aria-label="Move down">Down</button>';
        echo '</span>';
        echo '<span class="nt-hub-row-actions">';
        echo '<button type="button" class="nt-hub-info" data-provider="' . yourls_esc_attr( $id ) . '">Info</button>';
        echo '<button type="button" class="nt-hub-edit" data-provider="' . yourls_esc_attr( $id ) . '">Edit</button>';
        echo '</span>';
        echo '</li>';
    }
    echo '</ul>';

    echo '<p><label><input type="checkbox" name="protect_admin" value="1"' . ( $settings['protect_admin'] === '1' ? ' checked' : '' ) . '> Protect admin login</label><br>';
    echo '<label><input type="checkbox" name="protect_shorten" value="1"' . ( $settings['protect_shorten'] === '1' ? ' checked' : '' ) . '> Protect public shorten</label><br>';
    echo '<label><input type="checkbox" name="protect_upload" value="1"' . ( $settings['protect_upload'] === '1' ? ' checked' : '' ) . '> Protect upload</label></p>';

    echo '<p><button type="submit" name="nt_captcha_hub_save" value="1">Save order and protection</button></p>';

    foreach ( $settings['provider_order'] as $id ) {
        if ( !isset( $providers[ $id ] ) ) {
            continue;
        }
        nt_captcha_hub_admin_modal( $id, $providers[ $id ], $settings );
    }

    echo '</form>';
    foreach ( $settings['provider_order'] as $id ) {
        if ( !isset( $providers[ $id ] ) ) {
            continue;
        }
        nt_captcha_hub_admin_info_modal( $id, $providers[ $id ] );
    }
    echo '<p>Only providers with keys can be used. The first usable provider in the saved order is shown first. Other keyed providers can be used if that widget fails to load.</p>';
    echo '</div>';
    echo '<script src="' . yourls_esc_attr( nt_captcha_hub_asset( 'hub-admin.js' ) ) . '" defer></script>';
}

function nt_captcha_hub_admin_info_modal( $id, array $provider ) {
    $info = nt_captcha_hub_provider_info( $id );
    if ( !is_array( $info ) ) {
        return;
    }
    echo '<div class="nt-hub-modal nt-hub-info-modal" id="nt-hub-info-' . yourls_esc_attr( $id ) . '" hidden data-provider="' . yourls_esc_attr( $id ) . '">';
    echo '<div class="nt-hub-modal-backdrop" data-info-close="1"></div>';
    echo '<div class="nt-hub-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="nt-hub-info-title-' . yourls_esc_attr( $id ) . '">';
    echo '<h3 id="nt-hub-info-title-' . yourls_esc_attr( $id ) . '">' . yourls_esc_html( $provider['label'] ) . '</h3>';
    echo '<p>' . yourls_esc_html( $info['summary'] ) . '</p>';
    echo '<p><strong>Origin:</strong> ' . yourls_esc_html( $info['origin'] ) . '</p>';
    echo '<p><strong>Released:</strong> ' . yourls_esc_html( nt_captcha_hub_provider_release_label( $id ) ) . '</p>';
    if ( !empty( $info['released_note'] ) ) {
        echo '<p>' . yourls_esc_html( $info['released_note'] ) . '</p>';
    }
    echo '<p><strong>Latest updated:</strong> ' . yourls_esc_html( nt_captcha_hub_provider_updated_label( $id ) ) . '</p>';
    if ( !empty( $info['updated_note'] ) ) {
        echo '<p>' . yourls_esc_html( $info['updated_note'] ) . '</p>';
    }
    echo '<p><strong>Pricing:</strong> ' . yourls_esc_html( nt_captcha_hub_provider_pricing_label( $id ) ) . '</p>';
    if ( !empty( $info['pricing_note'] ) ) {
        echo '<p>' . yourls_esc_html( $info['pricing_note'] ) . '</p>';
    }
    $tiers = isset( $info['tiers'] ) && is_array( $info['tiers'] ) ? $info['tiers'] : array();
    if ( !empty( $tiers ) ) {
        echo '<p><strong>Tiers:</strong></p>';
        echo '<ul class="nt-hub-info-tiers">';
        foreach ( $tiers as $tier ) {
            if ( !is_array( $tier ) ) {
                continue;
            }
            $name    = isset( $tier['name'] ) ? trim( (string) $tier['name'] ) : '';
            $cost    = isset( $tier['cost'] ) ? trim( (string) $tier['cost'] ) : '';
            $meaning = isset( $tier['meaning'] ) ? trim( (string) $tier['meaning'] ) : '';
            if ( $name === '' || $cost === '' || $meaning === '' ) {
                continue;
            }
            echo '<li><strong>' . yourls_esc_html( $name ) . ':</strong> ' . yourls_esc_html( $cost ) . '. ' . yourls_esc_html( $meaning ) . '</li>';
        }
        echo '</ul>';
        echo '<p>A free tier does not mean stronger protection. Current protection still depends on the provider, keys, and server-side verification.</p>';
    }
    echo '<p>' . yourls_esc_html( nt_captcha_hub_protection_note() ) . '</p>';
    echo '<p>' . yourls_esc_html( $info['keys_help'] ) . '</p>';
    echo '<ul class="nt-hub-info-links">';
    foreach ( (array) $info['links'] as $link ) {
        $label = isset( $link['label'] ) ? (string) $link['label'] : '';
        $url   = isset( $link['url'] ) ? (string) $link['url'] : '';
        if ( $label === '' || $url === '' || !nt_captcha_hub_str_starts_with( $url, 'https://' ) ) {
            continue;
        }
        echo '<li><a href="' . yourls_esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . yourls_esc_html( $label ) . '</a></li>';
    }
    echo '</ul>';
    echo '<p class="nt-hub-modal-actions"><button type="button" class="nt-hub-info-close" data-info-close="1">Close</button></p>';
    echo '</div></div>';
}

function nt_captcha_hub_admin_modal( $id, array $provider, array $settings ) {
    $overlay = nt_captcha_hub_settings_for_provider( $id, $settings );
    $masked  = nt_captcha_hub_mask_secret( $overlay['secret'] );
    echo '<div class="nt-hub-modal" id="nt-hub-modal-' . yourls_esc_attr( $id ) . '" hidden data-provider="' . yourls_esc_attr( $id ) . '">';
    echo '<div class="nt-hub-modal-backdrop" data-close="1"></div>';
    echo '<div class="nt-hub-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="nt-hub-modal-title-' . yourls_esc_attr( $id ) . '">';
    echo '<h3 id="nt-hub-modal-title-' . yourls_esc_attr( $id ) . '">Edit ' . yourls_esc_html( $provider['label'] ) . '</h3>';
    echo '<p><label>Site key<br><input type="text" class="nt-hub-modal-field" data-field="site_key" value="' . yourls_esc_attr( $overlay['site_key'] ) . '" size="48" autocomplete="off" disabled></label></p>';
    echo '<p><label>Secret key<br><input type="password" class="nt-hub-modal-field" data-field="secret" value="" size="48" autocomplete="new-password" placeholder="' . yourls_esc_attr( $masked !== '' ? $masked : 'Paste a new secret' ) . '" disabled></label>';
    echo '<br><small>Leave blank to keep the stored secret. Current value: ' . yourls_esc_html( $masked !== '' ? $masked : 'not set' ) . '</small></p>';

    if ( $id === 'turnstile' ) {
        echo '<p><label>Turnstile hostnames<br><input type="text" class="nt-hub-modal-field" data-field="turnstile_hosts" value="' . yourls_esc_attr( $settings['turnstile_hosts'] ) . '" size="48" disabled></label>';
        echo '<br><small>Comma-separated production hostnames. localhost is ignored.</small></p>';
    }
    if ( $id === 'recaptcha_v3' ) {
        echo '<p><label>reCAPTCHA v3 minimum score<br><input type="text" class="nt-hub-modal-field" data-field="recaptcha_v3_score" value="' . yourls_esc_attr( $settings['recaptcha_v3_score'] ) . '" size="6" disabled></label></p>';
    }
    if ( $id === 'friendly' ) {
        echo '<p><label>Friendly Captcha endpoint<br><select class="nt-hub-modal-field" data-field="friendly_endpoint" disabled>';
        echo '<option value="global"' . ( $settings['friendly_endpoint'] === 'global' ? ' selected' : '' ) . '>Global</option>';
        echo '<option value="eu"' . ( $settings['friendly_endpoint'] === 'eu' ? ' selected' : '' ) . '>EU</option>';
        echo '</select></label></p>';
    }
    if ( $id === 'mcaptcha' ) {
        echo '<p><label>mCaptcha instance URL<br><input type="url" class="nt-hub-modal-field" data-field="mcaptcha_instance" value="' . yourls_esc_attr( $settings['mcaptcha_instance'] ) . '" size="48" placeholder="https://mcaptcha.example" disabled></label></p>';
    }

    echo '<p class="nt-hub-modal-actions">';
    echo '<button type="submit" class="nt-hub-modal-save" name="nt_captcha_hub_save_provider" value="' . yourls_esc_attr( $id ) . '" disabled>Save</button> ';
    echo '<button type="submit" class="nt-hub-modal-test" name="nt_captcha_hub_test" value="1" disabled>Test stored secret</button> ';
    echo '<button type="button" class="nt-hub-modal-cancel" data-close="1">Cancel</button>';
    echo '</p></div></div>';
}
