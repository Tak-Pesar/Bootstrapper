[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / importBotAuthorization

# auth.importBotAuthorization

Login as a bot

```tl
auth.importBotAuthorization#67a3ff2c flags:int api_id:int api_hash:string bot_auth_token:string = auth.Authorization;
```

* ID : `#67a3ff2c`
* Schema : API , Layer 233
* Added : [Layer 31](../../layer/31/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.importBotAuthorization/](https://tl.liveproto.dev/method/auth.importBotAuthorization/)
* Telegram docs : [core.telegram.org/method/auth.importBotAuthorization](https://core.telegram.org/method/auth.importBotAuthorization)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `int` | Required | Reserved for future use |
| `api_id` | `int` | Required | Application identifier (see. App configuration) |
| `api_hash` | `string` | Required | Application identifier hash (see. App configuration) |
| `bot_auth_token` | `string` | Required | Bot token (see bots) |

## Result

[`auth.Authorization`](../../type/auth.Authorization/README.md)

Constructors that can be returned : [`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ACCESS_TOKEN_EXPIRED` | Access token expired |
| 400 | `ACCESS_TOKEN_INVALID` | Access token invalid |
| 400 | `API_ID_INVALID` | API ID invalid |
| 400 | `API_ID_PUBLISHED_FLOOD` | This API id was published somewhere, you can't use it now |

## Related

[`auth.importAuthorization`](../../method/auth.importAuthorization/README.md) , [`auth.importWebTokenAuthorization`](../../method/auth.importWebTokenAuthorization/README.md) , [`auth.exportAuthorization`](../../method/auth.exportAuthorization/README.md) , [`auth.resetAuthorizations`](../../method/auth.resetAuthorizations/README.md) , [`auth.cancelWebTokenAuthorization`](../../method/auth.cancelWebTokenAuthorization/README.md)

## Layer history

* [Layer 31](../../layer/31/README.md) : Added
