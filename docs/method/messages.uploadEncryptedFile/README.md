[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / uploadEncryptedFile

# messages.uploadEncryptedFile

Upload encrypted file and associate it to a secret chat (without actually sending it to the chat)

```tl
messages.uploadEncryptedFile#5057c497 peer:InputEncryptedChat file:InputEncryptedFile = EncryptedFile;
```

* ID : `#5057c497`
* Schema : API , Layer 233
* Added : [Layer 73](../../layer/73/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.uploadEncryptedFile/](https://tl.liveproto.dev/method/messages.uploadEncryptedFile/)
* Telegram docs : [core.telegram.org/method/messages.uploadEncryptedFile](https://core.telegram.org/method/messages.uploadEncryptedFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputEncryptedChat`](../../type/InputEncryptedChat/README.md) | Required | The secret chat to associate the file to |
| `file` | [`InputEncryptedFile`](../../type/InputEncryptedFile/README.md) | Required | The file |

## Result

[`EncryptedFile`](../../type/EncryptedFile/README.md)

Constructors that can be returned : [`encryptedFileEmpty`](../../constructor/encryptedFileEmpty/README.md) , [`encryptedFile`](../../constructor/encryptedFile/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |

## Related

[`messages.sendEncryptedFile`](../../method/messages.sendEncryptedFile/README.md) , [`messages.sendEncrypted`](../../method/messages.sendEncrypted/README.md) , [`messages.readEncryptedHistory`](../../method/messages.readEncryptedHistory/README.md) , [`messages.reportEncryptedSpam`](../../method/messages.reportEncryptedSpam/README.md) , [`messages.sendEncryptedService`](../../method/messages.sendEncryptedService/README.md) , [`messages.setEncryptedTyping`](../../method/messages.setEncryptedTyping/README.md) , [`messages.transcribeAudioFile`](../../method/messages.transcribeAudioFile/README.md)

## Layer history

* [Layer 73](../../layer/73/README.md) : Added
