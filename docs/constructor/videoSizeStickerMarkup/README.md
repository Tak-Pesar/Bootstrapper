[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / videoSizeStickerMarkup

# videoSizeStickerMarkup

An animated profile picture based on a sticker

```tl
videoSizeStickerMarkup#da082fe stickerset:InputStickerSet sticker_id:long background_colors:Vector<int> = VideoSize;
```

* ID : `#0da082fe`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/videoSizeStickerMarkup/](https://tl.liveproto.dev/constructor/videoSizeStickerMarkup/)
* Telegram docs : [core.telegram.org/constructor/videoSizeStickerMarkup](https://core.telegram.org/constructor/videoSizeStickerMarkup)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stickerset` | [`InputStickerSet`](../../type/InputStickerSet/README.md) | Required | Stickerset |
| `sticker_id` | `long` | Required | Sticker ID |
| `background_colors` | `Vector<int>` | Required | 1, 2, 3 or 4 RBG-24 colors used to generate a solid (1), gradient (2) or freeform gradient (3, 4) background, similar to how fill wallpapers are generated. The rotation angle for gradient backgrounds is 0 |

## Type

[`VideoSize`](../../type/VideoSize/README.md)

Other constructors of this type : [`videoSize`](../../constructor/videoSize/README.md) , [`videoSizeEmojiMarkup`](../../constructor/videoSizeEmojiMarkup/README.md)

## Related

[`videoSizeEmojiMarkup`](../../constructor/videoSizeEmojiMarkup/README.md) , [`videoSize`](../../constructor/videoSize/README.md) , [`photoSize`](../../constructor/photoSize/README.md) , [`stickerKeyword`](../../constructor/stickerKeyword/README.md) , [`stickerPack`](../../constructor/stickerPack/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
