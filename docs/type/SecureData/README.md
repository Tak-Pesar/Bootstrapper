[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SecureData

# SecureData

Secure passport data, for more info see the passport docs

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SecureData/](https://tl.liveproto.dev/type/SecureData/)
* Telegram docs : [core.telegram.org/type/SecureData](https://core.telegram.org/type/SecureData)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secureData`](../../constructor/secureData/README.md) | `#8aeabec3` | Secure passport data, for more info see the passport docs |

## Signature

```tl
secureData#8aeabec3 data:bytes data_hash:bytes secret:bytes = SecureData;
```

## Used by

### Contained in 2

[`inputSecureValue`](../../constructor/inputSecureValue/README.md) , [`secureValue`](../../constructor/secureValue/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
