[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / VideoSize

# VideoSize

Represents an animated video thumbnail

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/VideoSize/](https://tl.liveproto.dev/type/VideoSize/)
* Telegram docs : [core.telegram.org/type/VideoSize](https://core.telegram.org/type/VideoSize)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`videoSize`](../../constructor/videoSize/README.md) | `#de33b094` | An animated profile picture in MPEG4 format |
| [`videoSizeEmojiMarkup`](../../constructor/videoSizeEmojiMarkup/README.md) | `#f85c413c` | An animated profile picture based on a custom emoji sticker |
| [`videoSizeStickerMarkup`](../../constructor/videoSizeStickerMarkup/README.md) | `#0da082fe` | An animated profile picture based on a sticker |

## Signature

```tl
videoSize#de33b094 flags:# type:string w:int h:int size:int video_start_ts:flags.0?double = VideoSize;
videoSizeEmojiMarkup#f85c413c emoji_id:long background_colors:Vector<int> = VideoSize;
videoSizeStickerMarkup#da082fe stickerset:InputStickerSet sticker_id:long background_colors:Vector<int> = VideoSize;
```

## Used by

### Accepted by 2

[`photos.uploadContactProfilePhoto`](../../method/photos.uploadContactProfilePhoto/README.md) , [`photos.uploadProfilePhoto`](../../method/photos.uploadProfilePhoto/README.md)

### Contained in 3

[`document`](../../constructor/document/README.md) , [`inputChatUploadedPhoto`](../../constructor/inputChatUploadedPhoto/README.md) , [`photo`](../../constructor/photo/README.md)

## Layer history

* [Layer 114](../../layer/114/README.md) : Added
