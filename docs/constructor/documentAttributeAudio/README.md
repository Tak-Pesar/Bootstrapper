[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / documentAttributeAudio

# documentAttributeAudio

Represents an audio file

```tl
documentAttributeAudio#9852f9c6 flags:# voice:flags.10?true duration:int title:flags.0?string performer:flags.1?string waveform:flags.2?bytes = DocumentAttribute;
```

* ID : `#9852f9c6`
* Schema : API , Layer 233
* Added : [Layer 22](../../layer/22/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/documentAttributeAudio/](https://tl.liveproto.dev/constructor/documentAttributeAudio/)
* Telegram docs : [core.telegram.org/constructor/documentAttributeAudio](https://core.telegram.org/constructor/documentAttributeAudio)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `voice` | `true` | Flag `flags.10` | Whether this is a voice message |
| `duration` | `int` | Required | Duration in seconds |
| `title` | `string` | Optional `flags.0` | Name of song |
| `performer` | `string` | Optional `flags.1` | Performer |
| `waveform` | `bytes` | Optional `flags.2` | Waveform: consists in a series of bitpacked 5-bit values. Example implementation: android |

## Type

[`DocumentAttribute`](../../type/DocumentAttribute/README.md)

Other constructors of this type : [`documentAttributeImageSize`](../../constructor/documentAttributeImageSize/README.md) , [`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`documentAttributeFilename`](../../constructor/documentAttributeFilename/README.md) , [`documentAttributeHasStickers`](../../constructor/documentAttributeHasStickers/README.md) , [`documentAttributeCustomEmoji`](../../constructor/documentAttributeCustomEmoji/README.md)

## Related

[`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md) , [`documentAttributeFilename`](../../constructor/documentAttributeFilename/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`documentAttributeCustomEmoji`](../../constructor/documentAttributeCustomEmoji/README.md) , [`documentAttributeHasStickers`](../../constructor/documentAttributeHasStickers/README.md) , [`documentAttributeImageSize`](../../constructor/documentAttributeImageSize/README.md) , [`document`](../../constructor/document/README.md)

## Layer history

* [Layer 46](../../layer/46/README.md) : Changed
* [Layer 32](../../layer/32/README.md) : Changed
* [Layer 22](../../layer/22/README.md) : Added
