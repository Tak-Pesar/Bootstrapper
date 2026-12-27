[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / forumTopics

# messages.forumTopics

Contains information about multiple forum topics

```tl
messages.forumTopics#367617d3 flags:# order_by_create_date:flags.0?true count:int topics:Vector<ForumTopic> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> pts:int = messages.ForumTopics;
```

* ID : `#367617d3`
* Schema : API , Layer 233
* Added : [Layer 148](../../layer/148/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.forumTopics/](https://tl.liveproto.dev/constructor/messages.forumTopics/)
* Telegram docs : [core.telegram.org/constructor/messages.forumTopics](https://core.telegram.org/constructor/messages.forumTopics)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `order_by_create_date` | `true` | Flag `flags.0` | Whether the returned topics are ordered by creation date; if set, pagination by offset\_date should use [forumTopic](../../constructor/forumTopic/README.md).date; otherwise topics are ordered by the last message date, so paginate by the date of the message referenced by [forumTopic](../../constructor/forumTopic/README.md).top\_message |
| `count` | `int` | Required | Total number of topics matching query; may be more than the topics contained in topics, in which case pagination is required |
| `topics` | `Vector<`[`ForumTopic`](../../type/ForumTopic/README.md)`>` | Required | Forum topics |
| `messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | Related messages (contains the messages mentioned by [forumTopic](../../constructor/forumTopic/README.md).top\_message) |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Related chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Related users |
| `pts` | `int` | Required | Event count after generation |

## Type

[`messages.ForumTopics`](../../type/messages.ForumTopics/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Added
