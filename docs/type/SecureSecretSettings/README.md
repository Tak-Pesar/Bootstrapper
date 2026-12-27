[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SecureSecretSettings

# SecureSecretSettings

Telegram passport settings

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SecureSecretSettings/](https://tl.liveproto.dev/type/SecureSecretSettings/)
* Telegram docs : [core.telegram.org/type/SecureSecretSettings](https://core.telegram.org/type/SecureSecretSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secureSecretSettings`](../../constructor/secureSecretSettings/README.md) | `#1527bcac` | Secure settings |

## Signature

```tl
secureSecretSettings#1527bcac secure_algo:SecurePasswordKdfAlgo secure_secret:bytes secure_secret_id:long = SecureSecretSettings;
```

## Used by

### Contained in 2

[`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md) , [`account.passwordSettings`](../../constructor/account.passwordSettings/README.md)

## Layer history

* [Layer 83](../../layer/83/README.md) : Added
