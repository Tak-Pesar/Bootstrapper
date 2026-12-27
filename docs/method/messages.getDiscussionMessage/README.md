[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getDiscussionMessage

# messages.getDiscussionMessage

Get discussion message from the associated discussion group of a channel to show it on top of the comment section, without actually joining the group

```tl
messages.getDiscussionMessage#446972fd peer:InputPeer msg_id:int = messages.DiscussionMessage;
```

* ID : `#446972fd`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getDiscussionMessage/](https://tl.liveproto.dev/method/messages.getDiscussionMessage/)
* Telegram docs : [core.telegram.org/method/messages.getDiscussionMessage](https://core.telegram.org/method/messages.getDiscussionMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Channel ID |
| `msg_id` | `int` | Required | Message ID |

## Result

[`messages.DiscussionMessage`](../../type/messages.DiscussionMessage/README.md)

Constructors that can be returned : [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `TOPIC_ID_INVALID` | The specified topic ID is invalid |

## Related

[`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md) , [`messages.getRichMessage`](../../method/messages.getRichMessage/README.md) , [`messages.getScheduledMessages`](../../method/messages.getScheduledMessages/README.md) , [`messages.getSponsoredMessages`](../../method/messages.getSponsoredMessages/README.md) , [`messages.getMessageEditData`](../../method/messages.getMessageEditData/README.md) , [`messages.getMessageReactionsList`](../../method/messages.getMessageReactionsList/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Added
