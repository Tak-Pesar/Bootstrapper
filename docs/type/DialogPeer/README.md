[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / DialogPeer

# DialogPeer

Peer, or all peers in a folder

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/DialogPeer/](https://tl.liveproto.dev/type/DialogPeer/)
* Telegram docs : [core.telegram.org/type/DialogPeer](https://core.telegram.org/type/DialogPeer)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`dialogPeer`](../../constructor/dialogPeer/README.md) | `#e56dbf05` | Peer |
| [`dialogPeerFolder`](../../constructor/dialogPeerFolder/README.md) | `#514519e2` | Peer folder |
| [`dialogPeerCommunity`](../../constructor/dialogPeerCommunity/README.md) | `#2f65c8e4` |  |

## Signature

```tl
dialogPeer#e56dbf05 peer:Peer = DialogPeer;
dialogPeerFolder#514519e2 folder_id:int = DialogPeer;
dialogPeerCommunity#2f65c8e4 community_id:long = DialogPeer;
```

## Used by

### Returned by 1

[`messages.getDialogUnreadMarks`](../../method/messages.getDialogUnreadMarks/README.md)

### Contained in 5

[`updateDialogPinned`](../../constructor/updateDialogPinned/README.md) , [`updateDialogUnreadMark`](../../constructor/updateDialogUnreadMark/README.md) , [`updatePinnedDialogs`](../../constructor/updatePinnedDialogs/README.md) , [`updatePinnedSavedDialogs`](../../constructor/updatePinnedSavedDialogs/README.md) , [`updateSavedDialogPinned`](../../constructor/updateSavedDialogPinned/README.md)

## Layer history

* [Layer 75](../../layer/75/README.md) : Added
