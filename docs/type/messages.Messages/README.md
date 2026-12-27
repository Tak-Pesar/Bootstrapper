[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / Messages

# messages.Messages

Object contains information on list of messages with auxiliary data

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.Messages/](https://tl.liveproto.dev/type/messages.Messages/)
* Telegram docs : [core.telegram.org/type/messages.Messages](https://core.telegram.org/type/messages.Messages)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.messages`](../../constructor/messages.messages/README.md) | `#1d73e7ea` | Full list of messages with auxiliary data |
| [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) | `#5f206716` | Incomplete list of messages and auxiliary data |
| [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) | `#c776ba4e` | Channel messages |
| [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md) | `#74535f21` | No new messages matching the query were found |

## Signature

```tl
messages.messages#1d73e7ea messages:Vector<Message> topics:Vector<ForumTopic> chats:Vector<Chat> users:Vector<User> = messages.Messages;
messages.messagesSlice#5f206716 flags:# inexact:flags.1?true count:int next_rate:flags.0?int offset_id_offset:flags.2?int search_flood:flags.3?SearchPostsFlood messages:Vector<Message> topics:Vector<ForumTopic> chats:Vector<Chat> users:Vector<User> = messages.Messages;
messages.channelMessages#c776ba4e flags:# inexact:flags.1?true pts:int count:int offset_id_offset:flags.2?int messages:Vector<Message> topics:Vector<ForumTopic> chats:Vector<Chat> users:Vector<User> = messages.Messages;
messages.messagesNotModified#74535f21 count:int = messages.Messages;
```

## Used by

### Returned by 18

[`channels.getMessages`](../../method/channels.getMessages/README.md) , [`channels.searchPosts`](../../method/channels.searchPosts/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.getPersonalChannelHistory`](../../method/messages.getPersonalChannelHistory/README.md) , [`messages.getQuickReplyMessages`](../../method/messages.getQuickReplyMessages/README.md) , [`messages.getRecentLocations`](../../method/messages.getRecentLocations/README.md) , [`messages.getReplies`](../../method/messages.getReplies/README.md) , [`messages.getRichMessage`](../../method/messages.getRichMessage/README.md) , [`messages.getSavedHistory`](../../method/messages.getSavedHistory/README.md) , [`messages.getScheduledHistory`](../../method/messages.getScheduledHistory/README.md) , [`messages.getScheduledMessages`](../../method/messages.getScheduledMessages/README.md) , [`messages.getUnreadMentions`](../../method/messages.getUnreadMentions/README.md) , [`messages.getUnreadPollVotes`](../../method/messages.getUnreadPollVotes/README.md) , [`messages.getUnreadReactions`](../../method/messages.getUnreadReactions/README.md) , [`messages.search`](../../method/messages.search/README.md) , [`messages.searchGlobal`](../../method/messages.searchGlobal/README.md) , [`messages.searchSentMedia`](../../method/messages.searchSentMedia/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
