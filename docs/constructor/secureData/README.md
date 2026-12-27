[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureData

# secureData

Secure passport data, for more info see the passport docs

```tl
secureData#8aeabec3 data:bytes data_hash:bytes secret:bytes = SecureData;
```

* ID : `#8aeabec3`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureData/](https://tl.liveproto.dev/constructor/secureData/)
* Telegram docs : [core.telegram.org/constructor/secureData](https://core.telegram.org/constructor/secureData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `data` | `bytes` | Required | Data |
| `data_hash` | `bytes` | Required | Data hash |
| `secret` | `bytes` | Required | Secret |

## Type

[`SecureData`](../../type/SecureData/README.md)

## Related

[`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`dataJSON`](../../constructor/dataJSON/README.md) , [`secureFile`](../../constructor/secureFile/README.md) , [`secureValue`](../../constructor/secureValue/README.md) , [`inputSecureFile`](../../constructor/inputSecureFile/README.md) , [`inputSecureValue`](../../constructor/inputSecureValue/README.md) , [`secureCredentialsEncrypted`](../../constructor/secureCredentialsEncrypted/README.md) , [`secureFileEmpty`](../../constructor/secureFileEmpty/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
