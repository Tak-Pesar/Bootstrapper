[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messagePeerVoteMultiple

# messagePeerVoteMultiple

How a peer voted in a multiple-choice poll

```tl
messagePeerVoteMultiple#4628f6e6 peer:Peer options:Vector<bytes> date:int = MessagePeerVote;
```

* ID : `#4628f6e6`
* Schema : API , Layer 233
* Added : [Layer 159](../../layer/159/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messagePeerVoteMultiple/](https://tl.liveproto.dev/constructor/messagePeerVoteMultiple/)
* Telegram docs : [core.telegram.org/constructor/messagePeerVoteMultiple](https://core.telegram.org/constructor/messagePeerVoteMultiple)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | Peer ID |
| `options` | `Vector<bytes>` | Required | Options chosen by the peer |
| `date` | `int` | Required | When did the peer cast their votes |

## Type

[`MessagePeerVote`](../../type/MessagePeerVote/README.md)

Other constructors of this type : [`messagePeerVote`](../../constructor/messagePeerVote/README.md) , [`messagePeerVoteInputOption`](../../constructor/messagePeerVoteInputOption/README.md)

## Related

[`messagePeerVote`](../../constructor/messagePeerVote/README.md) , [`messagePeerVoteInputOption`](../../constructor/messagePeerVoteInputOption/README.md) , [`messagePeerReaction`](../../constructor/messagePeerReaction/README.md) , [`messageActionRequestedPeer`](../../constructor/messageActionRequestedPeer/README.md) , [`updateMessagePollVote`](../../constructor/updateMessagePollVote/README.md) , [`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md) , [`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md) , [`messageActionRequestedPeerSentMe`](../../constructor/messageActionRequestedPeerSentMe/README.md)

## Layer history

* [Layer 159](../../layer/159/README.md) : Added
