[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / encryptedMessage

# encryptedMessage

Encrypted message

```tl
encryptedMessage#ed18c118 random_id:long chat_id:int date:int bytes:bytes file:EncryptedFile = EncryptedMessage;
```

* ID : `#ed18c118`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/encryptedMessage/](https://tl.liveproto.dev/constructor/encryptedMessage/)
* Telegram docs : [core.telegram.org/constructor/encryptedMessage](https://core.telegram.org/constructor/encryptedMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `random_id` | `long` | Required | Random message ID, assigned by the author of message. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `chat_id` | `int` | Required | ID of encrypted chat |
| `date` | `int` | Required | Date of sending |
| `bytes` | `bytes` | Required | TL-serialization of DecryptedMessage type, encrypted with the key created at chat initialization |
| `file` | [`EncryptedFile`](../../type/EncryptedFile/README.md) | Required | Attached encrypted file |

## Type

[`EncryptedMessage`](../../type/EncryptedMessage/README.md)

Other constructors of this type : [`encryptedMessageService`](../../constructor/encryptedMessageService/README.md)

## Related

[`encryptedMessageService`](../../constructor/encryptedMessageService/README.md) , [`updateEncryptedMessagesRead`](../../constructor/updateEncryptedMessagesRead/README.md) , [`updateNewEncryptedMessage`](../../constructor/updateNewEncryptedMessage/README.md) , [`updateGroupCallEncryptedMessage`](../../constructor/updateGroupCallEncryptedMessage/README.md) , [`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedFile`](../../constructor/encryptedFile/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
