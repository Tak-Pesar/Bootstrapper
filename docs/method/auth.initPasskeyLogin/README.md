[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / initPasskeyLogin

# auth.initPasskeyLogin

Initialize login with a passkey over an unauthenticated connection, see here for more info

```tl
auth.initPasskeyLogin#518ad0b7 api_id:int api_hash:string = auth.PasskeyLoginOptions;
```

* ID : `#518ad0b7`
* Schema : API , Layer 233
* Added : [Layer 219](../../layer/219/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.initPasskeyLogin/](https://tl.liveproto.dev/method/auth.initPasskeyLogin/)
* Telegram docs : [core.telegram.org/method/auth.initPasskeyLogin](https://core.telegram.org/method/auth.initPasskeyLogin)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `api_id` | `int` | Required | Application identifier (see App configuration) |
| `api_hash` | `string` | Required | Application identifier hash (see App configuration) |

## Result

[`auth.PasskeyLoginOptions`](../../type/auth.PasskeyLoginOptions/README.md)

Constructors that can be returned : [`auth.passkeyLoginOptions`](../../constructor/auth.passkeyLoginOptions/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `API_ID_INVALID` | API ID invalid |
| 500 | `AUTH_RESTART` | Restart the authorization process |

## Related

[`auth.finishPasskeyLogin`](../../method/auth.finishPasskeyLogin/README.md) , [`auth.initFirebasePnvLogin`](../../method/auth.initFirebasePnvLogin/README.md) , [`auth.acceptLoginToken`](../../method/auth.acceptLoginToken/README.md) , [`auth.exportLoginToken`](../../method/auth.exportLoginToken/README.md) , [`auth.importLoginToken`](../../method/auth.importLoginToken/README.md) , [`auth.resetLoginEmail`](../../method/auth.resetLoginEmail/README.md) , [`auth.finishFirebasePnvLogin`](../../method/auth.finishFirebasePnvLogin/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
