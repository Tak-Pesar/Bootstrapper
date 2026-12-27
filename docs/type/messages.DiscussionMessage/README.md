[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / DiscussionMessage

# messages.DiscussionMessage

Info about a message thread

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.DiscussionMessage/](https://tl.liveproto.dev/type/messages.DiscussionMessage/)
* Telegram docs : [core.telegram.org/type/messages.DiscussionMessage](https://core.telegram.org/type/messages.DiscussionMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) | `#a6341782` | Information about a message thread |

## Signature

```tl
messages.discussionMessage#a6341782 flags:# messages:Vector<Message> max_id:flags.0?int read_inbox_max_id:flags.1?int read_outbox_max_id:flags.2?int unread_count:int chats:Vector<Chat> users:Vector<User> = messages.DiscussionMessage;
```

## Used by

### Returned by 1

[`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Added
