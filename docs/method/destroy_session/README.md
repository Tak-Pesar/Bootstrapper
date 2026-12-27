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

* [Layer 14](../../layer/14/README.md) : Added
