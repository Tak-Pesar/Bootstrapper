[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / toggleSavedDialogPin

# messages.toggleSavedDialogPin

Pin or unpin a saved message dialog

```tl
messages.toggleSavedDialogPin#ac81bbde flags:# pinned:flags.0?true peer:InputDialogPeer = Bool;
```

* ID : `#ac81bbde`
* Schema : API , Layer 233
* Added : [Layer 170](../../layer/170/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.toggleSavedDialogPin/](https://tl.liveproto.dev/method/messages.toggleSavedDialogPin/)
* Telegram docs : [core.telegram.org/method/messages.toggleSavedDialogPin](https://core.telegram.org/method/messages.toggleSavedDialogPin)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `pinned` | `true` | Flag `flags.0` | Whether to pin or unpin the dialog |
| `peer` | [`InputDialogPeer`](../../type/InputDialogPeer/README.md) | Required | The dialog to pin |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.toggleDialogPin`](../../method/messages.toggleDialogPin/README.md) , [`messages.getPinnedSavedDialogs`](../../method/messages.getPinnedSavedDialogs/README.md) , [`messages.reorderPinnedSavedDialogs`](../../method/messages.reorderPinnedSavedDialogs/README.md) , [`messages.getSavedDialogsByID`](../../method/messages.getSavedDialogsByID/README.md) , [`messages.toggleDialogFilterTags`](../../method/messages.toggleDialogFilterTags/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md)

## Layer history

* [Layer 170](../../layer/170/README.md) : Added
