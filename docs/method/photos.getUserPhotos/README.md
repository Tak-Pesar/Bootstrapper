[Overview](../../README.md) / [Methods](../../methods.md) / [photos](../../methods.md#photos) / getUserPhotos

# photos.getUserPhotos

Returns the list of user photos

```tl
photos.getUserPhotos#91cd32a8 user_id:InputUser offset:int max_id:long limit:int = photos.Photos;
```

* ID : `#91cd32a8`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/photos.getUserPhotos/](https://tl.liveproto.dev/method/photos.getUserPhotos/)
* Telegram docs : [core.telegram.org/method/photos.getUserPhotos](https://core.telegram.org/method/photos.getUserPhotos)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | User ID |
| `offset` | `int` | Required | Number of list elements to be skipped |
| `max_id` | `long` | Required | If a positive value was transferred, the method will return only photos with IDs less than the set one. This parameter is often useful when refetching file references , as in conjuction with limit=1 and offset=-1 the photo object with the id specified in max\_id can be fetched |
| `limit` | `int` | Required | Number of list elements to be returned |

## Result

[`photos.Photos`](../../type/photos.Photos/README.md)

Constructors that can be returned : [`photos.photos`](../../constructor/photos.photos/README.md) , [`photos.photosSlice`](../../constructor/photos.photosSlice/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MAX_ID_INVALID` | The provided max ID is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`photos.deletePhotos`](../../method/photos.deletePhotos/README.md) , [`photos.updateProfilePhoto`](../../method/photos.updateProfilePhoto/README.md) , [`photos.uploadProfilePhoto`](../../method/photos.uploadProfilePhoto/README.md) , [`photos.uploadContactProfilePhoto`](../../method/photos.uploadContactProfilePhoto/README.md)

## Layer history

* [Layer 33](../../layer/33/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
