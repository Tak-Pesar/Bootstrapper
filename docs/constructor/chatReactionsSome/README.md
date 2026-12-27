[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatReactionsSome

# chatReactionsSome

Some reactions are allowed

```tl
chatReactionsSome#661d4037 reactions:Vector<Reaction> = ChatReactions;
```

* ID : `#661d4037`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatReactionsSome/](https://tl.liveproto.dev/constructor/chatReactionsSome/)
* Telegram docs : [core.telegram.org/constructor/chatReactionsSome](https://core.telegram.org/constructor/chatReactionsSome)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `reactions` | `Vector<`[`Reaction`](../../type/Reaction/README.md)`>` | Required | Allowed set of reactions: the reactions\_in\_chat\_max configuration field indicates the maximum number of reactions that can be specified in this field |

## Type

[`ChatReactions`](../../type/ChatReactions/README.md)

Other constructors of this type : [`chatReactionsNone`](../../constructor/chatReactionsNone/README.md) , [`chatReactionsAll`](../../constructor/chatReactionsAll/README.md)

## Related

[`chatReactionsAll`](../../constructor/chatReactionsAll/README.md) , [`chatReactionsNone`](../../constructor/chatReactionsNone/README.md) , [`chat`](../../constructor/chat/README.md) , [`availableReaction`](../../constructor/availableReaction/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`chatInvite`](../../constructor/chatInvite/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
