<?php $this->load->view('admin/templates/admin_header'); ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/xterm@5.3.0/css/xterm.min.css">
<script src="https://cdn.jsdelivr.net/npm/xterm@5.3.0/lib/xterm.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xterm-addon-fit@0.8.0/lib/xterm-addon-fit.min.js"></script>

<style>
    .ssh-shell {
        background: #0b1220;
        border: 1px solid #1f2937;
        border-radius: 14px;
        overflow: hidden;
    }

    .ssh-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .8rem 1rem;
        background: #111827;
        border-bottom: 1px solid #1f2937;
        color: #e5e7eb;
    }

    .ssh-toolbar h6 {
        margin: 0;
        font-weight: 700;
    }

    .ssh-meta {
        color: #93c5fd;
        font-size: .82rem;
        font-weight: 600;
    }

    .ssh-actions {
        display: flex;
        gap: .5rem;
        flex-wrap: wrap;
    }

    .ssh-actions .btn-mini {
        border: 1px solid #334155;
        border-radius: 9px;
        background: #0f172a;
        color: #e2e8f0;
        font-size: .78rem;
        font-weight: 700;
        padding: .34rem .62rem;
        cursor: pointer;
    }

    .ssh-actions .btn-mini:hover {
        border-color: #60a5fa;
        color: #dbeafe;
    }

    .ssh-body {
        padding: .75rem;
        background: #020617;
    }

    .ssh-terminal {
        height: min(72vh, 760px);
        border: 1px solid #1e293b;
        border-radius: 10px;
        overflow: hidden;
    }

    .ssh-hint {
        margin-top: .65rem;
        color: #94a3b8;
        font-size: .8rem;
    }
</style>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
<?php endif; ?>

<div class="ssh-shell">
    <div class="ssh-toolbar">
        <div>
            <h6><i class="fas fa-terminal me-2"></i>Web SSH Interaktif</h6>
            <div class="ssh-meta" id="sshMeta">Menyiapkan terminal...</div>
        </div>
        <div class="ssh-actions">
            <button type="button" class="btn-mini" id="btnCtrlC"><i class="fas fa-hand-paper me-1"></i>Ctrl+C</button>
            <button type="button" class="btn-mini" id="btnClear"><i class="fas fa-eraser me-1"></i>Clear</button>
            <button type="button" class="btn-mini" id="btnReconnect"><i class="fas fa-rotate me-1"></i>Reconnect</button>
        </div>
    </div>
    <div class="ssh-body">
        <div class="ssh-terminal" id="sshTerminal"></div>
        <div class="ssh-hint">Mode interaktif aktif. `nano` / `vim` didukung, command `exit` diblokir.</div>
    </div>
</div>

