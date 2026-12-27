[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteScheduledMessages

# messages.deleteScheduledMessages

Delete scheduled messages

```tl
messages.deleteScheduledMessages#59ae2b16 peer:InputPeer id:Vector<int> = Updates;
```

* ID : `#59ae2b16`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteScheduledMessages/](https://tl.liveproto.dev/method/messages.deleteScheduledMessages/)
* Telegram docs : [core.telegram.org/method/messages.deleteScheduledMessages](https://core.telegram.org/method/messages.deleteScheduledMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |
| `id` | `Vector<int>` | Required | Scheduled message IDs |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 403 | `MESSAGE_DELETE_FORBIDDEN` | You can't delete one of the messages you tried to delete, most likely because it is a service message |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getScheduledMessages`](../../method/messages.getScheduledMessages/README.md) , [`messages.sendScheduledMessages`](../../method/messages.sendScheduledMessages/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.deleteQuickReplyMessages`](../../method/messages.deleteQuickReplyMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md)

## Layer history

* [Layer 105](../../layer/105/README.md) : Added
