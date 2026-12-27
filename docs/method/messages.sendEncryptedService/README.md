[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendEncryptedService

# messages.sendEncryptedService

Sends a service message to a secret chat

```tl
messages.sendEncryptedService#32d439a4 peer:InputEncryptedChat random_id:long data:bytes = messages.SentEncryptedMessage;
```

* ID : `#32d439a4`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendEncryptedService/](https://tl.liveproto.dev/method/messages.sendEncryptedService/)
* Telegram docs : [core.telegram.org/method/messages.sendEncryptedService](https://core.telegram.org/method/messages.sendEncryptedService)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputEncryptedChat`](../../type/InputEncryptedChat/README.md) | Required | Secret chat ID |
| `random_id` | `long` | Required | Unique client message ID required to prevent message resending. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `data` | `bytes` | Required | TL-serialization of DecryptedMessage type, encrypted with a key generated during chat initialization |

## Result

[`messages.SentEncryptedMessage`](../../type/messages.SentEncryptedMessage/README.md)

Constructors that can be returned : [`messages.sentEncryptedMessage`](../../constructor/messages.sentEncryptedMessage/README.md) , [`messages.sentEncryptedFile`](../../constructor/messages.sentEncryptedFile/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `DATA_INVALID` | Encrypted data invalid |
| 400 | `DATA_TOO_LONG` | Data too long |
| 400 | `ENCRYPTION_DECLINED` | The secret chat was declined |
| 400 | `ENCRYPTION_ID_INVALID` | The provided secret chat ID is invalid |
| 500 | `MSG_WAIT_FAILED` | A waiting call returned an error |
| 403 | `USER_DELETED` | You can't send this secret message because the other participant deleted their account |
| 403 | `USER_IS_BLOCKED` | You were blocked by this user |

## Related

[`messages.sendEncrypted`](../../method/messages.sendEncrypted/README.md) , [`messages.sendEncryptedFile`](../../method/messages.sendEncryptedFile/README.md) , [`messages.readEncryptedHistory`](../../method/messages.readEncryptedHistory/README.md) , [`messages.reportEncryptedSpam`](../../method/messages.reportEncryptedSpam/README.md) , [`messages.setEncryptedTyping`](../../method/messages.setEncryptedTyping/README.md) , [`messages.uploadEncryptedFile`](../../method/messages.uploadEncryptedFile/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
