[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / reorderPinnedDialogs

# messages.reorderPinnedDialogs

Reorder pinned dialogs

```tl
messages.reorderPinnedDialogs#3b1adf37 flags:# force:flags.0?true folder_id:int order:Vector<InputDialogPeer> = Bool;
```

* ID : `#3b1adf37`
* Schema : API , Layer 233
* Added : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.reorderPinnedDialogs/](https://tl.liveproto.dev/method/messages.reorderPinnedDialogs/)
* Telegram docs : [core.telegram.org/method/messages.reorderPinnedDialogs](https://core.telegram.org/method/messages.reorderPinnedDialogs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `force` | `true` | Flag `flags.0` | If set, dialogs pinned server-side but not present in the order field will be unpinned |
| `folder_id` | `int` | Required | Peer folder ID, for more info click here |
| `order` | `Vector<`[`InputDialogPeer`](../../type/InputDialogPeer/README.md)`>` | Required | New dialog order |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.reorderPinnedSavedDialogs`](../../method/messages.reorderPinnedSavedDialogs/README.md) , [`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md) , [`messages.getPinnedSavedDialogs`](../../method/messages.getPinnedSavedDialogs/README.md) , [`messages.reorderPinnedForumTopics`](../../method/messages.reorderPinnedForumTopics/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md)

## Layer history

* [Layer 99](../../layer/99/README.md) : Changed
* [Layer 75](../../layer/75/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Added
