[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteParticipantReactions

# messages.deleteParticipantReactions

As an admin, remove all of a specific participant's reactions from every message in a group or channel

```tl
messages.deleteParticipantReactions#a0b80cf8 peer:InputPeer participant:InputPeer = Bool;
```

* ID : `#a0b80cf8`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteParticipantReactions/](https://tl.liveproto.dev/method/messages.deleteParticipantReactions/)
* Telegram docs : [core.telegram.org/method/messages.deleteParticipantReactions](https://core.telegram.org/method/messages.deleteParticipantReactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The group or channel where the participant's reactions should be removed |
| `participant` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The participant whose reactions should be removed |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.deleteParticipantReaction`](../../method/messages.deleteParticipantReaction/README.md) , [`messages.readReactions`](../../method/messages.readReactions/README.md) , [`messages.reportReaction`](../../method/messages.reportReaction/README.md) , [`messages.sendReaction`](../../method/messages.sendReaction/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
