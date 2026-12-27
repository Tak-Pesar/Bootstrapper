[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / loginTokenSuccess

# auth.loginTokenSuccess

Login via token (QR code) succeeded!

```tl
auth.loginTokenSuccess#390d5c5e authorization:auth.Authorization = auth.LoginToken;
```

* ID : `#390d5c5e`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.loginTokenSuccess/](https://tl.liveproto.dev/constructor/auth.loginTokenSuccess/)
* Telegram docs : [core.telegram.org/constructor/auth.loginTokenSuccess](https://core.telegram.org/constructor/auth.loginTokenSuccess)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `authorization` | [`auth.Authorization`](../../type/auth.Authorization/README.md) | Required | Authorization info |

## Type

[`auth.LoginToken`](../../type/auth.LoginToken/README.md)

Other constructors of this type : [`auth.loginToken`](../../constructor/auth.loginToken/README.md) , [`auth.loginTokenMigrateTo`](../../constructor/auth.loginTokenMigrateTo/README.md)

## Related

[`auth.loginToken`](../../constructor/auth.loginToken/README.md) , [`auth.loginTokenMigrateTo`](../../constructor/auth.loginTokenMigrateTo/README.md) , [`auth.passkeyLoginOptions`](../../constructor/auth.passkeyLoginOptions/README.md) , [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
