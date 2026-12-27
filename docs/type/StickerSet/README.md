[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StickerSet

# StickerSet

Represents a stickerset (stickerpack)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StickerSet/](https://tl.liveproto.dev/type/StickerSet/)
* Telegram docs : [core.telegram.org/type/StickerSet](https://core.telegram.org/type/StickerSet)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`stickerSet`](../../constructor/stickerSet/README.md) | `#2dd14edc` | Represents a stickerset (stickerpack) |

## Signature

```tl
stickerSet#2dd14edc flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true emojis:flags.7?true text_color:flags.9?true channel_emoji_status:flags.10?true creator:flags.11?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumbs:flags.4?Vector<PhotoSize> thumb_dc_id:flags.4?int thumb_version:flags.4?int thumb_document_id:flags.8?long count:int hash:int = StickerSet;
```

## Used by

### Contained in 7

[`channelFull`](../../constructor/channelFull/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md) , [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`stickerSetCovered`](../../constructor/stickerSetCovered/README.md) , [`stickerSetFullCovered`](../../constructor/stickerSetFullCovered/README.md) , [`stickerSetMultiCovered`](../../constructor/stickerSetMultiCovered/README.md) , [`stickerSetNoCovered`](../../constructor/stickerSetNoCovered/README.md)

## Layer history

* [Layer 29](../../layer/29/README.md) : Added
