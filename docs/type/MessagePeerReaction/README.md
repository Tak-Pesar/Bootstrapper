[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MessagePeerReaction

# MessagePeerReaction

How a certain peer reacted to the message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MessagePeerReaction/](https://tl.liveproto.dev/type/MessagePeerReaction/)
* Telegram docs : [core.telegram.org/type/MessagePeerReaction](https://core.telegram.org/type/MessagePeerReaction)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messagePeerReaction`](../../constructor/messagePeerReaction/README.md) | `#8c79b63c` | How a certain peer reacted to the message |

## Signature

```tl
messagePeerReaction#8c79b63c flags:# big:flags.0?true unread:flags.1?true my:flags.2?true peer_id:Peer date:int reaction:Reaction = MessagePeerReaction;
```

## Used by

### Contained in 2

[`messageReactions`](../../constructor/messageReactions/README.md) , [`messages.messageReactionsList`](../../constructor/messages.messageReactionsList/README.md)

## Layer history

* [Layer 138](../../layer/138/README.md) : Added
