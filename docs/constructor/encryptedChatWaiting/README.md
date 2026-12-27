[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / encryptedChatWaiting

# encryptedChatWaiting

Chat waiting for approval of second participant

```tl
encryptedChatWaiting#66b25953 id:int access_hash:long date:int admin_id:long participant_id:long = EncryptedChat;
```

* ID : `#66b25953`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/encryptedChatWaiting/](https://tl.liveproto.dev/constructor/encryptedChatWaiting/)
* Telegram docs : [core.telegram.org/constructor/encryptedChatWaiting](https://core.telegram.org/constructor/encryptedChatWaiting)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `int` | Required | Chat ID |
| `access_hash` | `long` | Required | Checking sum depending on user ID |
| `date` | `int` | Required | Date of chat creation |
| `admin_id` | `long` | Required | Chat creator ID |
| `participant_id` | `long` | Required | ID of second chat participant |

## Type

[`EncryptedChat`](../../type/EncryptedChat/README.md)

Other constructors of this type : [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedChatDiscarded`](../../constructor/encryptedChatDiscarded/README.md)

## Related

[`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedChatDiscarded`](../../constructor/encryptedChatDiscarded/README.md) , [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`inputEncryptedChat`](../../constructor/inputEncryptedChat/README.md) , [`updateEncryptedChatTyping`](../../constructor/updateEncryptedChatTyping/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
