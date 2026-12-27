[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / availableReactions

# messages.availableReactions

Animations and metadata associated with message reactions

```tl
messages.availableReactions#768e3aad hash:int reactions:Vector<AvailableReaction> = messages.AvailableReactions;
```

* ID : `#768e3aad`
* Schema : API , Layer 233
* Added : [Layer 136](../../layer/136/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.availableReactions/](https://tl.liveproto.dev/constructor/messages.availableReactions/)
* Telegram docs : [core.telegram.org/constructor/messages.availableReactions](https://core.telegram.org/constructor/messages.availableReactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |
| `reactions` | `Vector<`[`AvailableReaction`](../../type/AvailableReaction/README.md)`>` | Required | Animations and metadata associated with message reactions |

## Type

[`messages.AvailableReactions`](../../type/messages.AvailableReactions/README.md)

Other constructors of this type : [`messages.availableReactionsNotModified`](../../constructor/messages.availableReactionsNotModified/README.md)

## Related

[`messages.availableReactionsNotModified`](../../constructor/messages.availableReactionsNotModified/README.md) , [`messages.reactions`](../../constructor/messages.reactions/README.md) , [`messages.availableEffects`](../../constructor/messages.availableEffects/README.md) , [`messages.messageReactionsList`](../../constructor/messages.messageReactionsList/README.md) , [`messages.reactionsNotModified`](../../constructor/messages.reactionsNotModified/README.md) , [`messages.savedReactionTags`](../../constructor/messages.savedReactionTags/README.md) , [`messages.availableEffectsNotModified`](../../constructor/messages.availableEffectsNotModified/README.md) , [`messages.savedReactionTagsNotModified`](../../constructor/messages.savedReactionTagsNotModified/README.md)

## Layer history

* [Layer 136](../../layer/136/README.md) : Added
