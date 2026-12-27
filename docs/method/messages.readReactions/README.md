[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / readReactions

# messages.readReactions

Mark message reactions as read

```tl
messages.readReactions#9ec44f93 flags:# peer:InputPeer top_msg_id:flags.0?int saved_peer_id:flags.1?InputPeer = messages.AffectedHistory;
```

* ID : `#9ec44f93`
* Schema : API , Layer 233
* Added : [Layer 138](../../layer/138/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.readReactions/](https://tl.liveproto.dev/method/messages.readReactions/)
* Telegram docs : [core.telegram.org/method/messages.readReactions](https://core.telegram.org/method/messages.readReactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |
| `top_msg_id` | `int` | Optional `flags.0` | Mark as read only reactions to messages within the specified forum topic |
| `saved_peer_id` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.1` | If set, must be equal to the ID of a monoforum topic: will affect that topic in the monoforum passed in peer |

## Result

[`messages.AffectedHistory`](../../type/messages.AffectedHistory/README.md)

Constructors that can be returned : [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.reportReaction`](../../method/messages.reportReaction/README.md) , [`messages.sendReaction`](../../method/messages.sendReaction/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.deleteParticipantReaction`](../../method/messages.deleteParticipantReaction/README.md) , [`messages.deleteParticipantReactions`](../../method/messages.deleteParticipantReactions/README.md) , [`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 138](../../layer/138/README.md) : Added
