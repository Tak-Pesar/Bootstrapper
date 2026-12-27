[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setBotCallbackAnswer

# messages.setBotCallbackAnswer

Set the callback answer to a user button press (bots only)

```tl
messages.setBotCallbackAnswer#d58f130a flags:# alert:flags.1?true query_id:long message:flags.0?string url:flags.2?string cache_time:int = Bool;
```

* ID : `#d58f130a`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setBotCallbackAnswer/](https://tl.liveproto.dev/method/messages.setBotCallbackAnswer/)
* Telegram docs : [core.telegram.org/method/messages.setBotCallbackAnswer](https://core.telegram.org/method/messages.setBotCallbackAnswer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `alert` | `true` | Flag `flags.1` | Whether to show the message as a popup instead of a toast notification |
| `query_id` | `long` | Required | Query ID |
| `message` | `string` | Optional `flags.0` | Popup to show |
| `url` | `string` | Optional `flags.2` | URL to open |
| `cache_time` | `int` | Required | Cache validity |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_TOO_LONG` | The provided message is too long |
| 400 | `QUERY_ID_INVALID` | The query ID is invalid |
| 400 | `URL_INVALID` | Invalid URL provided |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md) , [`messages.setBotWidgetQueryAnswer`](../../method/messages.setBotWidgetQueryAnswer/README.md) , [`messages.getBotWidgetQueryAnswer`](../../method/messages.getBotWidgetQueryAnswer/README.md) , [`messages.setBotPrecheckoutResults`](../../method/messages.setBotPrecheckoutResults/README.md) , [`messages.setBotShippingResults`](../../method/messages.setBotShippingResults/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md) , [`messages.setBotGuestChatResult`](../../method/messages.setBotGuestChatResult/README.md) , [`messages.startBot`](../../method/messages.startBot/README.md)

## Layer history

* [Layer 58](../../layer/58/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Added
