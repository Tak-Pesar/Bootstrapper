[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / foundStickerSets

# messages.foundStickerSets

Found stickersets

```tl
messages.foundStickerSets#8af09dd2 hash:long sets:Vector<StickerSetCovered> = messages.FoundStickerSets;
```

* ID : `#8af09dd2`
* Schema : API , Layer 233
* Added : [Layer 76](../../layer/76/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.foundStickerSets/](https://tl.liveproto.dev/constructor/messages.foundStickerSets/)
* Telegram docs : [core.telegram.org/constructor/messages.foundStickerSets](https://core.telegram.org/constructor/messages.foundStickerSets)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |
| `sets` | `Vector<`[`StickerSetCovered`](../../type/StickerSetCovered/README.md)`>` | Required | Found stickersets |

## Type

[`messages.FoundStickerSets`](../../type/messages.FoundStickerSets/README.md)

Other constructors of this type : [`messages.foundStickerSetsNotModified`](../../constructor/messages.foundStickerSetsNotModified/README.md)

## Related

[`messages.foundStickerSetsNotModified`](../../constructor/messages.foundStickerSetsNotModified/README.md) , [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md) , [`messages.foundStickersNotModified`](../../constructor/messages.foundStickersNotModified/README.md) , [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`messages.stickerSetInstallResultArchive`](../../constructor/messages.stickerSetInstallResultArchive/README.md) , [`messages.stickerSetInstallResultSuccess`](../../constructor/messages.stickerSetInstallResultSuccess/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Added
