[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageRange

# messageRange

Indicates a range of chat messages

```tl
messageRange#ae30253 min_id:int max_id:int = MessageRange;
```

* ID : `#0ae30253`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageRange/](https://tl.liveproto.dev/constructor/messageRange/)
* Telegram docs : [core.telegram.org/constructor/messageRange](https://core.telegram.org/constructor/messageRange)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `min_id` | `int` | Required | Start of range (message ID) |
| `max_id` | `int` | Required | End of range (message ID) |

## Type

[`MessageRange`](../../type/MessageRange/README.md)

## Related

[`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`messageEmpty`](../../constructor/messageEmpty/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md) , [`messageReactor`](../../constructor/messageReactor/README.md) , [`messageReplies`](../../constructor/messageReplies/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
