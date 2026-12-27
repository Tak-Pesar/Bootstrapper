[Overview](../../README.md) / [Methods](../../methods.md) / [upload](../../methods.md#upload) / getCdnFile

# upload.getCdnFile

Download a CDN file

```tl
upload.getCdnFile#395f69da file_token:bytes offset:long limit:int = upload.CdnFile;
```

* ID : `#395f69da`
* Schema : API , Layer 233
* Added : [Layer 66](../../layer/66/README.md)
* LiveProto TL : [tl.liveproto.dev/method/upload.getCdnFile/](https://tl.liveproto.dev/method/upload.getCdnFile/)
* Telegram docs : [core.telegram.org/method/upload.getCdnFile](https://core.telegram.org/method/upload.getCdnFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `file_token` | `bytes` | Required | File token |
| `offset` | `long` | Required | Offset of chunk to download |
| `limit` | `int` | Required | Length of chunk to download |

## Result

[`upload.CdnFile`](../../type/upload.CdnFile/README.md)

Constructors that can be returned : [`upload.cdnFileReuploadNeeded`](../../constructor/upload.cdnFileReuploadNeeded/README.md) , [`upload.cdnFile`](../../constructor/upload.cdnFile/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FILE_TOKEN_INVALID` | The master DC did not accept the file\_token (e.g., the token has expired). Continue downloading the file from the master DC using [upload.getFile](../../method/upload.getFile/README.md) |
| 404 | `METHOD_INVALID` | The specified method is invalid |

## Related

[`upload.getCdnFileHashes`](../../method/upload.getCdnFileHashes/README.md) , [`upload.reuploadCdnFile`](../../method/upload.reuploadCdnFile/README.md) , [`upload.getFile`](../../method/upload.getFile/README.md) , [`upload.getFileHashes`](../../method/upload.getFileHashes/README.md) , [`upload.getWebFile`](../../method/upload.getWebFile/README.md) , [`upload.saveFilePart`](../../method/upload.saveFilePart/README.md) , [`upload.saveBigFilePart`](../../method/upload.saveBigFilePart/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 66](../../layer/66/README.md) : Added
