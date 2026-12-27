[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputSecureFileUploaded

# inputSecureFileUploaded

Uploaded secure file, for more info see the passport docs

```tl
inputSecureFileUploaded#3334b0f0 id:long parts:int md5_checksum:string file_hash:bytes secret:bytes = InputSecureFile;
```

* ID : `#3334b0f0`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputSecureFileUploaded/](https://tl.liveproto.dev/constructor/inputSecureFileUploaded/)
* Telegram docs : [core.telegram.org/constructor/inputSecureFileUploaded](https://core.telegram.org/constructor/inputSecureFileUploaded)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Secure file ID |
| `parts` | `int` | Required | Secure file part count |
| `md5_checksum` | `string` | Required | MD5 hash of encrypted uploaded file, to be checked server-side |
| `file_hash` | `bytes` | Required | File hash |
| `secret` | `bytes` | Required | Secret |

## Type

[`InputSecureFile`](../../type/InputSecureFile/README.md)

Other constructors of this type : [`inputSecureFile`](../../constructor/inputSecureFile/README.md)

## Related

[`inputSecureFile`](../../constructor/inputSecureFile/README.md) , [`inputEncryptedFileUploaded`](../../constructor/inputEncryptedFileUploaded/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputEncryptedFileBigUploaded`](../../constructor/inputEncryptedFileBigUploaded/README.md) , [`inputFile`](../../constructor/inputFile/README.md) , [`secureFile`](../../constructor/secureFile/README.md) , [`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md) , [`inputFileBig`](../../constructor/inputFileBig/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
