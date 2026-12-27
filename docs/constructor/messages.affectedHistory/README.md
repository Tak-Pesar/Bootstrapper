[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / affectedHistory

# messages.affectedHistory

Affected part of communication history with the user or in a chat

```tl
messages.affectedHistory#b45c69d1 pts:int pts_count:int offset:int = messages.AffectedHistory;
```

* ID : `#b45c69d1`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.affectedHistory/](https://tl.liveproto.dev/constructor/messages.affectedHistory/)
* Telegram docs : [core.telegram.org/constructor/messages.affectedHistory](https://core.telegram.org/constructor/messages.affectedHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `pts` | `int` | Required | Number of events occurred in a text box |
| `pts_count` | `int` | Required | Number of affected events |
| `offset` | `int` | Required | If a parameter contains positive value, it is necessary to repeat the method call using the given value; during the proceeding of all the history the value itself shall gradually decrease |

## Type

[`messages.AffectedHistory`](../../type/messages.AffectedHistory/README.md)

## Related

[`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.historyImport`](../../constructor/messages.historyImport/README.md) , [`messages.affectedFoundMessages`](../../constructor/messages.affectedFoundMessages/README.md) , [`messages.historyImportParsed`](../../constructor/messages.historyImportParsed/README.md) , [`messages.checkedHistoryImportPeer`](../../constructor/messages.checkedHistoryImportPeer/README.md)

## Layer history

* [Layer 25](../../layer/25/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
