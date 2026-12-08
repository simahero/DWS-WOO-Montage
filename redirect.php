<?php

/**
 * Átirányítási paraméter
 * 
 * Például.: 
 * https://kreativnyomda.hu?vaszonkep=1
 * 
 * vagy 
 * 
 * https://kreativnyomda.hu/vaszonkep
 */

define('DWS_REDIRECT_ENABLED', true);

define('DWS_GET_PARAM', 'vaszonkep');

define('DWS_LINK_A', 'https://kreativnyomda.hu/termek/vaszonkep/');
define('DWS_LINK_B', 'https://kreativnyomda.hu/termek/vaszonkep-masolat/');

define('DWS_COOKIE_NAME', 'dws_redirect_choice');
define('DWS_COOKIE_LIFETIME', 30 * DAY_IN_SECONDS);

function dws_perform_redirect()
{

    if (!DWS_REDIRECT_ENABLED) {
        wp_redirect(DWS_LINK_A);
        exit;
    }

    if (isset($_COOKIE[DWS_COOKIE_NAME])) {
        $choice = sanitize_text_field($_COOKIE[DWS_COOKIE_NAME]);
    } else {
        $choice = (rand(0, 1) === 1) ? 'A' : 'B';

        setcookie(
            DWS_COOKIE_NAME,
            $choice,
            time() + DWS_COOKIE_LIFETIME,
            '/',
            null,
            false,
            true
        );
    }

    wp_redirect($choice === 'A' ? DWS_LINK_A : DWS_LINK_B);
    exit;
}

add_action('init', function () {
    add_rewrite_rule(
        '^' . DWS_GET_PARAM . '/?$',
        'index.php?redirect_ab_split_test=1',
        'top'
    );
});

add_filter('query_vars', function ($vars) {
    $vars[] = 'redirect_ab_split_test';
    return $vars;
});

/**
 * Átirányítás
 * - /vaszonkep/
 * - ?vaszonkep=1
 */
add_action('template_redirect', function () {
    if (get_query_var('redirect_ab_split_test')) {
        dws_perform_redirect();
    }

    if (isset($_GET[DWS_GET_PARAM])) {
        dws_perform_redirect();
    }
});
