var Whats360 = function () {
    return {
        config: {},
        init: function () {
            var app = document.getElementById('whats360-app');
            if (!app) { return; }
            this.app = app;
            this.connector = app.getAttribute('data-connector') || (this.config.connector_url || '');
            this.bindTabs();
            this.bindActions();
        },
        post: function (action, data, callback) {
            var body = new FormData();
            body.append('action', action);
            Object.keys(data || {}).forEach(function (key) { body.append(key, data[key]); });
            fetch(this.connector, { method: 'POST', body: body, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (json) { callback(null, json); })
                .catch(function (err) { callback(err); });
        },
        status: function (id, text, ok) {
            var el = document.getElementById(id);
            if (!el) { return; }
            el.textContent = text;
            el.className = 'w360-status ' + (ok ? 'ok' : 'error');
        },
        bindTabs: function () {
            var tabs = this.app.querySelectorAll('.w360-tab');
            var panels = this.app.querySelectorAll('.w360-panel');
            Array.prototype.forEach.call(tabs, function (tab) {
                tab.addEventListener('click', function () {
                    var name = tab.getAttribute('data-tab');
                    Array.prototype.forEach.call(tabs, function (t) { t.classList.toggle('is-active', t === tab); });
                    Array.prototype.forEach.call(panels, function (p) {
                        p.classList.toggle('is-hidden', p.getAttribute('data-panel') !== name);
                    });
                    if (name === 'log' && typeof Whats360.loadLog === 'function') { Whats360.loadLog(); }
                });
            });
        },
        bindActions: function () {
            var self = this;
            var save = document.getElementById('w360-save-connection');
            if (save) {
                save.addEventListener('click', function () {
                    self.post('save', {
                        token: document.getElementById('w360-token').value,
                        instance_id: document.getElementById('w360-instance').value,
                        device_id: document.getElementById('w360-device').value,
                        default_recipients: document.getElementById('w360-recipients').value
                    }, function (err, json) {
                        self.status('w360-connection-status', err ? 'Request failed' : json.message, !err && json.success);
                    });
                });
            }
            var test = document.getElementById('w360-test');
            if (test) {
                test.addEventListener('click', function () {
                    self.status('w360-connection-status', 'Testing...', true);
                    self.post('test', {}, function (err, json) {
                        self.status('w360-connection-status', err ? 'Request failed' : json.message, !err && json.success);
                    });
                });
            }
            var send = document.getElementById('w360-send');
            if (send) {
                send.addEventListener('click', function () {
                    self.status('w360-send-status', 'Sending...', true);
                    self.post('send', {
                        type: document.getElementById('w360-type').value,
                        recipients: document.getElementById('w360-send-recipients').value,
                        message: document.getElementById('w360-message').value,
                        media_url: document.getElementById('w360-media').value,
                        caption: document.getElementById('w360-caption').value
                    }, function (err, json) {
                        self.status('w360-send-status', err ? 'Request failed' : json.message, !err && json.success);
                    });
                });
            }
            var saveTpl = document.getElementById('w360-save-templates');
            if (saveTpl) {
                saveTpl.addEventListener('click', function () {
                    self.post('save', {
                        tpl_order_new: document.getElementById('w360-tpl-order_new').value,
                        tpl_order_status: document.getElementById('w360-tpl-order_status').value,
                        tpl_custom: document.getElementById('w360-tpl-custom').value
                    }, function (err, json) {
                        self.status('w360-template-status', err ? 'Request failed' : json.message, !err && json.success);
                    });
                });
            }
            var refresh = document.getElementById('w360-refresh-log');
            if (refresh) { refresh.addEventListener('click', function () { self.loadLog(); }); }
            var clear = document.getElementById('w360-clear-log');
            if (clear) {
                clear.addEventListener('click', function () {
                    if (!window.confirm('Delete every log row?')) { return; }
                    self.post('clear-log', {}, function (err, json) {
                        self.status('w360-log-status', err ? 'Request failed' : json.message, !err && json.success);
                        self.loadLog();
                    });
                });
            }
            var type = document.getElementById('w360-type');
            if (type) {
                type.addEventListener('change', function () {
                    var media = self.app.querySelectorAll('.w360-media');
                    Array.prototype.forEach.call(media, function (el) {
                        el.classList.toggle('is-hidden', type.value === 'text');
                    });
                });
            }
        },
        loadLog: function () {
            var body = document.getElementById('w360-log-body');
            if (!body) { return; }
            this.post('log', { limit: 100 }, function (err, json) {
                if (err || !json.success) {
                    body.innerHTML = '<tr><td colspan="7">Could not load the log.</td></tr>';
                    return;
                }
                if (!json.results.length) {
                    body.innerHTML = '<tr><td colspan="7">Nothing logged yet.</td></tr>';
                    return;
                }
                var rows = json.results.map(function (row) {
                    return '<tr><td>' + Whats360.esc(row.when) + '</td><td>' + Whats360.esc(row.event) + '</td><td>' +
                        Whats360.esc(row.recipient) + '</td><td class="w360-' + Whats360.esc(row.status) + '">' +
                        Whats360.esc(row.status) + '</td><td>' + Whats360.esc(row.message) + '</td><td>' +
                        Whats360.esc(row.response) + '</td><td>' + Whats360.esc(row.duration_ms) + '</td></tr>';
                });
                body.innerHTML = rows.join('');
            });
        },
        esc: function (value) {
            return String(value === null || value === undefined ? '' : value)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }
    };
}();

Ext.onReady(function () { Whats360.init(); });
