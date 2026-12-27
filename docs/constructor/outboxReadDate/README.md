[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / outboxReadDate

# outboxReadDate

Exact read date of a private message we sent to another user

```tl
outboxReadDate#3bb842ac date:int = OutboxReadDate;
```

* ID : `#3bb842ac`
* Schema : API , Layer 233
* Added : [Layer 172](../../layer/172/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/outboxReadDate/](https://tl.liveproto.dev/constructor/outboxReadDate/)
* Telegram docs : [core.telegram.org/constructor/outboxReadDate](https://core.telegram.org/constructor/outboxReadDate)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `date` | `int` | Required | UNIX timestamp with the read date |

## Type

[`OutboxReadDate`](../../type/OutboxReadDate/README.md)

## Related

[`readParticipantDate`](../../constructor/readParticipantDate/README.md) , [`updateReadChannelOutbox`](../../constructor/updateReadChannelOutbox/README.md) , [`updateReadHistoryOutbox`](../../constructor/updateReadHistoryOutbox/README.md) , [`updateReadChannelDiscussionOutbox`](../../constructor/updateReadChannelDiscussionOutbox/README.md) , [`updateReadMonoForumOutbox`](../../constructor/updateReadMonoForumOutbox/README.md) , [`textDate`](../../constructor/textDate/README.md) , [`messageEntityFormattedDate`](../../constructor/messageEntityFormattedDate/README.md) , [`pageBlockAuthorDate`](../../constructor/pageBlockAuthorDate/README.md)

## Layer history

* [Layer 172](../../layer/172/README.md) : Added
