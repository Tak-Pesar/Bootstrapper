[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / getMessages

# channels.getMessages

Get channel/supergroup messages

```tl
channels.getMessages#ad8c9a23 channel:InputChannel id:Vector<InputMessage> = messages.Messages;
```

* ID : `#ad8c9a23`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.getMessages/](https://tl.liveproto.dev/method/channels.getMessages/)
* Telegram docs : [core.telegram.org/method/channels.getMessages](https://core.telegram.org/method/channels.getMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel/supergroup |
| `id` | `Vector<`[`InputMessage`](../../type/InputMessage/README.md)`>` | Required | IDs of messages to get |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `FROZEN_PARTICIPANT_MISSING` | The current account is frozen, and cannot access the specified peer |
| 400 | `MESSAGE_IDS_EMPTY` | No message ids were provided |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |

## Related

[`channels.getMessageAuthor`](../../method/channels.getMessageAuthor/README.md) , [`channels.deleteMessages`](../../method/channels.deleteMessages/README.md) , [`channels.exportMessageLink`](../../method/channels.exportMessageLink/README.md) , [`channels.readMessageContents`](../../method/channels.readMessageContents/README.md) , [`channels.restrictSponsoredMessages`](../../method/channels.restrictSponsoredMessages/README.md) , [`channels.updatePaidMessagesPrice`](../../method/channels.updatePaidMessagesPrice/README.md) , [`channels.toggleViewForumAsMessages`](../../method/channels.toggleViewForumAsMessages/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
