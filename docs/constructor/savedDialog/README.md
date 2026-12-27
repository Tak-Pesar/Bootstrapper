[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / savedDialog

# savedDialog

Represents a saved dialog

```tl
savedDialog#bd87cb6c flags:# pinned:flags.2?true peer:Peer top_message:int = SavedDialog;
```

* ID : `#bd87cb6c`
* Schema : API , Layer 233
* Added : [Layer 170](../../layer/170/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/savedDialog/](https://tl.liveproto.dev/constructor/savedDialog/)
* Telegram docs : [core.telegram.org/constructor/savedDialog](https://core.telegram.org/constructor/savedDialog)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `pinned` | `true` | Flag `flags.2` | Is the dialog pinned |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | The dialog |
| `top_message` | `int` | Required | The latest message ID |

## Type

[`SavedDialog`](../../type/SavedDialog/README.md)

Other constructors of this type : [`monoForumDialog`](../../constructor/monoForumDialog/README.md)

## Related

[`updatePinnedSavedDialogs`](../../constructor/updatePinnedSavedDialogs/README.md) , [`updateSavedDialogPinned`](../../constructor/updateSavedDialogPinned/README.md) , [`dialog`](../../constructor/dialog/README.md) , [`dialogCommunity`](../../constructor/dialogCommunity/README.md) , [`dialogFilter`](../../constructor/dialogFilter/README.md) , [`dialogFolder`](../../constructor/dialogFolder/README.md) , [`dialogPeer`](../../constructor/dialogPeer/README.md) , [`dialogFilterChatlist`](../../constructor/dialogFilterChatlist/README.md)

## Layer history

* [Layer 170](../../layer/170/README.md) : Added
