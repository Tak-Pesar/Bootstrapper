[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / emojiStatusCollectible

# emojiStatusCollectible

An owned or hosted collectible gift as emoji status

```tl
emojiStatusCollectible#7184603b flags:# collectible_id:long document_id:long title:string slug:string pattern_document_id:long center_color:int edge_color:int pattern_color:int text_color:int until:flags.0?int = EmojiStatus;
```

* ID : `#7184603b`
* Schema : API , Layer 233
* Added : [Layer 198](../../layer/198/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/emojiStatusCollectible/](https://tl.liveproto.dev/constructor/emojiStatusCollectible/)
* Telegram docs : [core.telegram.org/constructor/emojiStatusCollectible](https://core.telegram.org/constructor/emojiStatusCollectible)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `collectible_id` | `long` | Required | ID of the collectible (from [starGiftUnique](../../constructor/starGiftUnique/README.md).id) |
| `document_id` | `long` | Required | ID of the custom emoji representing the status |
| `title` | `string` | Required | Name of the collectible |
| `slug` | `string` | Required | Unique identifier of the collectible that may be used to create a collectible gift link for the current collectible, or to fetch further info about the collectible using [payments.getUniqueStarGift](../../method/payments.getUniqueStarGift/README.md) |
| `pattern_document_id` | `long` | Required | The ID of a pattern to apply on the profile's backdrop, correlated to the [starGiftAttributePattern](../../constructor/starGiftAttributePattern/README.md) from the gift in slug |
| `center_color` | `int` | Required | Color of the center of the profile backdrop in RGB24 format, from the gift's [starGiftAttributeBackdrop](../../constructor/starGiftAttributeBackdrop/README.md) |
| `edge_color` | `int` | Required | Color of the edges of the profile backdrop in RGB24 format, from the gift's [starGiftAttributeBackdrop](../../constructor/starGiftAttributeBackdrop/README.md) |
| `pattern_color` | `int` | Required | Color of the pattern\_document\_id applied on the profile backdrop in RGB24 format, from the gift's [starGiftAttributeBackdrop](../../constructor/starGiftAttributeBackdrop/README.md) |
| `text_color` | `int` | Required | Color of text on the profile backdrop in RGB24 format, from the gift's [starGiftAttributeBackdrop](../../constructor/starGiftAttributeBackdrop/README.md) |
| `until` | `int` | Optional `flags.0` | If set, the emoji status will be active until the specified unixtime |

## Type

[`EmojiStatus`](../../type/EmojiStatus/README.md)

Other constructors of this type : [`emojiStatusEmpty`](../../constructor/emojiStatusEmpty/README.md) , [`emojiStatus`](../../constructor/emojiStatus/README.md) , [`inputEmojiStatusCollectible`](../../constructor/inputEmojiStatusCollectible/README.md)

## Related

[`inputEmojiStatusCollectible`](../../constructor/inputEmojiStatusCollectible/README.md) , [`emojiStatus`](../../constructor/emojiStatus/README.md) , [`emojiStatusEmpty`](../../constructor/emojiStatusEmpty/README.md) , [`updateUserEmojiStatus`](../../constructor/updateUserEmojiStatus/README.md) , [`channelAdminLogEventActionChangeEmojiStatus`](../../constructor/channelAdminLogEventActionChangeEmojiStatus/README.md) , [`contactStatus`](../../constructor/contactStatus/README.md) , [`emojiGroup`](../../constructor/emojiGroup/README.md) , [`emojiKeyword`](../../constructor/emojiKeyword/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Added
