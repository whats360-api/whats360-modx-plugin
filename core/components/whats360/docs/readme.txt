Whats360 for MODX
=================

Send WhatsApp messages from your MODX 3 site with your own Whats360 account.

What it does
------------
- Connection tab: API token, instance ID, device ID and default recipients, with a Test connection button.
- Send tab: send a text message, an image by URL, or a document by URL to one or more numbers.
- Templates tab: three message templates (new order, order status, custom) with {placeholder} variables.
- Log tab: one row per attempt with the recipient, status, the API answer and the duration in milliseconds.

Requirements
------------
MODX 3.0 or later, PHP 8.1 or later, MySQL, and a Whats360 account (https://whats360.live).

Install
-------
Install through Extras > Installer, or upload the transport package in Package Management.

Where things live
-----------------
- Manager page: Extras > Whats360 (namespace whats360).
- System settings: the whats360.* group in System Settings.
- Log table: whats360_log, created on install and removed on uninstall.

Notes
-----
- The API token is stored as a system setting. It is never written to the log.
- Nothing is sent until a token is saved and you press Send.
- This Extra does not touch the front end of your site.

Support
-------
Website: https://whats360.live
Email: info@whats360.live
WhatsApp: +201030741766
