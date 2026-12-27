[Overview](../../README.md) / [Methods](../../methods.md) / [upload](../../methods.md#upload) / getFileHashes

# upload.getFileHashes

Get SHA256 hashes for verifying downloaded files

```tl
upload.getFileHashes#9156982a location:InputFileLocation offset:long = Vector<FileHash>;
```

* ID : `#9156982a`
* Schema : API , Layer 233
* Added : [Layer 76](../../layer/76/README.md)
* LiveProto TL : [tl.liveproto.dev/method/upload.getFileHashes/](https://tl.liveproto.dev/method/upload.getFileHashes/)
* Telegram docs : [core.telegram.org/method/upload.getFileHashes](https://core.telegram.org/method/upload.getFileHashes)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `location` | [`InputFileLocation`](../../type/InputFileLocation/README.md) | Required | File |
| `offset` | `long` | Required | Offset from which to get file hashes |

## Result

`Vector<`[`FileHash`](../../type/FileHash/README.md)`>`

Constructors that can be returned : [`fileHash`](../../constructor/fileHash/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `LOCATION_INVALID` | The provided location is invalid |

## Related

[`upload.getCdnFileHashes`](../../method/upload.getCdnFileHashes/README.md) , [`upload.getFile`](../../method/upload.getFile/README.md) , [`upload.getCdnFile`](../../method/upload.getCdnFile/README.md) , [`upload.getWebFile`](../../method/upload.getWebFile/README.md) , [`upload.reuploadCdnFile`](../../method/upload.reuploadCdnFile/README.md) , [`upload.saveFilePart`](../../method/upload.saveFilePart/README.md) , [`upload.saveBigFilePart`](../../method/upload.saveBigFilePart/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Added
