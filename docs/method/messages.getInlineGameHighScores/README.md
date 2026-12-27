[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getInlineGameHighScores

# messages.getInlineGameHighScores

Get highscores of a game sent using an inline bot

```tl
messages.getInlineGameHighScores#f635e1b id:InputBotInlineMessageID user_id:InputUser = messages.HighScores;
```

* ID : `#0f635e1b`
* Schema : API , Layer 233
* Added : [Layer 57](../../layer/57/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getInlineGameHighScores/](https://tl.liveproto.dev/method/messages.getInlineGameHighScores/)
* Telegram docs : [core.telegram.org/method/messages.getInlineGameHighScores](https://core.telegram.org/method/messages.getInlineGameHighScores)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`InputBotInlineMessageID`](../../type/InputBotInlineMessageID/README.md) | Required | ID of inline message |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | Get high scores of a certain user |

## Result

[`messages.HighScores`](../../type/messages.HighScores/README.md)

Constructors that can be returned : [`messages.highScores`](../../constructor/messages.highScores/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`messages.getGameHighScores`](../../method/messages.getGameHighScores/README.md) , [`messages.setInlineGameScore`](../../method/messages.setInlineGameScore/README.md) , [`messages.setGameScore`](../../method/messages.setGameScore/README.md) , [`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.getPreparedInlineMessage`](../../method/messages.getPreparedInlineMessage/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.savePreparedInlineMessage`](../../method/messages.savePreparedInlineMessage/README.md)

## Layer history

* [Layer 57](../../layer/57/README.md) : Added
