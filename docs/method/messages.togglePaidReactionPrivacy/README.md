[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / togglePaidReactionPrivacy

# messages.togglePaidReactionPrivacy

Changes the privacy of already sent paid reactions on a specific message

```tl
messages.togglePaidReactionPrivacy#435885b5 peer:InputPeer msg_id:int private:PaidReactionPrivacy = Bool;
```

* ID : `#435885b5`
* Schema : API , Layer 233
* Added : [Layer 186](../../layer/186/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.togglePaidReactionPrivacy/](https://tl.liveproto.dev/method/messages.togglePaidReactionPrivacy/)
* Telegram docs : [core.telegram.org/method/messages.togglePaidReactionPrivacy](https://core.telegram.org/method/messages.togglePaidReactionPrivacy)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The channel |
| `msg_id` | `int` | Required | The ID of the message to which we sent the paid reactions |
| `private` | [`PaidReactionPrivacy`](../../type/PaidReactionPrivacy/README.md) | Required | If true, makes the current anonymous in the top sender leaderboard for this message; otherwise, does the opposite |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `REACTION_EMPTY` | Empty reaction provided |

## Related

[`messages.getPaidReactionPrivacy`](../../method/messages.getPaidReactionPrivacy/README.md) , [`messages.sendPaidReaction`](../../method/messages.sendPaidReaction/README.md) , [`messages.readReactions`](../../method/messages.readReactions/README.md) , [`messages.reportReaction`](../../method/messages.reportReaction/README.md) , [`messages.sendReaction`](../../method/messages.sendReaction/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.deleteParticipantReaction`](../../method/messages.deleteParticipantReaction/README.md) , [`messages.deleteParticipantReactions`](../../method/messages.deleteParticipantReactions/README.md)

## Layer history

* [Layer 199](../../layer/199/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Added
