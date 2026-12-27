[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteQuickReplyMessages

# messages.deleteQuickReplyMessages

Delete one or more messages from a quick reply shortcut. This will also emit an [updateDeleteQuickReplyMessages](../../constructor/updateDeleteQuickReplyMessages/README.md) update

```tl
messages.deleteQuickReplyMessages#e105e910 shortcut_id:int id:Vector<int> = Updates;
```

* ID : `#e105e910`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteQuickReplyMessages/](https://tl.liveproto.dev/method/messages.deleteQuickReplyMessages/)
* Telegram docs : [core.telegram.org/method/messages.deleteQuickReplyMessages](https://core.telegram.org/method/messages.deleteQuickReplyMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `shortcut_id` | `int` | Required | Shortcut ID |
| `id` | `Vector<int>` | Required | IDs of shortcut messages to delete |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `SHORTCUT_INVALID` | The specified shortcut is invalid |

## Related

[`messages.getQuickReplyMessages`](../../method/messages.getQuickReplyMessages/README.md) , [`messages.sendQuickReplyMessages`](../../method/messages.sendQuickReplyMessages/README.md) , [`messages.deleteQuickReplyShortcut`](../../method/messages.deleteQuickReplyShortcut/README.md) , [`messages.checkQuickReplyShortcut`](../../method/messages.checkQuickReplyShortcut/README.md) , [`messages.editQuickReplyShortcut`](../../method/messages.editQuickReplyShortcut/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.deleteScheduledMessages`](../../method/messages.deleteScheduledMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
