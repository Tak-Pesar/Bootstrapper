[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MessageReactions

# MessageReactions

Message reactions

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MessageReactions/](https://tl.liveproto.dev/type/MessageReactions/)
* Telegram docs : [core.telegram.org/type/MessageReactions](https://core.telegram.org/type/MessageReactions)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messageReactions`](../../constructor/messageReactions/README.md) | `#0a339f0b` | Message reactions |

## Signature

```tl
messageReactions#a339f0b flags:# min:flags.0?true can_see_list:flags.2?true reactions_as_tags:flags.3?true results:Vector<ReactionCount> recent_reactions:flags.1?Vector<MessagePeerReaction> top_reactors:flags.4?Vector<MessageReactor> = MessageReactions;
```

## Used by

### Contained in 3

[`message`](../../constructor/message/README.md) , [`messageService`](../../constructor/messageService/README.md) , [`updateMessageReactions`](../../constructor/updateMessageReactions/README.md)

## Layer history

* [Layer 136](../../layer/136/README.md) : Added
