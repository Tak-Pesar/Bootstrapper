[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / exportAuthorization

# auth.exportAuthorization

Returns data for copying authorization to another data-center

```tl
auth.exportAuthorization#e5bfffcd dc_id:int = auth.ExportedAuthorization;
```

* ID : `#e5bfffcd`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.exportAuthorization/](https://tl.liveproto.dev/method/auth.exportAuthorization/)
* Telegram docs : [core.telegram.org/method/auth.exportAuthorization](https://core.telegram.org/method/auth.exportAuthorization)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `dc_id` | `int` | Required | Number of a target data-center |

## Result

[`auth.ExportedAuthorization`](../../type/auth.ExportedAuthorization/README.md)

Constructors that can be returned : [`auth.exportedAuthorization`](../../constructor/auth.exportedAuthorization/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `DC_ID_INVALID` | The provided DC ID is invalid |

## Related

[`auth.importAuthorization`](../../method/auth.importAuthorization/README.md) , [`auth.resetAuthorizations`](../../method/auth.resetAuthorizations/README.md) , [`auth.importBotAuthorization`](../../method/auth.importBotAuthorization/README.md) , [`auth.cancelWebTokenAuthorization`](../../method/auth.cancelWebTokenAuthorization/README.md) , [`auth.importWebTokenAuthorization`](../../method/auth.importWebTokenAuthorization/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
