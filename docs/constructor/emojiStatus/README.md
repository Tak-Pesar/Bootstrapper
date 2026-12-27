[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / emojiStatus

# emojiStatus

An emoji status

```tl
emojiStatus#e7ff068a flags:# document_id:long until:flags.0?int = EmojiStatus;
```

* ID : `#e7ff068a`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/emojiStatus/](https://tl.liveproto.dev/constructor/emojiStatus/)
* Telegram docs : [core.telegram.org/constructor/emojiStatus](https://core.telegram.org/constructor/emojiStatus)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `document_id` | `long` | Required | Custom emoji document ID |
| `until` | `int` | Optional `flags.0` | If set, the emoji status will be active until the specified unixtime |

## Type

[`EmojiStatus`](../../type/EmojiStatus/README.md)

Other constructors of this type : [`emojiStatusEmpty`](../../constructor/emojiStatusEmpty/README.md) , [`emojiStatusCollectible`](../../constructor/emojiStatusCollectible/README.md) , [`inputEmojiStatusCollectible`](../../constructor/inputEmojiStatusCollectible/README.md)

## Related

[`emojiStatusCollectible`](../../constructor/emojiStatusCollectible/README.md) , [`emojiStatusEmpty`](../../constructor/emojiStatusEmpty/README.md) , [`inputEmojiStatusCollectible`](../../constructor/inputEmojiStatusCollectible/README.md) , [`updateUserEmojiStatus`](../../constructor/updateUserEmojiStatus/README.md) , [`channelAdminLogEventActionChangeEmojiStatus`](../../constructor/channelAdminLogEventActionChangeEmojiStatus/README.md) , [`contactStatus`](../../constructor/contactStatus/README.md) , [`emojiGroup`](../../constructor/emojiGroup/README.md) , [`emojiKeyword`](../../constructor/emojiKeyword/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 145](../../layer/145/README.md) : Added
