[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / EncryptedFile

# EncryptedFile

Seta an encrypted file

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/EncryptedFile/](https://tl.liveproto.dev/type/EncryptedFile/)
* Telegram docs : [core.telegram.org/type/EncryptedFile](https://core.telegram.org/type/EncryptedFile)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`encryptedFileEmpty`](../../constructor/encryptedFileEmpty/README.md) | `#c21f497e` | Empty constructor, non-existing file |
| [`encryptedFile`](../../constructor/encryptedFile/README.md) | `#a8008cd8` | Encrypted file |

## Signature

```tl
encryptedFileEmpty#c21f497e = EncryptedFile;
encryptedFile#a8008cd8 id:long access_hash:long size:long dc_id:int key_fingerprint:int = EncryptedFile;
```

## Used by

### Returned by 1

[`messages.uploadEncryptedFile`](../../method/messages.uploadEncryptedFile/README.md)

### Contained in 2

[`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`messages.sentEncryptedFile`](../../constructor/messages.sentEncryptedFile/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
