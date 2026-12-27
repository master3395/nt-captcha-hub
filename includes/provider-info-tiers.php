<?php
if ( !defined( 'YOURLS_ABSPATH' ) ) {
    die();
}

/**
 * Static pricing tiers for admin Info. Not fetched on page load.
 *
 * Official sources checked 2026-12-27:
 * - https://www.hcaptcha.com/pricing
 * - https://docs.hcaptcha.com/faq
 * - https://developers.cloudflare.com/turnstile/plans/
 * - https://cloud.google.com/security/products/recaptcha
 * - https://cloud.google.com/recaptcha/docs/billing-information
 * - https://docs.cloud.google.com/recaptcha/docs/compare-tiers
 * - https://friendlycaptcha.com/
 * - https://mcaptcha.org/
 * - https://mcaptcha.org/docs
 */
function nt_captcha_hub_provider_tiers_catalog() {
    $google = array(
        array(
            'name'    => 'Essentials',
            'cost'    => 'Free',
            'meaning' => 'Free up to 10,000 assessments per organization each calendar month, counted across all accounts and sites. After that monthly limit, requests return a quota error until the next calendar month unless billing is enabled. Commitment is none. The official pages do not list an end date for Essentials. Premium is the next tier and requires a Google Cloud billing instrument.',
        ),
        array(
            'name'    => 'Premium',
            'cost'    => 'Paid after the free monthly allowance',
            'meaning' => 'Requires a valid billing instrument. The first 10,000 assessments each calendar month stay free per organization. From 10,001 to 100,000 assessments the official price is an $8.00 flat fee. Above 100,000 assessments the official price is $1.00 per 1,000 assessments. Billing is monthly plus pay as you go. Premium adds features such as account defense. Enterprise is the next tier.',
        ),
        array(
            'name'    => 'Enterprise',
            'cost'    => 'Paid',
            'meaning' => 'The official product page lists a fixed monthly volume commitment at $1 per 1,000 assessments, with a minimum 12-month subscription. The billing page says to contact Sales for an Enterprise subscription and volume discounts. Enterprise adds advanced analytics, custom policies, and dedicated account management.',
        ),
    );

    return array(
        'hcaptcha'     => array(
            array(
                'name'    => 'Basic (Free)',
                'cost'    => 'Free',
                'meaning' => 'The official pricing page lists Basic (Free) at $0 and says hCaptcha Basic is free for websites and applications. The page does not show a trial period or end date for Basic. The 14-day limit applies to the Pro trial, not to Basic. After a Pro trial, the account returns to the Free plan. Official docs say the number of domains is not restricted. The official pricing page does not publish a monthly evaluation limit for Basic. Pro is the next tier and adds 99.9% Passive mode, custom themes, and analytics.',
            ),
            array(
                'name'    => 'Pro',
                'cost'    => 'Paid',
                'meaning' => 'Official price is $139 per month with monthly billing, or $99 per month with annual billing. Includes 100,000 evaluations each month, then $0.99 per additional 1,000. A free 14-day Pro trial is offered. If Pro is not kept, the account returns to the Free plan. Pro adds low-friction 99.9% Passive mode, custom themes, and analytics on top of Basic. Enterprise is the next tier.',
            ),
            array(
                'name'    => 'Enterprise',
                'cost'    => 'Paid',
                'meaning' => 'Custom pricing. The official page says Talk to Sales and does not publish a list price. Enterprise adds risk scores, Passive No-CAPTCHA mode, advanced reporting, SAML SSO, and enterprise service-level agreements.',
            ),
        ),
        'turnstile'    => array(
            array(
                'name'    => 'Free',
                'cost'    => 'Free',
                'meaning' => 'The official plans page lists the Free plan as Free. It is meant for personal sites, small to medium businesses, development, and most production applications. Limits include up to 20 widgets per account, 10 hostnames per widget, unlimited challenges, and 7 days of analytics lookback. The official plans page does not list an end date for the Free plan. Enterprise is the next plan.',
            ),
            array(
                'name'    => 'Enterprise',
                'cost'    => 'Paid',
                'meaning' => 'The official plans page lists Enterprise pricing as Contact Sales and does not publish a list price. Enterprise includes unlimited widgets, up to 200 hostnames per widget, 30 days of analytics lookback, Turnstile in China, any-hostname widgets, ephemeral IDs, and the option to remove Cloudflare branding.',
            ),
        ),
        'recaptcha_v2' => $google,
        'recaptcha_v3' => $google,
        'friendly'     => array(
            array(
                'name'    => 'Free non-commercial',
                'cost'    => 'Free',
                'meaning' => 'The official homepage offers a free CAPTCHA for non-commercial websites with low traffic: 1 protected domain and up to 1,000 requests per month. The page does not list an end date for this free plan. Commercial sites use the paid plans instead. Starter is the first paid plan.',
            ),
            array(
                'name'    => 'Starter',
                'cost'    => 'Paid',
                'meaning' => 'Official price is EUR 9 per month, with a free 30-day trial. After the trial, the paid plan continues unless cancelled. Starter covers 1 protected domain and up to 1,000 requests per month. Growth is the next plan.',
            ),
            array(
                'name'    => 'Growth',
                'cost'    => 'Paid',
                'meaning' => 'Official price is EUR 39 per month, with a free 30-day trial. Growth includes the Starter benefits, up to 5 protected domains, up to 5,000 requests per month, and usage statistics. Advanced is the next plan.',
            ),
            array(
                'name'    => 'Advanced',
                'cost'    => 'Paid',
                'meaning' => 'Official price is EUR 200 per month, with a free 30-day trial. Advanced includes the Growth benefits, up to 50 protected domains, up to 50,000 requests per month, automatic risk detection, dedicated data centers, 99.9% guaranteed uptime, user management, and online support. Enterprise is the next plan.',
            ),
            array(
                'name'    => 'Enterprise',
                'cost'    => 'Paid',
                'meaning' => 'Custom pricing. The official page says Custom, Get in touch, and Contact us, and does not publish a list price. Enterprise includes unlimited protected domains, unlimited requests per month, professional analytics, single sign-on, and a self-hosted endpoint option.',
            ),
        ),
        'mcaptcha'     => array(
            array(
                'name'    => 'Self-hosted software',
                'cost'    => 'Free software',
                'meaning' => 'The official homepage says mCaptcha is libre software and that mCaptcha will always be free. Official docs describe deploying your own instance, including bare metal, Docker, and Ansible. The official site does not publish a paid hosted plan, a usage quota, or a next paid license tier. Hosting cost is not listed because it depends on where you run the instance.',
            ),
        ),
    );
}

function nt_captcha_hub_provider_tiers( $id ) {
    $catalog = nt_captcha_hub_provider_tiers_catalog();
    $id      = (string) $id;
    return isset( $catalog[ $id ] ) && is_array( $catalog[ $id ] ) ? $catalog[ $id ] : array();
}
