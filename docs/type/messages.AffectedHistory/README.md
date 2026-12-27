[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / AffectedHistory

# messages.AffectedHistory

Object contains info on affected part of communication history with the user or in a chat

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.AffectedHistory/](https://tl.liveproto.dev/type/messages.AffectedHistory/)
* Telegram docs : [core.telegram.org/type/messages.AffectedHistory](https://core.telegram.org/type/messages.AffectedHistory)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md) | `#b45c69d1` | Affected part of communication history with the user or in a chat |

## Signature

```tl
messages.affectedHistory#b45c69d1 pts:int pts_count:int offset:int = messages.AffectedHistory;
```

## Used by

### Returned by 8

[`channels.deleteParticipantHistory`](../../method/channels.deleteParticipantHistory/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md) , [`messages.readMentions`](../../method/messages.readMentions/README.md) , [`messages.readPollVotes`](../../method/messages.readPollVotes/README.md) , [`messages.readReactions`](../../method/messages.readReactions/README.md) , [`messages.unpinAllMessages`](../../method/messages.unpinAllMessages/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
