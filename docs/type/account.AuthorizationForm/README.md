[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / AuthorizationForm

# account.AuthorizationForm

Authorization form

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.AuthorizationForm/](https://tl.liveproto.dev/type/account.AuthorizationForm/)
* Telegram docs : [core.telegram.org/type/account.AuthorizationForm](https://core.telegram.org/type/account.AuthorizationForm)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.authorizationForm`](../../constructor/account.authorizationForm/README.md) | `#ad2e1cd8` | Telegram Passport authorization form |

## Signature

```tl
account.authorizationForm#ad2e1cd8 flags:# required_types:Vector<SecureRequiredType> values:Vector<SecureValue> errors:Vector<SecureValueError> users:Vector<User> privacy_policy_url:flags.0?string = account.AuthorizationForm;
```

## Used by

### Returned by 1

[`account.getAuthorizationForm`](../../method/account.getAuthorizationForm/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
