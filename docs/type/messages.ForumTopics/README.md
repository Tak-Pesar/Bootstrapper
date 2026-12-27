[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / ForumTopics

# messages.ForumTopics

Contains information about multiple forum topics

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.ForumTopics/](https://tl.liveproto.dev/type/messages.ForumTopics/)
* Telegram docs : [core.telegram.org/type/messages.ForumTopics](https://core.telegram.org/type/messages.ForumTopics)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.forumTopics`](../../constructor/messages.forumTopics/README.md) | `#367617d3` | Contains information about multiple forum topics |

## Signature

```tl
messages.forumTopics#367617d3 flags:# order_by_create_date:flags.0?true count:int topics:Vector<ForumTopic> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> pts:int = messages.ForumTopics;
```

## Used by

### Returned by 2

[`messages.getForumTopics`](../../method/messages.getForumTopics/README.md) , [`messages.getForumTopicsByID`](../../method/messages.getForumTopicsByID/README.md)

## Layer history

* [Layer 148](../../layer/148/README.md) : Added
