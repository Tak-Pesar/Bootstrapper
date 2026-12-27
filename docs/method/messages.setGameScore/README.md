[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setGameScore

# messages.setGameScore

Use this method to set the score of the specified user in a game sent as a normal message (bots only)

```tl
messages.setGameScore#8ef8ecc0 flags:# edit_message:flags.0?true force:flags.1?true peer:InputPeer id:int user_id:InputUser score:int = Updates;
```

* ID : `#8ef8ecc0`
* Schema : API , Layer 233
* Added : [Layer 56](../../layer/56/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setGameScore/](https://tl.liveproto.dev/method/messages.setGameScore/)
* Telegram docs : [core.telegram.org/method/messages.setGameScore](https://core.telegram.org/method/messages.setGameScore)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `edit_message` | `true` | Flag `flags.0` | Set this flag if the game message should be automatically edited to include the current scoreboard |
| `force` | `true` | Flag `flags.1` | Set this flag if the high score is allowed to decrease. This can be useful when fixing mistakes or banning cheaters |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Unique identifier of target chat |
| `id` | `int` | Required | Identifier of the sent message |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | User identifier |
| `score` | `int` | Required | New score |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_SCORE_NOT_MODIFIED` | The score wasn't modified |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `SCORE_INVALID` | The specified game score is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`messages.setInlineGameScore`](../../method/messages.setInlineGameScore/README.md) , [`messages.getGameHighScores`](../../method/messages.getGameHighScores/README.md) , [`messages.getInlineGameHighScores`](../../method/messages.getInlineGameHighScores/README.md) , [`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md)

## Layer history

* [Layer 61](../../layer/61/README.md) : Changed
* [Layer 57](../../layer/57/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Added
