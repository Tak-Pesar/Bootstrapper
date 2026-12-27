[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getPeerDialogs

# messages.getPeerDialogs

Get dialog info of specified peers

```tl
messages.getPeerDialogs#e470bcfd peers:Vector<InputDialogPeer> = messages.PeerDialogs;
```

* ID : `#e470bcfd`
* Schema : API , Layer 233
* Added : [Layer 52](../../layer/52/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getPeerDialogs/](https://tl.liveproto.dev/method/messages.getPeerDialogs/)
* Telegram docs : [core.telegram.org/method/messages.getPeerDialogs](https://core.telegram.org/method/messages.getPeerDialogs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peers` | `Vector<`[`InputDialogPeer`](../../type/InputDialogPeer/README.md)`>` | Required | Peers |

## Result

[`messages.PeerDialogs`](../../type/messages.PeerDialogs/README.md)

Constructors that can be returned : [`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `FROZEN_PARTICIPANT_MISSING` | The current account is frozen, and cannot access the specified peer |
| 400 | `INPUT_PEERS_EMPTY` | The specified peer array is empty |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.getPeerSettings`](../../method/messages.getPeerSettings/README.md) , [`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.getDialogUnreadMarks`](../../method/messages.getDialogUnreadMarks/README.md) , [`messages.getPinnedSavedDialogs`](../../method/messages.getPinnedSavedDialogs/README.md) , [`messages.getSuggestedDialogFilters`](../../method/messages.getSuggestedDialogFilters/README.md)

## Layer history

* [Layer 75](../../layer/75/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 52](../../layer/52/README.md) : Added
