[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / affectedMessages

# messages.affectedMessages

Events affected by operation

```tl
messages.affectedMessages#84d19185 pts:int pts_count:int = messages.AffectedMessages;
```

* ID : `#84d19185`
* Schema : API , Layer 233
* Added : [Layer 24](../../layer/24/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.affectedMessages/](https://tl.liveproto.dev/constructor/messages.affectedMessages/)
* Telegram docs : [core.telegram.org/constructor/messages.affectedMessages](https://core.telegram.org/constructor/messages.affectedMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `pts` | `int` | Required | Event count after generation |
| `pts_count` | `int` | Required | Number of events that were generated |

## Type

[`messages.AffectedMessages`](../../type/messages.AffectedMessages/README.md)

## Related

[`messages.affectedFoundMessages`](../../constructor/messages.affectedFoundMessages/README.md) , [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.messageViews`](../../constructor/messages.messageViews/README.md) , [`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md)

## Layer history

* [Layer 24](../../layer/24/README.md) : Added
