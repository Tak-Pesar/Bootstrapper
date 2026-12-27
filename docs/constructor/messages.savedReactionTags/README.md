[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / savedReactionTags

# messages.savedReactionTags

List of reaction tag names assigned by the user

```tl
messages.savedReactionTags#3259950a tags:Vector<SavedReactionTag> hash:long = messages.SavedReactionTags;
```

* ID : `#3259950a`
* Schema : API , Layer 233
* Added : [Layer 171](../../layer/171/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.savedReactionTags/](https://tl.liveproto.dev/constructor/messages.savedReactionTags/)
* Telegram docs : [core.telegram.org/constructor/messages.savedReactionTags](https://core.telegram.org/constructor/messages.savedReactionTags)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `tags` | `Vector<`[`SavedReactionTag`](../../type/SavedReactionTag/README.md)`>` | Required | Saved reaction tags |
| `hash` | `long` | Required | Hash used for caching, for more info click here. Can also be manually regenerated, if needed, using the custom algorithm specified here |

## Type

[`messages.SavedReactionTags`](../../type/messages.SavedReactionTags/README.md)

Other constructors of this type : [`messages.savedReactionTagsNotModified`](../../constructor/messages.savedReactionTagsNotModified/README.md)

## Related

[`messages.savedReactionTagsNotModified`](../../constructor/messages.savedReactionTagsNotModified/README.md) , [`messages.reactions`](../../constructor/messages.reactions/README.md) , [`messages.availableReactions`](../../constructor/messages.availableReactions/README.md) , [`messages.savedDialogs`](../../constructor/messages.savedDialogs/README.md) , [`messages.savedGifs`](../../constructor/messages.savedGifs/README.md) , [`messages.messageReactionsList`](../../constructor/messages.messageReactionsList/README.md) , [`messages.reactionsNotModified`](../../constructor/messages.reactionsNotModified/README.md) , [`messages.savedDialogsSlice`](../../constructor/messages.savedDialogsSlice/README.md)

## Layer history

* [Layer 171](../../layer/171/README.md) : Added
