[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getRichMessage

# messages.getRichMessage

```tl
messages.getRichMessage#501569cf peer:InputPeer id:int = messages.Messages;
```

* ID : `#501569cf`
* Schema : API , Layer 233
* Added : [Layer 227](../../layer/227/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getRichMessage/](https://tl.liveproto.dev/method/messages.getRichMessage/)
* Telegram docs : [core.telegram.org/method/messages.getRichMessage](https://core.telegram.org/method/messages.getRichMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |
| `id` | `int` | Required |  |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Related

[`messages.translateRichMessage`](../../method/messages.translateRichMessage/README.md) , [`messages.composeRichMessageWithAI`](../../method/messages.composeRichMessageWithAI/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md) , [`messages.getScheduledMessages`](../../method/messages.getScheduledMessages/README.md) , [`messages.getSponsoredMessages`](../../method/messages.getSponsoredMessages/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Added
