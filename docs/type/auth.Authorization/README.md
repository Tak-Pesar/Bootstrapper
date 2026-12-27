[Overview](../../README.md) / [Types](../../types.md) / [auth](../../types.md#auth) / Authorization

# auth.Authorization

Object contains info on user authorization

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/auth.Authorization/](https://tl.liveproto.dev/type/auth.Authorization/)
* Telegram docs : [core.telegram.org/type/auth.Authorization](https://core.telegram.org/type/auth.Authorization)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`auth.authorization`](../../constructor/auth.authorization/README.md) | `#2ea2c0d4` | Contains user authorization info |
| [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md) | `#44747e9a` | An account with this phone number doesn't exist on telegram: the user has to enter basic information and sign up |

## Signature

```tl
auth.authorization#2ea2c0d4 flags:# setup_password_required:flags.1?true otherwise_relogin_days:flags.1?int tmp_sessions:flags.0?int future_auth_token:flags.2?bytes user:User = auth.Authorization;
auth.authorizationSignUpRequired#44747e9a flags:# terms_of_service:flags.0?help.TermsOfService = auth.Authorization;
```

## Used by

### Returned by 10

[`auth.checkPassword`](../../method/auth.checkPassword/README.md) , [`auth.finishFirebasePnvLogin`](../../method/auth.finishFirebasePnvLogin/README.md) , [`auth.finishPasskeyLogin`](../../method/auth.finishPasskeyLogin/README.md) , [`auth.firebasePnvSignUp`](../../method/auth.firebasePnvSignUp/README.md) , [`auth.importAuthorization`](../../method/auth.importAuthorization/README.md) , [`auth.importBotAuthorization`](../../method/auth.importBotAuthorization/README.md) , [`auth.importWebTokenAuthorization`](../../method/auth.importWebTokenAuthorization/README.md) , [`auth.recoverPassword`](../../method/auth.recoverPassword/README.md) , [`auth.signIn`](../../method/auth.signIn/README.md) , [`auth.signUp`](../../method/auth.signUp/README.md)

### Contained in 2

[`auth.loginTokenSuccess`](../../constructor/auth.loginTokenSuccess/README.md) , [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
