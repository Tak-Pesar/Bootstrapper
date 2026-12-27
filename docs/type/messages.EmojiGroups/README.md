[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / EmojiGroups

# messages.EmojiGroups

Represents a list of emoji categories

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.EmojiGroups/](https://tl.liveproto.dev/type/messages.EmojiGroups/)
* Telegram docs : [core.telegram.org/type/messages.EmojiGroups](https://core.telegram.org/type/messages.EmojiGroups)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.emojiGroupsNotModified`](../../constructor/messages.emojiGroupsNotModified/README.md) | `#6fb4ad87` | The list of emoji categories hasn't changed |
| [`messages.emojiGroups`](../../constructor/messages.emojiGroups/README.md) | `#881fb94b` | Represents a list of emoji categories |

## Signature

```tl
messages.emojiGroupsNotModified#6fb4ad87 = messages.EmojiGroups;
messages.emojiGroups#881fb94b hash:int groups:Vector<EmojiGroup> = messages.EmojiGroups;
```

## Used by

### Returned by 4

[`messages.getEmojiGroups`](../../method/messages.getEmojiGroups/README.md) , [`messages.getEmojiProfilePhotoGroups`](../../method/messages.getEmojiProfilePhotoGroups/README.md) , [`messages.getEmojiStatusGroups`](../../method/messages.getEmojiStatusGroups/README.md) , [`messages.getEmojiStickerGroups`](../../method/messages.getEmojiStickerGroups/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
