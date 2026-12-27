[Overview](../../README.md) / [Methods](../../methods.md) / [upload](../../methods.md#upload) / saveFilePart

# upload.saveFilePart

Saves a part of file for further sending to one of the methods

```tl
upload.saveFilePart#b304a621 file_id:long file_part:int bytes:bytes = Bool;
```

* ID : `#b304a621`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/upload.saveFilePart/](https://tl.liveproto.dev/method/upload.saveFilePart/)
* Telegram docs : [core.telegram.org/method/upload.saveFilePart](https://core.telegram.org/method/upload.saveFilePart)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `file_id` | `long` | Required | Random file identifier created by the client |
| `file_part` | `int` | Required | Numerical order of a part |
| `bytes` | `bytes` | Required | Binary data, content of a part |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FILE_PART_EMPTY` | The provided file part is empty |
| 400 | `FILE_PART_INVALID` | The file part number is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`upload.saveBigFilePart`](../../method/upload.saveBigFilePart/README.md) , [`upload.getFile`](../../method/upload.getFile/README.md) , [`upload.getCdnFile`](../../method/upload.getCdnFile/README.md) , [`upload.getFileHashes`](../../method/upload.getFileHashes/README.md) , [`upload.getWebFile`](../../method/upload.getWebFile/README.md) , [`upload.reuploadCdnFile`](../../method/upload.reuploadCdnFile/README.md) , [`upload.getCdnFileHashes`](../../method/upload.getCdnFileHashes/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
