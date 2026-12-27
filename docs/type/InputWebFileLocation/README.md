[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputWebFileLocation

# InputWebFileLocation

Location of remote file

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputWebFileLocation/](https://tl.liveproto.dev/type/InputWebFileLocation/)
* Telegram docs : [core.telegram.org/type/InputWebFileLocation](https://core.telegram.org/type/InputWebFileLocation)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputWebFileLocation`](../../constructor/inputWebFileLocation/README.md) | `#c239d686` | Location of a remote HTTP(s) file |
| [`inputWebFileGeoPointLocation`](../../constructor/inputWebFileGeoPointLocation/README.md) | `#9f2221c9` | Used to download a server-generated image with the map preview from a geoPoint, see the webfile docs for more info |
| [`inputWebFileAudioAlbumThumbLocation`](../../constructor/inputWebFileAudioAlbumThumbLocation/README.md) | `#f46fe924` | Used to download an album cover for any music file using upload.getWebFile, see the webfile docs for more info |

## Signature

```tl
inputWebFileLocation#c239d686 url:string access_hash:long = InputWebFileLocation;
inputWebFileGeoPointLocation#9f2221c9 geo_point:InputGeoPoint access_hash:long w:int h:int zoom:int scale:int = InputWebFileLocation;
inputWebFileAudioAlbumThumbLocation#f46fe924 flags:# small:flags.2?true document:flags.0?InputDocument title:flags.1?string performer:flags.1?string = InputWebFileLocation;
```

## Used by

### Accepted by 1

[`upload.getWebFile`](../../method/upload.getWebFile/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
