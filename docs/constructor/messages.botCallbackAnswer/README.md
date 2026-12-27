[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / botCallbackAnswer

# messages.botCallbackAnswer

Callback answer sent by the bot in response to a button press

```tl
messages.botCallbackAnswer#36585ea4 flags:# alert:flags.1?true has_url:flags.3?true native_ui:flags.4?true message:flags.0?string url:flags.2?string cache_time:int = messages.BotCallbackAnswer;
```

* ID : `#36585ea4`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.botCallbackAnswer/](https://tl.liveproto.dev/constructor/messages.botCallbackAnswer/)
* Telegram docs : [core.telegram.org/constructor/messages.botCallbackAnswer](https://core.telegram.org/constructor/messages.botCallbackAnswer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `alert` | `true` | Flag `flags.1` | Whether an alert should be shown to the user instead of a toast notification |
| `has_url` | `true` | Flag `flags.3` | Whether an URL is present |
| `native_ui` | `true` | Flag `flags.4` | Whether to show games in WebView or in native UI |
| `message` | `string` | Optional `flags.0` | Alert to show |
| `url` | `string` | Optional `flags.2` | URL to open |
| `cache_time` | `int` | Required | For how long should this answer be cached |

## Type

[`messages.BotCallbackAnswer`](../../type/messages.BotCallbackAnswer/README.md)

## Related

[`messages.botWidgetQueryAnswer`](../../constructor/messages.botWidgetQueryAnswer/README.md) , [`messages.botApp`](../../constructor/messages.botApp/README.md) , [`messages.botResults`](../../constructor/messages.botResults/README.md) , [`messages.botPreparedInlineMessage`](../../constructor/messages.botPreparedInlineMessage/README.md)

## Layer history

* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 58](../../layer/58/README.md) : Changed
* [Layer 55](../../layer/55/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Added
