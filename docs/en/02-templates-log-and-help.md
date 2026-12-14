# Whats360 for MODX - Templates, Log and Help

## Templates tab

Three templates are stored in the system setting `whats360.templates`: **New order**, **Order status** and **Custom message**.

- A placeholder is written in braces: `{order_id}`, `{site_name}`, `{customer_name}`.
- Unknown placeholders stay as they are, so a typo is visible in the message instead of silently disappearing.
- **Save templates** stores all three.

## Log tab

Every attempt is written to the database table `whats360_log`:

| Column | Meaning |
| --- | --- |
| when | Timestamp of the attempt |
| event | text, image, document |
| recipient | The number the message was addressed to |
| status | success or error |
| message | The body that was sent |
| response | The API answer, including the provider message ID |
| ms | Round trip in milliseconds |

- **Refresh** reloads the table.
- **Clear log** empties it.
- The table is created on install and dropped on uninstall. Export it first if you need the history.

## Help tab

The Help tab inside the manager page carries the same documentation, so an editor who never opens GitHub can read what every field and button does.

## Where the files live

- Manager page: Extras > Whats360 (namespace `whats360`, controller `index`)
- System settings: the `whats360.*` group
- Core: `core/components/whats360/` (controller, service, processors, templates, lexicon)
- Assets: `assets/components/whats360/` (connector, CSS, JS)
- Database table: `whats360_log`

## Uninstall

Uninstall from Extras > Installer. The transport resolver drops `whats360_log` and the settings are removed with the package.
