[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / StickerSetInstallResult

# messages.StickerSetInstallResult

Result of stickerset installation process

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.StickerSetInstallResult/](https://tl.liveproto.dev/type/messages.StickerSetInstallResult/)
* Telegram docs : [core.telegram.org/type/messages.StickerSetInstallResult](https://core.telegram.org/type/messages.StickerSetInstallResult)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.stickerSetInstallResultSuccess`](../../constructor/messages.stickerSetInstallResultSuccess/README.md) | `#38641628` | The stickerset was installed successfully |
| [`messages.stickerSetInstallResultArchive`](../../constructor/messages.stickerSetInstallResultArchive/README.md) | `#35e410a8` | The stickerset was installed, but since there are too many stickersets some were archived |

## Signature

```tl
messages.stickerSetInstallResultSuccess#38641628 = messages.StickerSetInstallResult;
messages.stickerSetInstallResultArchive#35e410a8 sets:Vector<StickerSetCovered> = messages.StickerSetInstallResult;
```

## Used by

### Returned by 1

[`messages.installStickerSet`](../../method/messages.installStickerSet/README.md)

## Layer history

* [Layer 54](../../layer/54/README.md) : Added
