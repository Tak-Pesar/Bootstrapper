[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SecureRequiredType

# SecureRequiredType

Required secure file type

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SecureRequiredType/](https://tl.liveproto.dev/type/SecureRequiredType/)
* Telegram docs : [core.telegram.org/type/SecureRequiredType](https://core.telegram.org/type/SecureRequiredType)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secureRequiredType`](../../constructor/secureRequiredType/README.md) | `#829d99da` | Required type |
| [`secureRequiredTypeOneOf`](../../constructor/secureRequiredTypeOneOf/README.md) | `#027477b4` | One of |

## Signature

```tl
secureRequiredType#829d99da flags:# native_names:flags.0?true selfie_required:flags.1?true translation_required:flags.2?true type:SecureValueType = SecureRequiredType;
secureRequiredTypeOneOf#27477b4 types:Vector<SecureRequiredType> = SecureRequiredType;
```

## Used by

### Contained in 2

[`account.authorizationForm`](../../constructor/account.authorizationForm/README.md) , [`secureRequiredTypeOneOf`](../../constructor/secureRequiredTypeOneOf/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Added
