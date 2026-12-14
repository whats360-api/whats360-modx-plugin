# Whats360 for MODX

Send WhatsApp messages from your MODX 3 site with your own Whats360 account.

Whats360 for MODX adds a manager page under **Extras > Whats360** where you save your API connection, send a message, edit message templates, and read a log of every attempt.

## What it does

- **Connection**: API token, instance ID, device ID and default recipients, with a **Test connection** button that asks the API for the device status.
- **Send**: send a text, an image by URL, or a document by URL to one or more numbers.
- **Templates**: three message templates (new order, order status, custom) with `{placeholder}` variables.
- **Log**: one row per attempt with the recipient, the status, the API answer, the provider message ID and the duration in milliseconds.

## Requirements

- MODX 3.0 or later (built and tested on 3.2.4-pl)
- PHP 8.1 or later
- MySQL or MariaDB
- A Whats360 account: <https://whats360.live>

Free plan available · free trial, no credit card required · full REST API

## Install

1. Download `whats360-1.0.1-pl.transport.zip` from the [releases](https://github.com/whats360-api/whats360-modx-plugin/releases/tag/v1.0.1), or build it yourself (see `_build`).
2. In the MODX manager open **Extras > Installer**, click **Add New Package**, choose **Search Locally for Packages** after copying the zip into `core/packages/`, then install it.
3. Open **Extras > Whats360**.

## Configure

| Field | What it is |
| --- | --- |
| API token | The access token from your Whats360 account, under Developers (API). It is stored as the system setting `whats360.token`. |
| Instance ID | The device id on your Whats360 account. |
| Device ID | Optional. Use it when you run more than one device. |
| Default recipients | One or more numbers, separated by commas. Used when the Send form is left empty. |

Press **Test connection**. A successful test shows the device status from the API.

## Send a message

Pick the message type, fill the recipients and the message, then press **Send**. For an image or a document, give a public URL and an optional caption.

Recipients can be written as `201030741766` or as `201030741766@s.whatsapp.net`.

## Templates and placeholders

Templates are saved in the system setting `whats360.templates`. A placeholder is written in braces, for example `{site_name}` or `{order_id}`. Unknown placeholders are left as they are.

## Log

Every attempt is written to the table `whats360_log`: event, recipient, status, the message, the API answer (including the provider message ID) and the duration. The table is created on install and removed on uninstall. The API token is never written to the log.

## Where the files live

- Manager page: Extras > Whats360 (namespace `whats360`)
- System settings: the `whats360.*` group
- Core files: `core/components/whats360/`
- Assets: `assets/components/whats360/`

## Build the package

```
_build/build.config.php    # paths to your MODX install
_build/build.transport.php # modPackageBuilder script
```

Run `php _build/build.transport.php` from the MODX root. The zip lands in `core/packages/`.


## Documentation

Package metadata: [`manifest.json`](manifest.json) - namespace, the six system settings, the `whats360_log` table and the links.

Per screen guides, in both languages:

- English: [Connection and Send](docs/en/01-connection-and-send.md) - [Templates, Log and Help](docs/en/02-templates-log-and-help.md)
- Arabic: [الاتصال والإرسال](docs/ar/01-connection-and-send.md) - [القوالب واللوج وHelp](docs/ar/02-templates-log-and-help.md)
- Full Arabic guide: [docs/GUIDE-ar.md](docs/GUIDE-ar.md)
- The same reference is built into the manager page: open **Extras > Whats360** and click the **Help** tab.

![Icon](icon.png)


## Guides (PDF)

Two complete manuals, built from the screenshots and text of a live MODX 3.2.4 installation:

- [English guide](docs/guide-en.pdf) - 13 pages, 13 sections: what the extra does, installation, the connection tab, the send tab, templates and variables, the send log, the Help tab, the six system settings, a first-run walkthrough from an empty page to a delivered message, troubleshooting (symptom / cause / fix), security and permissions, FAQ, and links.
- [الدليل العربي](docs/guide-ar.pdf) - 14 pages, the same 13 sections in Arabic, laid out right to left.

Both are written as manuals, not cheat sheets. Every section explains the screen in full, every screenshot is introduced by a paragraph saying what you are about to see and when you need it, and followed by a numbered list of what to do on that screen.

## Screenshots

![Connection tab](docs/screenshots/01-connection.png)
![Log tab](docs/screenshots/02-log.png)

## Licence

GPL-2.0-or-later. See `core/components/whats360/docs/license.txt`.

## Support

- Website: <https://whats360.live>
- Email: info@whats360.live
- WhatsApp: +201030741766
