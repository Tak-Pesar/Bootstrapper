[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PostInteractionCounters

# PostInteractionCounters

Interaction counters

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PostInteractionCounters/](https://tl.liveproto.dev/type/PostInteractionCounters/)
* Telegram docs : [core.telegram.org/type/PostInteractionCounters](https://core.telegram.org/type/PostInteractionCounters)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`postInteractionCountersMessage`](../../constructor/postInteractionCountersMessage/README.md) | `#e7058e7f` | Interaction counters for a message |
| [`postInteractionCountersStory`](../../constructor/postInteractionCountersStory/README.md) | `#8a480e27` | Interaction counters for a story |

## Signature

```tl
postInteractionCountersMessage#e7058e7f msg_id:int views:int forwards:int reactions:int = PostInteractionCounters;
postInteractionCountersStory#8a480e27 story_id:int views:int forwards:int reactions:int = PostInteractionCounters;
```

## Used by

### Contained in 1

[`stats.broadcastStats`](../../constructor/stats.broadcastStats/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
