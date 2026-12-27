(function () {
    var TIMEOUT_MS = 10000;

    function parseChain(node) {
        try {
            var raw = node.getAttribute('data-chain') || '[]';
            var data = JSON.parse(raw);
            return Array.isArray(data) ? data : [];
        } catch (e) {
            return [];
        }
    }

    function slotOf(node) {
        return node.querySelector('.nt-captcha-hub-slot');
    }

    function providerField(node) {
        return node.querySelector('input[name="nt_captcha_hub_provider"]');
    }

    function isLoaded(id, slot) {
        if (!slot) {
            return false;
        }
        if (id === 'hcaptcha') {
            return !!(slot.querySelector('iframe') || slot.querySelector('[name="h-captcha-response"], [name="g-recaptcha-response"]'));
        }
        if (id === 'turnstile' || id === 'recaptcha_v2') {
            return !!slot.querySelector('iframe');
        }
        if (id === 'recaptcha_v3') {
            return !!(window.grecaptcha && typeof window.grecaptcha.execute === 'function');
        }
        if (id === 'friendly') {
            var box = slot.querySelector('.frc-captcha');
            return !!(box && (box.querySelector('iframe') || box.shadowRoot || box.childNodes.length > 0));
        }
        if (id === 'mcaptcha') {
            return !!slot.querySelector('iframe');
        }
        return false;
    }

    function injectScripts(html, done) {
        var wrap = document.createElement('div');
        wrap.innerHTML = html || '';
        var scripts = Array.prototype.slice.call(wrap.querySelectorAll('script'));
        if (!scripts.length) {
            done(true);
            return;
        }
        var left = scripts.length;
        var failed = false;
        scripts.forEach(function (old) {
            var script = document.createElement('script');
            Array.prototype.forEach.call(old.attributes, function (attr) {
                script.setAttribute(attr.name, attr.value);
            });
            if (old.src) {
                script.onload = function () {
                    left -= 1;
                    if (left <= 0) {
                        done(!failed);
                    }
                };
                script.onerror = function () {
                    failed = true;
                    left -= 1;
                    if (left <= 0) {
                        done(false);
                    }
                };
            } else {
                script.text = old.textContent || '';
            }
            document.body.appendChild(script);
            if (!old.src) {
                left -= 1;
                if (left <= 0) {
                    done(!failed);
                }
            }
        });
    }

    function renderExplicit(id, slot) {
        if (!slot) {
            return;
        }
        try {
            if (id === 'hcaptcha' && window.hcaptcha && typeof window.hcaptcha.render === 'function') {
                var hbox = slot.querySelector('.h-captcha');
                if (hbox && !hbox.querySelector('iframe')) {
                    window.hcaptcha.render(hbox, { sitekey: hbox.getAttribute('data-sitekey') || '' });
                }
            }
            if (id === 'turnstile' && window.turnstile && typeof window.turnstile.render === 'function') {
                var tbox = slot.querySelector('.cf-turnstile');
                if (tbox && !tbox.querySelector('iframe')) {
                    window.turnstile.render(tbox, {
                        sitekey: tbox.getAttribute('data-sitekey') || '',
                        action: tbox.getAttribute('data-action') || ''
                    });
                }
            }
            if (id === 'recaptcha_v2' && window.grecaptcha && typeof window.grecaptcha.render === 'function') {
                var gbox = slot.querySelector('.g-recaptcha');
                if (gbox && !gbox.querySelector('iframe')) {
                    window.grecaptcha.render(gbox, { sitekey: gbox.getAttribute('data-sitekey') || '' });
                }
            }
            if (id === 'mcaptcha' && typeof window.ntCaptchaHubMountMcaptcha === 'function') {
                window.ntCaptchaHubMountMcaptcha();
            }
            if (id === 'recaptcha_v3' && typeof window.ntCaptchaHubBindV3 === 'function') {
                window.ntCaptchaHubBindV3();
            }
        } catch (e) {
            return;
        }
    }

    function blockNode(node) {
        node.setAttribute('data-blocked', '1');
        node.setAttribute('data-ready', '0');
        var msg = node.querySelector('.nt-captcha-hub-fallback-msg');
        if (msg) {
            msg.hidden = false;
        }
        var field = providerField(node);
        if (field) {
            field.value = '';
        }
        var form = node.closest('form');
        if (form) {
            form.setAttribute('data-nt-captcha-blocked', '1');
        }
    }

    function markReady(node, id) {
        node.setAttribute('data-ready', '1');
        node.setAttribute('data-blocked', '0');
        var field = providerField(node);
        if (field) {
            field.value = id;
        }
    }

    function tryIndex(node, chain, index) {
        if (index >= chain.length) {
            blockNode(node);
            return;
        }
        var item = chain[index] || {};
        var id = item.id || '';
        var slot = slotOf(node);
        node.setAttribute('data-index', String(index));
        node.setAttribute('data-ready', '0');
        var field = providerField(node);
        if (field) {
            field.value = id;
        }
        if (slot && index > 0) {
            slot.innerHTML = item.widget || '';
        }

        var started = Date.now();
        var finished = false;

        function succeed() {
            if (finished) {
                return;
            }
            finished = true;
            markReady(node, id);
        }

        function fail() {
            if (finished) {
                return;
            }
            finished = true;
            tryIndex(node, chain, index + 1);
        }

        function poll() {
            if (finished) {
                return;
            }
            renderExplicit(id, slot);
            if (isLoaded(id, slot)) {
                succeed();
                return;
            }
            if ((Date.now() - started) >= TIMEOUT_MS) {
                fail();
                return;
            }
            window.setTimeout(poll, 250);
        }

        if (index === 0) {
            var scripts = document.querySelectorAll('script[data-nt-captcha-provider="' + id + '"]');
            Array.prototype.forEach.call(scripts, function (script) {
                script.addEventListener('error', fail);
            });
            poll();
            return;
        }

        injectScripts(item.scripts || '', function (ok) {
            if (!ok) {
                fail();
                return;
            }
            poll();
        });
    }

    function bindForms() {
        if (window.ntCaptchaHubSubmitBound) {
            return;
        }
        window.ntCaptchaHubSubmitBound = true;
        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (!form || !form.querySelector) {
                return;
            }
            var hubs = form.querySelectorAll('.nt-captcha-hub');
            for (var i = 0; i < hubs.length; i++) {
                var hub = hubs[i];
                if (hub.getAttribute('data-blocked') === '1' || hub.getAttribute('data-ready') !== '1') {
                    event.preventDefault();
                    event.stopPropagation();
                    blockNode(hub);
                    return;
                }
            }
        }, true);
    }

    function boot() {
        var nodes = document.querySelectorAll('.nt-captcha-hub[data-chain]');
        for (var i = 0; i < nodes.length; i++) {
            var node = nodes[i];
            if (node.getAttribute('data-failover-bound') === '1') {
                continue;
            }
            node.setAttribute('data-failover-bound', '1');
            tryIndex(node, parseChain(node), 0);
        }
        bindForms();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
