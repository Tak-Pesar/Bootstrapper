[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / documentAttributeCustomEmoji

# documentAttributeCustomEmoji

Info about a custom emoji

```tl
documentAttributeCustomEmoji#fd149899 flags:# free:flags.0?true text_color:flags.1?true alt:string stickerset:InputStickerSet = DocumentAttribute;
```

* ID : `#fd149899`
* Schema : API , Layer 233
* Added : [Layer 144](../../layer/144/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/documentAttributeCustomEmoji/](https://tl.liveproto.dev/constructor/documentAttributeCustomEmoji/)
* Telegram docs : [core.telegram.org/constructor/documentAttributeCustomEmoji](https://core.telegram.org/constructor/documentAttributeCustomEmoji)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `free` | `true` | Flag `flags.0` | Whether this custom emoji can be sent by non-Premium users |
| `text_color` | `true` | Flag `flags.1` | Whether the color of this custom emoji should be changed to the text color when used in messages, the accent color if used as emoji status, white on chat photos, or another appropriate color based on context |
| `alt` | `string` | Required | The actual emoji |
| `stickerset` | [`InputStickerSet`](../../type/InputStickerSet/README.md) | Required | The emoji stickerset to which this emoji belongs |

## Type

[`DocumentAttribute`](../../type/DocumentAttribute/README.md)

Other constructors of this type : [`documentAttributeImageSize`](../../constructor/documentAttributeImageSize/README.md) , [`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`documentAttributeAudio`](../../constructor/documentAttributeAudio/README.md) , [`documentAttributeFilename`](../../constructor/documentAttributeFilename/README.md) , [`documentAttributeHasStickers`](../../constructor/documentAttributeHasStickers/README.md)

## Related

[`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md) , [`documentAttributeAudio`](../../constructor/documentAttributeAudio/README.md) , [`documentAttributeFilename`](../../constructor/documentAttributeFilename/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`reactionCustomEmoji`](../../constructor/reactionCustomEmoji/README.md) , [`textCustomEmoji`](../../constructor/textCustomEmoji/README.md) , [`documentAttributeHasStickers`](../../constructor/documentAttributeHasStickers/README.md)

## Layer history

* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 144](../../layer/144/README.md) : Added
