[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / forumTopic

# forumTopic

Represents a forum topic

```tl
forumTopic#fcdad815 flags:# my:flags.1?true closed:flags.2?true pinned:flags.3?true short:flags.5?true hidden:flags.6?true title_missing:flags.7?true id:int date:int peer:Peer title:string icon_color:int icon_emoji_id:flags.0?long top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_mentions_count:int unread_reactions_count:int unread_poll_votes_count:int from_id:Peer notify_settings:PeerNotifySettings draft:flags.4?DraftMessage = ForumTopic;
```

* ID : `#fcdad815`
* Schema : API , Layer 233
* Added : [Layer 148](../../layer/148/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/forumTopic/](https://tl.liveproto.dev/constructor/forumTopic/)
* Telegram docs : [core.telegram.org/constructor/forumTopic](https://core.telegram.org/constructor/forumTopic)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `my` | `true` | Flag `flags.1` | Whether the topic was created by the current user |
| `closed` | `true` | Flag `flags.2` | Whether the topic is closed (no messages can be sent to it) |
| `pinned` | `true` | Flag `flags.3` | Whether the topic is pinned |
| `short` | `true` | Flag `flags.5` | Whether this constructor is a reduced version of the full topic information. If set, only the my, closed, id, date, title, icon\_color, icon\_emoji\_id and from\_id parameters will contain valid information. Reduced info is usually only returned in topic-related admin log events and in the [messages.channelMessages](../../constructor/messages.channelMessages/README.md) constructor: if needed, full information can be fetched using [messages.getForumTopicsByID](../../method/messages.getForumTopicsByID/README.md) |
| `hidden` | `true` | Flag `flags.6` | Whether the topic is hidden (only valid for the "General" topic, id=1) |
| `title_missing` | `true` | Flag `flags.7` | If set, the topic has no user-defined title, can only be set for the per-user topics of bot forums; if this field is set, the topic title likely needs to be changed by the bot |
| `id` | `int` | Required | Topic ID |
| `date` | `int` | Required | Topic creation date |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | Contains the supergroup/private chat where the topic is located. This field is useful especially when this object is returned by methods like [messages.getMessages](../../method/messages.getMessages/README.md), which can return messages and forum topics belonging to different (private chat) peers in the same method call, making it impossible to tell the topic's peer based on the method call parameters or surrounding context |
| `title` | `string` | Required | Topic title |
| `icon_color` | `int` | Required | If no custom emoji icon is specified, specifies the color of the fallback topic icon (RGB), one of 0x6FB9F0, 0xFFD67E, 0xCB86DB, 0x8EEE98, 0xFF93B2, or 0xFB6F5F |
| `icon_emoji_id` | `long` | Optional `flags.0` | ID of the custom emoji used as topic icon |
| `top_message` | `int` | Required | ID of the last message that was sent to this topic |
| `read_inbox_max_id` | `int` | Required | Position up to which all incoming messages are read |
| `read_outbox_max_id` | `int` | Required | Position up to which all outgoing messages are read |
| `unread_count` | `int` | Required | Number of unread messages |
| `unread_mentions_count` | `int` | Required | Number of unread mentions |
| `unread_reactions_count` | `int` | Required | Number of unread reactions to messages you sent |
| `unread_poll_votes_count` | `int` | Required | Number of unread votes cast in non-anonymous polls owned by the user in this forum topic |
| `from_id` | [`Peer`](../../type/Peer/README.md) | Required | ID of the peer that created the topic |
| `notify_settings` | [`PeerNotifySettings`](../../type/PeerNotifySettings/README.md) | Required | Notification settings |
| `draft` | [`DraftMessage`](../../type/DraftMessage/README.md) | Optional `flags.4` | Message draft |

## Type

[`ForumTopic`](../../type/ForumTopic/README.md)

Other constructors of this type : [`forumTopicDeleted`](../../constructor/forumTopicDeleted/README.md)

## Related

[`forumTopicDeleted`](../../constructor/forumTopicDeleted/README.md) , [`notifyForumTopic`](../../constructor/notifyForumTopic/README.md) , [`inputNotifyForumTopic`](../../constructor/inputNotifyForumTopic/README.md) , [`updateEditForumTopic`](../../constructor/updateEditForumTopic/README.md) , [`updatePinnedForumTopic`](../../constructor/updatePinnedForumTopic/README.md) , [`updatePinnedForumTopics`](../../constructor/updatePinnedForumTopics/README.md) , [`monoForumDialog`](../../constructor/monoForumDialog/README.md) , [`messageActionTopicCreate`](../../constructor/messageActionTopicCreate/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 150](../../layer/150/README.md) : Changed
* [Layer 149](../../layer/149/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Added
