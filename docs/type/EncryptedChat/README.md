[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / EncryptedChat

# EncryptedChat

Object contains info on an encrypted chat

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/EncryptedChat/](https://tl.liveproto.dev/type/EncryptedChat/)
* Telegram docs : [core.telegram.org/type/EncryptedChat](https://core.telegram.org/type/EncryptedChat)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) | `#ab7ec0a0` | Empty constructor |
| [`encryptedChatWaiting`](../../constructor/encryptedChatWaiting/README.md) | `#66b25953` | Chat waiting for approval of second participant |
| [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) | `#48f1d94c` | Request to create an encrypted chat |
| [`encryptedChat`](../../constructor/encryptedChat/README.md) | `#61f0d4c7` | Encrypted chat |
| [`encryptedChatDiscarded`](../../constructor/encryptedChatDiscarded/README.md) | `#1e1c7c45` | Discarded or deleted chat |

## Signature

```tl
encryptedChatEmpty#ab7ec0a0 id:int = EncryptedChat;
encryptedChatWaiting#66b25953 id:int access_hash:long date:int admin_id:long participant_id:long = EncryptedChat;
encryptedChatRequested#48f1d94c flags:# folder_id:flags.0?int id:int access_hash:long date:int admin_id:long participant_id:long g_a:bytes = EncryptedChat;
encryptedChat#61f0d4c7 id:int access_hash:long date:int admin_id:long participant_id:long g_a_or_b:bytes key_fingerprint:long = EncryptedChat;
encryptedChatDiscarded#1e1c7c45 flags:# history_deleted:flags.0?true id:int = EncryptedChat;
```

## Used by

### Returned by 2

[`messages.acceptEncryption`](../../method/messages.acceptEncryption/README.md) , [`messages.requestEncryption`](../../method/messages.requestEncryption/README.md)

### Contained in 1

[`updateEncryption`](../../constructor/updateEncryption/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
