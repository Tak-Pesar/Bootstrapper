[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SecureValue

# SecureValue

Secure Telegram Passport value

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SecureValue/](https://tl.liveproto.dev/type/SecureValue/)
* Telegram docs : [core.telegram.org/type/SecureValue](https://core.telegram.org/type/SecureValue)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secureValue`](../../constructor/secureValue/README.md) | `#187fa0ca` | Secure value |

## Signature

```tl
secureValue#187fa0ca flags:# type:SecureValueType data:flags.0?SecureData front_side:flags.1?SecureFile reverse_side:flags.2?SecureFile selfie:flags.3?SecureFile translation:flags.6?Vector<SecureFile> files:flags.4?Vector<SecureFile> plain_data:flags.5?SecurePlainData hash:bytes = SecureValue;
```

## Used by

### Returned by 3

[`account.getAllSecureValues`](../../method/account.getAllSecureValues/README.md) , [`account.getSecureValue`](../../method/account.getSecureValue/README.md) , [`account.saveSecureValue`](../../method/account.saveSecureValue/README.md)

### Contained in 2

[`account.authorizationForm`](../../constructor/account.authorizationForm/README.md) , [`messageActionSecureValuesSentMe`](../../constructor/messageActionSecureValuesSentMe/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
