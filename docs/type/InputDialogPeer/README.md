[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputDialogPeer

# InputDialogPeer

Peer, or all peers in a certain folder

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputDialogPeer/](https://tl.liveproto.dev/type/InputDialogPeer/)
* Telegram docs : [core.telegram.org/type/InputDialogPeer](https://core.telegram.org/type/InputDialogPeer)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputDialogPeer`](../../constructor/inputDialogPeer/README.md) | `#fcaafeb7` | A peer |
| [`inputDialogPeerFolder`](../../constructor/inputDialogPeerFolder/README.md) | `#64600527` | All peers in a peer folder |
| [`inputDialogPeerCommunity`](../../constructor/inputDialogPeerCommunity/README.md) | `#69ef72c4` |  |

## Signature

```tl
inputDialogPeer#fcaafeb7 peer:InputPeer = InputDialogPeer;
inputDialogPeerFolder#64600527 folder_id:int = InputDialogPeer;
inputDialogPeerCommunity#69ef72c4 community:InputChannel = InputDialogPeer;
```

## Used by

### Accepted by 6

[`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.markDialogUnread`](../../method/messages.markDialogUnread/README.md) , [`messages.reorderPinnedDialogs`](../../method/messages.reorderPinnedDialogs/README.md) , [`messages.reorderPinnedSavedDialogs`](../../method/messages.reorderPinnedSavedDialogs/README.md) , [`messages.toggleDialogPin`](../../method/messages.toggleDialogPin/README.md) , [`messages.toggleSavedDialogPin`](../../method/messages.toggleSavedDialogPin/README.md)

## Layer history

* [Layer 75](../../layer/75/README.md) : Added
