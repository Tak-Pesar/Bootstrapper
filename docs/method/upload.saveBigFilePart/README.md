[Overview](../../README.md) / [Methods](../../methods.md) / [upload](../../methods.md#upload) / saveBigFilePart

# upload.saveBigFilePart

Saves a part of a large file (over 10 MB in size) to be later passed to one of the methods

```tl
upload.saveBigFilePart#de7b673d file_id:long file_part:int file_total_parts:int bytes:bytes = Bool;
```

* ID : `#de7b673d`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/upload.saveBigFilePart/](https://tl.liveproto.dev/method/upload.saveBigFilePart/)
* Telegram docs : [core.telegram.org/method/upload.saveBigFilePart](https://core.telegram.org/method/upload.saveBigFilePart)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `file_id` | `long` | Required | Random file id, created by the client |
| `file_part` | `int` | Required | Part sequence number |
| `file_total_parts` | `int` | Required | Total number of parts |
| `bytes` | `bytes` | Required | Binary data, part contents |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FILE_PARTS_INVALID` | The number of file parts is invalid |
| 400 | `FILE_PART_EMPTY` | The provided file part is empty |
| 400 | `FILE_PART_INVALID` | The file part number is invalid |
| 400 | `FILE_PART_SIZE_CHANGED` | Provided file part size has changed |
| 400 | `FILE_PART_SIZE_INVALID` | The provided file part size is invalid |
| 400 | `FILE_PART_TOO_BIG` | The uploaded file part is too big |
| 400 | `FILE_PART_TOO_SMALL` | The size of the uploaded file part is too small, please see the documentation for the allowed sizes |

## Related

[`upload.saveFilePart`](../../method/upload.saveFilePart/README.md) , [`upload.getFile`](../../method/upload.getFile/README.md) , [`upload.getCdnFile`](../../method/upload.getCdnFile/README.md) , [`upload.getFileHashes`](../../method/upload.getFileHashes/README.md) , [`upload.getWebFile`](../../method/upload.getWebFile/README.md) , [`upload.reuploadCdnFile`](../../method/upload.reuploadCdnFile/README.md) , [`upload.getCdnFileHashes`](../../method/upload.getCdnFileHashes/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
