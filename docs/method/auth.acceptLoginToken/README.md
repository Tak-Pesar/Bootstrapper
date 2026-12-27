[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / acceptLoginToken

# auth.acceptLoginToken

Accept QR code login token, logging in the app that generated it

```tl
auth.acceptLoginToken#e894ad4d token:bytes = Authorization;
```

* ID : `#e894ad4d`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.acceptLoginToken/](https://tl.liveproto.dev/method/auth.acceptLoginToken/)
* Telegram docs : [core.telegram.org/method/auth.acceptLoginToken](https://core.telegram.org/method/auth.acceptLoginToken)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `token` | `bytes` | Required | Login token embedded in QR code, for more info, see login via QR code |

## Result

[`Authorization`](../../type/Authorization/README.md)

Constructors that can be returned : [`authorization`](../../constructor/authorization/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `AUTH_TOKEN_ALREADY_ACCEPTED` | The specified auth token was already accepted |
| 400 | `AUTH_TOKEN_EXCEPTION` | An error occurred while importing the auth token |
| 400 | `AUTH_TOKEN_EXPIRED` | The authorization token has expired |
| 400 | `AUTH_TOKEN_INVALIDX` | The specified auth token is invalid |

## Related

[`auth.exportLoginToken`](../../method/auth.exportLoginToken/README.md) , [`auth.importLoginToken`](../../method/auth.importLoginToken/README.md) , [`auth.finishPasskeyLogin`](../../method/auth.finishPasskeyLogin/README.md) , [`auth.initPasskeyLogin`](../../method/auth.initPasskeyLogin/README.md) , [`auth.resetLoginEmail`](../../method/auth.resetLoginEmail/README.md) , [`auth.cancelWebTokenAuthorization`](../../method/auth.cancelWebTokenAuthorization/README.md) , [`auth.finishFirebasePnvLogin`](../../method/auth.finishFirebasePnvLogin/README.md) , [`auth.importWebTokenAuthorization`](../../method/auth.importWebTokenAuthorization/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
