[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteSavedHistory

# messages.deleteSavedHistory

Deletes messages from a monoforum topic , or deletes messages forwarded from a specific peer to saved messages

```tl
messages.deleteSavedHistory#4dc5085f flags:# parent_peer:flags.0?InputPeer peer:InputPeer max_id:int min_date:flags.2?int max_date:flags.3?int = messages.AffectedHistory;
```

* ID : `#4dc5085f`
* Schema : API , Layer 233
* Added : [Layer 170](../../layer/170/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteSavedHistory/](https://tl.liveproto.dev/method/messages.deleteSavedHistory/)
* Telegram docs : [core.telegram.org/method/messages.deleteSavedHistory](https://core.telegram.org/method/messages.deleteSavedHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `parent_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.0` | If set, affects the messages of the passed monoforum topic , otherwise affects saved messages |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer, whose messages will be deleted from saved messages , or the ID of the topic |
| `max_id` | `int` | Required | Maximum ID of message to delete |
| `min_date` | `int` | Optional `flags.2` | Delete all messages newer than this UNIX timestamp |
| `max_date` | `int` | Optional `flags.3` | Delete all messages older than this UNIX timestamp |

## Result

[`messages.AffectedHistory`](../../type/messages.AffectedHistory/README.md)

Constructors that can be returned : [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getSavedHistory`](../../method/messages.getSavedHistory/README.md) , [`messages.readSavedHistory`](../../method/messages.readSavedHistory/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md) , [`messages.deletePhoneCallHistory`](../../method/messages.deletePhoneCallHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 170](../../layer/170/README.md) : Added
