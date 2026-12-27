<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

function nt_captcha_hub_client_ip() {
    $candidates = array();
    if ( !empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) && is_string( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) {
        $candidates[] = $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    if ( !empty( $_SERVER['REMOTE_ADDR'] ) && is_string( $_SERVER['REMOTE_ADDR'] ) ) {
        $candidates[] = $_SERVER['REMOTE_ADDR'];
    }
    foreach ( $candidates as $ip ) {
        $ip = trim( $ip );
        if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
            return $ip;
        }
    }
    return '';
}

function nt_captcha_hub_http_post( $url, array $fields, array $headers = array(), $json = false ) {
    $url = (string) $url;
    if ( !nt_captcha_hub_str_starts_with( $url, 'https://' ) ) {
        return array( 'ok' => false, 'status' => 0, 'body' => '', 'error' => 'invalid_url' );
    }

    $payload = $json ? json_encode( $fields ) : http_build_query( $fields, '', '&' );
    if ( $payload === false ) {
        return array( 'ok' => false, 'status' => 0, 'body' => '', 'error' => 'encode_failed' );
    }

    $header_lines = $headers;
    if ( $json ) {
        $header_lines[] = 'Content-Type: application/json';
    } else {
        $header_lines[] = 'Content-Type: application/x-www-form-urlencoded';
    }

    if ( function_exists( 'curl_init' ) ) {
        $ch = curl_init( $url );
        if ( $ch === false ) {
            return array( 'ok' => false, 'status' => 0, 'body' => '', 'error' => 'curl_init' );
        }
        curl_setopt( $ch, CURLOPT_POST, true );
        curl_setopt( $ch, CURLOPT_POSTFIELDS, $payload );
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $header_lines );
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch, CURLOPT_CONNECTTIMEOUT, 5 );
        curl_setopt( $ch, CURLOPT_TIMEOUT, 10 );
        curl_setopt( $ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTPS );
        curl_setopt( $ch, CURLOPT_REDIR_PROTOCOLS, CURLPROTO_HTTPS );
        $body   = curl_exec( $ch );
        $status = (int) curl_getinfo( $ch, CURLINFO_HTTP_CODE );
        $err    = curl_error( $ch );
        curl_close( $ch );
        if ( $body === false || $err !== '' ) {
            return array( 'ok' => false, 'status' => $status, 'body' => '', 'error' => 'http_error' );
        }
        return array(
            'ok'     => $status >= 200 && $status < 300,
            'status' => $status,
            'body'   => (string) $body,
            'error'  => '',
        );
    }

    $context = stream_context_create(
        array(
            'http' => array(
                'method'        => 'POST',
                'header'        => implode( "\r\n", $header_lines ),
                'content'       => $payload,
                'timeout'       => 10,
                'ignore_errors' => true,
            ),
        )
    );
    $body = @file_get_contents( $url, false, $context );
    $status = 0;
    if ( isset( $http_response_header[0] ) && preg_match( '/\s(\d{3})\s/', $http_response_header[0], $m ) ) {
        $status = (int) $m[1];
    }
    if ( $body === false ) {
        return array( 'ok' => false, 'status' => $status, 'body' => '', 'error' => 'http_error' );
    }
    return array(
        'ok'     => $status >= 200 && $status < 300,
        'status' => $status,
        'body'   => (string) $body,
        'error'  => '',
    );
}

function nt_captcha_hub_json_body( array $response ) {
    if ( empty( $response['body'] ) || !is_string( $response['body'] ) ) {
        return null;
    }
    $decoded = json_decode( $response['body'], true );
    return is_array( $decoded ) ? $decoded : null;
}

function nt_captcha_hub_token_ok( $token, $max = 4096 ) {
    if ( !is_string( $token ) ) {
        return false;
    }
    $len = strlen( $token );
    return $len > 0 && $len <= (int) $max;
}
