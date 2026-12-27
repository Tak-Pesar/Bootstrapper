[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / importAuthorization

# auth.importAuthorization

Logs in a user using a key transmitted from his native data-center

```tl
auth.importAuthorization#a57a7dad id:long bytes:bytes = auth.Authorization;
```

* ID : `#a57a7dad`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.importAuthorization/](https://tl.liveproto.dev/method/auth.importAuthorization/)
* Telegram docs : [core.telegram.org/method/auth.importAuthorization](https://core.telegram.org/method/auth.importAuthorization)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | User ID |
| `bytes` | `bytes` | Required | Authorization key |

## Result

[`auth.Authorization`](../../type/auth.Authorization/README.md)

Constructors that can be returned : [`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `AUTH_BYTES_INVALID` | The provided authorization is invalid |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`auth.importBotAuthorization`](../../method/auth.importBotAuthorization/README.md) , [`auth.importWebTokenAuthorization`](../../method/auth.importWebTokenAuthorization/README.md) , [`auth.exportAuthorization`](../../method/auth.exportAuthorization/README.md) , [`auth.resetAuthorizations`](../../method/auth.resetAuthorizations/README.md) , [`auth.cancelWebTokenAuthorization`](../../method/auth.cancelWebTokenAuthorization/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
