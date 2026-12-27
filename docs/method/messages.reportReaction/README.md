[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / reportReaction

# messages.reportReaction

Report a message reaction

```tl
messages.reportReaction#3f64c076 peer:InputPeer id:int reaction_peer:InputPeer = Bool;
```

* ID : `#3f64c076`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.reportReaction/](https://tl.liveproto.dev/method/messages.reportReaction/)
* Telegram docs : [core.telegram.org/method/messages.reportReaction](https://core.telegram.org/method/messages.reportReaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the message was sent |
| `id` | `int` | Required | Message ID |
| `reaction_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer that sent the reaction |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`messages.readReactions`](../../method/messages.readReactions/README.md) , [`messages.sendReaction`](../../method/messages.sendReaction/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.deleteParticipantReaction`](../../method/messages.deleteParticipantReaction/README.md) , [`messages.deleteParticipantReactions`](../../method/messages.deleteParticipantReactions/README.md) , [`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
