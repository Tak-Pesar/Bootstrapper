[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ReactionCount

# ReactionCount

Number of users that reacted with a certain emoji

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ReactionCount/](https://tl.liveproto.dev/type/ReactionCount/)
* Telegram docs : [core.telegram.org/type/ReactionCount](https://core.telegram.org/type/ReactionCount)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`reactionCount`](../../constructor/reactionCount/README.md) | `#a3d1cb80` | Reactions |

## Signature

```tl
reactionCount#a3d1cb80 flags:# chosen_order:flags.0?int reaction:Reaction count:int = ReactionCount;
```

## Used by

### Contained in 3

[`messageReactions`](../../constructor/messageReactions/README.md) , [`storyViews`](../../constructor/storyViews/README.md) , [`updateBotMessageReactions`](../../constructor/updateBotMessageReactions/README.md)

## Layer history

* [Layer 136](../../layer/136/README.md) : Added
