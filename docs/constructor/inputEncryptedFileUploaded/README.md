[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputEncryptedFileUploaded

# inputEncryptedFileUploaded

Sets new encrypted file saved by parts using [upload.saveFilePart](../../method/upload.saveFilePart/README.md) method

```tl
inputEncryptedFileUploaded#64bd0306 id:long parts:int md5_checksum:string key_fingerprint:int = InputEncryptedFile;
```

* ID : `#64bd0306`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputEncryptedFileUploaded/](https://tl.liveproto.dev/constructor/inputEncryptedFileUploaded/)
* Telegram docs : [core.telegram.org/constructor/inputEncryptedFileUploaded](https://core.telegram.org/constructor/inputEncryptedFileUploaded)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Random file ID created by client |
| `parts` | `int` | Required | Number of saved parts |
| `md5_checksum` | `string` | Required | In case md5-HASH of the (already encrypted) file was transmitted, file content will be checked prior to use |
| `key_fingerprint` | `int` | Required | 32-bit fingerprint of the key used to encrypt a file |

## Type

[`InputEncryptedFile`](../../type/InputEncryptedFile/README.md)

Other constructors of this type : [`inputEncryptedFileEmpty`](../../constructor/inputEncryptedFileEmpty/README.md) , [`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md) , [`inputEncryptedFileBigUploaded`](../../constructor/inputEncryptedFileBigUploaded/README.md)

## Related

[`inputEncryptedFileBigUploaded`](../../constructor/inputEncryptedFileBigUploaded/README.md) , [`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md) , [`inputEncryptedFileEmpty`](../../constructor/inputEncryptedFileEmpty/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputSecureFileUploaded`](../../constructor/inputSecureFileUploaded/README.md) , [`encryptedFile`](../../constructor/encryptedFile/README.md) , [`inputFile`](../../constructor/inputFile/README.md) , [`encryptedFileEmpty`](../../constructor/encryptedFileEmpty/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
