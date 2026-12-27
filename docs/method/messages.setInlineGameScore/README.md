[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setInlineGameScore

# messages.setInlineGameScore

Use this method to set the score of the specified user in a game sent as an inline message (bots only)

```tl
messages.setInlineGameScore#15ad9f64 flags:# edit_message:flags.0?true force:flags.1?true id:InputBotInlineMessageID user_id:InputUser score:int = Bool;
```

* ID : `#15ad9f64`
* Schema : API , Layer 233
* Added : [Layer 56](../../layer/56/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setInlineGameScore/](https://tl.liveproto.dev/method/messages.setInlineGameScore/)
* Telegram docs : [core.telegram.org/method/messages.setInlineGameScore](https://core.telegram.org/method/messages.setInlineGameScore)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `edit_message` | `true` | Flag `flags.0` | Set this flag if the game message should be automatically edited to include the current scoreboard |
| `force` | `true` | Flag `flags.1` | Set this flag if the high score is allowed to decrease. This can be useful when fixing mistakes or banning cheaters |
| `id` | [`InputBotInlineMessageID`](../../type/InputBotInlineMessageID/README.md) | Required | ID of the inline message |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | User identifier |
| `score` | `int` | Required | New score |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`messages.getInlineGameHighScores`](../../method/messages.getInlineGameHighScores/README.md) , [`messages.setGameScore`](../../method/messages.setGameScore/README.md) , [`messages.getGameHighScores`](../../method/messages.getGameHighScores/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.getPreparedInlineMessage`](../../method/messages.getPreparedInlineMessage/README.md)

## Layer history

* [Layer 61](../../layer/61/README.md) : Changed
* [Layer 57](../../layer/57/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Added
