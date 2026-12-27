[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / fileHash

# fileHash

SHA256 Hash of an uploaded file, to be checked for validity after download

```tl
fileHash#f39b035c offset:long limit:int hash:bytes = FileHash;
```

* ID : `#f39b035c`
* Schema : API , Layer 233
* Added : [Layer 76](../../layer/76/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/fileHash/](https://tl.liveproto.dev/constructor/fileHash/)
* Telegram docs : [core.telegram.org/constructor/fileHash](https://core.telegram.org/constructor/fileHash)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `offset` | `long` | Required | Offset from where to start computing SHA-256 hash |
| `limit` | `int` | Required | Length |
| `hash` | `bytes` | Required | SHA-256 Hash of file chunk, to be checked for validity after download |

## Type

[`FileHash`](../../type/FileHash/README.md)

## Related

[`encryptedFile`](../../constructor/encryptedFile/README.md) , [`inputFile`](../../constructor/inputFile/README.md) , [`secureFile`](../../constructor/secureFile/README.md) , [`encryptedFileEmpty`](../../constructor/encryptedFileEmpty/README.md) , [`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md) , [`inputFileBig`](../../constructor/inputFileBig/README.md) , [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputSecureFile`](../../constructor/inputSecureFile/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Added
