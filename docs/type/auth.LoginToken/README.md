[Overview](../../README.md) / [Types](../../types.md) / [auth](../../types.md#auth) / LoginToken

# auth.LoginToken

Login token (for QR code login)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/auth.LoginToken/](https://tl.liveproto.dev/type/auth.LoginToken/)
* Telegram docs : [core.telegram.org/type/auth.LoginToken](https://core.telegram.org/type/auth.LoginToken)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`auth.loginToken`](../../constructor/auth.loginToken/README.md) | `#629f1980` | Login token (for QR code login) |
| [`auth.loginTokenMigrateTo`](../../constructor/auth.loginTokenMigrateTo/README.md) | `#068e9916` | Repeat the query to the specified DC |
| [`auth.loginTokenSuccess`](../../constructor/auth.loginTokenSuccess/README.md) | `#390d5c5e` | Login via token (QR code) succeeded! |

## Signature

```tl
auth.loginToken#629f1980 expires:int token:bytes = auth.LoginToken;
auth.loginTokenMigrateTo#68e9916 dc_id:int token:bytes = auth.LoginToken;
auth.loginTokenSuccess#390d5c5e authorization:auth.Authorization = auth.LoginToken;
```

## Used by

### Returned by 2

[`auth.exportLoginToken`](../../method/auth.exportLoginToken/README.md) , [`auth.importLoginToken`](../../method/auth.importLoginToken/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
