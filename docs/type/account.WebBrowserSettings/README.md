[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / WebBrowserSettings

# account.WebBrowserSettings

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.WebBrowserSettings/](https://tl.liveproto.dev/type/account.WebBrowserSettings/)
* Telegram docs : [core.telegram.org/type/account.WebBrowserSettings](https://core.telegram.org/type/account.WebBrowserSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.webBrowserSettingsNotModified`](../../constructor/account.webBrowserSettingsNotModified/README.md) | `#c31c8f4e` |  |
| [`account.webBrowserSettings`](../../constructor/account.webBrowserSettings/README.md) | `#79eb8cb3` |  |

## Signature

```tl
account.webBrowserSettingsNotModified#c31c8f4e = account.WebBrowserSettings;
account.webBrowserSettings#79eb8cb3 flags:# open_external_browser:flags.0?true display_close_button:flags.1?true external_exceptions:Vector<WebDomainException> inapp_exceptions:Vector<WebDomainException> hash:long = account.WebBrowserSettings;
```

## Used by

### Returned by 3

[`account.deleteWebBrowserSettingsExceptions`](../../method/account.deleteWebBrowserSettingsExceptions/README.md) , [`account.getWebBrowserSettings`](../../method/account.getWebBrowserSettings/README.md) , [`account.updateWebBrowserSettings`](../../method/account.updateWebBrowserSettings/README.md)

## Layer history

* [Layer 226](../../layer/226/README.md) : Added
