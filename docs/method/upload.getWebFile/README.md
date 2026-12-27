[Overview](../../README.md) / [Methods](../../methods.md) / [upload](../../methods.md#upload) / getWebFile

# upload.getWebFile

Returns content of a web file, by proxying the request through telegram, see the webfile docs for more info

```tl
upload.getWebFile#24e6818d location:InputWebFileLocation offset:int limit:int = upload.WebFile;
```

* ID : `#24e6818d`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/method/upload.getWebFile/](https://tl.liveproto.dev/method/upload.getWebFile/)
* Telegram docs : [core.telegram.org/method/upload.getWebFile](https://core.telegram.org/method/upload.getWebFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `location` | [`InputWebFileLocation`](../../type/InputWebFileLocation/README.md) | Required | The file to download |
| `offset` | `int` | Required | Number of bytes to be skipped |
| `limit` | `int` | Required | Number of bytes to be returned |

## Result

[`upload.WebFile`](../../type/upload.WebFile/README.md)

Constructors that can be returned : [`upload.webFile`](../../constructor/upload.webFile/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `DOCUMENT_INVALID` | The specified document is invalid |
| 400 | `LOCATION_INVALID` | The provided location is invalid |

## Related

[`upload.getFile`](../../method/upload.getFile/README.md) , [`upload.getCdnFile`](../../method/upload.getCdnFile/README.md) , [`upload.getFileHashes`](../../method/upload.getFileHashes/README.md) , [`upload.getCdnFileHashes`](../../method/upload.getCdnFileHashes/README.md) , [`upload.reuploadCdnFile`](../../method/upload.reuploadCdnFile/README.md) , [`upload.saveFilePart`](../../method/upload.saveFilePart/README.md) , [`upload.saveBigFilePart`](../../method/upload.saveBigFilePart/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
