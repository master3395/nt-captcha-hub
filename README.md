# Captcha Hub

YOURLS plugin that protects admin login, public shorten, and upload with an ordered list of captcha providers.

## Supported providers

- Cloudflare Turnstile
- Google reCAPTCHA v2 checkbox
- Google reCAPTCHA v3
- hCaptcha
- Friendly Captcha v2
- mCaptcha (requires a self-hosted or public instance URL)

## Install

1. Copy this folder to `user/plugins/nt-captcha-hub`.
2. Activate **Captcha Hub** in the YOURLS admin.
3. Open **Captcha Hub** in the plugin admin menu.
4. Drag providers into fallback order, enable the ones you want, use **Info** for origin and key links, and use **Edit** to save keys for each provider.

Secrets are stored in the YOURLS options table. The settings page only shows a masked secret.

## Fallback

- Enabled providers are tried in the saved order.
- A provider without a site key or secret is skipped.
- The browser loads the first usable widget. If that script or widget fails to load, the next usable provider is tried.
- The form posts which provider was shown, and the server verifies with that provider.
- If every configured provider fails to load, submit is blocked.
- Server-side verification fails closed on a missing token, HTTP error, or unsuccessful provider response.

## Notes

- Keep the previous captcha plugin active until Captcha Hub is configured with the same provider the site already uses.
- Turnstile, Friendly Captcha, reCAPTCHA, and mCaptcha stay unused until their keys are saved.
- With only hCaptcha keys configured, live forms stay on hCaptcha.
- Dates belong in each provider Info view as Released and Latest updated. The compact settings list does not show dates.
- Each settings row shows a stored pricing label such as Free tier, Free and paid, or Self-hosted. Info repeats that label, lists the official tiers, and links to the official pricing page.
- A free tier does not mean stronger protection.
- Dates and pricing labels are stored in the plugin and are not fetched live. Unknown is used only when a date cannot be verified.
- A newer date does not automatically mean stronger protection. Current protection depends on the provider, keys, and server-side verification.
- A free tier does not mean the provider is free for every usage level. Check the official pricing page before relying on it.

## Release date sources

These dates are stored in `includes/provider-info.php`.

- Cloudflare Turnstile: Released 2022-09-28, Latest updated 2026-11-13. https://blog.cloudflare.com/turnstile-private-captcha-alternative/ and https://developers.cloudflare.com/turnstile/changelog/
- Google reCAPTCHA v2: Released 2014-12-03, Latest updated 2026-12-16. https://security.googleblog.com/2014/12/are-you-robot-introducing-no-captcha.html and https://cloud.google.com/recaptcha/docs/release-notes
- Google reCAPTCHA v3: Released 2018-10-29, Latest updated 2026-12-16. https://security.googleblog.com/2018/10/introducing-recaptcha-v3-new-way-to.html and https://cloud.google.com/recaptcha/docs/release-notes
- hCaptcha: Released 2018-06-01, Latest updated 2026-12-26. Official announcement https://medium.com/@hCaptcha/announcing-hcaptcha-com-4c5854c5dd5 and GitHub release https://github.com/hCaptcha/hcaptcha-python/releases/tag/1.0.1
- Friendly Captcha: Released 2020, Latest updated 2026-11-11. Official docs say the product launched in 2020; the exact day was not published. This plugin uses Friendly Captcha v2. https://developer.friendlycaptcha.com/blog/archive and https://www.npmjs.com/package/@friendlycaptcha/sdk
- mCaptcha: Released 2021-05-26, Latest updated 2025-10-07. https://mcaptcha.org/blog/say-hello-to-mcaptcha/ and https://github.com/mCaptcha/mCaptcha

## Pricing sources

These labels are stored in `includes/provider-info.php`.

- hCaptcha: Free tier. Basic (Free) is listed at $0 with no trial or end date on the official pricing page. Pro and Enterprise are paid. https://www.hcaptcha.com/pricing
- Cloudflare Turnstile: Free tier. Free plan plus paid Enterprise. The official plans page does not list an end date for Free. https://developers.cloudflare.com/turnstile/plans/
- Google reCAPTCHA v2 and v3: Free tier. Essentials is free up to 10,000 assessments per organization each calendar month; Premium and Enterprise can incur charges. https://cloud.google.com/security/products/recaptcha and https://cloud.google.com/recaptcha/docs/billing-information
- Friendly Captcha: Free and paid. Paid monthly plans with a 30-day trial, plus a free non-commercial low-traffic plan. https://friendlycaptcha.com/
- mCaptcha: Self-hosted. Official site says the software will always be free; this plugin uses your own instance. https://mcaptcha.org/
