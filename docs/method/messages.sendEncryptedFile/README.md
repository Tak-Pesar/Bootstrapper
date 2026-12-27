[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendEncryptedFile

# messages.sendEncryptedFile

Sends a message with a file attachment to a secret chat

```tl
messages.sendEncryptedFile#5559481d flags:# silent:flags.0?true peer:InputEncryptedChat random_id:long data:bytes file:InputEncryptedFile = messages.SentEncryptedMessage;
```

* ID : `#5559481d`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendEncryptedFile/](https://tl.liveproto.dev/method/messages.sendEncryptedFile/)
* Telegram docs : [core.telegram.org/method/messages.sendEncryptedFile](https://core.telegram.org/method/messages.sendEncryptedFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `silent` | `true` | Flag `flags.0` | Whether to send the file without triggering a notification |
| `peer` | [`InputEncryptedChat`](../../type/InputEncryptedChat/README.md) | Required | Secret chat ID |
| `random_id` | `long` | Required | Unique client message ID necessary to prevent message resending. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `data` | `bytes` | Required | TL-serialization of DecryptedMessage type, encrypted with a key generated during chat initialization |
| `file` | [`InputEncryptedFile`](../../type/InputEncryptedFile/README.md) | Required | File attachment for the secret chat |

## Result

[`messages.SentEncryptedMessage`](../../type/messages.SentEncryptedMessage/README.md)

Constructors that can be returned : [`messages.sentEncryptedMessage`](../../constructor/messages.sentEncryptedMessage/README.md) , [`messages.sentEncryptedFile`](../../constructor/messages.sentEncryptedFile/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `DATA_TOO_LONG` | Data too long |
| 400 | `ENCRYPTION_DECLINED` | The secret chat was declined |
| 400 | `FILE_EMTPY` | An empty file was provided |
| 400 | `MD5_CHECKSUM_INVALID` | The MD5 checksums do not match |
| 400 | `MSG_WAIT_FAILED` | A waiting call returned an error |

## Related

[`messages.uploadEncryptedFile`](../../method/messages.uploadEncryptedFile/README.md) , [`messages.sendEncrypted`](../../method/messages.sendEncrypted/README.md) , [`messages.sendEncryptedService`](../../method/messages.sendEncryptedService/README.md) , [`messages.readEncryptedHistory`](../../method/messages.readEncryptedHistory/README.md) , [`messages.reportEncryptedSpam`](../../method/messages.reportEncryptedSpam/README.md) , [`messages.setEncryptedTyping`](../../method/messages.setEncryptedTyping/README.md) , [`messages.transcribeAudioFile`](../../method/messages.transcribeAudioFile/README.md)

## Layer history

* [Layer 118](../../layer/118/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
