[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getMessagesViews

# messages.getMessagesViews

Get and increase the view counter of a message sent or forwarded from a channel

```tl
messages.getMessagesViews#5784d3e1 peer:InputPeer id:Vector<int> increment:Bool = messages.MessageViews;
```

* ID : `#5784d3e1`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getMessagesViews/](https://tl.liveproto.dev/method/messages.getMessagesViews/)
* Telegram docs : [core.telegram.org/method/messages.getMessagesViews](https://core.telegram.org/method/messages.getMessagesViews)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the message was found |
| `id` | `Vector<int>` | Required | ID of message |
| `increment` | [`Bool`](../../type/Bool/README.md) | Required | Whether to mark the message as viewed and increment the view counter |

## Result

[`messages.MessageViews`](../../type/messages.MessageViews/README.md)

Constructors that can be returned : [`messages.messageViews`](../../constructor/messages.messageViews/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getRichMessage`](../../method/messages.getRichMessage/README.md) , [`messages.getScheduledMessages`](../../method/messages.getScheduledMessages/README.md) , [`messages.getSponsoredMessages`](../../method/messages.getSponsoredMessages/README.md) , [`messages.viewSponsoredMessage`](../../method/messages.viewSponsoredMessage/README.md) , [`messages.getMessageEditData`](../../method/messages.getMessageEditData/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
