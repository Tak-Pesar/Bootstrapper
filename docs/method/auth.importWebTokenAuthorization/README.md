[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / importWebTokenAuthorization

# auth.importWebTokenAuthorization

Login by importing an authorization token

```tl
auth.importWebTokenAuthorization#2db873a9 api_id:int api_hash:string web_auth_token:string = auth.Authorization;
```

* ID : `#2db873a9`
* Schema : API , Layer 233
* Added : [Layer 150](../../layer/150/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.importWebTokenAuthorization/](https://tl.liveproto.dev/method/auth.importWebTokenAuthorization/)
* Telegram docs : [core.telegram.org/method/auth.importWebTokenAuthorization](https://core.telegram.org/method/auth.importWebTokenAuthorization)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `api_id` | `int` | Required | API ID |
| `api_hash` | `string` | Required | API hash |
| `web_auth_token` | `string` | Required | The authorization token |

## Result

[`auth.Authorization`](../../type/auth.Authorization/README.md)

Constructors that can be returned : [`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `API_ID_INVALID` | API ID invalid |
| 400 | `WEBAUTH_TOKEN_EXPIRED` | The specified auth token has expired |

## Related

[`auth.cancelWebTokenAuthorization`](../../method/auth.cancelWebTokenAuthorization/README.md) , [`auth.importAuthorization`](../../method/auth.importAuthorization/README.md) , [`auth.importBotAuthorization`](../../method/auth.importBotAuthorization/README.md) , [`auth.importLoginToken`](../../method/auth.importLoginToken/README.md) , [`auth.exportAuthorization`](../../method/auth.exportAuthorization/README.md) , [`auth.resetAuthorizations`](../../method/auth.resetAuthorizations/README.md) , [`auth.acceptLoginToken`](../../method/auth.acceptLoginToken/README.md) , [`auth.exportLoginToken`](../../method/auth.exportLoginToken/README.md)

## Layer history

* [Layer 150](../../layer/150/README.md) : Added
