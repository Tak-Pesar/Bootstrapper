[Overview](../../README.md) / [Types](../../types.md) / [photos](../../types.md#photos) / Photos

# photos.Photos

Object contains list of photos with auxiliary data

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/photos.Photos/](https://tl.liveproto.dev/type/photos.Photos/)
* Telegram docs : [core.telegram.org/type/photos.Photos](https://core.telegram.org/type/photos.Photos)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`photos.photos`](../../constructor/photos.photos/README.md) | `#8dca6aa5` | Full list of photos with auxiliary data |
| [`photos.photosSlice`](../../constructor/photos.photosSlice/README.md) | `#15051f54` | Incomplete list of photos with auxiliary data |

## Signature

```tl
photos.photos#8dca6aa5 photos:Vector<Photo> users:Vector<User> = photos.Photos;
photos.photosSlice#15051f54 count:int photos:Vector<Photo> users:Vector<User> = photos.Photos;
```

## Used by

### Returned by 1

[`photos.getUserPhotos`](../../method/photos.getUserPhotos/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
