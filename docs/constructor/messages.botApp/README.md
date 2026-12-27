[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / botApp

# messages.botApp

Contains information about a direct link Mini App

```tl
messages.botApp#eb50adf5 flags:# inactive:flags.0?true request_write_access:flags.1?true has_settings:flags.2?true app:BotApp = messages.BotApp;
```

* ID : `#eb50adf5`
* Schema : API , Layer 233
* Added : [Layer 154](../../layer/154/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.botApp/](https://tl.liveproto.dev/constructor/messages.botApp/)
* Telegram docs : [core.telegram.org/constructor/messages.botApp](https://core.telegram.org/constructor/messages.botApp)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `inactive` | `true` | Flag `flags.0` | Whether the web app was never used by the user, and confirmation must be asked from the user before opening it |
| `request_write_access` | `true` | Flag `flags.1` | The bot is asking permission to send messages to the user: if the user agrees, set the write\_allowed flag when invoking [messages.requestAppWebView](../../method/messages.requestAppWebView/README.md) |
| `has_settings` | `true` | Flag `flags.2` | Deprecated flag, can be ignored |
| `app` | [`BotApp`](../../type/BotApp/README.md) | Required | Bot app information |

## Type

[`messages.BotApp`](../../type/messages.BotApp/README.md)

## Related

[`messages.botResults`](../../constructor/messages.botResults/README.md) , [`messages.botCallbackAnswer`](../../constructor/messages.botCallbackAnswer/README.md) , [`messages.botPreparedInlineMessage`](../../constructor/messages.botPreparedInlineMessage/README.md) , [`messages.botWidgetQueryAnswer`](../../constructor/messages.botWidgetQueryAnswer/README.md)

## Layer history

* [Layer 163](../../layer/163/README.md) : Changed
* [Layer 154](../../layer/154/README.md) : Added
