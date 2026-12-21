/**
 * Pustakawan Real-time Data Synchronization (Non-blocking Smart Polling & Event Handler)
 */
window.PustakawanRealtime = (function () {
    let lastEventId = 0;
    const listeners = {};
    let pollInterval = null;
    let isPolling = false;
    let activeAbortController = null;
    let eventSource = null;

    function init() {
        // Use lightweight, non-blocking polling as primary mechanism
        // to completely eliminate PHP worker thread starvation and slow page transitions
        startPolling();
    }

    function startPolling() {
        if (isPolling && pollInterval) return;
        isPolling = true;

        function doPoll() {
            if (!isPolling) return;
            // When document is hidden (user on another tab), pause polling to conserve resources
            if (document.hidden) return;

            if (activeAbortController) {
                try { activeAbortController.abort(); } catch (e) { }
            }
            activeAbortController = new AbortController();

            const url = '/events/poll' + (lastEventId ? '?last_id=' + lastEventId : '');
            fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: activeAbortController.signal
            })
                .then(res => {
                    if (!res.ok) throw new Error('Poll response status: ' + res.status);
                    return res.json();
                })
                .then(res => {
                    if (res && res.last_id) {
                        lastEventId = res.last_id;
                    }
                    if (res && Array.isArray(res.events) && res.events.length > 0) {
                        res.events.forEach(function (evt) {
                            trigger(evt.event, evt.payload);
                        });
                    }
                })
                .catch(err => {
                    // Ignore aborted fetches or transient network issues
                });
        }

        // Run first poll shortly after DOM is ready, then recurring interval
        setTimeout(doPoll, 300);
        pollInterval = setInterval(doPoll, 2500);
    }

    function cleanup() {
        isPolling = false;
        if (pollInterval) {
            clearInterval(pollInterval);
            pollInterval = null;
        }
        if (activeAbortController) {
            try { activeAbortController.abort(); } catch (e) { }
            activeAbortController = null;
        }
        if (eventSource) {
            try { eventSource.close(); } catch (e) { }
            eventSource = null;
        }
    }

    // Immediately stop polling and abort in-flight requests when user navigates or reloads
    window.addEventListener('beforeunload', cleanup);
    window.addEventListener('pagehide', cleanup);

    // Adaptive polling: check immediately when user switches back to this tab
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden && isPolling) {
            setTimeout(function () {
                if (isPolling && !document.hidden) {
                    const url = '/events/poll' + (lastEventId ? '?last_id=' + lastEventId : '');
                    fetch(url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(res => res.json())
                        .then(res => {
                            if (res && res.last_id) {
                                lastEventId = res.last_id;
                            }
                            if (res && Array.isArray(res.events) && res.events.length > 0) {
                                res.events.forEach(function (evt) {
                                    trigger(evt.event, evt.payload);
                                });
                            }
                        })
                        .catch(() => { });
                }
            }, 100);
        }
    });

    function on(event, callback) {
        if (!listeners[event]) {
            listeners[event] = [];
        }
        listeners[event].push(callback);
    }

    function trigger(event, data) {
        if (listeners[event]) {
            listeners[event].forEach(function (cb) {
                try {
                    cb(data);
                } catch (e) {
                    console.error('Realtime listener error:', e);
                }
            });
        }
    }


    /**
     * UI Toast Notification
     * Aman dari HTML injection: semua pesan dinampilkan sebagai teks.
     */
    function toast(message, type = 'success', title = '') {
        let container = document.getElementById(
            'pustakawan-realtime-toast-container'
        );

        if (!container) {
            container = document.createElement('div');
            container.id = 'pustakawan-realtime-toast-container';
            container.className = 'pustakawan-realtime-toast-container';
            document.body.appendChild(container);
        }

        const safeType = ['success', 'info'].includes(type)
            ? type
            : 'info';

        const el = document.createElement('div');
        el.className = `pustakawan-realtime-toast toast-${safeType}`;

        // Icon SVG dibuat sebagai elemen DOM, bukan HTML string.
        const svgNS = 'http://www.w3.org/2000/svg';
        const icon = document.createElementNS(svgNS, 'svg');

        icon.setAttribute('width', '20');
        icon.setAttribute('height', '20');
        icon.setAttribute('viewBox', '0 0 24 24');
        icon.setAttribute('fill', 'none');
        icon.setAttribute('stroke', 'currentColor');
        icon.setAttribute('stroke-width', '2.5');
        icon.setAttribute('aria-hidden', 'true');
        icon.classList.add('pustakawan-realtime-toast-icon');

        if (safeType === 'success') {
            const path = document.createElementNS(svgNS, 'path');
            path.setAttribute(
                'd',
                'M22 11.08V12a10 10 0 1 1-5.93-9.14'
            );

            const polyline = document.createElementNS(svgNS, 'polyline');
            polyline.setAttribute('points', '22 4 12 14.01 9 11.01');

            icon.append(path, polyline);
        } else {
            const circle = document.createElementNS(svgNS, 'circle');
            circle.setAttribute('cx', '12');
            circle.setAttribute('cy', '12');
            circle.setAttribute('r', '10');

            const line1 = document.createElementNS(svgNS, 'line');
            line1.setAttribute('x1', '12');
            line1.setAttribute('y1', '16');
            line1.setAttribute('x2', '12');
            line1.setAttribute('y2', '12');

            const line2 = document.createElementNS(svgNS, 'line');
            line2.setAttribute('x1', '12');
            line2.setAttribute('y1', '8');
            line2.setAttribute('x2', '12.01');
            line2.setAttribute('y2', '8');

            icon.append(circle, line1, line2);
        }

        const content = document.createElement('div');
        content.className = 'pustakawan-realtime-toast-content';

        if (title) {
            const titleElement = document.createElement('div');
            titleElement.className = 'pustakawan-realtime-toast-title';
            titleElement.textContent = String(title);
            content.appendChild(titleElement);
        }

        const messageElement = document.createElement('div');
        messageElement.className = 'pustakawan-realtime-toast-message';
        messageElement.textContent = String(message ?? '');
        content.appendChild(messageElement);

        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.className = 'pustakawan-realtime-toast-close';
        closeButton.setAttribute('aria-label', 'Tutup notifikasi');
        closeButton.textContent = '×';

        closeButton.addEventListener('click', function () {
            el.remove();
        });

        el.append(icon, content, closeButton);
        container.appendChild(el);

        // Hapus toast secara otomatis setelah 5 detik.
        const removeTimer = setTimeout(function () {
            if (!el.isConnected) return;

            el.classList.add('is-leaving');

            setTimeout(function () {
                el.remove();
            }, 300);
        }, 5000);

        // Jika ditutup manual, batalkan timer otomatis.
        closeButton.addEventListener('click', function () {
            clearTimeout(removeTimer);
        }, { once: true });
    }

    // Auto initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    return {
        on: on,
        toast: toast,
        cleanup: cleanup,
        startPolling: startPolling,
    };
})();
