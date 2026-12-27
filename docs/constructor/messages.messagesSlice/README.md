[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / messagesSlice

# messages.messagesSlice

Incomplete list of messages and auxiliary data

```tl
messages.messagesSlice#5f206716 flags:# inexact:flags.1?true count:int next_rate:flags.0?int offset_id_offset:flags.2?int search_flood:flags.3?SearchPostsFlood messages:Vector<Message> topics:Vector<ForumTopic> chats:Vector<Chat> users:Vector<User> = messages.Messages;
```

* ID : `#5f206716`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.messagesSlice/](https://tl.liveproto.dev/constructor/messages.messagesSlice/)
* Telegram docs : [core.telegram.org/constructor/messages.messagesSlice](https://core.telegram.org/constructor/messages.messagesSlice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `inexact` | `true` | Flag `flags.1` | If set, indicates that the results may be inexact |
| `count` | `int` | Required | Total number of messages in the list |
| `next_rate` | `int` | Optional `flags.0` | Rate to use in the offset\_rate parameter in the next call to [messages.searchGlobal](../../method/messages.searchGlobal/README.md) |
| `offset_id_offset` | `int` | Optional `flags.2` | Indicates the absolute position of messages\[0\] within the total result set with count count. This is useful, for example, if the result was fetched using offset\_id, and we need to display a progress/total counter (like photo 134 of 200, for all media in a chat, we could simply use photo ${offset\_id\_offset} of ${count}) |
| `search_flood` | [`SearchPostsFlood`](../../type/SearchPostsFlood/README.md) | Optional `flags.3` | For global post searches , the remaining amount of free searches, here query\_is\_free is related to the current call only, not to the next paginated call, and all subsequent pagination calls will always be free |
| `messages` | `Vector<`[`Message`](../../type/Message/README.md)`>` | Required | List of messages |
| `topics` | `Vector<`[`ForumTopic`](../../type/ForumTopic/README.md)`>` | Required | Forum topics the returned messages belong to |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | List of chats mentioned in messages |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of users mentioned in messages and chats |

## Type

[`messages.Messages`](../../type/messages.Messages/README.md)

Other constructors of this type : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Related

[`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md) , [`messages.dialogsSlice`](../../constructor/messages.dialogsSlice/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.messageViews`](../../constructor/messages.messageViews/README.md) , [`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 211](../../layer/211/README.md) : Changed
* [Layer 120](../../layer/120/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Changed
* [Layer 92](../../layer/92/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
