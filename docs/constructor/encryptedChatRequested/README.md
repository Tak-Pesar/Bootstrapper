[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / encryptedChatRequested

# encryptedChatRequested

Request to create an encrypted chat

```tl
encryptedChatRequested#48f1d94c flags:# folder_id:flags.0?int id:int access_hash:long date:int admin_id:long participant_id:long g_a:bytes = EncryptedChat;
```

* ID : `#48f1d94c`
* Schema : API , Layer 233
* Added : [Layer 8](../../layer/8/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/encryptedChatRequested/](https://tl.liveproto.dev/constructor/encryptedChatRequested/)
* Telegram docs : [core.telegram.org/constructor/encryptedChatRequested](https://core.telegram.org/constructor/encryptedChatRequested)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `folder_id` | `int` | Optional `flags.0` | Peer folder ID, for more info click here |
| `id` | `int` | Required | Chat ID |
| `access_hash` | `long` | Required | Check sum depending on user ID |
| `date` | `int` | Required | Chat creation date |
| `admin_id` | `long` | Required | Chat creator ID |
| `participant_id` | `long` | Required | ID of second chat participant |
| `g_a` | `bytes` | Required | A = g ^ a mod p, see Wikipedia |

## Type

[`EncryptedChat`](../../type/EncryptedChat/README.md)

Other constructors of this type : [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) , [`encryptedChatWaiting`](../../constructor/encryptedChatWaiting/README.md) , [`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedChatDiscarded`](../../constructor/encryptedChatDiscarded/README.md)

## Related

[`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedChatDiscarded`](../../constructor/encryptedChatDiscarded/README.md) , [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) , [`encryptedChatWaiting`](../../constructor/encryptedChatWaiting/README.md) , [`inputEncryptedChat`](../../constructor/inputEncryptedChat/README.md) , [`requestedPeerChat`](../../constructor/requestedPeerChat/README.md) , [`updateEncryptedChatTyping`](../../constructor/updateEncryptedChatTyping/README.md) , [`chat`](../../constructor/chat/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 116](../../layer/116/README.md) : Changed
* [Layer 11](../../layer/11/README.md) : Changed
* [Layer 8](../../layer/8/README.md) : Added
