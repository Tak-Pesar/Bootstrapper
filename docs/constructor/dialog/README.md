[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / dialog

# dialog

Chat

```tl
dialog#fc89f7f3 flags:# pinned:flags.2?true unread_mark:flags.3?true view_forum_as_messages:flags.6?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_mentions_count:int unread_reactions_count:int unread_poll_votes_count:int notify_settings:PeerNotifySettings pts:flags.0?int draft:flags.1?DraftMessage folder_id:flags.4?int ttl_period:flags.5?int = Dialog;
```

* ID : `#fc89f7f3`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/dialog/](https://tl.liveproto.dev/constructor/dialog/)
* Telegram docs : [core.telegram.org/constructor/dialog](https://core.telegram.org/constructor/dialog)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `pinned` | `true` | Flag `flags.2` | Is the dialog pinned |
| `unread_mark` | `true` | Flag `flags.3` | Whether the chat was manually marked as unread |
| `view_forum_as_messages` | `true` | Flag `flags.6` | Users may also choose to display messages from all topics of a forum as if they were sent to a normal group, using a "View as messages" setting in the local client. This setting only affects the current account, and is synced to other logged in sessions using the [channels.toggleViewForumAsMessages](../../method/channels.toggleViewForumAsMessages/README.md) method; invoking this method will update the value of this flag |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | The chat |
| `top_message` | `int` | Required | The latest message ID |
| `read_inbox_max_id` | `int` | Required | Position up to which all incoming messages are read |
| `read_outbox_max_id` | `int` | Required | Position up to which all outgoing messages are read |
| `unread_count` | `int` | Required | Number of unread messages |
| `unread_mentions_count` | `int` | Required | Number of unread mentions |
| `unread_reactions_count` | `int` | Required | Number of unread reactions to messages you sent |
| `unread_poll_votes_count` | `int` | Required | Number of unread votes cast in non-anonymous polls owned by the user in this dialog |
| `notify_settings` | [`PeerNotifySettings`](../../type/PeerNotifySettings/README.md) | Required | Notification settings |
| `pts` | `int` | Optional `flags.0` | PTS |
| `draft` | [`DraftMessage`](../../type/DraftMessage/README.md) | Optional `flags.1` | Message draft |
| `folder_id` | `int` | Optional `flags.4` | Peer folder ID, for more info click here |
| `ttl_period` | `int` | Optional `flags.5` | Time-to-live of all messages sent in this dialog |

## Type

[`Dialog`](../../type/Dialog/README.md)

Other constructors of this type : [`dialogFolder`](../../constructor/dialogFolder/README.md) , [`dialogCommunity`](../../constructor/dialogCommunity/README.md)

## Related

[`dialogCommunity`](../../constructor/dialogCommunity/README.md) , [`dialogFilter`](../../constructor/dialogFilter/README.md) , [`dialogFolder`](../../constructor/dialogFolder/README.md) , [`dialogPeer`](../../constructor/dialogPeer/README.md) , [`savedDialog`](../../constructor/savedDialog/README.md) , [`dialogFilterChatlist`](../../constructor/dialogFilterChatlist/README.md) , [`dialogFilterDefault`](../../constructor/dialogFilterDefault/README.md) , [`dialogFilterSuggested`](../../constructor/dialogFilterSuggested/README.md)

## Layer history

* [Layer 235](../../layer/235/README.md) : Changed
* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 150](../../layer/150/README.md) : Changed
* [Layer 138](../../layer/138/README.md) : Changed
* [Layer 99](../../layer/99/README.md) : Changed
* [Layer 82](../../layer/82/README.md) : Changed
* [Layer 71](../../layer/71/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 24](../../layer/24/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
