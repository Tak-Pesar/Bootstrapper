[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / emojiGameDiceInfo

# messages.emojiGameDiceInfo

Dice game information

```tl
messages.emojiGameDiceInfo#44e56023 flags:# game_hash:string prev_stake:long current_streak:int params:Vector<int> plays_left:flags.0?int = messages.EmojiGameInfo;
```

* ID : `#44e56023`
* Schema : API , Layer 233
* Added : [Layer 221](../../layer/221/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.emojiGameDiceInfo/](https://tl.liveproto.dev/constructor/messages.emojiGameDiceInfo/)
* Telegram docs : [core.telegram.org/constructor/messages.emojiGameDiceInfo](https://core.telegram.org/constructor/messages.emojiGameDiceInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `game_hash` | `string` | Required | Game hash |
| `prev_stake` | `long` | Required | Previous stake |
| `current_streak` | `int` | Required | Current streak |
| `params` | `Vector<int>` | Required | Parameters |
| `plays_left` | `int` | Optional `flags.0` | Plays left |

## Type

[`messages.EmojiGameInfo`](../../type/messages.EmojiGameInfo/README.md)

Other constructors of this type : [`messages.emojiGameUnavailable`](../../constructor/messages.emojiGameUnavailable/README.md)

## Related

[`messages.emojiGameOutcome`](../../constructor/messages.emojiGameOutcome/README.md) , [`messages.emojiGameUnavailable`](../../constructor/messages.emojiGameUnavailable/README.md) , [`messages.emojiGroups`](../../constructor/messages.emojiGroups/README.md) , [`messages.emojiGroupsNotModified`](../../constructor/messages.emojiGroupsNotModified/README.md)

## Layer history

* [Layer 221](../../layer/221/README.md) : Added
