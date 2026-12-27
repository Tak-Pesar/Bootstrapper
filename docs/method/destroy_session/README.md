[Overview](../../README.md) / [Methods](../../methods.md) / [mtproto](../../methods.md#mtproto) / destroy\_session

# destroy\_session

```tl
destroy_session#e7512126 session_id:long = DestroySessionRes;
```

* ID : `#e7512126`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/method/destroy\_session/](https://tl.liveproto.dev/method/destroy_session/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `session_id` | `long` | Required |  |

## Result

[`DestroySessionRes`](../../type/DestroySessionRes/README.md)

Constructors that can be returned : [`destroy_session_ok`](../../constructor/destroy_session_ok/README.md) , [`destroy_session_none`](../../constructor/destroy_session_none/README.md)

## Related

[`destroy_auth_key`](../../method/destroy_auth_key/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
* [Layer 194](../../layer/194/README.md) : Removed
* [Layer 158](../../layer/158/README.md) : Added
* [Layer 156](../../layer/156/README.md) : Removed
* [Layer 148](../../layer/148/README.md) : Added
* [Layer 147](../../layer/147/README.md) : Removed
* [Layer 14](../../layer/14/README.md) : Added
