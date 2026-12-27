[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / encryptedFile

# encryptedFile

Encrypted file

```tl
encryptedFile#a8008cd8 id:long access_hash:long size:long dc_id:int key_fingerprint:int = EncryptedFile;
```

* ID : `#a8008cd8`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/encryptedFile/](https://tl.liveproto.dev/constructor/encryptedFile/)
* Telegram docs : [core.telegram.org/constructor/encryptedFile](https://core.telegram.org/constructor/encryptedFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | File ID |
| `access_hash` | `long` | Required | Checking sum depending on user ID |
| `size` | `long` | Required | File size in bytes |
| `dc_id` | `int` | Required | Number of data center |
| `key_fingerprint` | `int` | Required | 32-bit fingerprint of key used for file encryption |

## Type

[`EncryptedFile`](../../type/EncryptedFile/README.md)

Other constructors of this type : [`encryptedFileEmpty`](../../constructor/encryptedFileEmpty/README.md)

## Related

[`encryptedFileEmpty`](../../constructor/encryptedFileEmpty/README.md) , [`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md) , [`inputEncryptedFileEmpty`](../../constructor/inputEncryptedFileEmpty/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputEncryptedFileUploaded`](../../constructor/inputEncryptedFileUploaded/README.md) , [`inputEncryptedFileBigUploaded`](../../constructor/inputEncryptedFileBigUploaded/README.md) , [`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
