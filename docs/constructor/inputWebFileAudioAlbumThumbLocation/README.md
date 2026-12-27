[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputWebFileAudioAlbumThumbLocation

# inputWebFileAudioAlbumThumbLocation

Used to download an album cover for any music file using [upload.getWebFile](../../method/upload.getWebFile/README.md), see the webfile docs for more info

```tl
inputWebFileAudioAlbumThumbLocation#f46fe924 flags:# small:flags.2?true document:flags.0?InputDocument title:flags.1?string performer:flags.1?string = InputWebFileLocation;
```

* ID : `#f46fe924`
* Schema : API , Layer 233
* Added : [Layer 144](../../layer/144/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputWebFileAudioAlbumThumbLocation/](https://tl.liveproto.dev/constructor/inputWebFileAudioAlbumThumbLocation/)
* Telegram docs : [core.telegram.org/constructor/inputWebFileAudioAlbumThumbLocation](https://core.telegram.org/constructor/inputWebFileAudioAlbumThumbLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `small` | `true` | Flag `flags.2` | Used to return a thumbnail with 100x100 resolution (instead of the default 600x600) |
| `document` | [`InputDocument`](../../type/InputDocument/README.md) | Optional `flags.0` | The audio file in question: must NOT be provided in secret chats, provide the title and performer fields instead |
| `title` | `string` | Optional `flags.1` | Song title: should only be used in secret chats, in normal chats provide document instead, as it has more lax rate limits |
| `performer` | `string` | Optional `flags.1` | Song performer: should only be used in secret chats, in normal chats provide document instead, as it has more lax rate limits |

## Type

[`InputWebFileLocation`](../../type/InputWebFileLocation/README.md)

Other constructors of this type : [`inputWebFileLocation`](../../constructor/inputWebFileLocation/README.md) , [`inputWebFileGeoPointLocation`](../../constructor/inputWebFileGeoPointLocation/README.md)

## Related

[`inputWebFileLocation`](../../constructor/inputWebFileLocation/README.md) , [`inputWebFileGeoPointLocation`](../../constructor/inputWebFileGeoPointLocation/README.md) , [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputPhotoFileLocation`](../../constructor/inputPhotoFileLocation/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Added
