[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / loginToken

# auth.loginToken

Login token (for QR code login)

```tl
auth.loginToken#629f1980 expires:int token:bytes = auth.LoginToken;
```

* ID : `#629f1980`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.loginToken/](https://tl.liveproto.dev/constructor/auth.loginToken/)
* Telegram docs : [core.telegram.org/constructor/auth.loginToken](https://core.telegram.org/constructor/auth.loginToken)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `expires` | `int` | Required | Expiration date of QR code |
| `token` | `bytes` | Required | Token to render in QR code |

## Type

[`auth.LoginToken`](../../type/auth.LoginToken/README.md)

Other constructors of this type : [`auth.loginTokenMigrateTo`](../../constructor/auth.loginTokenMigrateTo/README.md) , [`auth.loginTokenSuccess`](../../constructor/auth.loginTokenSuccess/README.md)

## Related

[`auth.loginTokenSuccess`](../../constructor/auth.loginTokenSuccess/README.md) , [`auth.loginTokenMigrateTo`](../../constructor/auth.loginTokenMigrateTo/README.md) , [`auth.passkeyLoginOptions`](../../constructor/auth.passkeyLoginOptions/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
