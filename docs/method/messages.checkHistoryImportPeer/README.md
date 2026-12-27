[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / checkHistoryImportPeer

# messages.checkHistoryImportPeer

Check whether chat history exported from another chat app can be imported into a specific Telegram chat, click here for more info

```tl
messages.checkHistoryImportPeer#5dc60f03 peer:InputPeer = messages.CheckedHistoryImportPeer;
```

* ID : `#5dc60f03`
* Schema : API , Layer 233
* Added : [Layer 125](../../layer/125/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.checkHistoryImportPeer/](https://tl.liveproto.dev/method/messages.checkHistoryImportPeer/)
* Telegram docs : [core.telegram.org/method/messages.checkHistoryImportPeer](https://core.telegram.org/method/messages.checkHistoryImportPeer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat where we want to import history |

## Result

[`messages.CheckedHistoryImportPeer`](../../type/messages.CheckedHistoryImportPeer/README.md)

Constructors that can be returned : [`messages.checkedHistoryImportPeer`](../../constructor/messages.checkedHistoryImportPeer/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USER_NOT_MUTUAL_CONTACT` | The provided user is not a mutual contact |

## Related

[`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.initHistoryImport`](../../method/messages.initHistoryImport/README.md) , [`messages.startHistoryImport`](../../method/messages.startHistoryImport/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md)

## Layer history

* [Layer 125](../../layer/125/README.md) : Added
