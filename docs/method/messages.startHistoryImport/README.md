[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / startHistoryImport

# messages.startHistoryImport

```tl
messages.startHistoryImport#b43df344 peer:InputPeer import_id:long = Bool;
```

* ID : `#b43df344`
* Schema : API , Layer 233
* Added : [Layer 123](../../layer/123/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.startHistoryImport/](https://tl.liveproto.dev/method/messages.startHistoryImport/)
* Telegram docs : [core.telegram.org/method/messages.startHistoryImport](https://core.telegram.org/method/messages.startHistoryImport)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The Telegram chat where the messages should be imported, click here for more info |
| `import_id` | `long` | Required | Identifier of a history import session, returned by [messages.initHistoryImport](../../method/messages.initHistoryImport/README.md) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `IMPORT_ID_INVALID` | The specified import ID is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.initHistoryImport`](../../method/messages.initHistoryImport/README.md) , [`messages.checkHistoryImportPeer`](../../method/messages.checkHistoryImportPeer/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md)

## Layer history

* [Layer 123](../../layer/123/README.md) : Added
