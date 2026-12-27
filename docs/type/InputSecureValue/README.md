[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputSecureValue

# InputSecureValue

Secure value, for more info see the passport docs

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputSecureValue/](https://tl.liveproto.dev/type/InputSecureValue/)
* Telegram docs : [core.telegram.org/type/InputSecureValue](https://core.telegram.org/type/InputSecureValue)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputSecureValue`](../../constructor/inputSecureValue/README.md) | `#db21d0a7` | Secure value, for more info see the passport docs |

## Signature

```tl
inputSecureValue#db21d0a7 flags:# type:SecureValueType data:flags.0?SecureData front_side:flags.1?InputSecureFile reverse_side:flags.2?InputSecureFile selfie:flags.3?InputSecureFile translation:flags.6?Vector<InputSecureFile> files:flags.4?Vector<InputSecureFile> plain_data:flags.5?SecurePlainData = InputSecureValue;
```

## Used by

### Accepted by 1

[`account.saveSecureValue`](../../method/account.saveSecureValue/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
