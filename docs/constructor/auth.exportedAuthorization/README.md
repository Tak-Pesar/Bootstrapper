[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / exportedAuthorization

# auth.exportedAuthorization

Data for copying of authorization between data centers

```tl
auth.exportedAuthorization#b434e2b8 id:long bytes:bytes = auth.ExportedAuthorization;
```

* ID : `#b434e2b8`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.exportedAuthorization/](https://tl.liveproto.dev/constructor/auth.exportedAuthorization/)
* Telegram docs : [core.telegram.org/constructor/auth.exportedAuthorization](https://core.telegram.org/constructor/auth.exportedAuthorization)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | current user identifier |
| `bytes` | `bytes` | Required | authorizes key |

## Type

[`auth.ExportedAuthorization`](../../type/auth.ExportedAuthorization/README.md)

## Related

[`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
