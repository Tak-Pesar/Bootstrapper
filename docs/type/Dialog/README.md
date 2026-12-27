[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Dialog

# Dialog

Chat info

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Dialog/](https://tl.liveproto.dev/type/Dialog/)
* Telegram docs : [core.telegram.org/type/Dialog](https://core.telegram.org/type/Dialog)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`dialog`](../../constructor/dialog/README.md) | `#fc89f7f3` | Chat |
| [`dialogFolder`](../../constructor/dialogFolder/README.md) | `#71bd134c` | Dialog in folder |
| [`dialogCommunity`](../../constructor/dialogCommunity/README.md) | `#f78a0973` |  |

## Signature

```tl
dialog#fc89f7f3 flags:# pinned:flags.2?true unread_mark:flags.3?true view_forum_as_messages:flags.6?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_mentions_count:int unread_reactions_count:int unread_poll_votes_count:int notify_settings:PeerNotifySettings pts:flags.0?int draft:flags.1?DraftMessage folder_id:flags.4?int ttl_period:flags.5?int = Dialog;
dialogFolder#71bd134c flags:# pinned:flags.2?true folder:Folder peer:Peer top_message:int unread_muted_peers_count:int unread_unmuted_peers_count:int unread_muted_messages_count:int unread_unmuted_messages_count:int = Dialog;
dialogCommunity#f78a0973 flags:# pinned:flags.2?true community_id:long notify_settings:PeerNotifySettings = Dialog;
```

## Used by

### Contained in 4

[`messages.dialogs`](../../constructor/messages.dialogs/README.md) , [`messages.dialogsSlice`](../../constructor/messages.dialogsSlice/README.md) , [`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md) , [`updates.channelDifferenceTooLong`](../../constructor/updates.channelDifferenceTooLong/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
