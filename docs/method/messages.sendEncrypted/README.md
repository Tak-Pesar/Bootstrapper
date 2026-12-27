[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendEncrypted

# messages.sendEncrypted

Sends a text message to a secret chat

```tl
messages.sendEncrypted#44fa7a15 flags:# silent:flags.0?true peer:InputEncryptedChat random_id:long data:bytes = messages.SentEncryptedMessage;
```

* ID : `#44fa7a15`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendEncrypted/](https://tl.liveproto.dev/method/messages.sendEncrypted/)
* Telegram docs : [core.telegram.org/method/messages.sendEncrypted](https://core.telegram.org/method/messages.sendEncrypted)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `silent` | `true` | Flag `flags.0` | Send encrypted message without a notification |
| `peer` | [`InputEncryptedChat`](../../type/InputEncryptedChat/README.md) | Required | Secret chat ID |
| `random_id` | `long` | Required | Unique client message ID, necessary to avoid message resending. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `data` | `bytes` | Required | TL-serialization of DecryptedMessage type, encrypted with a key that was created during chat initialization |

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
| 500 | `MSG_WAIT_FAILED` | A waiting call returned an error |
| 403 | `USER_IS_BLOCKED` | You were blocked by this user |

## Related

[`messages.sendEncryptedFile`](../../method/messages.sendEncryptedFile/README.md) , [`messages.sendEncryptedService`](../../method/messages.sendEncryptedService/README.md) , [`messages.readEncryptedHistory`](../../method/messages.readEncryptedHistory/README.md) , [`messages.reportEncryptedSpam`](../../method/messages.reportEncryptedSpam/README.md) , [`messages.setEncryptedTyping`](../../method/messages.setEncryptedTyping/README.md) , [`messages.uploadEncryptedFile`](../../method/messages.uploadEncryptedFile/README.md)

## Layer history

* [Layer 118](../../layer/118/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
