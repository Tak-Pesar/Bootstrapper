[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputMessageReadMetric

# InputMessageReadMetric

Read metric for a single message exposure, describing how long the message was visible in the chat viewport

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputMessageReadMetric/](https://tl.liveproto.dev/type/InputMessageReadMetric/)
* Telegram docs : [core.telegram.org/type/InputMessageReadMetric](https://core.telegram.org/type/InputMessageReadMetric)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputMessageReadMetric`](../../constructor/inputMessageReadMetric/README.md) | `#402b4495` | Read metric for a single message exposure, describing how long the message was visible in the chat viewport |

## Signature

```tl
inputMessageReadMetric#402b4495 msg_id:int view_id:long time_in_view_ms:int active_time_in_view_ms:int height_to_viewport_ratio_permille:int seen_range_ratio_permille:int = InputMessageReadMetric;
```

## Used by

### Accepted by 1

[`messages.reportReadMetrics`](../../method/messages.reportReadMetrics/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
