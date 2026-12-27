[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputChatPhoto

# InputChatPhoto

Defines a new group profile photo

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputChatPhoto/](https://tl.liveproto.dev/type/InputChatPhoto/)
* Telegram docs : [core.telegram.org/type/InputChatPhoto](https://core.telegram.org/type/InputChatPhoto)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputChatPhotoEmpty`](../../constructor/inputChatPhotoEmpty/README.md) | `#1ca48f57` | Empty constructor, remove group photo |
| [`inputChatUploadedPhoto`](../../constructor/inputChatUploadedPhoto/README.md) | `#bdcdaec0` | New photo to be set as group profile photo |
| [`inputChatPhoto`](../../constructor/inputChatPhoto/README.md) | `#8953ad37` | Existing photo to be set as a chat profile photo |

## Signature

```tl
inputChatPhotoEmpty#1ca48f57 = InputChatPhoto;
inputChatUploadedPhoto#bdcdaec0 flags:# file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double video_emoji_markup:flags.3?VideoSize = InputChatPhoto;
inputChatPhoto#8953ad37 id:InputPhoto = InputChatPhoto;
```

## Used by

### Accepted by 2

[`channels.editPhoto`](../../method/channels.editPhoto/README.md) , [`messages.editChatPhoto`](../../method/messages.editChatPhoto/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
