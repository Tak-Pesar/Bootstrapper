[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / reportReadMetrics

# messages.reportReadMetrics

Report viewport read metrics for visible messages, indicating how long each message stayed in the chat viewport, see here for more info on the full flow

```tl
messages.reportReadMetrics#4067c5e6 peer:InputPeer metrics:Vector<InputMessageReadMetric> = Bool;
```

* ID : `#4067c5e6`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.reportReadMetrics/](https://tl.liveproto.dev/method/messages.reportReadMetrics/)
* Telegram docs : [core.telegram.org/method/messages.reportReadMetrics](https://core.telegram.org/method/messages.reportReadMetrics)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the messages are located |
| `metrics` | `Vector<`[`InputMessageReadMetric`](../../type/InputMessageReadMetric/README.md)`>` | Required | List of read metrics for individual messages |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
