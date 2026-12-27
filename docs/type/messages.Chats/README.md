[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / Chats

# messages.Chats

Object contains list of chats with auxiliary data

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.Chats/](https://tl.liveproto.dev/type/messages.Chats/)
* Telegram docs : [core.telegram.org/type/messages.Chats](https://core.telegram.org/type/messages.Chats)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.chats`](../../constructor/messages.chats/README.md) | `#64ff9fd5` | List of chats with auxiliary data |
| [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md) | `#9cd81144` | Partial list of chats, more would have to be fetched with pagination |

## Signature

```tl
messages.chats#64ff9fd5 chats:Vector<Chat> = messages.Chats;
messages.chatsSlice#9cd81144 count:int chats:Vector<Chat> = messages.Chats;
```

## Used by

### Returned by 9

[`channels.getAdminedPublicChannels`](../../method/channels.getAdminedPublicChannels/README.md) , [`channels.getChannelRecommendations`](../../method/channels.getChannelRecommendations/README.md) , [`channels.getChannels`](../../method/channels.getChannels/README.md) , [`channels.getGroupsForDiscussion`](../../method/channels.getGroupsForDiscussion/README.md) , [`channels.getLeftChannels`](../../method/channels.getLeftChannels/README.md) , [`communities.getJoinedCommunities`](../../method/communities.getJoinedCommunities/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.getCommonChats`](../../method/messages.getCommonChats/README.md) , [`stories.getChatsToSend`](../../method/stories.getChatsToSend/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
