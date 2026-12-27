[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deletePhoneCallHistory

# messages.deletePhoneCallHistory

Delete the entire phone call history

```tl
messages.deletePhoneCallHistory#f9cbe409 flags:# revoke:flags.0?true = messages.AffectedFoundMessages;
```

* ID : `#f9cbe409`
* Schema : API , Layer 233
* Added : [Layer 123](../../layer/123/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deletePhoneCallHistory/](https://tl.liveproto.dev/method/messages.deletePhoneCallHistory/)
* Telegram docs : [core.telegram.org/method/messages.deletePhoneCallHistory](https://core.telegram.org/method/messages.deletePhoneCallHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `revoke` | `true` | Flag `flags.0` | Whether to remove phone call history for participants as well |

## Result

[`messages.AffectedFoundMessages`](../../type/messages.AffectedFoundMessages/README.md)

Constructors that can be returned : [`messages.affectedFoundMessages`](../../constructor/messages.affectedFoundMessages/README.md)

## Related

[`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.getSavedHistory`](../../method/messages.getSavedHistory/README.md) , [`messages.getScheduledHistory`](../../method/messages.getScheduledHistory/README.md)

## Layer history

* [Layer 123](../../layer/123/README.md) : Added
