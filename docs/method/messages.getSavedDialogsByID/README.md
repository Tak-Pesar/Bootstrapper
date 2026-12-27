[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getSavedDialogsByID

# messages.getSavedDialogsByID

Obtain information about specific saved message dialogs or monoforum topics

```tl
messages.getSavedDialogsByID#6f6f9c96 flags:# parent_peer:flags.1?InputPeer ids:Vector<InputPeer> = messages.SavedDialogs;
```

* ID : `#6f6f9c96`
* Schema : API , Layer 233
* Added : [Layer 204](../../layer/204/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getSavedDialogsByID/](https://tl.liveproto.dev/method/messages.getSavedDialogsByID/)
* Telegram docs : [core.telegram.org/method/messages.getSavedDialogsByID](https://core.telegram.org/method/messages.getSavedDialogsByID)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `parent_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.1` | If set, fetches monoforum topics , otherwise fetches saved message dialogs |
| `ids` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | IDs of dialogs (topics) to fetch |

## Result

[`messages.SavedDialogs`](../../type/messages.SavedDialogs/README.md)

Constructors that can be returned : [`messages.savedDialogs`](../../constructor/messages.savedDialogs/README.md) , [`messages.savedDialogsSlice`](../../constructor/messages.savedDialogsSlice/README.md) , [`messages.savedDialogsNotModified`](../../constructor/messages.savedDialogsNotModified/README.md)

## Related

[`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.getPinnedSavedDialogs`](../../method/messages.getPinnedSavedDialogs/README.md) , [`messages.reorderPinnedSavedDialogs`](../../method/messages.reorderPinnedSavedDialogs/README.md) , [`messages.toggleSavedDialogPin`](../../method/messages.toggleSavedDialogPin/README.md) , [`messages.getForumTopicsByID`](../../method/messages.getForumTopicsByID/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Added
