<?php
/*
Plugin Name: Captcha Hub
Plugin URI: https://github.com/master3395/nt-captcha-hub
Description: One captcha plugin for YOURLS. Keep an ordered provider list, fall back if a widget fails to load, and protect admin login, public shorten, and upload.
Version: 1.2.3
Author: master3395
Author URI: https://github.com/master3395
*/

if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

define( 'NT_CAPTCHA_HUB_VERSION', '1.2.3' );
define( 'NT_CAPTCHA_HUB_OPTION', 'nt_captcha_hub' );

require_once __DIR__ . '/includes/compat.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/http.php';
require_once __DIR__ . '/includes/providers.php';
require_once __DIR__ . '/includes/provider-turnstile.php';
require_once __DIR__ . '/includes/provider-hcaptcha.php';
require_once __DIR__ . '/includes/provider-recaptcha.php';
require_once __DIR__ . '/includes/provider-friendly.php';
require_once __DIR__ . '/includes/provider-mcaptcha.php';
require_once __DIR__ . '/includes/provider-info-tiers.php';
require_once __DIR__ . '/includes/provider-info.php';
require_once __DIR__ . '/includes/failover.php';
require_once __DIR__ . '/includes/render.php';
require_once __DIR__ . '/includes/protect.php';
require_once __DIR__ . '/includes/admin-save.php';
require_once __DIR__ . '/includes/admin.php';

yourls_add_action( 'plugins_loaded', 'nt_captcha_hub_boot', 20 );
yourls_add_action( 'login_form_bottom', 'nt_captcha_hub_login_widget' );
yourls_add_action( 'pre_login_username_password', 'nt_captcha_hub_verify_admin_login' );
