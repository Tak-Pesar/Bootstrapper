[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputEncryptedFile

# inputEncryptedFile

Sets forwarded encrypted file for attachment

```tl
inputEncryptedFile#5a17b5e5 id:long access_hash:long = InputEncryptedFile;
```

* ID : `#5a17b5e5`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputEncryptedFile/](https://tl.liveproto.dev/constructor/inputEncryptedFile/)
* Telegram docs : [core.telegram.org/constructor/inputEncryptedFile](https://core.telegram.org/constructor/inputEncryptedFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | File ID, value of id parameter from [encryptedFile](../../constructor/encryptedFile/README.md) |
| `access_hash` | `long` | Required | Checking sum, value of access\_hash parameter from [encryptedFile](../../constructor/encryptedFile/README.md) |

## Type

[`InputEncryptedFile`](../../type/InputEncryptedFile/README.md)

Other constructors of this type : [`inputEncryptedFileEmpty`](../../constructor/inputEncryptedFileEmpty/README.md) , [`inputEncryptedFileUploaded`](../../constructor/inputEncryptedFileUploaded/README.md) , [`inputEncryptedFileBigUploaded`](../../constructor/inputEncryptedFileBigUploaded/README.md)

## Related

[`inputEncryptedFileEmpty`](../../constructor/inputEncryptedFileEmpty/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputEncryptedFileUploaded`](../../constructor/inputEncryptedFileUploaded/README.md) , [`inputEncryptedFileBigUploaded`](../../constructor/inputEncryptedFileBigUploaded/README.md) , [`encryptedFile`](../../constructor/encryptedFile/README.md) , [`inputFile`](../../constructor/inputFile/README.md) , [`encryptedFileEmpty`](../../constructor/encryptedFileEmpty/README.md) , [`inputEncryptedChat`](../../constructor/inputEncryptedChat/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
