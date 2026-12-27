[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getGameHighScores

# messages.getGameHighScores

Get highscores of a game

```tl
messages.getGameHighScores#e822649d peer:InputPeer id:int user_id:InputUser = messages.HighScores;
```

* ID : `#e822649d`
* Schema : API , Layer 233
* Added : [Layer 57](../../layer/57/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getGameHighScores/](https://tl.liveproto.dev/method/messages.getGameHighScores/)
* Telegram docs : [core.telegram.org/method/messages.getGameHighScores](https://core.telegram.org/method/messages.getGameHighScores)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Where was the game sent |
| `id` | `int` | Required | ID of message with game media attachment |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | Get high scores made by a certain user |

## Result

[`messages.HighScores`](../../type/messages.HighScores/README.md)

Constructors that can be returned : [`messages.highScores`](../../constructor/messages.highScores/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`messages.getInlineGameHighScores`](../../method/messages.getInlineGameHighScores/README.md) , [`messages.setGameScore`](../../method/messages.setGameScore/README.md) , [`messages.setInlineGameScore`](../../method/messages.setInlineGameScore/README.md) , [`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md)

## Layer history

* [Layer 57](../../layer/57/README.md) : Added
