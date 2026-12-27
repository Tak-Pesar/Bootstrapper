[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setHistoryTTL

# messages.setHistoryTTL

Set maximum Time-To-Live of all messages in the specified chat

```tl
messages.setHistoryTTL#b80e5fe4 peer:InputPeer period:int = Updates;
```

* ID : `#b80e5fe4`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setHistoryTTL/](https://tl.liveproto.dev/method/messages.setHistoryTTL/)
* Telegram docs : [core.telegram.org/method/messages.setHistoryTTL](https://core.telegram.org/method/messages.setHistoryTTL)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The dialog |
| `period` | `int` | Required | Automatically delete all messages sent in the chat after this many seconds |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `TTL_PERIOD_INVALID` | The specified TTL period is invalid |

## Related

[`messages.setDefaultHistoryTTL`](../../method/messages.setDefaultHistoryTTL/README.md) , [`messages.getDefaultHistoryTTL`](../../method/messages.getDefaultHistoryTTL/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
