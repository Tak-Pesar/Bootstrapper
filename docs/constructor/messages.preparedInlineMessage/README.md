[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / preparedInlineMessage

# messages.preparedInlineMessage

Represents a prepared inline message received via a bot's mini app, that can be sent to some chats

```tl
messages.preparedInlineMessage#ff57708d query_id:long result:BotInlineResult peer_types:Vector<InlineQueryPeerType> cache_time:int users:Vector<User> = messages.PreparedInlineMessage;
```

* ID : `#ff57708d`
* Schema : API , Layer 233
* Added : [Layer 193](../../layer/193/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.preparedInlineMessage/](https://tl.liveproto.dev/constructor/messages.preparedInlineMessage/)
* Telegram docs : [core.telegram.org/constructor/messages.preparedInlineMessage](https://core.telegram.org/constructor/messages.preparedInlineMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `query_id` | `long` | Required | The query\_id to pass to [messages.sendInlineBotResult](../../method/messages.sendInlineBotResult/README.md) |
| `result` | [`BotInlineResult`](../../type/BotInlineResult/README.md) | Required | The contents of the message, to be shown in a preview |
| `peer_types` | `Vector<`[`InlineQueryPeerType`](../../type/InlineQueryPeerType/README.md)`>` | Required | Types of chats where this message can be sent |
| `cache_time` | `int` | Required | Caching validity of the results |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in the results |

## Type

[`messages.PreparedInlineMessage`](../../type/messages.PreparedInlineMessage/README.md)

## Related

[`messages.botPreparedInlineMessage`](../../constructor/messages.botPreparedInlineMessage/README.md) , [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.messageViews`](../../constructor/messages.messageViews/README.md) , [`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Added
