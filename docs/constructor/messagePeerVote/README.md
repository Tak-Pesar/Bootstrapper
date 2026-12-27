[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messagePeerVote

# messagePeerVote

How a peer voted in a poll

```tl
messagePeerVote#b6cc2d5c peer:Peer option:bytes date:int = MessagePeerVote;
```

* ID : `#b6cc2d5c`
* Schema : API , Layer 233
* Added : [Layer 159](../../layer/159/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messagePeerVote/](https://tl.liveproto.dev/constructor/messagePeerVote/)
* Telegram docs : [core.telegram.org/constructor/messagePeerVote](https://core.telegram.org/constructor/messagePeerVote)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | Peer ID |
| `option` | `bytes` | Required | The option chosen by the peer |
| `date` | `int` | Required | When did the peer cast the vote |

## Type

[`MessagePeerVote`](../../type/MessagePeerVote/README.md)

Other constructors of this type : [`messagePeerVoteInputOption`](../../constructor/messagePeerVoteInputOption/README.md) , [`messagePeerVoteMultiple`](../../constructor/messagePeerVoteMultiple/README.md)

## Related

[`messagePeerVoteMultiple`](../../constructor/messagePeerVoteMultiple/README.md) , [`messagePeerVoteInputOption`](../../constructor/messagePeerVoteInputOption/README.md) , [`messagePeerReaction`](../../constructor/messagePeerReaction/README.md) , [`messageActionRequestedPeer`](../../constructor/messageActionRequestedPeer/README.md) , [`updateMessagePollVote`](../../constructor/updateMessagePollVote/README.md) , [`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md) , [`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md) , [`messageActionRequestedPeerSentMe`](../../constructor/messageActionRequestedPeerSentMe/README.md)

## Layer history

* [Layer 159](../../layer/159/README.md) : Added
