[Overview](../../README.md) / [Methods](../../methods.md) / [photos](../../methods.md#photos) / uploadProfilePhoto

# photos.uploadProfilePhoto

Updates current user profile photo

```tl
photos.uploadProfilePhoto#388a3b5 flags:# fallback:flags.3?true bot:flags.5?InputUser file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double video_emoji_markup:flags.4?VideoSize = photos.Photo;
```

* ID : `#0388a3b5`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/photos.uploadProfilePhoto/](https://tl.liveproto.dev/method/photos.uploadProfilePhoto/)
* Telegram docs : [core.telegram.org/method/photos.uploadProfilePhoto](https://core.telegram.org/method/photos.uploadProfilePhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `fallback` | `true` | Flag `flags.3` | If set, the chosen profile photo will be shown to users that can't display your main profile photo due to your privacy settings |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Optional `flags.5` | Can contain info of a bot we own, to change the profile photo of that bot, instead of the current user |
| `file` | [`InputFile`](../../type/InputFile/README.md) | Optional `flags.0` | Profile photo |
| `video` | [`InputFile`](../../type/InputFile/README.md) | Optional `flags.1` | Animated profile picture video |
| `video_start_ts` | `double` | Optional `flags.2` | Floating point UNIX timestamp in seconds, indicating the frame of the video/sticker that should be used as static preview; can only be used if video or video\_emoji\_markup is set |
| `video_emoji_markup` | [`VideoSize`](../../type/VideoSize/README.md) | Optional `flags.4` | Animated sticker profile picture, must contain either a [videoSizeEmojiMarkup](../../constructor/videoSizeEmojiMarkup/README.md) or a [videoSizeStickerMarkup](../../constructor/videoSizeStickerMarkup/README.md) constructor |

## Result

[`photos.Photo`](../../type/photos.Photo/README.md)

Constructors that can be returned : [`photos.photo`](../../constructor/photos.photo/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ALBUM_PHOTOS_TOO_MANY` | You have uploaded too many profile photos, delete some before retrying |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `EMOJI_MARKUP_INVALID` | The specified video\_emoji\_markup was invalid |
| 400 | `FILE_PARTS_INVALID` | The number of file parts is invalid |
| 400 | `IMAGE_PROCESS_FAILED` | Failure while processing image |
| 400 | `PHOTO_CROP_FILE_MISSING` | Photo crop file missing |
| 400 | `PHOTO_CROP_SIZE_SMALL` | Photo is too small |
| 400 | `PHOTO_EXT_INVALID` | The extension of the photo is invalid |
| 400 | `PHOTO_FILE_MISSING` | Profile photo file missing |
| 400 | `PHOTO_INVALID` | Photo invalid |
| 400 | `STICKER_MIME_INVALID` | The specified sticker MIME type is invalid |
| 400 | `VIDEO_FILE_INVALID` | The specified video file is invalid |

## Related

[`photos.uploadContactProfilePhoto`](../../method/photos.uploadContactProfilePhoto/README.md) , [`photos.updateProfilePhoto`](../../method/photos.updateProfilePhoto/README.md) , [`photos.deletePhotos`](../../method/photos.deletePhotos/README.md) , [`photos.getUserPhotos`](../../method/photos.getUserPhotos/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Changed
* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 116](../../layer/116/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
