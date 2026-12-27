[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / importLoginToken

# auth.importLoginToken

Login using a redirected login token, generated in case of DC mismatch during QR code login

```tl
auth.importLoginToken#95ac5ce4 token:bytes = auth.LoginToken;
```

* ID : `#95ac5ce4`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.importLoginToken/](https://tl.liveproto.dev/method/auth.importLoginToken/)
* Telegram docs : [core.telegram.org/method/auth.importLoginToken](https://core.telegram.org/method/auth.importLoginToken)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `token` | `bytes` | Required | Login token |

## Result

[`auth.LoginToken`](../../type/auth.LoginToken/README.md)

Constructors that can be returned : [`auth.loginToken`](../../constructor/auth.loginToken/README.md) , [`auth.loginTokenMigrateTo`](../../constructor/auth.loginTokenMigrateTo/README.md) , [`auth.loginTokenSuccess`](../../constructor/auth.loginTokenSuccess/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `AUTH_TOKEN_ALREADY_ACCEPTED` | The specified auth token was already accepted |
| 400 | `AUTH_TOKEN_EXPIRED` | The authorization token has expired |
| 400 | `AUTH_TOKEN_INVALID` | The specified auth token is invalid |
| 400 | `AUTH_TOKEN_INVALIDX` | The specified auth token is invalid |

## Related

[`auth.acceptLoginToken`](../../method/auth.acceptLoginToken/README.md) , [`auth.exportLoginToken`](../../method/auth.exportLoginToken/README.md) , [`auth.importWebTokenAuthorization`](../../method/auth.importWebTokenAuthorization/README.md) , [`auth.finishPasskeyLogin`](../../method/auth.finishPasskeyLogin/README.md) , [`auth.initPasskeyLogin`](../../method/auth.initPasskeyLogin/README.md) , [`auth.resetLoginEmail`](../../method/auth.resetLoginEmail/README.md) , [`auth.cancelWebTokenAuthorization`](../../method/auth.cancelWebTokenAuthorization/README.md) , [`auth.finishFirebasePnvLogin`](../../method/auth.finishFirebasePnvLogin/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
