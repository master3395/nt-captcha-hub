# Captcha Hub

YOURLS plugin that protects admin login, public shorten, and upload with one selected captcha provider.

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
4. Choose a provider, paste the site key and secret, and save.

Secrets are stored in the YOURLS options table. The settings page only shows a masked secret.

## Notes

- Server-side verification fails closed on a missing token, HTTP error, or unsuccessful provider response.
- Keep the previous captcha plugin active until Captcha Hub is configured with the same provider the site already uses.
- Turnstile needs a site key and secret before it can be switched on.
