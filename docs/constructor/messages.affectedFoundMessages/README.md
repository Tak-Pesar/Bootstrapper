[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / affectedFoundMessages

# messages.affectedFoundMessages

Messages found and affected by changes

```tl
messages.affectedFoundMessages#ef8d3e6c pts:int pts_count:int offset:int messages:Vector<int> = messages.AffectedFoundMessages;
```

* ID : `#ef8d3e6c`
* Schema : API , Layer 233
* Added : [Layer 123](../../layer/123/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.affectedFoundMessages/](https://tl.liveproto.dev/constructor/messages.affectedFoundMessages/)
* Telegram docs : [core.telegram.org/constructor/messages.affectedFoundMessages](https://core.telegram.org/constructor/messages.affectedFoundMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `pts` | `int` | Required | Event count after generation |
| `pts_count` | `int` | Required | Number of events that were generated |
| `offset` | `int` | Required | If bigger than zero, the request must be repeated to remove more messages |
| `messages` | `Vector<int>` | Required | Affected message IDs |

## Type

[`messages.AffectedFoundMessages`](../../type/messages.AffectedFoundMessages/README.md)

## Related

[`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.messageViews`](../../constructor/messages.messageViews/README.md)

## Layer history

* [Layer 123](../../layer/123/README.md) : Added
