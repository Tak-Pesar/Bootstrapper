[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / readEncryptedHistory

# messages.readEncryptedHistory

Marks message history within a secret chat as read

```tl
messages.readEncryptedHistory#7f4b690a peer:InputEncryptedChat max_date:int = Bool;
```

* ID : `#7f4b690a`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.readEncryptedHistory/](https://tl.liveproto.dev/method/messages.readEncryptedHistory/)
* Telegram docs : [core.telegram.org/method/messages.readEncryptedHistory](https://core.telegram.org/method/messages.readEncryptedHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputEncryptedChat`](../../type/InputEncryptedChat/README.md) | Required | Secret chat ID |
| `max_date` | `int` | Required | Maximum date value for received messages in history |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `MAX_DATE_INVALID` | The specified maximum date is invalid |
| 400 | `MSG_WAIT_FAILED` | A waiting call returned an error |

## Related

[`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.readSavedHistory`](../../method/messages.readSavedHistory/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.sendEncrypted`](../../method/messages.sendEncrypted/README.md) , [`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
