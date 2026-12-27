[Overview](../../README.md) / [Constructors](../../constructors.md) / [upload](../../constructors.md#upload) / fileCdnRedirect

# upload.fileCdnRedirect

The file must be downloaded from a CDN DC

```tl
upload.fileCdnRedirect#f18cda44 dc_id:int file_token:bytes encryption_key:bytes encryption_iv:bytes file_hashes:Vector<FileHash> = upload.File;
```

* ID : `#f18cda44`
* Schema : API , Layer 233
* Added : [Layer 66](../../layer/66/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/upload.fileCdnRedirect/](https://tl.liveproto.dev/constructor/upload.fileCdnRedirect/)
* Telegram docs : [core.telegram.org/constructor/upload.fileCdnRedirect](https://core.telegram.org/constructor/upload.fileCdnRedirect)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `dc_id` | `int` | Required | CDN DC ID |
| `file_token` | `bytes` | Required | File token (see CDN files) |
| `encryption_key` | `bytes` | Required | Encryption key (see CDN files) |
| `encryption_iv` | `bytes` | Required | Encryption IV (see CDN files) |
| `file_hashes` | `Vector<`[`FileHash`](../../type/FileHash/README.md)`>` | Required | File hashes (see CDN files) |

## Type

[`upload.File`](../../type/upload.File/README.md)

Other constructors of this type : [`upload.file`](../../constructor/upload.file/README.md)

## Related

[`upload.cdnFile`](../../constructor/upload.cdnFile/README.md) , [`upload.cdnFileReuploadNeeded`](../../constructor/upload.cdnFileReuploadNeeded/README.md) , [`upload.file`](../../constructor/upload.file/README.md) , [`upload.webFile`](../../constructor/upload.webFile/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 66](../../layer/66/README.md) : Added
