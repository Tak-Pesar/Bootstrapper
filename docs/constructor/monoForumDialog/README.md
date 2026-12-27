[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / monoForumDialog

# monoForumDialog

Represents a monoforum topic

```tl
monoForumDialog#64407ea7 flags:# unread_mark:flags.3?true nopaid_messages_exception:flags.4?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_reactions_count:int draft:flags.1?DraftMessage = SavedDialog;
```

* ID : `#64407ea7`
* Schema : API , Layer 233
* Added : [Layer 204](../../layer/204/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/monoForumDialog/](https://tl.liveproto.dev/constructor/monoForumDialog/)
* Telegram docs : [core.telegram.org/constructor/monoForumDialog](https://core.telegram.org/constructor/monoForumDialog)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `unread_mark` | `true` | Flag `flags.3` | Whether this topic has a manually set (with [messages.markDialogUnread](../../method/messages.markDialogUnread/README.md)) unread mark |
| `nopaid_messages_exception` | `true` | Flag `flags.4` | If set, an admin has exempted this peer from payment to send messages using [account.toggleNoPaidMessagesException](../../method/account.toggleNoPaidMessagesException/README.md) |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | The peer associated to the topic, AKA the topic ID |
| `top_message` | `int` | Required | The latest message ID |
| `read_inbox_max_id` | `int` | Required | Position up to which all incoming messages are read |
| `read_outbox_max_id` | `int` | Required | Position up to which all outgoing messages are read |
| `unread_count` | `int` | Required | Number of unread messages |
| `unread_reactions_count` | `int` | Required | Number of unread reactions |
| `draft` | [`DraftMessage`](../../type/DraftMessage/README.md) | Optional `flags.1` | A pending message draft |

## Type

[`SavedDialog`](../../type/SavedDialog/README.md)

Other constructors of this type : [`savedDialog`](../../constructor/savedDialog/README.md)

## Related

[`inputReplyToMonoForum`](../../constructor/inputReplyToMonoForum/README.md) , [`updateReadMonoForumInbox`](../../constructor/updateReadMonoForumInbox/README.md) , [`updateReadMonoForumOutbox`](../../constructor/updateReadMonoForumOutbox/README.md) , [`updateMonoForumNoPaidException`](../../constructor/updateMonoForumNoPaidException/README.md) , [`dialog`](../../constructor/dialog/README.md) , [`dialogCommunity`](../../constructor/dialogCommunity/README.md) , [`dialogFilter`](../../constructor/dialogFilter/README.md) , [`dialogFolder`](../../constructor/dialogFolder/README.md)

## Layer history

* [Layer 205](../../layer/205/README.md) : Changed
* [Layer 204](../../layer/204/README.md) : Added
