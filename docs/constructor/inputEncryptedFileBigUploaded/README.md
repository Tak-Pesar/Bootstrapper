[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputEncryptedFileBigUploaded

# inputEncryptedFileBigUploaded

Assigns a new big encrypted file (over 10 MB in size), saved in parts using the method [upload.saveBigFilePart](../../method/upload.saveBigFilePart/README.md)

```tl
inputEncryptedFileBigUploaded#2dc173c8 id:long parts:int key_fingerprint:int = InputEncryptedFile;
```

* ID : `#2dc173c8`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputEncryptedFileBigUploaded/](https://tl.liveproto.dev/constructor/inputEncryptedFileBigUploaded/)
* Telegram docs : [core.telegram.org/constructor/inputEncryptedFileBigUploaded](https://core.telegram.org/constructor/inputEncryptedFileBigUploaded)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Random file id, created by the client |
| `parts` | `int` | Required | Number of saved parts |
| `key_fingerprint` | `int` | Required | 32-bit imprint of the key used to encrypt the file |

## Type

[`InputEncryptedFile`](../../type/InputEncryptedFile/README.md)

Other constructors of this type : [`inputEncryptedFileEmpty`](../../constructor/inputEncryptedFileEmpty/README.md) , [`inputEncryptedFileUploaded`](../../constructor/inputEncryptedFileUploaded/README.md) , [`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md)

## Related

[`inputEncryptedFileUploaded`](../../constructor/inputEncryptedFileUploaded/README.md) , [`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md) , [`inputFileBig`](../../constructor/inputFileBig/README.md) , [`inputEncryptedFileEmpty`](../../constructor/inputEncryptedFileEmpty/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputSecureFileUploaded`](../../constructor/inputSecureFileUploaded/README.md) , [`encryptedFile`](../../constructor/encryptedFile/README.md) , [`inputFile`](../../constructor/inputFile/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
