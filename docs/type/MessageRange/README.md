[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MessageRange

# MessageRange

Indicates a range of chat messages

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MessageRange/](https://tl.liveproto.dev/type/MessageRange/)
* Telegram docs : [core.telegram.org/type/MessageRange](https://core.telegram.org/type/MessageRange)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messageRange`](../../constructor/messageRange/README.md) | `#0ae30253` | Indicates a range of chat messages |

## Signature

```tl
messageRange#ae30253 min_id:int max_id:int = MessageRange;
```

## Used by

### Returned by 1

[`messages.getSplitRanges`](../../method/messages.getSplitRanges/README.md)

### Accepted by 1

[`invokeWithMessagesRange`](../../method/invokeWithMessagesRange/README.md)

### Contained in 1

[`channelMessagesFilter`](../../constructor/channelMessagesFilter/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
