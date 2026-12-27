[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / stickerSet

# stickerSet

Represents a stickerset (stickerpack)

```tl
stickerSet#2dd14edc flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true emojis:flags.7?true text_color:flags.9?true channel_emoji_status:flags.10?true creator:flags.11?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumbs:flags.4?Vector<PhotoSize> thumb_dc_id:flags.4?int thumb_version:flags.4?int thumb_document_id:flags.8?long count:int hash:int = StickerSet;
```

* ID : `#2dd14edc`
* Schema : API , Layer 233
* Added : [Layer 29](../../layer/29/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stickerSet/](https://tl.liveproto.dev/constructor/stickerSet/)
* Telegram docs : [core.telegram.org/constructor/stickerSet](https://core.telegram.org/constructor/stickerSet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `archived` | `true` | Flag `flags.1` | Whether this stickerset was archived (due to too many saved stickers in the current account) |
| `official` | `true` | Flag `flags.2` | Is this stickerset official |
| `masks` | `true` | Flag `flags.3` | Is this a mask stickerset |
| `emojis` | `true` | Flag `flags.7` | This is a custom emoji stickerset |
| `text_color` | `true` | Flag `flags.9` | Whether the color of this TGS custom emoji stickerset should be changed to the text color when used in messages, the accent color if used as emoji status, white on chat photos, or another appropriate color based on context |
| `channel_emoji_status` | `true` | Flag `flags.10` | If set, this custom emoji stickerset can be used in channel/supergroup emoji statuses |
| `creator` | `true` | Flag `flags.11` | Whether we created this stickerset |
| `installed_date` | `int` | Optional `flags.0` | When was this stickerset installed |
| `id` | `long` | Required | ID of the stickerset |
| `access_hash` | `long` | Required | Access hash of stickerset |
| `title` | `string` | Required | Title of stickerset |
| `short_name` | `string` | Required | Short name of stickerset, used when sharing stickerset using stickerset deep links |
| `thumbs` | `Vector<`[`PhotoSize`](../../type/PhotoSize/README.md)`>` | Optional `flags.4` | Stickerset thumbnail |
| `thumb_dc_id` | `int` | Optional `flags.4` | DC ID of thumbnail |
| `thumb_version` | `int` | Optional `flags.4` | Thumbnail version |
| `thumb_document_id` | `long` | Optional `flags.8` | Document ID of custom emoji thumbnail, fetch the document using [messages.getCustomEmojiDocuments](../../method/messages.getCustomEmojiDocuments/README.md) |
| `count` | `int` | Required | Number of stickers in pack |
| `hash` | `int` | Required | Hash |

## Type

[`StickerSet`](../../type/StickerSet/README.md)

## Related

[`stickerSetCovered`](../../constructor/stickerSetCovered/README.md) , [`updateStickerSets`](../../constructor/updateStickerSets/README.md) , [`inputStickerSetDice`](../../constructor/inputStickerSetDice/README.md) , [`inputStickerSetEmpty`](../../constructor/inputStickerSetEmpty/README.md) , [`inputStickerSetID`](../../constructor/inputStickerSetID/README.md) , [`inputStickerSetItem`](../../constructor/inputStickerSetItem/README.md) , [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md) , [`stickerSetFullCovered`](../../constructor/stickerSetFullCovered/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 168](../../layer/168/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 144](../../layer/144/README.md) : Changed
* [Layer 139](../../layer/139/README.md) : Changed
* [Layer 138](../../layer/138/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Changed
* [Layer 101](../../layer/101/README.md) : Changed
* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 97](../../layer/97/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 32](../../layer/32/README.md) : Changed
* [Layer 29](../../layer/29/README.md) : Added
