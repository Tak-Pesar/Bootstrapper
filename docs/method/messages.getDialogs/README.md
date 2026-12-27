[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getDialogs

# messages.getDialogs

Returns the current user dialog list

```tl
messages.getDialogs#a0f4cb4f flags:# exclude_pinned:flags.0?true folder_id:flags.1?int offset_date:int offset_id:int offset_peer:InputPeer limit:int hash:long = messages.Dialogs;
```

* ID : `#a0f4cb4f`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getDialogs/](https://tl.liveproto.dev/method/messages.getDialogs/)
* Telegram docs : [core.telegram.org/method/messages.getDialogs](https://core.telegram.org/method/messages.getDialogs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `exclude_pinned` | `true` | Flag `flags.0` | Exclude pinned dialogs |
| `folder_id` | `int` | Optional `flags.1` | Peer folder ID, for more info click here |
| `offset_date` | `int` | Required | Offsets for pagination, for more info click here |
| `offset_id` | `int` | Required | Offsets for pagination, for more info click here (top\_message ID used for pagination) |
| `offset_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Offset peer for pagination |
| `limit` | `int` | Required | Number of list elements to be returned |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.Dialogs`](../../type/messages.Dialogs/README.md)

Constructors that can be returned : [`messages.dialogs`](../../constructor/messages.dialogs/README.md) , [`messages.dialogsSlice`](../../constructor/messages.dialogsSlice/README.md) , [`messages.dialogsNotModified`](../../constructor/messages.dialogsNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `FOLDER_ID_INVALID` | Invalid folder ID |
| 400 | `OFFSET_PEER_ID_INVALID` | The provided offset peer is invalid |
| 400 | `PINNED_DIALOGS_TOO_MUCH` | Too many pinned dialogs |
| 400 | `TAKEOUT_INVALID` | The specified takeout ID is invalid |

## Related

[`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.getDialogUnreadMarks`](../../method/messages.getDialogUnreadMarks/README.md) , [`messages.getPinnedSavedDialogs`](../../method/messages.getPinnedSavedDialogs/README.md) , [`messages.getSuggestedDialogFilters`](../../method/messages.getSuggestedDialogFilters/README.md) , [`messages.getSavedDialogsByID`](../../method/messages.getSavedDialogsByID/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 99](../../layer/99/README.md) : Changed
* [Layer 82](../../layer/82/README.md) : Changed
* [Layer 78](../../layer/78/README.md) : Changed
* [Layer 77](../../layer/77/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 75](../../layer/75/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Changed
* [Layer 42](../../layer/42/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
