[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / emojiGroups

# messages.emojiGroups

Represents a list of emoji categories

```tl
messages.emojiGroups#881fb94b hash:int groups:Vector<EmojiGroup> = messages.EmojiGroups;
```

* ID : `#881fb94b`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.emojiGroups/](https://tl.liveproto.dev/constructor/messages.emojiGroups/)
* Telegram docs : [core.telegram.org/constructor/messages.emojiGroups](https://core.telegram.org/constructor/messages.emojiGroups)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |
| `groups` | `Vector<`[`EmojiGroup`](../../type/EmojiGroup/README.md)`>` | Required | A list of emoji categories |

## Type

[`messages.EmojiGroups`](../../type/messages.EmojiGroups/README.md)

Other constructors of this type : [`messages.emojiGroupsNotModified`](../../constructor/messages.emojiGroupsNotModified/README.md)

## Related

[`messages.emojiGroupsNotModified`](../../constructor/messages.emojiGroupsNotModified/README.md) , [`messages.emojiGameOutcome`](../../constructor/messages.emojiGameOutcome/README.md) , [`messages.emojiGameUnavailable`](../../constructor/messages.emojiGameUnavailable/README.md) , [`messages.emojiGameDiceInfo`](../../constructor/messages.emojiGameDiceInfo/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
