[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / DocumentAttribute

# DocumentAttribute

Various possible attributes of a document (used to define if it's a sticker, a GIF, a video, a mask sticker, an image, an audio, and so on)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/DocumentAttribute/](https://tl.liveproto.dev/type/DocumentAttribute/)
* Telegram docs : [core.telegram.org/type/DocumentAttribute](https://core.telegram.org/type/DocumentAttribute)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`documentAttributeImageSize`](../../constructor/documentAttributeImageSize/README.md) | `#6c37c15c` | Defines the width and height of an image uploaded as document |
| [`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md) | `#11b58939` | Defines an animated GIF |
| [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) | `#6319d612` | Defines a sticker |
| [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) | `#43c57c48` | Defines a video |
| [`documentAttributeAudio`](../../constructor/documentAttributeAudio/README.md) | `#9852f9c6` | Represents an audio file |
| [`documentAttributeFilename`](../../constructor/documentAttributeFilename/README.md) | `#15590068` | A simple document with a file name |
| [`documentAttributeHasStickers`](../../constructor/documentAttributeHasStickers/README.md) | `#9801d2f7` | Whether the current document has stickers attached |
| [`documentAttributeCustomEmoji`](../../constructor/documentAttributeCustomEmoji/README.md) | `#fd149899` | Info about a custom emoji |

## Signature

```tl
documentAttributeImageSize#6c37c15c w:int h:int = DocumentAttribute;
documentAttributeAnimated#11b58939 = DocumentAttribute;
documentAttributeSticker#6319d612 flags:# mask:flags.1?true alt:string stickerset:InputStickerSet mask_coords:flags.0?MaskCoords = DocumentAttribute;
documentAttributeVideo#43c57c48 flags:# round_message:flags.0?true supports_streaming:flags.1?true nosound:flags.3?true duration:double w:int h:int preload_prefix_size:flags.2?int video_start_ts:flags.4?double video_codec:flags.5?string = DocumentAttribute;
documentAttributeAudio#9852f9c6 flags:# voice:flags.10?true duration:int title:flags.0?string performer:flags.1?string waveform:flags.2?bytes = DocumentAttribute;
documentAttributeFilename#15590068 file_name:string = DocumentAttribute;
documentAttributeHasStickers#9801d2f7 = DocumentAttribute;
documentAttributeCustomEmoji#fd149899 flags:# free:flags.0?true text_color:flags.1?true alt:string stickerset:InputStickerSet = DocumentAttribute;
```

## Used by

### Contained in 5

[`document`](../../constructor/document/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputWebDocument`](../../constructor/inputWebDocument/README.md) , [`webDocument`](../../constructor/webDocument/README.md) , [`webDocumentNoProxy`](../../constructor/webDocumentNoProxy/README.md)

## Layer history

* [Layer 22](../../layer/22/README.md) : Added
