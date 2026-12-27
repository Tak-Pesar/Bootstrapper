[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / authorizationForm

# account.authorizationForm

Telegram Passport authorization form

```tl
account.authorizationForm#ad2e1cd8 flags:# required_types:Vector<SecureRequiredType> values:Vector<SecureValue> errors:Vector<SecureValueError> users:Vector<User> privacy_policy_url:flags.0?string = account.AuthorizationForm;
```

* ID : `#ad2e1cd8`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.authorizationForm/](https://tl.liveproto.dev/constructor/account.authorizationForm/)
* Telegram docs : [core.telegram.org/constructor/account.authorizationForm](https://core.telegram.org/constructor/account.authorizationForm)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `required_types` | `Vector<`[`SecureRequiredType`](../../type/SecureRequiredType/README.md)`>` | Required | Required Telegram Passport documents |
| `values` | `Vector<`[`SecureValue`](../../type/SecureValue/README.md)`>` | Required | Already submitted Telegram Passport documents |
| `errors` | `Vector<`[`SecureValueError`](../../type/SecureValueError/README.md)`>` | Required | Telegram Passport errors |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Info about the bot to which the form will be submitted |
| `privacy_policy_url` | `string` | Optional `flags.0` | URL of the service's privacy policy |

## Type

[`account.AuthorizationForm`](../../type/account.AuthorizationForm/README.md)

## Related

[`account.authorizations`](../../constructor/account.authorizations/README.md) , [`account.webAuthorizations`](../../constructor/account.webAuthorizations/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Added
