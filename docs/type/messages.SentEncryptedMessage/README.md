[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / SentEncryptedMessage

# messages.SentEncryptedMessage

Contains info on message sent to an encrypted chat

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.SentEncryptedMessage/](https://tl.liveproto.dev/type/messages.SentEncryptedMessage/)
* Telegram docs : [core.telegram.org/type/messages.SentEncryptedMessage](https://core.telegram.org/type/messages.SentEncryptedMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.sentEncryptedMessage`](../../constructor/messages.sentEncryptedMessage/README.md) | `#560f8935` | Message without file attachments sent to an encrypted file |
| [`messages.sentEncryptedFile`](../../constructor/messages.sentEncryptedFile/README.md) | `#9493ff32` | Message with a file enclosure sent to a protected chat |

## Signature

```tl
messages.sentEncryptedMessage#560f8935 date:int = messages.SentEncryptedMessage;
messages.sentEncryptedFile#9493ff32 date:int file:EncryptedFile = messages.SentEncryptedMessage;
```

## Used by

### Returned by 3

[`messages.sendEncrypted`](../../method/messages.sendEncrypted/README.md) , [`messages.sendEncryptedFile`](../../method/messages.sendEncryptedFile/README.md) , [`messages.sendEncryptedService`](../../method/messages.sendEncryptedService/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
