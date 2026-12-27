[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / stickerSet

# messages.stickerSet

Stickerset and stickers inside it

```tl
messages.stickerSet#6e153f16 set:StickerSet packs:Vector<StickerPack> keywords:Vector<StickerKeyword> documents:Vector<Document> = messages.StickerSet;
```

* ID : `#6e153f16`
* Schema : API , Layer 233
* Added : [Layer 29](../../layer/29/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.stickerSet/](https://tl.liveproto.dev/constructor/messages.stickerSet/)
* Telegram docs : [core.telegram.org/constructor/messages.stickerSet](https://core.telegram.org/constructor/messages.stickerSet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `set` | [`StickerSet`](../../type/StickerSet/README.md) | Required | The stickerset |
| `packs` | `Vector<`[`StickerPack`](../../type/StickerPack/README.md)`>` | Required | Emoji info for stickers |
| `keywords` | `Vector<`[`StickerKeyword`](../../type/StickerKeyword/README.md)`>` | Required | Keywords for some or every sticker in the stickerset |
| `documents` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required | Stickers in stickerset |

## Type

[`messages.StickerSet`](../../type/messages.StickerSet/README.md)

Other constructors of this type : [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md)

## Related

[`messages.foundStickerSets`](../../constructor/messages.foundStickerSets/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md) , [`messages.foundStickerSetsNotModified`](../../constructor/messages.foundStickerSetsNotModified/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`messages.stickerSetInstallResultArchive`](../../constructor/messages.stickerSetInstallResultArchive/README.md) , [`messages.stickerSetInstallResultSuccess`](../../constructor/messages.stickerSetInstallResultSuccess/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md) , [`messages.archivedStickers`](../../constructor/messages.archivedStickers/README.md)

## Layer history

* [Layer 147](../../layer/147/README.md) : Changed
* [Layer 29](../../layer/29/README.md) : Added
