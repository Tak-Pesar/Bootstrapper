[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputChatUploadedPhoto

# inputChatUploadedPhoto

New photo to be set as group profile photo

```tl
inputChatUploadedPhoto#bdcdaec0 flags:# file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double video_emoji_markup:flags.3?VideoSize = InputChatPhoto;
```

* ID : `#bdcdaec0`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputChatUploadedPhoto/](https://tl.liveproto.dev/constructor/inputChatUploadedPhoto/)
* Telegram docs : [core.telegram.org/constructor/inputChatUploadedPhoto](https://core.telegram.org/constructor/inputChatUploadedPhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `file` | [`InputFile`](../../type/InputFile/README.md) | Optional `flags.0` | File saved in parts using the method [upload.saveFilePart](../../method/upload.saveFilePart/README.md) |
| `video` | [`InputFile`](../../type/InputFile/README.md) | Optional `flags.1` | Square video for animated profile picture |
| `video_start_ts` | `double` | Optional `flags.2` | Floating point UNIX timestamp in seconds, indicating the frame of the video/sticker that should be used as static preview; can only be used if video or video\_emoji\_markup is set |
| `video_emoji_markup` | [`VideoSize`](../../type/VideoSize/README.md) | Optional `flags.3` | Animated sticker profile picture, must contain either a [videoSizeEmojiMarkup](../../constructor/videoSizeEmojiMarkup/README.md) or a [videoSizeStickerMarkup](../../constructor/videoSizeStickerMarkup/README.md) constructor |

## Type

[`InputChatPhoto`](../../type/InputChatPhoto/README.md)

Other constructors of this type : [`inputChatPhotoEmpty`](../../constructor/inputChatPhotoEmpty/README.md) , [`inputChatPhoto`](../../constructor/inputChatPhoto/README.md)

## Related

[`inputChatPhoto`](../../constructor/inputChatPhoto/README.md) , [`inputChatPhotoEmpty`](../../constructor/inputChatPhotoEmpty/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputMessagesFilterChatPhotos`](../../constructor/inputMessagesFilterChatPhotos/README.md) , [`chatPhoto`](../../constructor/chatPhoto/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md) , [`chatPhotoEmpty`](../../constructor/chatPhotoEmpty/README.md) , [`inputChatTheme`](../../constructor/inputChatTheme/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 116](../../layer/116/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
