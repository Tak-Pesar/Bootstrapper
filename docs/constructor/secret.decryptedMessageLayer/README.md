[Overview](../../README.md) / [Constructors](../../constructors.md) / [secret](../../constructors.md#secret) / decryptedMessageLayer

# secret.decryptedMessageLayer

```tl
secret.decryptedMessageLayer#1be31789 random_bytes:bytes layer:int in_seq_no:int out_seq_no:int message:DecryptedMessage = secret.DecryptedMessageLayer;
```

* ID : `#1be31789`
* Schema : Secret chats , Layer 17
* LiveProto TL : [tl.liveproto.dev/constructor/secret.decryptedMessageLayer/](https://tl.liveproto.dev/constructor/secret.decryptedMessageLayer/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `random_bytes` | `bytes` | Required |  |
| `layer` | `int` | Required |  |
| `in_seq_no` | `int` | Required |  |
| `out_seq_no` | `int` | Required |  |
| `message` | [`DecryptedMessage`](../../type/secret.DecryptedMessage/README.md) | Required |  |

## Type

[`secret.DecryptedMessageLayer`](../../type/secret.DecryptedMessageLayer/README.md)

## Related

[`secret.decryptedMessageActionNotifyLayer`](../../constructor/secret.decryptedMessageActionNotifyLayer/README.md) , [`secret.decryptedMessage`](../../constructor/secret.decryptedMessage/README.md) , [`secret.decryptedMessageService`](../../constructor/secret.decryptedMessageService/README.md) , [`secret.decryptedMessageActionNoop`](../../constructor/secret.decryptedMessageActionNoop/README.md) , [`secret.decryptedMessageActionResend`](../../constructor/secret.decryptedMessageActionResend/README.md) , [`secret.decryptedMessageActionTyping`](../../constructor/secret.decryptedMessageActionTyping/README.md) , [`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) , [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md)
