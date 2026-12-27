[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getSecureValue

# account.getSecureValue

Get saved Telegram Passport document, for more info see the passport docs

```tl
account.getSecureValue#73665bc2 types:Vector<SecureValueType> = Vector<SecureValue>;
```

* ID : `#73665bc2`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getSecureValue/](https://tl.liveproto.dev/method/account.getSecureValue/)
* Telegram docs : [core.telegram.org/method/account.getSecureValue](https://core.telegram.org/method/account.getSecureValue)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `types` | `Vector<`[`SecureValueType`](../../type/SecureValueType/README.md)`>` | Required | Requested value types |

## Result

`Vector<`[`SecureValue`](../../type/SecureValue/README.md)`>`

Constructors that can be returned : [`secureValue`](../../constructor/secureValue/README.md)

## Related

[`account.getAllSecureValues`](../../method/account.getAllSecureValues/README.md) , [`account.deleteSecureValue`](../../method/account.deleteSecureValue/README.md) , [`account.saveSecureValue`](../../method/account.saveSecureValue/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
