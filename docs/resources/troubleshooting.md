# Troubleshooting

Common issues and how to resolve them. Most send problems show up in **SMS Manager → SMS Logs** (per-message provider responses) — check there first, then your `storage/logs` for plugin-level detail.

Craft and Formie error logs show a keyed recipient reference for invalid or failed numbers, not the number itself. Match failures with SMS Manager's governed logs. Older Craft/Formie logs may still contain numbers; review their retention and access under your site's logging policy.

## Why are some labels still in English after I select Bokmål?

Check that your account **Language** is Norwegian Bokmål. Changing the formatting locale alone leaves the interface language unchanged. If you use custom translations, check the [Bokmål override path](translations.md) for this plugin. Shared controls use `translations/nb/lindemannrock-base.php`.

## The SMS integration doesn't appear in Formie

1. **Both plugins installed and enabled?** Formie SMS needs [Formie](https://verbb.io/craft-plugins/formie) *and* [SMS Manager](https://github.com/LindemannRock/craft-sms-manager) installed and enabled under **Settings → Plugins**.
2. **Clear caches.** `php craft clear-caches/all` (or `ddev craft clear-caches/all`).
3. Look under **Formie → Integrations → Miscellaneous → New Integration** — it's listed with your SMS Manager plugin name.

## No senders in the Sender ID dropdown

The dropdown only lists **enabled** sender IDs that belong to **enabled** providers. If it's empty:

1. In SMS Manager, confirm at least one provider is enabled.
2. Confirm at least one sender ID is enabled and linked to that provider.
3. A sender under a disabled provider won't appear — enable the provider too.

## SMS isn't sending

Work through these in order:

1. **Language Filter.** If it's set to a specific language, the form must be submitted from a site with that language. Set it to **Any Language** to send for every submission.
2. **Recipients.** Make sure the number(s) are valid and that any variable (like `{field:phone}`) actually resolves on the submission. Invalid tokens are skipped.
3. **Sender resolves.** Either pick a specific sender, or make sure SMS Manager has a **default sender** configured if you chose "Use SMS Manager default".
4. **Check the SMS log.** Each failed message stores the provider's error — that usually names the cause.
5. **Provider status and credit.** Confirm the provider is enabled and the account has balance.

For an ordinary recipient failure, Formie SMS tries the remaining recipients and reports failure. An account- or transport-wide block stops the remaining recipients immediately.

## Sending stops with an account or transport block

The form's Integrations settings can show a hold notice beneath **Sender ID**. Follow the inline **SMS Manager** link to check the provider. This is a page-load snapshot; reload the page after a hold expires or is released. If the status API is unavailable, the notice asks you to check SMS Manager directly.

When a submission attempts to send, Formie reports that SMS Manager has blocked sending and that remaining recipients were not processed. This can happen before any provider request, or when a provider failure first causes SMS Manager to block the account or transport.

1. Check the selected provider and sender in SMS Manager, including whether the sender uses the main or development account.
2. Review SMS Manager's hold status and recovery guidance. An existing hold can suppress a request without adding a new per-message SMS log.
3. Check the submission's earlier successful sends before deciding what still needs delivery. A failure after the first recipient does not undo that recipient's SMS.

Resolve the underlying account or transport issue through SMS Manager. Formie SMS does not release holds, wait for expiry, reschedule, or retry recipients.

## The worker stopped during a send

When the same Formie queue job resumes, it skips each confirmed or interrupted handoff and continues with the remaining recipients. An interrupted handoff has an unknown outcome. If the worker stopped just before calling SMS Manager, that recipient may receive nothing until a fresh run.

Check SMS Manager’s logs and the provider’s history before choosing **Run integration**. That action sends to the full configured list again, subject to active holds. Anyone already reached can receive the message twice. For a job first interrupted before upgrading to this protection, review its history before replaying it because per-recipient attempts were not recorded.

## Error: "No valid recipients after rendering"

The Recipient(s) field rendered to nothing usable — every value was empty or failed phone validation.

- Check the variable handle matches a real field (e.g. `{field:phone}`, case-sensitive).
- Prefer `{field:phone}` over `{field:phone.number}` — the bare local number has no country code and may be rejected. See [Phone number variables](../feature-tour/phone-variables.md).
- Test with a static number like `+96512345678` first to isolate the issue.

## Error: "No sender ID configured for this integration"

The send couldn't resolve a sender. This is intentional — Formie SMS won't silently pick a different one.

- Edit the form's SMS integration and pick a specific **Sender ID**, **or**
- Choose **Use SMS Manager default** and set a default sender in SMS Manager.

## The message arrives empty

- Field handles are case-sensitive — `{field:firstName}` ≠ `{field:firstname}`. Use the variable picker in the editor to insert them correctly.
- Test with a plain static message first to confirm the path works, then add variables back.

## Integration settings are greyed out / can't be saved

Formie only allows integration settings to be edited where `allowAdminChanges` is enabled. On production this is typically off — configure the integration in a dev or staging environment and deploy the change.

## Upgraded from an older version and a form's sender is wrong

Older Formie SMS versions stored sender IDs by numeric database ID. Run the migration to populate the current handle-based reference:

```bash title="PHP"
php craft formie-sms/migrate/integration-handles
```

```bash title="DDEV"
ddev craft formie-sms/migrate/integration-handles
```

A form reported with a dangling sender ID points at a sender that no longer exists, even if another block on that form migrated successfully. Re-pick the missing sender on its Integrations tab. See [Console Commands](../developers/console-commands.md).
