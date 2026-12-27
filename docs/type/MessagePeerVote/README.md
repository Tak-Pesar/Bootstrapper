[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MessagePeerVote

# MessagePeerVote

How a user voted in a poll

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MessagePeerVote/](https://tl.liveproto.dev/type/MessagePeerVote/)
* Telegram docs : [core.telegram.org/type/MessagePeerVote](https://core.telegram.org/type/MessagePeerVote)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messagePeerVote`](../../constructor/messagePeerVote/README.md) | `#b6cc2d5c` | How a peer voted in a poll |
| [`messagePeerVoteInputOption`](../../constructor/messagePeerVoteInputOption/README.md) | `#74cda504` | How a peer voted in a poll (reduced constructor, returned if an option was provided to messages.getPollVotes) |
| [`messagePeerVoteMultiple`](../../constructor/messagePeerVoteMultiple/README.md) | `#4628f6e6` | How a peer voted in a multiple-choice poll |

## Signature

```tl
messagePeerVote#b6cc2d5c peer:Peer option:bytes date:int = MessagePeerVote;
messagePeerVoteInputOption#74cda504 peer:Peer date:int = MessagePeerVote;
messagePeerVoteMultiple#4628f6e6 peer:Peer options:Vector<bytes> date:int = MessagePeerVote;
```

## Used by

### Contained in 1

[`messages.votesList`](../../constructor/messages.votesList/README.md)

## Layer history

* [Layer 159](../../layer/159/README.md) : Added
