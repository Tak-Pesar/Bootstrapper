[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / readSavedHistory

# messages.readSavedHistory

Mark messages as read in a monoforum topic

```tl
messages.readSavedHistory#ba4a3b5b parent_peer:InputPeer peer:InputPeer max_id:int = Bool;
```

* ID : `#ba4a3b5b`
* Schema : API , Layer 233
* Added : [Layer 204](../../layer/204/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.readSavedHistory/](https://tl.liveproto.dev/method/messages.readSavedHistory/)
* Telegram docs : [core.telegram.org/method/messages.readSavedHistory](https://core.telegram.org/method/messages.readSavedHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `parent_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | ID of the monoforum group |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | ID of the topic |
| `max_id` | `int` | Required | If a positive value is passed, only messages with identifiers less than or equal to the given one will be read |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `PARENT_PEER_INVALID` | The specified parent\_peer is invalid |

## Related

[`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.getSavedHistory`](../../method/messages.getSavedHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.readEncryptedHistory`](../../method/messages.readEncryptedHistory/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Added
