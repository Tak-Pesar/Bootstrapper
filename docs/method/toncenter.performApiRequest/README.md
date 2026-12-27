[Overview](../../README.md) / [Methods](../../methods.md) / [toncenter](../../methods.md#toncenter) / performApiRequest

# toncenter.performApiRequest

```tl
toncenter.performApiRequest#8d7bdd61 flags:# post:flags.0?true endpoint:string query:flags.1?string payload:flags.2?string = toncenter.ApiResponse;
```

* ID : `#8d7bdd61`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/toncenter.performApiRequest/](https://tl.liveproto.dev/method/toncenter.performApiRequest/)
* Telegram docs : [core.telegram.org/method/toncenter.performApiRequest](https://core.telegram.org/method/toncenter.performApiRequest)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `post` | `true` | Flag `flags.0` |  |
| `endpoint` | `string` | Required |  |
| `query` | `string` | Optional `flags.1` |  |
| `payload` | `string` | Optional `flags.2` |  |

## Result

[`toncenter.ApiResponse`](../../type/toncenter.ApiResponse/README.md)

Constructors that can be returned : [`toncenter.apiResponse`](../../constructor/toncenter.apiResponse/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
