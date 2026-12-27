[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / historyImportParsed

# messages.historyImportParsed

```tl
messages.historyImportParsed#5e0fb7b9 flags:# pm:flags.0?true group:flags.1?true title:flags.2?string = messages.HistoryImportParsed;
```

* ID : `#5e0fb7b9`
* Schema : API , Layer 233
* Added : [Layer 123](../../layer/123/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.historyImportParsed/](https://tl.liveproto.dev/constructor/messages.historyImportParsed/)
* Telegram docs : [core.telegram.org/constructor/messages.historyImportParsed](https://core.telegram.org/constructor/messages.historyImportParsed)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `pm` | `true` | Flag `flags.0` | The chat export file was generated from a private chat |
| `group` | `true` | Flag `flags.1` | The chat export file was generated from a group chat |
| `title` | `string` | Optional `flags.2` | Title of the chat |

## Type

[`messages.HistoryImportParsed`](../../type/messages.HistoryImportParsed/README.md)

## Related

[`messages.historyImport`](../../constructor/messages.historyImport/README.md) , [`messages.checkedHistoryImportPeer`](../../constructor/messages.checkedHistoryImportPeer/README.md) , [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md)

## Layer history

* [Layer 123](../../layer/123/README.md) : Added
