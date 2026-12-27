[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / saveSecureValue

# account.saveSecureValue

Securely save Telegram Passport document, for more info see the passport docs

```tl
account.saveSecureValue#899fe31d value:InputSecureValue secure_secret_id:long = SecureValue;
```

* ID : `#899fe31d`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.saveSecureValue/](https://tl.liveproto.dev/method/account.saveSecureValue/)
* Telegram docs : [core.telegram.org/method/account.saveSecureValue](https://core.telegram.org/method/account.saveSecureValue)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `value` | [`InputSecureValue`](../../type/InputSecureValue/README.md) | Required | Secure value, for more info see the passport docs |
| `secure_secret_id` | `long` | Required | Passport secret hash, for more info see the passport docs |

## Result

[`SecureValue`](../../type/SecureValue/README.md)

Constructors that can be returned : [`secureValue`](../../constructor/secureValue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PASSWORD_REQUIRED` | A 2FA password must be configured to use Telegram Passport |
| 400 | `SECURE_SECRET_REQUIRED` | A secure secret is required |

## Related

[`account.deleteSecureValue`](../../method/account.deleteSecureValue/README.md) , [`account.getSecureValue`](../../method/account.getSecureValue/README.md) , [`account.getAllSecureValues`](../../method/account.getAllSecureValues/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
