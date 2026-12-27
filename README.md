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
- Dates are stored in the plugin and are not fetched live. Unknown is used only when a date cannot be verified.
- A newer date does not automatically mean stronger protection. Current protection depends on the provider, keys, and server-side verification.

## Release date sources

These dates are stored in `includes/provider-info.php`.

- Cloudflare Turnstile: Released 2022-09-28, Latest updated 2026-11-13. https://blog.cloudflare.com/turnstile-private-captcha-alternative/ and https://developers.cloudflare.com/turnstile/changelog/
- Google reCAPTCHA v2: Released 2014-12-03, Latest updated 2026-12-16. https://security.googleblog.com/2014/12/are-you-robot-introducing-no-captcha.html and https://cloud.google.com/recaptcha/docs/release-notes
- Google reCAPTCHA v3: Released 2018-10-29, Latest updated 2026-12-16. https://security.googleblog.com/2018/10/introducing-recaptcha-v3-new-way-to.html and https://cloud.google.com/recaptcha/docs/release-notes
- hCaptcha: Released 2018-06-01, Latest updated 2026-12-26. Official announcement https://medium.com/@hCaptcha/announcing-hcaptcha-com-4c5854c5dd5 and GitHub release https://github.com/hCaptcha/hcaptcha-python/releases/tag/1.0.1
- Friendly Captcha: Released 2020, Latest updated 2026-11-11. Official docs say the product launched in 2020; the exact day was not published. This plugin uses Friendly Captcha v2. https://developer.friendlycaptcha.com/blog/archive and https://www.npmjs.com/package/@friendlycaptcha/sdk
- mCaptcha: Released 2021-05-26, Latest updated 2025-10-07. https://mcaptcha.org/blog/say-hello-to-mcaptcha/ and https://github.com/mCaptcha/mCaptcha
