[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / reactionCount

# reactionCount

Reactions

```tl
reactionCount#a3d1cb80 flags:# chosen_order:flags.0?int reaction:Reaction count:int = ReactionCount;
```

* ID : `#a3d1cb80`
* Schema : API , Layer 233
* Added : [Layer 136](../../layer/136/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/reactionCount/](https://tl.liveproto.dev/constructor/reactionCount/)
* Telegram docs : [core.telegram.org/constructor/reactionCount](https://core.telegram.org/constructor/reactionCount)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `chosen_order` | `int` | Optional `flags.0` | If set, indicates that the current user also sent this reaction. The integer value indicates when was the reaction added: the bigger the value, the newer the reaction |
| `reaction` | [`Reaction`](../../type/Reaction/README.md) | Required | The reaction |
| `count` | `int` | Required | Number of users that reacted with this emoji |

## Type

[`ReactionCount`](../../type/ReactionCount/README.md)

## Related

[`availableReaction`](../../constructor/availableReaction/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md) , [`reactionEmoji`](../../constructor/reactionEmoji/README.md) , [`reactionEmpty`](../../constructor/reactionEmpty/README.md) , [`reactionPaid`](../../constructor/reactionPaid/README.md) , [`storyReaction`](../../constructor/storyReaction/README.md) , [`chatReactionsAll`](../../constructor/chatReactionsAll/README.md) , [`chatReactionsNone`](../../constructor/chatReactionsNone/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Added
