[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / messageReactionsList

# messages.messageReactionsList

List of peers that reacted to a specific message

```tl
messages.messageReactionsList#31bd492d flags:# count:int reactions:Vector<MessagePeerReaction> chats:Vector<Chat> users:Vector<User> next_offset:flags.0?string = messages.MessageReactionsList;
```

* ID : `#31bd492d`
* Schema : API , Layer 233
* Added : [Layer 136](../../layer/136/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.messageReactionsList/](https://tl.liveproto.dev/constructor/messages.messageReactionsList/)
* Telegram docs : [core.telegram.org/constructor/messages.messageReactionsList](https://core.telegram.org/constructor/messages.messageReactionsList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `count` | `int` | Required | Total number of reactions matching query |
| `reactions` | `Vector<`[`MessagePeerReaction`](../../type/MessagePeerReaction/README.md)`>` | Required | List of peers that reacted to a specific message |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |
| `next_offset` | `string` | Optional `flags.0` | If set, indicates the next offset to use to load more results by invoking [messages.getMessageReactionsList](../../method/messages.getMessageReactionsList/README.md) |

## Type

[`messages.MessageReactionsList`](../../type/messages.MessageReactionsList/README.md)

## Related

[`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.reactions`](../../constructor/messages.reactions/README.md) , [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.availableReactions`](../../constructor/messages.availableReactions/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.messageViews`](../../constructor/messages.messageViews/README.md)

## Layer history

* [Layer 138](../../layer/138/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Added
