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
- Each settings row shows a stored release date, or Unknown when a full date could not be verified. Dates are not fetched live.
- A newer date does not automatically mean stronger protection. Current protection depends on the provider, keys, and server-side verification.

## Release date sources

These dates are stored in `includes/provider-info.php`.

- Cloudflare Turnstile: 2022-09-28. https://blog.cloudflare.com/turnstile-private-captcha-alternative/
- Google reCAPTCHA v2: 2014-12-03. https://security.googleblog.com/2014/12/are-you-robot-introducing-no-captcha.html
- Google reCAPTCHA v3: 2018-10-29. https://security.googleblog.com/2018/10/introducing-recaptcha-v3-new-way-to.html
- Friendly Captcha: 2024-10-07, Friendly Captcha v2 public launch. https://developer.friendlycaptcha.com/blog/launching-v2
- hCaptcha: Unknown. Official about, blog, and docs pages did not publish a full original release date.
- mCaptcha: Unknown. Official site, docs, and GitHub did not publish a verified original public release date.
