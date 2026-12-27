[Overview](../../README.md) / [Methods](../../methods.md) / [photos](../../methods.md#photos) / deletePhotos

# photos.deletePhotos

Deletes profile photos. The method returns a list of successfully deleted photo IDs

```tl
photos.deletePhotos#87cf7f2f id:Vector<InputPhoto> = Vector<long>;
```

* ID : `#87cf7f2f`
* Schema : API , Layer 233
* Added : [Layer 22](../../layer/22/README.md)
* LiveProto TL : [tl.liveproto.dev/method/photos.deletePhotos/](https://tl.liveproto.dev/method/photos.deletePhotos/)
* Telegram docs : [core.telegram.org/method/photos.deletePhotos](https://core.telegram.org/method/photos.deletePhotos)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `Vector<`[`InputPhoto`](../../type/InputPhoto/README.md)`>` | Required | Input photos to delete |

## Result

`Vector<long>`

## Related

[`photos.getUserPhotos`](../../method/photos.getUserPhotos/README.md) , [`photos.updateProfilePhoto`](../../method/photos.updateProfilePhoto/README.md) , [`photos.uploadProfilePhoto`](../../method/photos.uploadProfilePhoto/README.md) , [`photos.uploadContactProfilePhoto`](../../method/photos.uploadContactProfilePhoto/README.md)

## Layer history

* [Layer 22](../../layer/22/README.md) : Added
