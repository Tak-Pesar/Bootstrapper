[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getInlineBotResults

# messages.getInlineBotResults

Query an inline bot

```tl
messages.getInlineBotResults#514e999d flags:# bot:InputUser peer:InputPeer geo_point:flags.0?InputGeoPoint query:string offset:string = messages.BotResults;
```

* ID : `#514e999d`
* Schema : API , Layer 233
* Added : [Layer 45](../../layer/45/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getInlineBotResults/](https://tl.liveproto.dev/method/messages.getInlineBotResults/)
* Telegram docs : [core.telegram.org/method/messages.getInlineBotResults](https://core.telegram.org/method/messages.getInlineBotResults)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot to query |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The currently opened chat |
| `geo_point` | [`InputGeoPoint`](../../type/InputGeoPoint/README.md) | Optional `flags.0` | The geolocation, if requested |
| `query` | `string` | Required | The query |
| `offset` | `string` | Required | The offset within the results, will be passed directly as-is to the bot |

## Result

[`messages.BotResults`](../../type/messages.BotResults/README.md)

Constructors that can be returned : [`messages.botResults`](../../constructor/messages.botResults/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INLINE_DISABLED` | This bot can't be used in inline mode |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `BOT_RESPONSE_TIMEOUT` | A timeout occurred while fetching data from the bot |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| -503 | `Timeout` | Timeout while fetching data |

## Related

[`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.setBotPrecheckoutResults`](../../method/messages.setBotPrecheckoutResults/README.md) , [`messages.setBotShippingResults`](../../method/messages.setBotShippingResults/README.md) , [`messages.setBotGuestChatResult`](../../method/messages.setBotGuestChatResult/README.md) , [`messages.editInlineBotMessageWidgetData`](../../method/messages.editInlineBotMessageWidgetData/README.md) , [`messages.getBotApp`](../../method/messages.getBotApp/README.md)

## Layer history

* [Layer 51](../../layer/51/README.md) : Changed
* [Layer 45](../../layer/45/README.md) : Added