<script>
    (function() {
        const terminalEl = document.getElementById('sshTerminal');
        const metaEl = document.getElementById('sshMeta');
        const ctrlCBtn = document.getElementById('btnCtrlC');
        const clearBtn = document.getElementById('btnClear');
        const reconnectBtn = document.getElementById('btnReconnect');

        const terminal = new Terminal({
            convertEol: false,
            cursorBlink: true,
            scrollback: 20000,
            fontSize: 13,
            fontFamily: 'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace',
            theme: {
                background: '#020617',
                foreground: '#e2e8f0',
                cursor: '#60a5fa'
            }
        });
        const fitAddon = new FitAddon.FitAddon();
        terminal.loadAddon(fitAddon);
        terminal.open(terminalEl);
        fitAddon.fit();
        terminal.focus();

        let polling = false;
        let pollingTimer = null;
        let inputTimer = null;
        let inputQueue = '';
        let inputBusy = false;
        let outputOffset = 0;
        let active = false;
        let hasOnDataSignal = false;
        let emptyPollStreak = 0;
        let lastInputAt = 0;
        let lastPollRequestAt = 0;

        const POLL_ACTIVE_MS = 90;
        const POLL_IDLE_MS = 280;
        const MAX_EMPTY_POLLS = 3;

        function toBase64(text) {
            const bytes = new TextEncoder().encode(text);
            let binary = '';
            const chunkSize = 0x8000;
            for (let i = 0; i < bytes.length; i += chunkSize) {
                const chunk = bytes.subarray(i, i + chunkSize);
                binary += String.fromCharCode.apply(null, chunk);
            }
            return btoa(binary);
        }

        function fromBase64(b64) {
            if (!b64) return '';
            const binary = atob(b64);
            const bytes = new Uint8Array(binary.length);
            for (let i = 0; i < binary.length; i++) {
                bytes[i] = binary.charCodeAt(i);
            }
            return new TextDecoder().decode(bytes);
        }

        async function handleAuthOrError(res) {
            if (res.status === 401) {
                let data = {};
                try {
                    data = await res.json();
                } catch (e) {}
                window.location.href = data.redirect_url || 'https://2arah.web.id/admin';
                return true;
            }
            return false;
        }

        async function initTerminal() {
            active = false;
            outputOffset = 0;
            terminal.clear();
            terminal.writeln('\x1b[1;34m[system]\x1b[0m Menyiapkan sesi terminal...');

            const formData = new FormData();
            formData.append('cwd', '<?= htmlspecialchars($initial_cwd ?? '/var/www/portfolio', ENT_QUOTES) ?>');

            const res = await fetch('/admin/ssh_terminal_init', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });
            if (await handleAuthOrError(res)) return;
            const data = await res.json();
            if (!res.ok || data.status !== 'ok') {
                terminal.writeln('\x1b[1;31m[error]\x1b[0m ' + ((data && data.message) || 'Gagal init terminal.'));
                metaEl.textContent = 'Init gagal';
                return;
            }

            metaEl.textContent = 'User: ' + (data.user || 'unknown') + ' • Idle timeout 20 menit';
            active = true;
            emptyPollStreak = 0;
            lastInputAt = Date.now();
            lastPollRequestAt = Date.now();
            schedulePolling(0);
            fitAddon.fit();
            terminal.focus();
        }

        async function pollOutput() {
            pollingTimer = null;
            if (!active || polling) return;
            polling = true;
            try {
                const res = await fetch('/admin/ssh_terminal_poll?offset=' + encodeURIComponent(outputOffset), {
                    credentials: 'same-origin'
                });
                if (await handleAuthOrError(res)) return;
                const data = await res.json();

                if (res.status === 410 || data.status === 'ended') {
                    terminal.writeln('\r\n\x1b[1;33m[system]\x1b[0m Sesi berakhir. Klik Reconnect.');
                    active = false;
                    return;
                }

                if (!res.ok || data.status !== 'ok') {
                    terminal.writeln('\r\n\x1b[1;31m[error]\x1b[0m Poll terminal gagal.');
                    return;
                }

                outputOffset = Number(data.offset || outputOffset);
                const chunk = fromBase64(data.chunk_base64 || '');
                if (chunk) {
                    terminal.write(chunk);
                    emptyPollStreak = 0;
                    lastPollRequestAt = Date.now();
                    schedulePolling(POLL_ACTIVE_MS);
                } else {
                    emptyPollStreak += 1;
                    const recentInput = (Date.now() - lastInputAt) < 2500;
                    const recentPollNeed = (Date.now() - lastPollRequestAt) < 2500;
                    if (recentInput || emptyPollStreak < MAX_EMPTY_POLLS) {
                        schedulePolling(POLL_IDLE_MS);
                    } else if (recentPollNeed && emptyPollStreak < (MAX_EMPTY_POLLS + 2)) {
                        schedulePolling(POLL_IDLE_MS);
                    }
                }
            } catch (e) {
                terminal.writeln('\r\n\x1b[1;31m[error]\x1b[0m ' + e.message);
                schedulePolling(600);
            } finally {
                polling = false;
            }
        }

        function schedulePolling(delayMs) {
            if (!active) return;
            if (pollingTimer) clearTimeout(pollingTimer);
            pollingTimer = setTimeout(pollOutput, delayMs);
        }

        async function flushInput() {
            if (!active || inputBusy) return;
            if (!inputQueue) return;

            inputBusy = true;
            const payload = inputQueue;
            inputQueue = '';
            try {
                const fd = new FormData();
                fd.append('input_b64', toBase64(payload));
                const res = await fetch('/admin/ssh_terminal_input', {
                    method: 'POST',
                    body: fd,
                    credentials: 'same-origin'
                });
                if (await handleAuthOrError(res)) return;
                if (res.status === 410) {
                    active = false;
                    terminal.writeln('\r\n\x1b[1;33m[system]\x1b[0m Sesi berakhir. Klik Reconnect.');
                }
            } catch (e) {
                terminal.writeln('\r\n\x1b[1;31m[error]\x1b[0m Gagal kirim input: ' + e.message);
            } finally {
                inputBusy = false;
            }
        }

        function scheduleInputFlush(delayMs) {
            if (!active) return;
            if (inputTimer) clearTimeout(inputTimer);
            inputTimer = setTimeout(flushInput, delayMs);
        }

        terminal.onData(function(data) {
            if (!active) return;
            hasOnDataSignal = true;
            inputQueue += data;
            lastInputAt = Date.now();
            lastPollRequestAt = Date.now();
            emptyPollStreak = 0;
            scheduleInputFlush(0);
            schedulePolling(0);
        });

        terminal.onKey(function(ev) {
            if (!active || hasOnDataSignal) return;
            if (!ev || typeof ev.key !== 'string' || ev.key === '') return;
            inputQueue += ev.key;
            lastInputAt = Date.now();
            lastPollRequestAt = Date.now();
            emptyPollStreak = 0;
            scheduleInputFlush(0);
            schedulePolling(0);
        });

        terminalEl.addEventListener('click', function() {
            terminal.focus();
        });

        ctrlCBtn.addEventListener('click', function() {
            if (!active) return;
            inputQueue += '\u0003';
            lastInputAt = Date.now();
            lastPollRequestAt = Date.now();
            emptyPollStreak = 0;
            scheduleInputFlush(0);
            schedulePolling(0);
            terminal.focus();
        });

        clearBtn.addEventListener('click', function() {
            terminal.clear();
            if (active) {
                inputQueue += '\u000c';
                lastInputAt = Date.now();
                lastPollRequestAt = Date.now();
                emptyPollStreak = 0;
                scheduleInputFlush(0);
                schedulePolling(0);
            }
            terminal.focus();
        });

        reconnectBtn.addEventListener('click', function() {
            initTerminal();
        });

        window.addEventListener('resize', function() {
            fitAddon.fit();
        });

        window.addEventListener('beforeunload', function() {
            try {
                navigator.sendBeacon('/admin/ssh_terminal_close');
            } catch (e) {}
        });

        initTerminal();
    })();
</script>

<?php $this->load->view('admin/templates/admin_footer'); ?>
