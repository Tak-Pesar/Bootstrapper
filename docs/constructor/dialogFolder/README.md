[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / dialogFolder

# dialogFolder

Dialog in folder

```tl
dialogFolder#71bd134c flags:# pinned:flags.2?true folder:Folder peer:Peer top_message:int unread_muted_peers_count:int unread_unmuted_peers_count:int unread_muted_messages_count:int unread_unmuted_messages_count:int = Dialog;
```

* ID : `#71bd134c`
* Schema : API , Layer 233
* Added : [Layer 99](../../layer/99/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/dialogFolder/](https://tl.liveproto.dev/constructor/dialogFolder/)
* Telegram docs : [core.telegram.org/constructor/dialogFolder](https://core.telegram.org/constructor/dialogFolder)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `pinned` | `true` | Flag `flags.2` | Is this folder pinned |
| `folder` | [`Folder`](../../type/Folder/README.md) | Required | The folder |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | Peer in folder |
| `top_message` | `int` | Required | Latest message ID of dialog |
| `unread_muted_peers_count` | `int` | Required | Number of unread muted peers in folder |
| `unread_unmuted_peers_count` | `int` | Required | Number of unread unmuted peers in folder |
| `unread_muted_messages_count` | `int` | Required | Number of unread messages from muted peers in folder |
| `unread_unmuted_messages_count` | `int` | Required | Number of unread messages from unmuted peers in folder |

## Type

[`Dialog`](../../type/Dialog/README.md)

Other constructors of this type : [`dialog`](../../constructor/dialog/README.md) , [`dialogCommunity`](../../constructor/dialogCommunity/README.md)

## Related

[`dialogPeerFolder`](../../constructor/dialogPeerFolder/README.md) , [`inputDialogPeerFolder`](../../constructor/inputDialogPeerFolder/README.md) , [`dialog`](../../constructor/dialog/README.md) , [`folder`](../../constructor/folder/README.md) , [`dialogCommunity`](../../constructor/dialogCommunity/README.md) , [`dialogFilter`](../../constructor/dialogFilter/README.md) , [`dialogPeer`](../../constructor/dialogPeer/README.md) , [`folderPeer`](../../constructor/folderPeer/README.md)

## Layer history

* [Layer 99](../../layer/99/README.md) : Added
