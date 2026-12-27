[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / encryptedChat

# encryptedChat

Encrypted chat

```tl
encryptedChat#61f0d4c7 id:int access_hash:long date:int admin_id:long participant_id:long g_a_or_b:bytes key_fingerprint:long = EncryptedChat;
```

* ID : `#61f0d4c7`
* Schema : API , Layer 233
* Added : [Layer 8](../../layer/8/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/encryptedChat/](https://tl.liveproto.dev/constructor/encryptedChat/)
* Telegram docs : [core.telegram.org/constructor/encryptedChat](https://core.telegram.org/constructor/encryptedChat)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `int` | Required | Chat ID |
| `access_hash` | `long` | Required | Check sum dependent on the user ID |
| `date` | `int` | Required | Date chat was created |
| `admin_id` | `long` | Required | Chat creator ID |
| `participant_id` | `long` | Required | ID of the second chat participant |
| `g_a_or_b` | `bytes` | Required | B = g ^ b mod p, if the currently authorized user is the chat's creator,or A = g ^ a mod p otherwiseSee Wikipedia for more info |
| `key_fingerprint` | `long` | Required | 64-bit fingerprint of received key |

## Type

[`EncryptedChat`](../../type/EncryptedChat/README.md)

Other constructors of this type : [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) , [`encryptedChatWaiting`](../../constructor/encryptedChatWaiting/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`encryptedChatDiscarded`](../../constructor/encryptedChatDiscarded/README.md)

## Related

[`encryptedChatDiscarded`](../../constructor/encryptedChatDiscarded/README.md) , [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`encryptedChatWaiting`](../../constructor/encryptedChatWaiting/README.md) , [`inputEncryptedChat`](../../constructor/inputEncryptedChat/README.md) , [`updateEncryptedChatTyping`](../../constructor/updateEncryptedChatTyping/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 11](../../layer/11/README.md) : Changed
* [Layer 8](../../layer/8/README.md) : Added
