[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getPinnedDialogs

# messages.getPinnedDialogs

Get pinned dialogs

```tl
messages.getPinnedDialogs#d6b94df2 folder_id:int = messages.PeerDialogs;
```

* ID : `#d6b94df2`
* Schema : API , Layer 233
* Added : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getPinnedDialogs/](https://tl.liveproto.dev/method/messages.getPinnedDialogs/)
* Telegram docs : [core.telegram.org/method/messages.getPinnedDialogs](https://core.telegram.org/method/messages.getPinnedDialogs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `folder_id` | `int` | Required | Peer folder ID, for more info click here |

## Result

[`messages.PeerDialogs`](../../type/messages.PeerDialogs/README.md)

Constructors that can be returned : [`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FOLDER_ID_INVALID` | Invalid folder ID |

## Related

[`messages.getPinnedSavedDialogs`](../../method/messages.getPinnedSavedDialogs/README.md) , [`messages.reorderPinnedDialogs`](../../method/messages.reorderPinnedDialogs/README.md) , [`messages.reorderPinnedSavedDialogs`](../../method/messages.reorderPinnedSavedDialogs/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.getDialogUnreadMarks`](../../method/messages.getDialogUnreadMarks/README.md)

## Layer history

* [Layer 99](../../layer/99/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Added
