[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputStickerSetItem

# inputStickerSetItem

Sticker in a stickerset

```tl
inputStickerSetItem#32da9e9c flags:# document:InputDocument emoji:string mask_coords:flags.0?MaskCoords keywords:flags.1?string = InputStickerSetItem;
```

* ID : `#32da9e9c`
* Schema : API , Layer 233
* Added : [Layer 67](../../layer/67/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputStickerSetItem/](https://tl.liveproto.dev/constructor/inputStickerSetItem/)
* Telegram docs : [core.telegram.org/constructor/inputStickerSetItem](https://core.telegram.org/constructor/inputStickerSetItem)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `document` | [`InputDocument`](../../type/InputDocument/README.md) | Required | The sticker |
| `emoji` | `string` | Required | Associated emoji |
| `mask_coords` | [`MaskCoords`](../../type/MaskCoords/README.md) | Optional `flags.0` | Coordinates for mask sticker |
| `keywords` | `string` | Optional `flags.1` | Set of keywords, separated by commas (can't be provided for mask stickers) |

## Type

[`InputStickerSetItem`](../../type/InputStickerSetItem/README.md)

## Related

[`inputStickerSetDice`](../../constructor/inputStickerSetDice/README.md) , [`inputStickerSetEmpty`](../../constructor/inputStickerSetEmpty/README.md) , [`inputStickerSetID`](../../constructor/inputStickerSetID/README.md) , [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md) , [`inputStickerSetAnimatedEmoji`](../../constructor/inputStickerSetAnimatedEmoji/README.md) , [`inputStickerSetPremiumGifts`](../../constructor/inputStickerSetPremiumGifts/README.md) , [`inputStickerSetShortName`](../../constructor/inputStickerSetShortName/README.md) , [`inputStickerSetTonGifts`](../../constructor/inputStickerSetTonGifts/README.md)

## Layer history

* [Layer 153](../../layer/153/README.md) : Changed
* [Layer 67](../../layer/67/README.md) : Added
* [Layer 64](../../layer/64/README.md) : Added
