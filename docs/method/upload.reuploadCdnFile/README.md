[Overview](../../README.md) / [Methods](../../methods.md) / [upload](../../methods.md#upload) / reuploadCdnFile

# upload.reuploadCdnFile

Request a reupload of a certain file to a CDN DC

```tl
upload.reuploadCdnFile#9b2754a8 file_token:bytes request_token:bytes = Vector<FileHash>;
```

* ID : `#9b2754a8`
* Schema : API , Layer 233
* Added : [Layer 66](../../layer/66/README.md)
* LiveProto TL : [tl.liveproto.dev/method/upload.reuploadCdnFile/](https://tl.liveproto.dev/method/upload.reuploadCdnFile/)
* Telegram docs : [core.telegram.org/method/upload.reuploadCdnFile](https://core.telegram.org/method/upload.reuploadCdnFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `file_token` | `bytes` | Required | File token |
| `request_token` | `bytes` | Required | Request token |

## Result

`Vector<`[`FileHash`](../../type/FileHash/README.md)`>`

Constructors that can be returned : [`fileHash`](../../constructor/fileHash/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CDN_METHOD_INVALID` | You can't call this method in a CDN DC |
| 500 | `CDN_UPLOAD_TIMEOUT` | A server-side timeout occurred while reuploading the file to the CDN DC |
| 400 | `FILE_TOKEN_INVALID` | The master DC did not accept the file\_token (e.g., the token has expired). Continue downloading the file from the master DC using [upload.getFile](../../method/upload.getFile/README.md) |
| 400 | `LOCATION_INVALID` | The provided location is invalid |
| 400 | `REQUEST_TOKEN_INVALID` | The master DC did not accept the request\_token from the CDN DC. Continue downloading the file from the master DC using [upload.getFile](../../method/upload.getFile/README.md) |
| 400 | `RSA_DECRYPT_FAILED` | Internal RSA decryption failed |

## Related

[`upload.getCdnFile`](../../method/upload.getCdnFile/README.md) , [`upload.getCdnFileHashes`](../../method/upload.getCdnFileHashes/README.md) , [`upload.getFile`](../../method/upload.getFile/README.md) , [`upload.getFileHashes`](../../method/upload.getFileHashes/README.md) , [`upload.getWebFile`](../../method/upload.getWebFile/README.md) , [`upload.saveFilePart`](../../method/upload.saveFilePart/README.md) , [`upload.saveBigFilePart`](../../method/upload.saveBigFilePart/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 66](../../layer/66/README.md) : Added
