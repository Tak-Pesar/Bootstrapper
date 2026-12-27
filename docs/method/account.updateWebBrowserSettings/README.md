[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateWebBrowserSettings

# account.updateWebBrowserSettings

```tl
account.updateWebBrowserSettings#9adf82fe flags:# open_external_browser:flags.0?true display_close_button:flags.1?true = account.WebBrowserSettings;
```

* ID : `#9adf82fe`
* Schema : API , Layer 233
* Added : [Layer 226](../../layer/226/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateWebBrowserSettings/](https://tl.liveproto.dev/method/account.updateWebBrowserSettings/)
* Telegram docs : [core.telegram.org/method/account.updateWebBrowserSettings](https://core.telegram.org/method/account.updateWebBrowserSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `open_external_browser` | `true` | Flag `flags.0` |  |
| `display_close_button` | `true` | Flag `flags.1` |  |

## Result

[`account.WebBrowserSettings`](../../type/account.WebBrowserSettings/README.md)

Constructors that can be returned : [`account.webBrowserSettingsNotModified`](../../constructor/account.webBrowserSettingsNotModified/README.md) , [`account.webBrowserSettings`](../../constructor/account.webBrowserSettings/README.md)

## Related

[`account.getWebBrowserSettings`](../../method/account.getWebBrowserSettings/README.md) , [`account.deleteWebBrowserSettingsExceptions`](../../method/account.deleteWebBrowserSettingsExceptions/README.md) , [`account.toggleWebBrowserSettingsException`](../../method/account.toggleWebBrowserSettingsException/README.md) , [`account.updateNotifySettings`](../../method/account.updateNotifySettings/README.md) , [`account.updatePasswordSettings`](../../method/account.updatePasswordSettings/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.getContentSettings`](../../method/account.getContentSettings/README.md) , [`account.getNotifySettings`](../../method/account.getNotifySettings/README.md)

## Layer history

* [Layer 226](../../layer/226/README.md) : Added
