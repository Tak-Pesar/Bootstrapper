[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messagePeerVoteInputOption

# messagePeerVoteInputOption

How a peer voted in a poll (reduced constructor, returned if an option was provided to [messages.getPollVotes](../../method/messages.getPollVotes/README.md))

```tl
messagePeerVoteInputOption#74cda504 peer:Peer date:int = MessagePeerVote;
```

* ID : `#74cda504`
* Schema : API , Layer 233
* Added : [Layer 159](../../layer/159/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messagePeerVoteInputOption/](https://tl.liveproto.dev/constructor/messagePeerVoteInputOption/)
* Telegram docs : [core.telegram.org/constructor/messagePeerVoteInputOption](https://core.telegram.org/constructor/messagePeerVoteInputOption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | The peer that voted for the queried option |
| `date` | `int` | Required | When did the peer cast the vote |

## Type

[`MessagePeerVote`](../../type/MessagePeerVote/README.md)

Other constructors of this type : [`messagePeerVote`](../../constructor/messagePeerVote/README.md) , [`messagePeerVoteMultiple`](../../constructor/messagePeerVoteMultiple/README.md)

## Related

[`messagePeerVote`](../../constructor/messagePeerVote/README.md) , [`messagePeerVoteMultiple`](../../constructor/messagePeerVoteMultiple/README.md) , [`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md) , [`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md) , [`inputDialogPeer`](../../constructor/inputDialogPeer/README.md) , [`inputFolderPeer`](../../constructor/inputFolderPeer/README.md) , [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputMessageID`](../../constructor/inputMessageID/README.md)

## Layer history

* [Layer 159](../../layer/159/README.md) : Added
