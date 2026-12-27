[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendScheduledMessages

# messages.sendScheduledMessages

Send scheduled messages right away

```tl
messages.sendScheduledMessages#bd38850a peer:InputPeer id:Vector<int> = Updates;
```

* ID : `#bd38850a`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendScheduledMessages/](https://tl.liveproto.dev/method/messages.sendScheduledMessages/)
* Telegram docs : [core.telegram.org/method/messages.sendScheduledMessages](https://core.telegram.org/method/messages.sendScheduledMessages)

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
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 500 | `RANDOM_ID_DUPLICATE` | You provided a random ID that was already used |

## Related

[`messages.deleteScheduledMessages`](../../method/messages.deleteScheduledMessages/README.md) , [`messages.getScheduledMessages`](../../method/messages.getScheduledMessages/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.sendQuickReplyMessages`](../../method/messages.sendQuickReplyMessages/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md)

## Layer history

* [Layer 105](../../layer/105/README.md) : Added
