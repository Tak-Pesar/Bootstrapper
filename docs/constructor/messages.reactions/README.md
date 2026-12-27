[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / reactions

# messages.reactions

List of message reactions

```tl
messages.reactions#eafdf716 hash:long reactions:Vector<Reaction> = messages.Reactions;
```

* ID : `#eafdf716`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.reactions/](https://tl.liveproto.dev/constructor/messages.reactions/)
* Telegram docs : [core.telegram.org/constructor/messages.reactions](https://core.telegram.org/constructor/messages.reactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, can also be locally regenerated using the algorithm specified here |
| `reactions` | `Vector<`[`Reaction`](../../type/Reaction/README.md)`>` | Required | Reactions |

## Type

[`messages.Reactions`](../../type/messages.Reactions/README.md)

Other constructors of this type : [`messages.reactionsNotModified`](../../constructor/messages.reactionsNotModified/README.md)

## Related

[`messages.availableReactions`](../../constructor/messages.availableReactions/README.md) , [`messages.messageReactionsList`](../../constructor/messages.messageReactionsList/README.md) , [`messages.reactionsNotModified`](../../constructor/messages.reactionsNotModified/README.md) , [`messages.savedReactionTags`](../../constructor/messages.savedReactionTags/README.md) , [`messages.availableReactionsNotModified`](../../constructor/messages.availableReactionsNotModified/README.md) , [`messages.savedReactionTagsNotModified`](../../constructor/messages.savedReactionTagsNotModified/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
