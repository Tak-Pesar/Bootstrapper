[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / loginTokenMigrateTo

# auth.loginTokenMigrateTo

Repeat the query to the specified DC

```tl
auth.loginTokenMigrateTo#68e9916 dc_id:int token:bytes = auth.LoginToken;
```

* ID : `#068e9916`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.loginTokenMigrateTo/](https://tl.liveproto.dev/constructor/auth.loginTokenMigrateTo/)
* Telegram docs : [core.telegram.org/constructor/auth.loginTokenMigrateTo](https://core.telegram.org/constructor/auth.loginTokenMigrateTo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `dc_id` | `int` | Required | DC ID |
| `token` | `bytes` | Required | Token to use for login |

## Type

[`auth.LoginToken`](../../type/auth.LoginToken/README.md)

Other constructors of this type : [`auth.loginToken`](../../constructor/auth.loginToken/README.md) , [`auth.loginTokenSuccess`](../../constructor/auth.loginTokenSuccess/README.md)

## Related

[`auth.loginToken`](../../constructor/auth.loginToken/README.md) , [`auth.loginTokenSuccess`](../../constructor/auth.loginTokenSuccess/README.md) , [`auth.passkeyLoginOptions`](../../constructor/auth.passkeyLoginOptions/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
