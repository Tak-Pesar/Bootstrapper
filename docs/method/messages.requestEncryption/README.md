[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / requestEncryption

# messages.requestEncryption

Sends a request to start a secret chat to the user

```tl
messages.requestEncryption#f64daf43 user_id:InputUser random_id:int g_a:bytes = EncryptedChat;
```

* ID : `#f64daf43`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.requestEncryption/](https://tl.liveproto.dev/method/messages.requestEncryption/)
* Telegram docs : [core.telegram.org/method/messages.requestEncryption](https://core.telegram.org/method/messages.requestEncryption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | User ID |
| `random_id` | `int` | Required | Unique client request ID required to prevent resending. This also doubles as the chat ID. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `g_a` | `bytes` | Required | A = g ^ a mod p, see Wikipedia |

## Result

[`EncryptedChat`](../../type/EncryptedChat/README.md)

Constructors that can be returned : [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) , [`encryptedChatWaiting`](../../constructor/encryptedChatWaiting/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedChatDiscarded`](../../constructor/encryptedChatDiscarded/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `DH_G_A_INVALID` | g\_a invalid |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `RANDOM_ID_DUPLICATE` | You provided a random ID that was already used |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |
| 403 | `USER_IS_BLOCKED` | You were blocked by this user |

## Related

[`messages.acceptEncryption`](../../method/messages.acceptEncryption/README.md) , [`messages.discardEncryption`](../../method/messages.discardEncryption/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
