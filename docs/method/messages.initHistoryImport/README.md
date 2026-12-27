[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / initHistoryImport

# messages.initHistoryImport

Import chat history from a foreign chat app into a specific Telegram chat, click here for more info about imported chats

```tl
messages.initHistoryImport#34090c3b peer:InputPeer file:InputFile media_count:int = messages.HistoryImport;
```

* ID : `#34090c3b`
* Schema : API , Layer 233
* Added : [Layer 123](../../layer/123/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.initHistoryImport/](https://tl.liveproto.dev/method/messages.initHistoryImport/)
* Telegram docs : [core.telegram.org/method/messages.initHistoryImport](https://core.telegram.org/method/messages.initHistoryImport)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The Telegram chat where the history should be imported |
| `file` | [`InputFile`](../../type/InputFile/README.md) | Required | File with messages to import |
| `media_count` | `int` | Required | Number of media files associated with the chat that will be uploaded using [messages.uploadImportedMedia](../../method/messages.uploadImportedMedia/README.md) |

## Result

[`messages.HistoryImport`](../../type/messages.HistoryImport/README.md)

Constructors that can be returned : [`messages.historyImport`](../../constructor/messages.historyImport/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `IMPORT_FILE_INVALID` | The specified chat export file is invalid |
| 400 | `IMPORT_FORMAT_DATE_INVALID` | The date specified in the import file is invalid |
| 400 | `IMPORT_FORMAT_UNRECOGNIZED` | The specified chat export file was exported from an unsupported chat app |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 406 | `PREVIOUS_CHAT_IMPORT_ACTIVE_WAIT_%dMIN` | Import for this chat is already in progress, wait %d minutes before starting a new one |
| 400 | `USER_NOT_MUTUAL_CONTACT` | The provided user is not a mutual contact |

## Related

[`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.startHistoryImport`](../../method/messages.startHistoryImport/README.md) , [`messages.checkHistoryImportPeer`](../../method/messages.checkHistoryImportPeer/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md)

## Layer history

* [Layer 123](../../layer/123/README.md) : Added
