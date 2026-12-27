[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / botPreparedInlineMessage

# messages.botPreparedInlineMessage

Represents a prepared inline message saved by a bot, to be sent to the user via a web app

```tl
messages.botPreparedInlineMessage#8ecf0511 id:string expire_date:int = messages.BotPreparedInlineMessage;
```

* ID : `#8ecf0511`
* Schema : API , Layer 233
* Added : [Layer 193](../../layer/193/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.botPreparedInlineMessage/](https://tl.liveproto.dev/constructor/messages.botPreparedInlineMessage/)
* Telegram docs : [core.telegram.org/constructor/messages.botPreparedInlineMessage](https://core.telegram.org/constructor/messages.botPreparedInlineMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `string` | Required | The ID of the saved message, to be passed to the id field of the web\_app\_send\_prepared\_message event |
| `expire_date` | `int` | Required | Expiration date of the message |

## Type

[`messages.BotPreparedInlineMessage`](../../type/messages.BotPreparedInlineMessage/README.md)

## Related

[`messages.preparedInlineMessage`](../../constructor/messages.preparedInlineMessage/README.md) , [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.botApp`](../../constructor/messages.botApp/README.md) , [`messages.botResults`](../../constructor/messages.botResults/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Added
