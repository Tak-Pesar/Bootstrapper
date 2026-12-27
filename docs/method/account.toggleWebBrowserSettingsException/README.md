[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / toggleWebBrowserSettingsException

# account.toggleWebBrowserSettingsException

```tl
account.toggleWebBrowserSettingsException#60ed4229 flags:# delete:flags.1?true open_external_browser:flags.0?Bool url:string = Updates;
```

* ID : `#60ed4229`
* Schema : API , Layer 233
* Added : [Layer 226](../../layer/226/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.toggleWebBrowserSettingsException/](https://tl.liveproto.dev/method/account.toggleWebBrowserSettingsException/)
* Telegram docs : [core.telegram.org/method/account.toggleWebBrowserSettingsException](https://core.telegram.org/method/account.toggleWebBrowserSettingsException)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `delete` | `true` | Flag `flags.1` |  |
| `open_external_browser` | [`Bool`](../../type/Bool/README.md) | Optional `flags.0` |  |
| `url` | `string` | Required |  |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Related

[`account.deleteWebBrowserSettingsExceptions`](../../method/account.deleteWebBrowserSettingsExceptions/README.md) , [`account.getWebBrowserSettings`](../../method/account.getWebBrowserSettings/README.md) , [`account.updateWebBrowserSettings`](../../method/account.updateWebBrowserSettings/README.md) , [`account.toggleNoPaidMessagesException`](../../method/account.toggleNoPaidMessagesException/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.getContentSettings`](../../method/account.getContentSettings/README.md) , [`account.getNotifyExceptions`](../../method/account.getNotifyExceptions/README.md) , [`account.getNotifySettings`](../../method/account.getNotifySettings/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 226](../../layer/226/README.md) : Added
