[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / stickerSetInstallResultArchive

# messages.stickerSetInstallResultArchive

The stickerset was installed, but since there are too many stickersets some were archived

```tl
messages.stickerSetInstallResultArchive#35e410a8 sets:Vector<StickerSetCovered> = messages.StickerSetInstallResult;
```

* ID : `#35e410a8`
* Schema : API , Layer 233
* Added : [Layer 54](../../layer/54/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.stickerSetInstallResultArchive/](https://tl.liveproto.dev/constructor/messages.stickerSetInstallResultArchive/)
* Telegram docs : [core.telegram.org/constructor/messages.stickerSetInstallResultArchive](https://core.telegram.org/constructor/messages.stickerSetInstallResultArchive)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `sets` | `Vector<`[`StickerSetCovered`](../../type/StickerSetCovered/README.md)`>` | Required | Archived stickersets |

## Type

[`messages.StickerSetInstallResult`](../../type/messages.StickerSetInstallResult/README.md)

Other constructors of this type : [`messages.stickerSetInstallResultSuccess`](../../constructor/messages.stickerSetInstallResultSuccess/README.md)

## Related

[`messages.stickerSetInstallResultSuccess`](../../constructor/messages.stickerSetInstallResultSuccess/README.md) , [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`messages.foundStickerSets`](../../constructor/messages.foundStickerSets/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md) , [`messages.foundStickerSetsNotModified`](../../constructor/messages.foundStickerSetsNotModified/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md) , [`messages.archivedStickers`](../../constructor/messages.archivedStickers/README.md)

## Layer history

* [Layer 54](../../layer/54/README.md) : Added
