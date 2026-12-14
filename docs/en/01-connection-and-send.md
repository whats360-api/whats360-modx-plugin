# Whats360 for MODX - Connection and Send

This page documents the installed Extra: namespace `whats360`, manager page **Extras > Whats360**, package `whats360-1.0.0-pl`, tested on MODX 3.2.4-pl with PHP 8.4 and MariaDB.

## Connection tab

The tab writes four system settings in the `whats360` area.

| Field | System setting | What it is |
| --- | --- | --- |
| API token | `whats360.token` | The access token from your Whats360 account (Developers > API). Stored as a system setting, never written to the log. |
| Instance ID | `whats360.instance_id` | The instance the messages are sent from. |
| Device ID | `whats360.device_id` | Optional. Only needed when the account runs more than one device. |
| Default recipients | `whats360.default_recipients` | One or more numbers separated by commas. Prefills the Send tab. |

Buttons:

- **Save** writes the four settings.
- **Test connection** asks the API for the device status and prints the answer next to the button. A working account shows the device state and the round trip in milliseconds. This is the button to press first after install.

The API base lives in `whats360.api_base` and normally does not need to be changed.

## Send tab

1. Pick the **message type**: Text, Image (URL) or Document (URL).
2. Fill **Recipients**, written as `201030741766` or `201030741766@s.whatsapp.net`. Several numbers are separated by commas.
3. Write the **message**. Placeholders in braces are replaced from the template values, for example `{site_name}`.
4. For image or document, give a public **Media URL** and an optional **Caption**.
5. Press **Send**.

The answer under the button shows the provider message ID on success, or the error the API returned. An HTTP 200 alone does not prove delivery; the provider message ID does, and it is also written to the log.
