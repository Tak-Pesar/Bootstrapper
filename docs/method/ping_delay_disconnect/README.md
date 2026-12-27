[Overview](../../README.md) / [Methods](../../methods.md) / [mtproto](../../methods.md#mtproto) / ping\_delay\_disconnect

# ping\_delay\_disconnect

```tl
ping_delay_disconnect#f3427b8c ping_id:long disconnect_delay:int = Pong;
```

* ID : `#f3427b8c`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/method/ping\_delay\_disconnect/](https://tl.liveproto.dev/method/ping_delay_disconnect/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `ping_id` | `long` | Required |  |
| `disconnect_delay` | `int` | Required |  |

## Result

[`Pong`](../../type/Pong/README.md)

Constructors that can be returned : [`pong`](../../constructor/pong/README.md)

## Related

[`ping`](../../method/ping/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
