[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / sentEncryptedFile

# messages.sentEncryptedFile

Message with a file enclosure sent to a protected chat

```tl
messages.sentEncryptedFile#9493ff32 date:int file:EncryptedFile = messages.SentEncryptedMessage;
```

* ID : `#9493ff32`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.sentEncryptedFile/](https://tl.liveproto.dev/constructor/messages.sentEncryptedFile/)
* Telegram docs : [core.telegram.org/constructor/messages.sentEncryptedFile](https://core.telegram.org/constructor/messages.sentEncryptedFile)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `date` | `int` | Required | Sending date |
| `file` | [`EncryptedFile`](../../type/EncryptedFile/README.md) | Required | Attached file |

## Type

[`messages.SentEncryptedMessage`](../../type/messages.SentEncryptedMessage/README.md)

Other constructors of this type : [`messages.sentEncryptedMessage`](../../constructor/messages.sentEncryptedMessage/README.md)

## Related

[`messages.sentEncryptedMessage`](../../constructor/messages.sentEncryptedMessage/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
