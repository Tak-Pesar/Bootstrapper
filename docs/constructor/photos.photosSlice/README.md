[Overview](../../README.md) / [Constructors](../../constructors.md) / [photos](../../constructors.md#photos) / photosSlice

# photos.photosSlice

Incomplete list of photos with auxiliary data

```tl
photos.photosSlice#15051f54 count:int photos:Vector<Photo> users:Vector<User> = photos.Photos;
```

* ID : `#15051f54`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/photos.photosSlice/](https://tl.liveproto.dev/constructor/photos.photosSlice/)
* Telegram docs : [core.telegram.org/constructor/photos.photosSlice](https://core.telegram.org/constructor/photos.photosSlice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Total number of photos |
| `photos` | `Vector<`[`Photo`](../../type/Photo/README.md)`>` | Required | List of photos |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of mentioned users |

## Type

[`photos.Photos`](../../type/photos.Photos/README.md)

Other constructors of this type : [`photos.photos`](../../constructor/photos.photos/README.md)

## Related

[`photos.photo`](../../constructor/photos.photo/README.md) , [`photos.photos`](../../constructor/photos.photos/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
