[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getScheduledMessages

# messages.getScheduledMessages

Get scheduled messages

```tl
messages.getScheduledMessages#bdbb0464 peer:InputPeer id:Vector<int> = messages.Messages;
```

* ID : `#bdbb0464`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getScheduledMessages/](https://tl.liveproto.dev/method/messages.getScheduledMessages/)
* Telegram docs : [core.telegram.org/method/messages.getScheduledMessages](https://core.telegram.org/method/messages.getScheduledMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |
| `id` | `Vector<int>` | Required | IDs of scheduled messages |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.deleteScheduledMessages`](../../method/messages.deleteScheduledMessages/README.md) , [`messages.sendScheduledMessages`](../../method/messages.sendScheduledMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md) , [`messages.getRichMessage`](../../method/messages.getRichMessage/README.md) , [`messages.getScheduledHistory`](../../method/messages.getScheduledHistory/README.md)

## Layer history

* [Layer 105](../../layer/105/README.md) : Added
