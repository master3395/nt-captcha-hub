(function () {
    function mount(container) {
        if (!container || container.getAttribute('data-mounted') === '1') {
            return;
        }
        var widget = container.getAttribute('data-widget') || '';
        var input = container.querySelector('input[name="mcaptcha__token"]');
        if (!widget || !input) {
            return;
        }
        var widgetUrl;
        try {
            widgetUrl = new URL(widget);
        } catch (e) {
            return;
        }
        var iframe = document.createElement('iframe');
        iframe.title = 'mCaptcha';
        iframe.src = widgetUrl.toString();
        iframe.setAttribute('sandbox', 'allow-same-origin allow-scripts allow-popups');
        iframe.setAttribute('scrolling', 'no');
        container.appendChild(iframe);
        container.setAttribute('data-mounted', '1');
        window.addEventListener('message', function (event) {
            if (!event || event.origin !== widgetUrl.origin) {
                return;
            }
            var token = event.data && event.data.token ? String(event.data.token) : '';
            if (token) {
                input.value = token;
            }
        });
    }
    function boot() {
        var nodes = document.querySelectorAll('.nt-captcha-hub-mcaptcha');
        for (var i = 0; i < nodes.length; i++) {
            mount(nodes[i]);
        }
    }
    window.ntCaptchaHubMountMcaptcha = boot;
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
