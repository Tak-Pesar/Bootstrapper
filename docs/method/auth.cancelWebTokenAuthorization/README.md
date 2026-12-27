[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / cancelWebTokenAuthorization

# auth.cancelWebTokenAuthorization

```tl
auth.cancelWebTokenAuthorization#490dada1 web_auth_token:string = Bool;
```

* ID : `#490dada1`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.cancelWebTokenAuthorization/](https://tl.liveproto.dev/method/auth.cancelWebTokenAuthorization/)
* Telegram docs : [core.telegram.org/method/auth.cancelWebTokenAuthorization](https://core.telegram.org/method/auth.cancelWebTokenAuthorization)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `web_auth_token` | `string` | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`auth.importWebTokenAuthorization`](../../method/auth.importWebTokenAuthorization/README.md) , [`auth.exportAuthorization`](../../method/auth.exportAuthorization/README.md) , [`auth.importAuthorization`](../../method/auth.importAuthorization/README.md) , [`auth.resetAuthorizations`](../../method/auth.resetAuthorizations/README.md) , [`auth.acceptLoginToken`](../../method/auth.acceptLoginToken/README.md) , [`auth.exportLoginToken`](../../method/auth.exportLoginToken/README.md) , [`auth.importBotAuthorization`](../../method/auth.importBotAuthorization/README.md) , [`auth.importLoginToken`](../../method/auth.importLoginToken/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
