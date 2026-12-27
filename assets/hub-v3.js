(function () {
    function bindForm(form) {
        if (!form || form.getAttribute('data-nt-captcha-v3') === '1') {
            return;
        }
        var field = form.querySelector('input.nt-captcha-hub-v3');
        if (!field) {
            return;
        }
        form.setAttribute('data-nt-captcha-v3', '1');
        form.addEventListener('submit', function (event) {
            if (form.getAttribute('data-nt-captcha-v3-ready') === '1') {
                return;
            }
            event.preventDefault();
            var sitekey = field.getAttribute('data-sitekey') || '';
            var action = field.getAttribute('data-action') || 'shorten';
            if (!window.grecaptcha || !sitekey) {
                return;
            }
            window.grecaptcha.ready(function () {
                window.grecaptcha.execute(sitekey, { action: action }).then(function (token) {
                    field.value = token || '';
                    form.setAttribute('data-nt-captcha-v3-ready', '1');
                    form.submit();
                }).catch(function () {
                    field.value = '';
                });
            });
        });
    }
    function boot() {
        var forms = document.querySelectorAll('form');
        for (var i = 0; i < forms.length; i++) {
            bindForm(forms[i]);
        }
    }
    window.ntCaptchaHubBindV3 = boot;
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
