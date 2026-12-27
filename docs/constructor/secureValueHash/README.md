[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureValueHash

# secureValueHash

Secure value hash

```tl
secureValueHash#ed1ecdb0 type:SecureValueType hash:bytes = SecureValueHash;
```

* ID : `#ed1ecdb0`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureValueHash/](https://tl.liveproto.dev/constructor/secureValueHash/)
* Telegram docs : [core.telegram.org/constructor/secureValueHash](https://core.telegram.org/constructor/secureValueHash)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `type` | [`SecureValueType`](../../type/SecureValueType/README.md) | Required | Secure value type |
| `hash` | `bytes` | Required | Hash |

## Type

[`SecureValueHash`](../../type/SecureValueHash/README.md)

## Related

[`secureValue`](../../constructor/secureValue/README.md) , [`inputSecureValue`](../../constructor/inputSecureValue/README.md) , [`secureValueError`](../../constructor/secureValueError/README.md) , [`secureValueErrorData`](../../constructor/secureValueErrorData/README.md) , [`secureValueErrorFile`](../../constructor/secureValueErrorFile/README.md) , [`secureValueErrorFiles`](../../constructor/secureValueErrorFiles/README.md) , [`secureValueErrorSelfie`](../../constructor/secureValueErrorSelfie/README.md) , [`secureValueTypeAddress`](../../constructor/secureValueTypeAddress/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
