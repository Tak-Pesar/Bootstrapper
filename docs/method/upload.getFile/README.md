[Overview](../../README.md) / [Methods](../../methods.md) / [upload](../../methods.md#upload) / getFile

# upload.getFile

Returns content of a whole file or its part

```tl
upload.getFile#be5335be flags:# precise:flags.0?true cdn_supported:flags.1?true location:InputFileLocation offset:long limit:int = upload.File;
```

* ID : `#be5335be`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/upload.getFile/](https://tl.liveproto.dev/method/upload.getFile/)
* Telegram docs : [core.telegram.org/method/upload.getFile](https://core.telegram.org/method/upload.getFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `precise` | `true` | Flag `flags.0` | Disable some checks on limit and offset values, useful for example to stream videos by keyframes |
| `cdn_supported` | `true` | Flag `flags.1` | Whether the current client supports CDN downloads |
| `location` | [`InputFileLocation`](../../type/InputFileLocation/README.md) | Required | File location |
| `offset` | `long` | Required | Number of bytes to be skipped |
| `limit` | `int` | Required | Number of bytes to be returned |

## Result

[`upload.File`](../../type/upload.File/README.md)

Constructors that can be returned : [`upload.file`](../../constructor/upload.file/README.md) , [`upload.fileCdnRedirect`](../../constructor/upload.fileCdnRedirect/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CDN_METHOD_INVALID` | You can't call this method in a CDN DC |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 406 | `FILEREF_UPGRADE_NEEDED` | The client has to be updated in order to support file references |
| 400 | `FILE_ID_INVALID` | The provided file id is invalid |
| 400 | `FILE_REFERENCE_EMPTY` | An empty file reference was specified |
| 400 | `FILE_REFERENCE_EXPIRED` | File reference expired, it must be refetched as described in the documentation |
| 400 | `FILE_REFERENCE_INVALID` | The specified file reference is invalid |
| 420 | `FLOOD_PREMIUM_WAIT_%d` | Please wait %d seconds before repeating the action, or purchase a Telegram Premium subscription to remove this rate limit |
| 400 | `LIMIT_INVALID` | The provided limit is invalid |
| 400 | `LOCATION_INVALID` | The provided location is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `OFFSET_INVALID` | The provided offset is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`upload.getCdnFile`](../../method/upload.getCdnFile/README.md) , [`upload.getFileHashes`](../../method/upload.getFileHashes/README.md) , [`upload.getWebFile`](../../method/upload.getWebFile/README.md) , [`upload.getCdnFileHashes`](../../method/upload.getCdnFileHashes/README.md) , [`upload.reuploadCdnFile`](../../method/upload.reuploadCdnFile/README.md) , [`upload.saveFilePart`](../../method/upload.saveFilePart/README.md) , [`upload.saveBigFilePart`](../../method/upload.saveBigFilePart/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 109](../../layer/109/README.md) : Changed
* [Layer 104](../../layer/104/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
