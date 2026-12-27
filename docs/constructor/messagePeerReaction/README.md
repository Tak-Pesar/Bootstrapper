[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messagePeerReaction

# messagePeerReaction

How a certain peer reacted to the message

```tl
messagePeerReaction#8c79b63c flags:# big:flags.0?true unread:flags.1?true my:flags.2?true peer_id:Peer date:int reaction:Reaction = MessagePeerReaction;
```

* ID : `#8c79b63c`
* Schema : API , Layer 233
* Added : [Layer 138](../../layer/138/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messagePeerReaction/](https://tl.liveproto.dev/constructor/messagePeerReaction/)
* Telegram docs : [core.telegram.org/constructor/messagePeerReaction](https://core.telegram.org/constructor/messagePeerReaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `big` | `true` | Flag `flags.0` | Whether the specified message reaction should elicit a bigger and longer reaction |
| `unread` | `true` | Flag `flags.1` | Whether the reaction wasn't yet marked as read by the current user |
| `my` | `true` | Flag `flags.2` | Starting from layer 159, [messages.sendReaction](../../method/messages.sendReaction/README.md) will send reactions from the peer (user or channel) specified using [messages.saveDefaultSendAs](../../method/messages.saveDefaultSendAs/README.md). If set, this flag indicates that this reaction was sent by us, even if the peer doesn't point to the current account |
| `peer_id` | [`Peer`](../../type/Peer/README.md) | Required | Peer that reacted to the message |
| `date` | `int` | Required | When was this reaction added |
| `reaction` | [`Reaction`](../../type/Reaction/README.md) | Required | Reaction emoji |

## Type

[`MessagePeerReaction`](../../type/MessagePeerReaction/README.md)

## Related

[`messageReactions`](../../constructor/messageReactions/README.md) , [`messagePeerVote`](../../constructor/messagePeerVote/README.md) , [`updateMessageReactions`](../../constructor/updateMessageReactions/README.md) , [`messageActionRequestedPeer`](../../constructor/messageActionRequestedPeer/README.md) , [`messagePeerVoteMultiple`](../../constructor/messagePeerVoteMultiple/README.md) , [`paidReactionPrivacyPeer`](../../constructor/paidReactionPrivacyPeer/README.md) , [`updateBotMessageReaction`](../../constructor/updateBotMessageReaction/README.md) , [`updateBotMessageReactions`](../../constructor/updateBotMessageReactions/README.md)

## Layer history

* [Layer 159](../../layer/159/README.md) : Changed
* [Layer 155](../../layer/155/README.md) : Changed
* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 138](../../layer/138/README.md) : Added
