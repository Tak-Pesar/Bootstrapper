[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SecureFile

# SecureFile

Secure passport file, for more info see the passport docs

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SecureFile/](https://tl.liveproto.dev/type/SecureFile/)
* Telegram docs : [core.telegram.org/type/SecureFile](https://core.telegram.org/type/SecureFile)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secureFileEmpty`](../../constructor/secureFileEmpty/README.md) | `#64199744` | Empty constructor |
| [`secureFile`](../../constructor/secureFile/README.md) | `#7d09c27e` | Secure passport file, for more info see the passport docs |

## Signature

```tl
secureFileEmpty#64199744 = SecureFile;
secureFile#7d09c27e id:long access_hash:long size:long dc_id:int date:int file_hash:bytes secret:bytes = SecureFile;
```

## Used by

### Contained in 1

[`secureValue`](../../constructor/secureValue/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
