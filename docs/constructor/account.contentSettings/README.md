[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / contentSettings

# account.contentSettings

Sensitive content settings

```tl
account.contentSettings#57e28221 flags:# sensitive_enabled:flags.0?true sensitive_can_change:flags.1?true = account.ContentSettings;
```

* ID : `#57e28221`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.contentSettings/](https://tl.liveproto.dev/constructor/account.contentSettings/)
* Telegram docs : [core.telegram.org/constructor/account.contentSettings](https://core.telegram.org/constructor/account.contentSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `sensitive_enabled` | `true` | Flag `flags.0` | Whether viewing of sensitive (NSFW) content is enabled |
| `sensitive_can_change` | `true` | Flag `flags.1` | Whether the current client can change the sensitive content settings to view NSFW content |

## Type

[`account.ContentSettings`](../../type/account.ContentSettings/README.md)

## Related

[`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) , [`account.autoDownloadSettings`](../../constructor/account.autoDownloadSettings/README.md) , [`account.autoSaveSettings`](../../constructor/account.autoSaveSettings/README.md) , [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md) , [`account.webBrowserSettings`](../../constructor/account.webBrowserSettings/README.md) , [`account.webBrowserSettingsNotModified`](../../constructor/account.webBrowserSettingsNotModified/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
