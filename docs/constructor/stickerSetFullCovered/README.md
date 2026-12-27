[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / stickerSetFullCovered

# stickerSetFullCovered

```tl
stickerSetFullCovered#40d13c0e set:StickerSet packs:Vector<StickerPack> keywords:Vector<StickerKeyword> documents:Vector<Document> = StickerSetCovered;
```

* ID : `#40d13c0e`
* Schema : API , Layer 233
* Added : [Layer 144](../../layer/144/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stickerSetFullCovered/](https://tl.liveproto.dev/constructor/stickerSetFullCovered/)
* Telegram docs : [core.telegram.org/constructor/stickerSetFullCovered](https://core.telegram.org/constructor/stickerSetFullCovered)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `set` | [`StickerSet`](../../type/StickerSet/README.md) | Required | Stickerset |
| `packs` | `Vector<`[`StickerPack`](../../type/StickerPack/README.md)`>` | Required | Emoji information about every sticker in the stickerset |
| `keywords` | `Vector<`[`StickerKeyword`](../../type/StickerKeyword/README.md)`>` | Required | Keywords for some or every sticker in the stickerset |
| `documents` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required | Stickers |

## Type

[`StickerSetCovered`](../../type/StickerSetCovered/README.md)

Other constructors of this type : [`stickerSetCovered`](../../constructor/stickerSetCovered/README.md) , [`stickerSetMultiCovered`](../../constructor/stickerSetMultiCovered/README.md) , [`stickerSetNoCovered`](../../constructor/stickerSetNoCovered/README.md)

## Related

[`stickerSetCovered`](../../constructor/stickerSetCovered/README.md) , [`stickerSetMultiCovered`](../../constructor/stickerSetMultiCovered/README.md) , [`stickerSetNoCovered`](../../constructor/stickerSetNoCovered/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md) , [`updateStickerSets`](../../constructor/updateStickerSets/README.md) , [`inputStickerSetDice`](../../constructor/inputStickerSetDice/README.md) , [`inputStickerSetEmpty`](../../constructor/inputStickerSetEmpty/README.md) , [`inputStickerSetID`](../../constructor/inputStickerSetID/README.md)

## Layer history

* [Layer 147](../../layer/147/README.md) : Changed
* [Layer 144](../../layer/144/README.md) : Added
