[Overview](../../README.md) / [Methods](../../methods.md) / [photos](../../methods.md#photos) / updateProfilePhoto

# photos.updateProfilePhoto

Installs a previously uploaded photo as a profile photo

```tl
photos.updateProfilePhoto#9e82039 flags:# fallback:flags.0?true bot:flags.1?InputUser id:InputPhoto = photos.Photo;
```

* ID : `#09e82039`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/photos.updateProfilePhoto/](https://tl.liveproto.dev/method/photos.updateProfilePhoto/)
* Telegram docs : [core.telegram.org/method/photos.updateProfilePhoto](https://core.telegram.org/method/photos.updateProfilePhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `fallback` | `true` | Flag `flags.0` | If set, the chosen profile photo will be shown to users that can't display your main profile photo due to your privacy settings |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Optional `flags.1` | Can contain info of a bot we own, to change the profile photo of that bot, instead of the current user |
| `id` | [`InputPhoto`](../../type/InputPhoto/README.md) | Required | Input photo |

## Result

[`photos.Photo`](../../type/photos.Photo/README.md)

Constructors that can be returned : [`photos.photo`](../../constructor/photos.photo/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ALBUM_PHOTOS_TOO_MANY` | You have uploaded too many profile photos, delete some before retrying |
| 400 | `BOT_FALLBACK_UNSUPPORTED` | The fallback flag can't be set for bots |
| 400 | `FILE_PARTS_INVALID` | The number of file parts is invalid |
| 400 | `IMAGE_PROCESS_FAILED` | Failure while processing image |
| 400 | `LOCATION_INVALID` | The provided location is invalid |
| 400 | `PHOTO_CROP_SIZE_SMALL` | Photo is too small |
| 400 | `PHOTO_EXT_INVALID` | The extension of the photo is invalid |
| 400 | `PHOTO_ID_INVALID` | Photo ID invalid |

## Related

[`photos.uploadProfilePhoto`](../../method/photos.uploadProfilePhoto/README.md) , [`photos.uploadContactProfilePhoto`](../../method/photos.uploadContactProfilePhoto/README.md) , [`photos.deletePhotos`](../../method/photos.deletePhotos/README.md) , [`photos.getUserPhotos`](../../method/photos.getUserPhotos/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Changed
* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 117](../../layer/117/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
