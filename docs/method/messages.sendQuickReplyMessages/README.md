[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendQuickReplyMessages

# messages.sendQuickReplyMessages

Send a quick reply shortcut

```tl
messages.sendQuickReplyMessages#6c750de1 peer:InputPeer shortcut_id:int id:Vector<int> random_id:Vector<long> = Updates;
```

* ID : `#6c750de1`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendQuickReplyMessages/](https://tl.liveproto.dev/method/messages.sendQuickReplyMessages/)
* Telegram docs : [core.telegram.org/method/messages.sendQuickReplyMessages](https://core.telegram.org/method/messages.sendQuickReplyMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer where to send the shortcut (users only, for now) |
| `shortcut_id` | `int` | Required | The ID of the quick reply shortcut to send |
| `id` | `Vector<int>` | Required | Specify a subset of messages from the shortcut to send; if empty, defaults to all of them |
| `random_id` | `Vector<long>` | Required | Unique client IDs required to prevent message resending, one for each message we're sending, may be empty (but not recommended). See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |

## Related

[`messages.deleteQuickReplyMessages`](../../method/messages.deleteQuickReplyMessages/README.md) , [`messages.getQuickReplyMessages`](../../method/messages.getQuickReplyMessages/README.md) , [`messages.checkQuickReplyShortcut`](../../method/messages.checkQuickReplyShortcut/README.md) , [`messages.deleteQuickReplyShortcut`](../../method/messages.deleteQuickReplyShortcut/README.md) , [`messages.editQuickReplyShortcut`](../../method/messages.editQuickReplyShortcut/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.sendScheduledMessages`](../../method/messages.sendScheduledMessages/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 176](../../layer/176/README.md) : Added
