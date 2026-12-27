[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / reorderPinnedSavedDialogs

# messages.reorderPinnedSavedDialogs

Reorder pinned saved message dialogs

```tl
messages.reorderPinnedSavedDialogs#8b716587 flags:# force:flags.0?true order:Vector<InputDialogPeer> = Bool;
```

* ID : `#8b716587`
* Schema : API , Layer 233
* Added : [Layer 170](../../layer/170/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.reorderPinnedSavedDialogs/](https://tl.liveproto.dev/method/messages.reorderPinnedSavedDialogs/)
* Telegram docs : [core.telegram.org/method/messages.reorderPinnedSavedDialogs](https://core.telegram.org/method/messages.reorderPinnedSavedDialogs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `force` | `true` | Flag `flags.0` | If set, dialogs pinned server-side but not present in the order field will be unpinned |
| `order` | `Vector<`[`InputDialogPeer`](../../type/InputDialogPeer/README.md)`>` | Required | New dialog order |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.getPinnedSavedDialogs`](../../method/messages.getPinnedSavedDialogs/README.md) , [`messages.reorderPinnedDialogs`](../../method/messages.reorderPinnedDialogs/README.md) , [`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.toggleSavedDialogPin`](../../method/messages.toggleSavedDialogPin/README.md) , [`messages.getSavedDialogsByID`](../../method/messages.getSavedDialogsByID/README.md) , [`messages.reorderPinnedForumTopics`](../../method/messages.reorderPinnedForumTopics/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md)

## Layer history

* [Layer 170](../../layer/170/README.md) : Added
