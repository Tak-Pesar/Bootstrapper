[Overview](../../README.md) / [Constructors](../../constructors.md) / [secret](../../constructors.md#secret) / decryptedMessageService

# secret.decryptedMessageService

```tl
secret.decryptedMessageService#73164160 random_id:long action:DecryptedMessageAction = secret.DecryptedMessage;
```

* ID : `#73164160`
* Schema : Secret chats , Layer 17
* LiveProto TL : [tl.liveproto.dev/constructor/secret.decryptedMessageService/](https://tl.liveproto.dev/constructor/secret.decryptedMessageService/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `random_id` | `long` | Required |  |
| `action` | [`DecryptedMessageAction`](../../type/secret.DecryptedMessageAction/README.md) | Required |  |

## Type

[`secret.DecryptedMessage`](../../type/secret.DecryptedMessage/README.md)

Other constructors of this type : [`secret.decryptedMessage`](../../constructor/secret.decryptedMessage/README.md)

## Earlier versions

| Layer | Signature |
| --- | --- |
| 8 | `secret.decryptedMessageService#aa48327d random_id:long random_bytes:bytes action:DecryptedMessageAction = secret.DecryptedMessage;` |

## Related

[`secret.decryptedMessage`](../../constructor/secret.decryptedMessage/README.md) , [`secret.decryptedMessageLayer`](../../constructor/secret.decryptedMessageLayer/README.md) , [`secret.decryptedMessageActionNoop`](../../constructor/secret.decryptedMessageActionNoop/README.md) , [`secret.decryptedMessageActionResend`](../../constructor/secret.decryptedMessageActionResend/README.md) , [`secret.decryptedMessageActionTyping`](../../constructor/secret.decryptedMessageActionTyping/README.md) , [`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) , [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) , [`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md)
