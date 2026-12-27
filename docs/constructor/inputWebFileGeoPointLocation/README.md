[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputWebFileGeoPointLocation

# inputWebFileGeoPointLocation

Used to download a server-generated image with the map preview from a [geoPoint](../../constructor/geoPoint/README.md), see the webfile docs for more info

```tl
inputWebFileGeoPointLocation#9f2221c9 geo_point:InputGeoPoint access_hash:long w:int h:int zoom:int scale:int = InputWebFileLocation;
```

* ID : `#9f2221c9`
* Schema : API , Layer 233
* Added : [Layer 79](../../layer/79/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputWebFileGeoPointLocation/](https://tl.liveproto.dev/constructor/inputWebFileGeoPointLocation/)
* Telegram docs : [core.telegram.org/constructor/inputWebFileGeoPointLocation](https://core.telegram.org/constructor/inputWebFileGeoPointLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `geo_point` | [`InputGeoPoint`](../../type/InputGeoPoint/README.md) | Required | Generated from the lat, long and accuracy\_radius parameters of the [geoPoint](../../constructor/geoPoint/README.md) |
| `access_hash` | `long` | Required | Access hash of the [geoPoint](../../constructor/geoPoint/README.md) |
| `w` | `int` | Required | Map width in pixels before applying scale; 16-1024 |
| `h` | `int` | Required | Map height in pixels before applying scale; 16-1024 |
| `zoom` | `int` | Required | Map zoom level; 13-20 |
| `scale` | `int` | Required | Map scale; 1-3 |

## Type

[`InputWebFileLocation`](../../type/InputWebFileLocation/README.md)

Other constructors of this type : [`inputWebFileLocation`](../../constructor/inputWebFileLocation/README.md) , [`inputWebFileAudioAlbumThumbLocation`](../../constructor/inputWebFileAudioAlbumThumbLocation/README.md)

## Related

[`inputWebFileLocation`](../../constructor/inputWebFileLocation/README.md) , [`inputWebFileAudioAlbumThumbLocation`](../../constructor/inputWebFileAudioAlbumThumbLocation/README.md) , [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputGeoPoint`](../../constructor/inputGeoPoint/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputGeoPointEmpty`](../../constructor/inputGeoPointEmpty/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md)

## Layer history

* [Layer 82](../../layer/82/README.md) : Added
* [Layer 81](../../layer/81/README.md) : Removed
* [Layer 79](../../layer/79/README.md) : Added
