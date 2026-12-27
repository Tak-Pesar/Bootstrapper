[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / folder

# folder

Folder

```tl
folder#ff544e65 flags:# autofill_new_broadcasts:flags.0?true autofill_public_groups:flags.1?true autofill_new_correspondents:flags.2?true id:int title:string photo:flags.3?ChatPhoto = Folder;
```

* ID : `#ff544e65`
* Schema : API , Layer 233
* Added : [Layer 99](../../layer/99/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/folder/](https://tl.liveproto.dev/constructor/folder/)
* Telegram docs : [core.telegram.org/constructor/folder](https://core.telegram.org/constructor/folder)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `autofill_new_broadcasts` | `true` | Flag `flags.0` | Automatically add new channels to this folder |
| `autofill_public_groups` | `true` | Flag `flags.1` | Automatically add joined new public supergroups to this folder |
| `autofill_new_correspondents` | `true` | Flag `flags.2` | Automatically add new private chats to this folder |
| `id` | `int` | Required | Folder ID |
| `title` | `string` | Required | Folder title |
| `photo` | [`ChatPhoto`](../../type/ChatPhoto/README.md) | Optional `flags.3` | Folder picture |

## Type

[`Folder`](../../type/Folder/README.md)

## Related

[`dialogFolder`](../../constructor/dialogFolder/README.md) , [`folderPeer`](../../constructor/folderPeer/README.md) , [`dialogPeerFolder`](../../constructor/dialogPeerFolder/README.md) , [`inputFolderPeer`](../../constructor/inputFolderPeer/README.md) , [`updateFolderPeers`](../../constructor/updateFolderPeers/README.md) , [`inputDialogPeerFolder`](../../constructor/inputDialogPeerFolder/README.md)

## Layer history

* [Layer 99](../../layer/99/README.md) : Added
