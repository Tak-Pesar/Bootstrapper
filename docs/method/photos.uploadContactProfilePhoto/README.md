[Overview](../../README.md) / [Methods](../../methods.md) / [photos](../../methods.md#photos) / uploadContactProfilePhoto

# photos.uploadContactProfilePhoto

Upload a custom profile picture for a contact, or suggest a new profile picture to a contact

```tl
photos.uploadContactProfilePhoto#e14c4a71 flags:# suggest:flags.3?true save:flags.4?true user_id:InputUser file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double video_emoji_markup:flags.5?VideoSize = photos.Photo;
```

* ID : `#e14c4a71`
* Schema : API , Layer 233
* Added : [Layer 151](../../layer/151/README.md)
* LiveProto TL : [tl.liveproto.dev/method/photos.uploadContactProfilePhoto/](https://tl.liveproto.dev/method/photos.uploadContactProfilePhoto/)
* Telegram docs : [core.telegram.org/method/photos.uploadContactProfilePhoto](https://core.telegram.org/method/photos.uploadContactProfilePhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `suggest` | `true` | Flag `flags.3` | If set, will send a [messageActionSuggestProfilePhoto](../../constructor/messageActionSuggestProfilePhoto/README.md) service message to user\_id, suggesting them to use the specified profile picture; otherwise, will set a personal profile picture for the user (only visible to the current user) |
| `save` | `true` | Flag `flags.4` | If set, removes a previously set personal profile picture (does not affect suggested profile pictures, to remove them simply delete the [messageActionSuggestProfilePhoto](../../constructor/messageActionSuggestProfilePhoto/README.md) service message with [messages.deleteMessages](../../method/messages.deleteMessages/README.md)) |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The contact |
| `file` | [`InputFile`](../../type/InputFile/README.md) | Optional `flags.0` | Profile photo |
| `video` | [`InputFile`](../../type/InputFile/README.md) | Optional `flags.1` | Animated profile picture video |
| `video_start_ts` | `double` | Optional `flags.2` | Floating point UNIX timestamp in seconds, indicating the frame of the video/sticker that should be used as static preview; can only be used if video or video\_emoji\_markup is set |
| `video_emoji_markup` | [`VideoSize`](../../type/VideoSize/README.md) | Optional `flags.5` | Animated sticker profile picture, must contain either a [videoSizeEmojiMarkup](../../constructor/videoSizeEmojiMarkup/README.md) or a [videoSizeStickerMarkup](../../constructor/videoSizeStickerMarkup/README.md) constructor |

## Result

[`photos.Photo`](../../type/photos.Photo/README.md)

Constructors that can be returned : [`photos.photo`](../../constructor/photos.photo/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CONTACT_MISSING` | The specified user is not a contact |
| 400 | `NEED_ACTION_MISSING` | The caller didn't specify a valid action (either save or suggest) for the contact profile photo upload |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`photos.uploadProfilePhoto`](../../method/photos.uploadProfilePhoto/README.md) , [`photos.updateProfilePhoto`](../../method/photos.updateProfilePhoto/README.md) , [`photos.deletePhotos`](../../method/photos.deletePhotos/README.md) , [`photos.getUserPhotos`](../../method/photos.getUserPhotos/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 151](../../layer/151/README.md) : Added
