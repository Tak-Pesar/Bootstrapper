[Overview](../../README.md) / [Methods](../../methods.md) / [upload](../../methods.md#upload) / getCdnFileHashes

# upload.getCdnFileHashes

Get SHA256 hashes for verifying downloaded CDN files

```tl
upload.getCdnFileHashes#91dc3f31 file_token:bytes offset:long = Vector<FileHash>;
```

* ID : `#91dc3f31`
* Schema : API , Layer 233
* Added : [Layer 70](../../layer/70/README.md)
* LiveProto TL : [tl.liveproto.dev/method/upload.getCdnFileHashes/](https://tl.liveproto.dev/method/upload.getCdnFileHashes/)
* Telegram docs : [core.telegram.org/method/upload.getCdnFileHashes](https://core.telegram.org/method/upload.getCdnFileHashes)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `file_token` | `bytes` | Required | File |
| `offset` | `long` | Required | Offset from which to start getting hashes |

## Result

`Vector<`[`FileHash`](../../type/FileHash/README.md)`>`

Constructors that can be returned : [`fileHash`](../../constructor/fileHash/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CDN_METHOD_INVALID` | You can't call this method in a CDN DC |
| 400 | `FILE_TOKEN_INVALID` | The master DC did not accept the file\_token (e.g., the token has expired). Continue downloading the file from the master DC using [upload.getFile](../../method/upload.getFile/README.md) |
| 400 | `RSA_DECRYPT_FAILED` | Internal RSA decryption failed |

## Related

[`upload.getCdnFile`](../../method/upload.getCdnFile/README.md) , [`upload.getFileHashes`](../../method/upload.getFileHashes/README.md) , [`upload.reuploadCdnFile`](../../method/upload.reuploadCdnFile/README.md) , [`upload.getFile`](../../method/upload.getFile/README.md) , [`upload.getWebFile`](../../method/upload.getWebFile/README.md) , [`upload.saveFilePart`](../../method/upload.saveFilePart/README.md) , [`upload.saveBigFilePart`](../../method/upload.saveBigFilePart/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Added
