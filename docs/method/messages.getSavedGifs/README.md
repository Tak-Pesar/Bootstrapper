[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getSavedGifs

# messages.getSavedGifs

Get saved GIFs

```tl
messages.getSavedGifs#5cf09635 hash:long = messages.SavedGifs;
```

* ID : `#5cf09635`
* Schema : API , Layer 233
* Added : [Layer 44](../../layer/44/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getSavedGifs/](https://tl.liveproto.dev/method/messages.getSavedGifs/)
* Telegram docs : [core.telegram.org/method/messages.getSavedGifs](https://core.telegram.org/method/messages.getSavedGifs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.SavedGifs`](../../type/messages.SavedGifs/README.md)

Constructors that can be returned : [`messages.savedGifsNotModified`](../../constructor/messages.savedGifsNotModified/README.md) , [`messages.savedGifs`](../../constructor/messages.savedGifs/README.md)

## Related

[`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.getSavedHistory`](../../method/messages.getSavedHistory/README.md) , [`messages.getPinnedSavedDialogs`](../../method/messages.getPinnedSavedDialogs/README.md) , [`messages.getSavedReactionTags`](../../method/messages.getSavedReactionTags/README.md) , [`messages.getSavedDialogsByID`](../../method/messages.getSavedDialogsByID/README.md) , [`messages.saveGif`](../../method/messages.saveGif/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.readSavedHistory`](../../method/messages.readSavedHistory/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 44](../../layer/44/README.md) : Added
