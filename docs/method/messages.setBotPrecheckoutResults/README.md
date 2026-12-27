[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setBotPrecheckoutResults

# messages.setBotPrecheckoutResults

```tl
messages.setBotPrecheckoutResults#9c2dd95 flags:# success:flags.1?true query_id:long error:flags.0?string = Bool;
```

* ID : `#09c2dd95`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setBotPrecheckoutResults/](https://tl.liveproto.dev/method/messages.setBotPrecheckoutResults/)
* Telegram docs : [core.telegram.org/method/messages.setBotPrecheckoutResults](https://core.telegram.org/method/messages.setBotPrecheckoutResults)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `success` | `true` | Flag `flags.1` | Set this flag if everything is alright (goods are available, etc.) and the bot is ready to proceed with the order, otherwise do not set it, and set the error field, instead |
| `query_id` | `long` | Required | Unique identifier for the query to be answered |
| `error` | `string` | Optional `flags.0` | Required if the success isn't set. Error message in human readable form that explains the reason for failure to proceed with the checkout (e.g. "Sorry, somebody just bought the last of our amazing black T-shirts while you were busy filling out your payment details. Please choose a different color or garment!"). Telegram will display this message to the user |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ERROR_TEXT_EMPTY` | The provided error message is empty |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`messages.setBotShippingResults`](../../method/messages.setBotShippingResults/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md) , [`messages.setBotGuestChatResult`](../../method/messages.setBotGuestChatResult/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md) , [`messages.setBotCallbackAnswer`](../../method/messages.setBotCallbackAnswer/README.md) , [`messages.setBotWidgetQueryAnswer`](../../method/messages.setBotWidgetQueryAnswer/README.md) , [`messages.startBot`](../../method/messages.startBot/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
