<div id="whats360-app" class="w360" data-connector="{$connector_url}">
  <div class="w360-header">
    <h2>Whats360</h2>
    <p class="w360-sub">Send WhatsApp messages from your MODX site with your own Whats360 account.</p>
  </div>

  <div class="w360-tabs">
    <button class="w360-tab is-active" data-tab="connection">Connection</button>
    <button class="w360-tab" data-tab="send">Send</button>
    <button class="w360-tab" data-tab="templates">Templates</button>
    <button class="w360-tab" data-tab="log">Log</button>
  </div>

  <div class="w360-panel" data-panel="connection">
    <div class="w360-note">The API token is stored as a MODX system setting and is never written to the log.</div>
    <label>API token<input type="password" id="w360-token" value="{$token}" autocomplete="off" placeholder="Your Whats360 API token"></label>
    <label>Instance ID<input type="text" id="w360-instance" value="{$instance_id}" placeholder="e.g. 12345"></label>
    <label>Device ID<input type="text" id="w360-device" value="{$device_id}" placeholder="optional"></label>
    <label>Default recipients<input type="text" id="w360-recipients" value="{$default_recipients}" placeholder="201030741766, 201001234567"></label>
    <div class="w360-actions">
      <button class="w360-btn primary" id="w360-save-connection">Save</button>
      <button class="w360-btn" id="w360-test">Test connection</button>
      <span class="w360-status" id="w360-connection-status"></span>
    </div>
  </div>

  <div class="w360-panel is-hidden" data-panel="send">
    <label>Message type
      <select id="w360-type">
        <option value="text">Text</option>
        <option value="image">Image (URL)</option>
        <option value="document">Document (URL)</option>
      </select>
    </label>
    <label>Recipients<input type="text" id="w360-send-recipients" value="{$default_recipients}" placeholder="201030741766"></label>
    <label>Message<textarea id="w360-message" rows="5" placeholder="Your message. Use {ldelim}site_name{rdelim} or {ldelim}message{rdelim} placeholders."></textarea></label>
    <label class="w360-media">Media URL<input type="text" id="w360-media" placeholder="https://example.com/file.jpg"></label>
    <label class="w360-media">Caption<input type="text" id="w360-caption" placeholder="optional"></label>
    <div class="w360-actions">
      <button class="w360-btn primary" id="w360-send">Send</button>
      <span class="w360-status" id="w360-send-status"></span>
    </div>
  </div>

  <div class="w360-panel is-hidden" data-panel="templates">
    <div class="w360-note">Placeholders are written in braces, for example <code>{ldelim}order_id{rdelim}</code> or <code>{ldelim}site_name{rdelim}</code>. Unknown placeholders stay as they are.</div>
    <label>New order<textarea id="w360-tpl-order_new" rows="3">{$tpl_order_new}</textarea></label>
    <label>Order status<textarea id="w360-tpl-order_status" rows="3">{$tpl_order_status}</textarea></label>
    <label>Custom message<textarea id="w360-tpl-custom" rows="3">{$tpl_custom}</textarea></label>
    <div class="w360-actions">
      <button class="w360-btn primary" id="w360-save-templates">Save templates</button>
      <span class="w360-status" id="w360-template-status"></span>
    </div>
  </div>

  <div class="w360-panel is-hidden" data-panel="log">
    <div class="w360-actions">
      <button class="w360-btn" id="w360-refresh-log">Refresh</button>
      <button class="w360-btn danger" id="w360-clear-log">Clear log</button>
      <span class="w360-status" id="w360-log-status"></span>
    </div>
    <table class="w360-table">
      <thead><tr><th>When</th><th>Event</th><th>Recipient</th><th>Status</th><th>Message</th><th>Response</th><th>ms</th></tr></thead>
      <tbody id="w360-log-body"><tr><td colspan="7">Open this tab to load the log.</td></tr></tbody>
    </table>
  </div>
</div>
