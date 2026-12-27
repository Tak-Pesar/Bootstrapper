[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / EmojiGameInfo

# messages.EmojiGameInfo

Dice game information

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.EmojiGameInfo/](https://tl.liveproto.dev/type/messages.EmojiGameInfo/)
* Telegram docs : [core.telegram.org/type/messages.EmojiGameInfo](https://core.telegram.org/type/messages.EmojiGameInfo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.emojiGameUnavailable`](../../constructor/messages.emojiGameUnavailable/README.md) | `#59e65335` | Dice game information |
| [`messages.emojiGameDiceInfo`](../../constructor/messages.emojiGameDiceInfo/README.md) | `#44e56023` | Dice game information |

## Signature

```tl
messages.emojiGameUnavailable#59e65335 = messages.EmojiGameInfo;
messages.emojiGameDiceInfo#44e56023 flags:# game_hash:string prev_stake:long current_streak:int params:Vector<int> plays_left:flags.0?int = messages.EmojiGameInfo;
```

## Used by

### Returned by 1

[`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md)

### Contained in 1

[`updateEmojiGameInfo`](../../constructor/updateEmojiGameInfo/README.md)

## Layer history

* [Layer 221](../../layer/221/README.md) : Added
