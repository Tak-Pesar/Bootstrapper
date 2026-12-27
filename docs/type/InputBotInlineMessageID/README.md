[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputBotInlineMessageID

# InputBotInlineMessageID

Represents a sent inline message from the perspective of a bot

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputBotInlineMessageID/](https://tl.liveproto.dev/type/InputBotInlineMessageID/)
* Telegram docs : [core.telegram.org/type/InputBotInlineMessageID](https://core.telegram.org/type/InputBotInlineMessageID)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputBotInlineMessageID`](../../constructor/inputBotInlineMessageID/README.md) | `#890c3d89` | Represents a sent inline message from the perspective of a bot (legacy constructor) |
| [`inputBotInlineMessageID64`](../../constructor/inputBotInlineMessageID64/README.md) | `#b6d915d7` | Represents a sent inline message from the perspective of a bot |

## Signature

```tl
inputBotInlineMessageID#890c3d89 dc_id:int id:long access_hash:long = InputBotInlineMessageID;
inputBotInlineMessageID64#b6d915d7 dc_id:int owner_id:long id:int access_hash:long = InputBotInlineMessageID;
```

## Used by

### Returned by 1

[`messages.setBotGuestChatResult`](../../method/messages.setBotGuestChatResult/README.md)

### Accepted by 4

[`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.editInlineBotMessageWidgetData`](../../method/messages.editInlineBotMessageWidgetData/README.md) , [`messages.getInlineGameHighScores`](../../method/messages.getInlineGameHighScores/README.md) , [`messages.setInlineGameScore`](../../method/messages.setInlineGameScore/README.md)

### Contained in 4

[`updateBotInlineSend`](../../constructor/updateBotInlineSend/README.md) , [`updateInlineBotCallbackQuery`](../../constructor/updateInlineBotCallbackQuery/README.md) , [`updateInlineBotWidgetQuery`](../../constructor/updateInlineBotWidgetQuery/README.md) , [`webViewMessageSent`](../../constructor/webViewMessageSent/README.md)

## Layer history

* [Layer 51](../../layer/51/README.md) : Added
