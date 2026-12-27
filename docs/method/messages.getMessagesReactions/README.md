[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getMessagesReactions

# messages.getMessagesReactions

Get message reactions

```tl
messages.getMessagesReactions#8bba90e6 peer:InputPeer id:Vector<int> = Updates;
```

* ID : `#8bba90e6`
* Schema : API , Layer 233
* Added : [Layer 136](../../layer/136/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getMessagesReactions/](https://tl.liveproto.dev/method/messages.getMessagesReactions/)
* Telegram docs : [core.telegram.org/method/messages.getMessagesReactions](https://core.telegram.org/method/messages.getMessagesReactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |
| `id` | `Vector<int>` | Required | Message IDs |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`messages.getMessageReactionsList`](../../method/messages.getMessageReactionsList/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md) , [`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md) , [`messages.getRichMessage`](../../method/messages.getRichMessage/README.md) , [`messages.getScheduledMessages`](../../method/messages.getScheduledMessages/README.md)

## Layer history

* [Layer 136](../../layer/136/README.md) : Added
