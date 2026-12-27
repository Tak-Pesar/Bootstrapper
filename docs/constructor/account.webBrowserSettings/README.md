[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / webBrowserSettings

# account.webBrowserSettings

```tl
account.webBrowserSettings#79eb8cb3 flags:# open_external_browser:flags.0?true display_close_button:flags.1?true external_exceptions:Vector<WebDomainException> inapp_exceptions:Vector<WebDomainException> hash:long = account.WebBrowserSettings;
```

* ID : `#79eb8cb3`
* Schema : API , Layer 233
* Added : [Layer 226](../../layer/226/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.webBrowserSettings/](https://tl.liveproto.dev/constructor/account.webBrowserSettings/)
* Telegram docs : [core.telegram.org/constructor/account.webBrowserSettings](https://core.telegram.org/constructor/account.webBrowserSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `open_external_browser` | `true` | Flag `flags.0` |  |
| `display_close_button` | `true` | Flag `flags.1` |  |
| `external_exceptions` | `Vector<`[`WebDomainException`](../../type/WebDomainException/README.md)`>` | Required |  |
| `inapp_exceptions` | `Vector<`[`WebDomainException`](../../type/WebDomainException/README.md)`>` | Required |  |
| `hash` | `long` | Required |  |

## Type

[`account.WebBrowserSettings`](../../type/account.WebBrowserSettings/README.md)

Other constructors of this type : [`account.webBrowserSettingsNotModified`](../../constructor/account.webBrowserSettingsNotModified/README.md)

## Related

[`account.webBrowserSettingsNotModified`](../../constructor/account.webBrowserSettingsNotModified/README.md) , [`account.contentSettings`](../../constructor/account.contentSettings/README.md) , [`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) , [`account.webAuthorizations`](../../constructor/account.webAuthorizations/README.md) , [`account.autoDownloadSettings`](../../constructor/account.autoDownloadSettings/README.md) , [`account.autoSaveSettings`](../../constructor/account.autoSaveSettings/README.md) , [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md)

## Layer history

* [Layer 226](../../layer/226/README.md) : Added
