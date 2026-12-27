[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / toggleDialogPin

# messages.toggleDialogPin

Pin/unpin a dialog

```tl
messages.toggleDialogPin#a731e257 flags:# pinned:flags.0?true peer:InputDialogPeer = Bool;
```

* ID : `#a731e257`
* Schema : API , Layer 233
* Added : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.toggleDialogPin/](https://tl.liveproto.dev/method/messages.toggleDialogPin/)
* Telegram docs : [core.telegram.org/method/messages.toggleDialogPin](https://core.telegram.org/method/messages.toggleDialogPin)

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
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `PEER_HISTORY_EMPTY` | You can't pin an empty chat with a user |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `PINNED_DIALOGS_TOO_MUCH` | Too many pinned dialogs |

## Related

[`messages.toggleSavedDialogPin`](../../method/messages.toggleSavedDialogPin/README.md) , [`messages.toggleDialogFilterTags`](../../method/messages.toggleDialogFilterTags/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.markDialogUnread`](../../method/messages.markDialogUnread/README.md)

## Layer history

* [Layer 75](../../layer/75/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Added
