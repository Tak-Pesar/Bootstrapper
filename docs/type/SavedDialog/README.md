[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SavedDialog

# SavedDialog

Represents a saved message dialog

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SavedDialog/](https://tl.liveproto.dev/type/SavedDialog/)
* Telegram docs : [core.telegram.org/type/SavedDialog](https://core.telegram.org/type/SavedDialog)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`savedDialog`](../../constructor/savedDialog/README.md) | `#bd87cb6c` | Represents a saved dialog |
| [`monoForumDialog`](../../constructor/monoForumDialog/README.md) | `#64407ea7` | Represents a monoforum topic |

## Signature

```tl
savedDialog#bd87cb6c flags:# pinned:flags.2?true peer:Peer top_message:int = SavedDialog;
monoForumDialog#64407ea7 flags:# unread_mark:flags.3?true nopaid_messages_exception:flags.4?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_reactions_count:int draft:flags.1?DraftMessage = SavedDialog;
```

## Used by

### Contained in 2

[`messages.savedDialogs`](../../constructor/messages.savedDialogs/README.md) , [`messages.savedDialogsSlice`](../../constructor/messages.savedDialogsSlice/README.md)

## Layer history

* [Layer 170](../../layer/170/README.md) : Added
