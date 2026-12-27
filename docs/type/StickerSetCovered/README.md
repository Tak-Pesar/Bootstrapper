[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StickerSetCovered

# StickerSetCovered

Stickerset preview

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StickerSetCovered/](https://tl.liveproto.dev/type/StickerSetCovered/)
* Telegram docs : [core.telegram.org/type/StickerSetCovered](https://core.telegram.org/type/StickerSetCovered)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`stickerSetCovered`](../../constructor/stickerSetCovered/README.md) | `#6410a5d2` | Stickerset with a single sticker as preview |
| [`stickerSetMultiCovered`](../../constructor/stickerSetMultiCovered/README.md) | `#3407e51b` | Stickerset, with multiple stickers as preview |
| [`stickerSetFullCovered`](../../constructor/stickerSetFullCovered/README.md) | `#40d13c0e` |  |
| [`stickerSetNoCovered`](../../constructor/stickerSetNoCovered/README.md) | `#77b15d1c` | Just the stickerset information, with no previews |

## Signature

```tl
stickerSetCovered#6410a5d2 set:StickerSet cover:Document = StickerSetCovered;
stickerSetMultiCovered#3407e51b set:StickerSet covers:Vector<Document> = StickerSetCovered;
stickerSetFullCovered#40d13c0e set:StickerSet packs:Vector<StickerPack> keywords:Vector<StickerKeyword> documents:Vector<Document> = StickerSetCovered;
stickerSetNoCovered#77b15d1c set:StickerSet = StickerSetCovered;
```

## Used by

### Returned by 1

[`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md)

### Contained in 6

[`messages.archivedStickers`](../../constructor/messages.archivedStickers/README.md) , [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md) , [`messages.foundStickerSets`](../../constructor/messages.foundStickerSets/README.md) , [`messages.myStickers`](../../constructor/messages.myStickers/README.md) , [`messages.stickerSetInstallResultArchive`](../../constructor/messages.stickerSetInstallResultArchive/README.md) , [`recentMeUrlStickerSet`](../../constructor/recentMeUrlStickerSet/README.md)

## Layer history

* [Layer 54](../../layer/54/README.md) : Added
