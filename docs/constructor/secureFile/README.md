[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureFile

# secureFile

Secure passport file, for more info see the passport docs

```tl
secureFile#7d09c27e id:long access_hash:long size:long dc_id:int date:int file_hash:bytes secret:bytes = SecureFile;
```

* ID : `#7d09c27e`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureFile/](https://tl.liveproto.dev/constructor/secureFile/)
* Telegram docs : [core.telegram.org/constructor/secureFile](https://core.telegram.org/constructor/secureFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | ID |
| `access_hash` | `long` | Required | Access hash |
| `size` | `long` | Required | File size |
| `dc_id` | `int` | Required | DC ID |
| `date` | `int` | Required | Date of upload |
| `file_hash` | `bytes` | Required | File hash |
| `secret` | `bytes` | Required | Secret |

## Type

[`SecureFile`](../../type/SecureFile/README.md)

Other constructors of this type : [`secureFileEmpty`](../../constructor/secureFileEmpty/README.md)

## Related

[`inputSecureFile`](../../constructor/inputSecureFile/README.md) , [`secureFileEmpty`](../../constructor/secureFileEmpty/README.md) , [`inputSecureFileLocation`](../../constructor/inputSecureFileLocation/README.md) , [`inputSecureFileUploaded`](../../constructor/inputSecureFileUploaded/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueErrorTranslationFile`](../../constructor/secureValueErrorTranslationFile/README.md) , [`secureValueErrorTranslationFiles`](../../constructor/secureValueErrorTranslationFiles/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Added
