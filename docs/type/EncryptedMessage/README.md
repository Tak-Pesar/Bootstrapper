[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / EncryptedMessage

# EncryptedMessage

Object contains encrypted message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/EncryptedMessage/](https://tl.liveproto.dev/type/EncryptedMessage/)
* Telegram docs : [core.telegram.org/type/EncryptedMessage](https://core.telegram.org/type/EncryptedMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`encryptedMessage`](../../constructor/encryptedMessage/README.md) | `#ed18c118` | Encrypted message |
| [`encryptedMessageService`](../../constructor/encryptedMessageService/README.md) | `#23734b06` | Encrypted service message |

## Signature

```tl
encryptedMessage#ed18c118 random_id:long chat_id:int date:int bytes:bytes file:EncryptedFile = EncryptedMessage;
encryptedMessageService#23734b06 random_id:long chat_id:int date:int bytes:bytes = EncryptedMessage;
```

## Used by

### Contained in 3

[`updateNewEncryptedMessage`](../../constructor/updateNewEncryptedMessage/README.md) , [`updates.difference`](../../constructor/updates.difference/README.md) , [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
