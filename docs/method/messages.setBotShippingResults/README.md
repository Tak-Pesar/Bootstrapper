[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setBotShippingResults

# messages.setBotShippingResults

If you sent an invoice requesting a shipping address and the parameter is\_flexible was specified, the bot will receive an [updateBotShippingQuery](../../constructor/updateBotShippingQuery/README.md) update. Use this method to reply to shipping queries

```tl
messages.setBotShippingResults#e5f672fa flags:# query_id:long error:flags.0?string shipping_options:flags.1?Vector<ShippingOption> = Bool;
```

* ID : `#e5f672fa`
* Schema : API , Layer 233
* Added : [Layer 64](../../layer/64/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setBotShippingResults/](https://tl.liveproto.dev/method/messages.setBotShippingResults/)
* Telegram docs : [core.telegram.org/method/messages.setBotShippingResults](https://core.telegram.org/method/messages.setBotShippingResults)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `query_id` | `long` | Required | Unique identifier for the query to be answered |
| `error` | `string` | Optional `flags.0` | Error message in human readable form that explains why it is impossible to complete the order (e.g. "Sorry, delivery to your desired address is unavailable"). Telegram will display this message to the user |
| `shipping_options` | `Vector<`[`ShippingOption`](../../type/ShippingOption/README.md)`>` | Optional `flags.1` | A vector of available shipping options |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `QUERY_ID_INVALID` | The query ID is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`messages.setBotPrecheckoutResults`](../../method/messages.setBotPrecheckoutResults/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md) , [`messages.setBotGuestChatResult`](../../method/messages.setBotGuestChatResult/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md) , [`messages.setBotCallbackAnswer`](../../method/messages.setBotCallbackAnswer/README.md) , [`messages.setBotWidgetQueryAnswer`](../../method/messages.setBotWidgetQueryAnswer/README.md) , [`messages.startBot`](../../method/messages.startBot/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
