[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / encryptedMessageService

# encryptedMessageService

Encrypted service message

```tl
encryptedMessageService#23734b06 random_id:long chat_id:int date:int bytes:bytes = EncryptedMessage;
```

* ID : `#23734b06`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/encryptedMessageService/](https://tl.liveproto.dev/constructor/encryptedMessageService/)
* Telegram docs : [core.telegram.org/constructor/encryptedMessageService](https://core.telegram.org/constructor/encryptedMessageService)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `random_id` | `long` | Required | Random message ID, assigned by the author of message. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `chat_id` | `int` | Required | ID of encrypted chat |
| `date` | `int` | Required | Date of sending |
| `bytes` | `bytes` | Required | TL-serialization of the DecryptedMessage type, encrypted with the key created at chat initialization |

## Type

[`EncryptedMessage`](../../type/EncryptedMessage/README.md)

Other constructors of this type : [`encryptedMessage`](../../constructor/encryptedMessage/README.md)

## Related

[`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`messageService`](../../constructor/messageService/README.md) , [`updateEncryptedMessagesRead`](../../constructor/updateEncryptedMessagesRead/README.md) , [`updateNewEncryptedMessage`](../../constructor/updateNewEncryptedMessage/README.md) , [`updateGroupCallEncryptedMessage`](../../constructor/updateGroupCallEncryptedMessage/README.md) , [`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedChat`](../../constructor/encryptedChat/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
