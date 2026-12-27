[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputSecureFile

# InputSecureFile

Secure passport file, for more info see the passport docs

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputSecureFile/](https://tl.liveproto.dev/type/InputSecureFile/)
* Telegram docs : [core.telegram.org/type/InputSecureFile](https://core.telegram.org/type/InputSecureFile)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputSecureFileUploaded`](../../constructor/inputSecureFileUploaded/README.md) | `#3334b0f0` | Uploaded secure file, for more info see the passport docs |
| [`inputSecureFile`](../../constructor/inputSecureFile/README.md) | `#5367e5be` | Pre-uploaded passport file, for more info see the passport docs |

## Signature

```tl
inputSecureFileUploaded#3334b0f0 id:long parts:int md5_checksum:string file_hash:bytes secret:bytes = InputSecureFile;
inputSecureFile#5367e5be id:long access_hash:long = InputSecureFile;
```

## Used by

### Contained in 1

[`inputSecureValue`](../../constructor/inputSecureValue/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
