[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getSavedDialogs

# messages.getSavedDialogs

Returns the current saved dialog list or monoforum topic list

```tl
messages.getSavedDialogs#1e91fc99 flags:# exclude_pinned:flags.0?true parent_peer:flags.1?InputPeer offset_date:int offset_id:int offset_peer:InputPeer limit:int hash:long = messages.SavedDialogs;
```

* ID : `#1e91fc99`
* Schema : API , Layer 233
* Added : [Layer 170](../../layer/170/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getSavedDialogs/](https://tl.liveproto.dev/method/messages.getSavedDialogs/)
* Telegram docs : [core.telegram.org/method/messages.getSavedDialogs](https://core.telegram.org/method/messages.getSavedDialogs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `exclude_pinned` | `true` | Flag `flags.0` | Exclude pinned dialogs |
| `parent_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.1` | If set, fetches the topic list of the passed monoforum, otherwise fetches the saved dialog list |
| `offset_date` | `int` | Required | Offsets for pagination, for more info click here |
| `offset_id` | `int` | Required | Offsets for pagination, for more info click here (top\_message ID used for pagination) |
| `offset_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Offset peer for pagination |
| `limit` | `int` | Required | Number of list elements to be returned |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.SavedDialogs`](../../type/messages.SavedDialogs/README.md)

Constructors that can be returned : [`messages.savedDialogs`](../../constructor/messages.savedDialogs/README.md) , [`messages.savedDialogsSlice`](../../constructor/messages.savedDialogsSlice/README.md) , [`messages.savedDialogsNotModified`](../../constructor/messages.savedDialogsNotModified/README.md)

## Related

[`messages.getPinnedSavedDialogs`](../../method/messages.getPinnedSavedDialogs/README.md) , [`messages.getSavedDialogsByID`](../../method/messages.getSavedDialogsByID/README.md) , [`messages.reorderPinnedSavedDialogs`](../../method/messages.reorderPinnedSavedDialogs/README.md) , [`messages.toggleSavedDialogPin`](../../method/messages.toggleSavedDialogPin/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 170](../../layer/170/README.md) : Added
