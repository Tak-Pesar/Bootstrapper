[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / acceptEncryption

# messages.acceptEncryption

Confirms creation of a secret chat

```tl
messages.acceptEncryption#3dbc0415 peer:InputEncryptedChat g_b:bytes key_fingerprint:long = EncryptedChat;
```

* ID : `#3dbc0415`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.acceptEncryption/](https://tl.liveproto.dev/method/messages.acceptEncryption/)
* Telegram docs : [core.telegram.org/method/messages.acceptEncryption](https://core.telegram.org/method/messages.acceptEncryption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputEncryptedChat`](../../type/InputEncryptedChat/README.md) | Required | Secret chat ID |
| `g_b` | `bytes` | Required | B = g ^ b mod p, see Wikipedia |
| `key_fingerprint` | `long` | Required | 64-bit fingerprint of the received key |

## Result

[`EncryptedChat`](../../type/EncryptedChat/README.md)

Constructors that can be returned : [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) , [`encryptedChatWaiting`](../../constructor/encryptedChatWaiting/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedChatDiscarded`](../../constructor/encryptedChatDiscarded/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `ENCRYPTION_ALREADY_ACCEPTED` | Secret chat already accepted |
| 400 | `ENCRYPTION_ALREADY_DECLINED` | The secret chat was already declined |

## Related

[`messages.discardEncryption`](../../method/messages.discardEncryption/README.md) , [`messages.requestEncryption`](../../method/messages.requestEncryption/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
