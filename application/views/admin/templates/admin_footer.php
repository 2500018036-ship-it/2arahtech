</div><!-- /.content-area -->
</main><!-- /.main-wrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (isset($additional_js)): ?><?= $additional_js ?><?php endif; ?>
<script>
    // Prevent back button after logout
    window.history.forward();
    window.onload = function() {
        window.history.forward();
    };
    window.onpageshow = function(evt) {
        if (evt.persisted) window.history.forward();
    };

    (function() {
        const AUTO_CLOSE_MS = 10000;

        function closeAlert(el) {
            if (!el || !el.parentNode) return;
            if (window.bootstrap && window.bootstrap.Alert) {
                window.bootstrap.Alert.getOrCreateInstance(el).close();
            } else {
                el.remove();
            }
        }

        function ensureDismissButton(el) {
            if (el.querySelector('[data-bs-dismiss="alert"]')) return;
            el.classList.add('alert-dismissible', 'fade', 'show');
            if (!el.style.paddingRight) {
                el.style.paddingRight = '3rem';
            }

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn-close';
            btn.setAttribute('data-bs-dismiss', 'alert');
            btn.setAttribute('aria-label', 'Close');
            el.appendChild(btn);
        }

        function setupAlert(el) {
            if (!el || el.dataset.alertSetup === '1' || el.classList.contains('d-none')) return;
            el.dataset.alertSetup = '1';
            ensureDismissButton(el);

            window.setTimeout(function() {
                if (el && el.parentNode) {
                    closeAlert(el);
                }
            }, AUTO_CLOSE_MS);
        }

        function dedupePageAlerts() {
            const alerts = document.querySelectorAll('.content-area .alert');
            if (!alerts.length) return;

            const seen = new Set();
            alerts.forEach(function(el) {
                const text = (el.textContent || '').trim().replace(/\s+/g, ' ');
                if (!text) return;
                const type = el.classList.contains('alert-danger') ? 'error' : (el.classList.contains('alert-success') ? 'success' : 'info');
                const key = type + '|' + text;
                if (seen.has(key)) {
                    el.remove();
                    return;
                }
                seen.add(key);
            });
        }

        dedupePageAlerts();
        document.querySelectorAll('.content-area .alert').forEach(setupAlert);

        const root = document.querySelector('.content-area') || document.body;
        if (!root || !window.MutationObserver) return;

        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                mutation.addedNodes.forEach(function(node) {
                    if (!node || node.nodeType !== 1) return;
                    if (node.matches && node.matches('.alert')) {
                        setupAlert(node);
                    }
                    if (node.querySelectorAll) {
                        node.querySelectorAll('.alert').forEach(setupAlert);
                    }
                });
            });
        });

        observer.observe(root, {
            childList: true,
            subtree: true
        });
    })();
</script>
</body>

</html>
