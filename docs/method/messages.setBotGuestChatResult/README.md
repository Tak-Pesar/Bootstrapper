[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setBotGuestChatResult

# messages.setBotGuestChatResult

Bots may use this method to answer a guest mode query received via an [updateBotGuestChatQuery](../../constructor/updateBotGuestChatQuery/README.md) update, providing the message to post into the chat as a guest, see here for more info

```tl
messages.setBotGuestChatResult#b8f106e3 query_id:long result:InputBotInlineResult = InputBotInlineMessageID;
```

* ID : `#b8f106e3`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setBotGuestChatResult/](https://tl.liveproto.dev/method/messages.setBotGuestChatResult/)
* Telegram docs : [core.telegram.org/method/messages.setBotGuestChatResult](https://core.telegram.org/method/messages.setBotGuestChatResult)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `query_id` | `long` | Required | Query identifier from the [updateBotGuestChatQuery](../../constructor/updateBotGuestChatQuery/README.md).query\_id field |
| `result` | [`InputBotInlineResult`](../../type/InputBotInlineResult/README.md) | Required | The result to send as the answer to the query |

## Result

[`InputBotInlineMessageID`](../../type/InputBotInlineMessageID/README.md)

Constructors that can be returned : [`inputBotInlineMessageID`](../../constructor/inputBotInlineMessageID/README.md) , [`inputBotInlineMessageID64`](../../constructor/inputBotInlineMessageID64/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `USER_BOT_INVALID` | User accounts must provide the bot method parameter when calling this method. If there is no such method parameter, this method can only be invoked by bot accounts |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`messages.setBotPrecheckoutResults`](../../method/messages.setBotPrecheckoutResults/README.md) , [`messages.setBotShippingResults`](../../method/messages.setBotShippingResults/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md) , [`messages.setChatTheme`](../../method/messages.setChatTheme/README.md) , [`messages.setBotCallbackAnswer`](../../method/messages.setBotCallbackAnswer/README.md) , [`messages.setChatAvailableReactions`](../../method/messages.setChatAvailableReactions/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
