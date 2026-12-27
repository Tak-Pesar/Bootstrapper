[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / savedGifs

# messages.savedGifs

Saved gifs

```tl
messages.savedGifs#84a02a0d hash:long gifs:Vector<Document> = messages.SavedGifs;
```

* ID : `#84a02a0d`
* Schema : API , Layer 233
* Added : [Layer 44](../../layer/44/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.savedGifs/](https://tl.liveproto.dev/constructor/messages.savedGifs/)
* Telegram docs : [core.telegram.org/constructor/messages.savedGifs](https://core.telegram.org/constructor/messages.savedGifs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |
| `gifs` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required | List of saved gifs |

## Type

[`messages.SavedGifs`](../../type/messages.SavedGifs/README.md)

Other constructors of this type : [`messages.savedGifsNotModified`](../../constructor/messages.savedGifsNotModified/README.md)

## Related

[`messages.savedGifsNotModified`](../../constructor/messages.savedGifsNotModified/README.md) , [`messages.savedDialogs`](../../constructor/messages.savedDialogs/README.md) , [`messages.savedDialogsSlice`](../../constructor/messages.savedDialogsSlice/README.md) , [`messages.savedReactionTags`](../../constructor/messages.savedReactionTags/README.md) , [`messages.savedDialogsNotModified`](../../constructor/messages.savedDialogsNotModified/README.md) , [`messages.savedReactionTagsNotModified`](../../constructor/messages.savedReactionTagsNotModified/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 44](../../layer/44/README.md) : Added
