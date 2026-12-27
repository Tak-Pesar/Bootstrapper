[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ForumTopic

# ForumTopic

Contains information about a forum topic

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ForumTopic/](https://tl.liveproto.dev/type/ForumTopic/)
* Telegram docs : [core.telegram.org/type/ForumTopic](https://core.telegram.org/type/ForumTopic)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`forumTopicDeleted`](../../constructor/forumTopicDeleted/README.md) | `#023f109b` | Represents a deleted forum topic |
| [`forumTopic`](../../constructor/forumTopic/README.md) | `#fcdad815` | Represents a forum topic |

## Signature

```tl
forumTopicDeleted#23f109b id:int = ForumTopic;
forumTopic#fcdad815 flags:# my:flags.1?true closed:flags.2?true pinned:flags.3?true short:flags.5?true hidden:flags.6?true title_missing:flags.7?true id:int date:int peer:Peer title:string icon_color:int icon_emoji_id:flags.0?long top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_mentions_count:int unread_reactions_count:int unread_poll_votes_count:int from_id:Peer notify_settings:PeerNotifySettings draft:flags.4?DraftMessage = ForumTopic;
```

## Used by

### Contained in 8

[`channelAdminLogEventActionCreateTopic`](../../constructor/channelAdminLogEventActionCreateTopic/README.md) , [`channelAdminLogEventActionDeleteTopic`](../../constructor/channelAdminLogEventActionDeleteTopic/README.md) , [`channelAdminLogEventActionEditTopic`](../../constructor/channelAdminLogEventActionEditTopic/README.md) , [`channelAdminLogEventActionPinTopic`](../../constructor/channelAdminLogEventActionPinTopic/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.forumTopics`](../../constructor/messages.forumTopics/README.md) , [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md)

## Layer history

* [Layer 148](../../layer/148/README.md) : Added
