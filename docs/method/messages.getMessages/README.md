[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getMessages

# messages.getMessages

Returns the list of messages by their IDs

```tl
messages.getMessages#63c66506 id:Vector<InputMessage> = messages.Messages;
```

* ID : `#63c66506`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getMessages/](https://tl.liveproto.dev/method/messages.getMessages/)
* Telegram docs : [core.telegram.org/method/messages.getMessages](https://core.telegram.org/method/messages.getMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `Vector<`[`InputMessage`](../../type/InputMessage/README.md)`>` | Required | Message ID list |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md) , [`messages.getRichMessage`](../../method/messages.getRichMessage/README.md) , [`messages.getScheduledMessages`](../../method/messages.getScheduledMessages/README.md) , [`messages.getSponsoredMessages`](../../method/messages.getSponsoredMessages/README.md) , [`messages.getMessageEditData`](../../method/messages.getMessageEditData/README.md) , [`messages.getMessageReactionsList`](../../method/messages.getMessageReactionsList/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
