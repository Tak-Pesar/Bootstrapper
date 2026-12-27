[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / deleteSecureValue

# account.deleteSecureValue

Delete stored Telegram Passport documents, for more info see the passport docs

```tl
account.deleteSecureValue#b880bc4b types:Vector<SecureValueType> = Bool;
```

* ID : `#b880bc4b`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.deleteSecureValue/](https://tl.liveproto.dev/method/account.deleteSecureValue/)
* Telegram docs : [core.telegram.org/method/account.deleteSecureValue](https://core.telegram.org/method/account.deleteSecureValue)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `types` | `Vector<`[`SecureValueType`](../../type/SecureValueType/README.md)`>` | Required | Document types to delete |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.getSecureValue`](../../method/account.getSecureValue/README.md) , [`account.saveSecureValue`](../../method/account.saveSecureValue/README.md) , [`account.getAllSecureValues`](../../method/account.getAllSecureValues/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
