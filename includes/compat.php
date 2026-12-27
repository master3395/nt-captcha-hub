<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

if ( !function_exists( 'nt_captcha_hub_str_contains' ) ) {
    function nt_captcha_hub_str_contains( $haystack, $needle ) {
        if ( function_exists( 'str_contains' ) ) {
            return str_contains( (string) $haystack, (string) $needle );
        }
        return $needle === '' || strpos( (string) $haystack, (string) $needle ) !== false;
    }
}

if ( !function_exists( 'nt_captcha_hub_str_starts_with' ) ) {
    function nt_captcha_hub_str_starts_with( $haystack, $needle ) {
        if ( function_exists( 'str_starts_with' ) ) {
            return str_starts_with( (string) $haystack, (string) $needle );
        }
        $needle = (string) $needle;
        return $needle === '' || strncmp( (string) $haystack, $needle, strlen( $needle ) ) === 0;
    }
}
