[Overview](../../README.md) / [Methods](../../methods.md) / [stickers](../../methods.md#stickers) / createStickerSet

# stickers.createStickerSet

Create a stickerset

```tl
stickers.createStickerSet#9021ab67 flags:# masks:flags.0?true emojis:flags.5?true text_color:flags.6?true user_id:InputUser title:string short_name:string thumb:flags.2?InputDocument stickers:Vector<InputStickerSetItem> software:flags.3?string = messages.StickerSet;
```

* ID : `#9021ab67`
* Schema : API , Layer 233
* Added : [Layer 67](../../layer/67/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stickers.createStickerSet/](https://tl.liveproto.dev/method/stickers.createStickerSet/)
* Telegram docs : [core.telegram.org/method/stickers.createStickerSet](https://core.telegram.org/method/stickers.createStickerSet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `masks` | `true` | Flag `flags.0` | Whether this is a mask stickerset |
| `emojis` | `true` | Flag `flags.5` | Whether this is a custom emoji stickerset |
| `text_color` | `true` | Flag `flags.6` | Whether the color of TGS custom emojis contained in this set should be changed to the text color when used in messages, the accent color if used as emoji status, white on chat photos, or another appropriate color based on context. For custom emoji stickersets only |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | Stickerset owner |
| `title` | `string` | Required | Stickerset name, 1-64 chars |
| `short_name` | `string` | Required | Short name of sticker set, to be used in sticker deep links . Can contain only english letters, digits and underscores. Must begin with a letter, can't contain consecutive underscores and, if called by a bot, must end in "\_by\_\<bot\_username\>". \<bot\_username\> is case insensitive. 1-64 characters |
| `thumb` | [`InputDocument`](../../type/InputDocument/README.md) | Optional `flags.2` | Thumbnail |
| `stickers` | `Vector<`[`InputStickerSetItem`](../../type/InputStickerSetItem/README.md)`>` | Required | Stickers |
| `software` | `string` | Optional `flags.3` | Used when importing stickers using the sticker import SDKs, specifies the name of the software that created the stickers |

## Result

[`messages.StickerSet`](../../type/messages.StickerSet/README.md)

Constructors that can be returned : [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PACK_SHORT_NAME_INVALID` | Short pack name invalid |
| 400 | `PACK_SHORT_NAME_OCCUPIED` | A stickerpack with this name already exists |
| 400 | `PACK_TITLE_INVALID` | The stickerpack title is invalid |
| 400 | `PACK_TYPE_INVALID` | The masks and emojis flags are mutually exclusive |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STICKERS_EMPTY` | No sticker provided |
| 400 | `STICKER_EMOJI_INVALID` | Sticker emoji invalid |
| 400 | `STICKER_FILE_INVALID` | Sticker file invalid |
| 400 | `STICKER_GIF_DIMENSIONS` | The specified video sticker has invalid dimensions |
| 400 | `STICKER_PNG_DIMENSIONS` | Sticker png dimensions invalid |
| 400 | `STICKER_PNG_NOPNG` | One of the specified stickers is not a valid PNG file |
| 400 | `STICKER_TGS_NODOC` | You must send the animated sticker as a document |
| 400 | `STICKER_TGS_NOTGS` | Invalid TGS sticker provided |
| 400 | `STICKER_THUMB_PNG_NOPNG` | Incorrect stickerset thumb file provided, PNG / WEBP expected |
| 400 | `STICKER_THUMB_TGS_NOTGS` | Incorrect stickerset TGS thumb file provided |
| 400 | `STICKER_VIDEO_BIG` | The specified video sticker is too big |
| 400 | `STICKER_VIDEO_NODOC` | You must send the video sticker as a document |
| 400 | `STICKER_VIDEO_NOWEBM` | The specified video sticker is not in webm format |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`stickers.deleteStickerSet`](../../method/stickers.deleteStickerSet/README.md) , [`stickers.renameStickerSet`](../../method/stickers.renameStickerSet/README.md) , [`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.removeStickerFromSet`](../../method/stickers.removeStickerFromSet/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md) , [`stickers.changeSticker`](../../method/stickers.changeSticker/README.md) , [`stickers.replaceSticker`](../../method/stickers.replaceSticker/README.md) , [`stickers.changeStickerPosition`](../../method/stickers.changeStickerPosition/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 154](../../layer/154/README.md) : Changed
* [Layer 139](../../layer/139/README.md) : Changed
* [Layer 130](../../layer/130/README.md) : Changed
* [Layer 112](../../layer/112/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Changed
* [Layer 67](../../layer/67/README.md) : Added
