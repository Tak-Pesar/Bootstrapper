[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / savePreparedInlineMessage

# messages.savePreparedInlineMessage

Save a prepared inline message, to be shared by the user of the mini app using a web\_app\_send\_prepared\_message event

```tl
messages.savePreparedInlineMessage#f21f7f2f flags:# result:InputBotInlineResult user_id:InputUser peer_types:flags.0?Vector<InlineQueryPeerType> = messages.BotPreparedInlineMessage;
```

* ID : `#f21f7f2f`
* Schema : API , Layer 233
* Added : [Layer 193](../../layer/193/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.savePreparedInlineMessage/](https://tl.liveproto.dev/method/messages.savePreparedInlineMessage/)
* Telegram docs : [core.telegram.org/method/messages.savePreparedInlineMessage](https://core.telegram.org/method/messages.savePreparedInlineMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `result` | [`InputBotInlineResult`](../../type/InputBotInlineResult/README.md) | Required | The message |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user to whom the web\_app\_send\_prepared\_message event event will be sent |
| `peer_types` | `Vector<`[`InlineQueryPeerType`](../../type/InlineQueryPeerType/README.md)`>` | Optional `flags.0` | Types of chats where this message can be sent |

## Result

[`messages.BotPreparedInlineMessage`](../../type/messages.BotPreparedInlineMessage/README.md)

Constructors that can be returned : [`messages.botPreparedInlineMessage`](../../constructor/messages.botPreparedInlineMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `RESULT_ID_INVALID` | One of the specified result IDs is invalid |
| 400 | `SEND_MESSAGE_GAME_INVALID` | An [inputBotInlineMessageGame](../../constructor/inputBotInlineMessageGame/README.md) can only be contained in an [inputBotInlineResultGame](../../constructor/inputBotInlineResultGame/README.md), not in an [inputBotInlineResult](../../constructor/inputBotInlineResult/README.md)/[inputBotInlineResultPhoto](../../constructor/inputBotInlineResultPhoto/README.md)/etc |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`messages.getPreparedInlineMessage`](../../method/messages.getPreparedInlineMessage/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.editInlineBotMessageWidgetData`](../../method/messages.editInlineBotMessageWidgetData/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Added
