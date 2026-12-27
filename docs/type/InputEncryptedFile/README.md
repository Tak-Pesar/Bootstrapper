[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputEncryptedFile

# InputEncryptedFile

Object sets encrypted file for attachment

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputEncryptedFile/](https://tl.liveproto.dev/type/InputEncryptedFile/)
* Telegram docs : [core.telegram.org/type/InputEncryptedFile](https://core.telegram.org/type/InputEncryptedFile)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputEncryptedFileEmpty`](../../constructor/inputEncryptedFileEmpty/README.md) | `#1837c364` | Empty constructor |
| [`inputEncryptedFileUploaded`](../../constructor/inputEncryptedFileUploaded/README.md) | `#64bd0306` | Sets new encrypted file saved by parts using upload.saveFilePart method |
| [`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md) | `#5a17b5e5` | Sets forwarded encrypted file for attachment |
| [`inputEncryptedFileBigUploaded`](../../constructor/inputEncryptedFileBigUploaded/README.md) | `#2dc173c8` | Assigns a new big encrypted file (over 10 MB in size), saved in parts using the method upload.saveBigFilePart |

## Signature

```tl
inputEncryptedFileEmpty#1837c364 = InputEncryptedFile;
inputEncryptedFileUploaded#64bd0306 id:long parts:int md5_checksum:string key_fingerprint:int = InputEncryptedFile;
inputEncryptedFile#5a17b5e5 id:long access_hash:long = InputEncryptedFile;
inputEncryptedFileBigUploaded#2dc173c8 id:long parts:int key_fingerprint:int = InputEncryptedFile;
```

## Used by

### Accepted by 2

[`messages.sendEncryptedFile`](../../method/messages.sendEncryptedFile/README.md) , [`messages.uploadEncryptedFile`](../../method/messages.uploadEncryptedFile/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
