[Overview](../../README.md) / [Constructors](../../constructors.md) / [secret](../../constructors.md#secret) / decryptedMessage

# secret.decryptedMessage

```tl
secret.decryptedMessage#91cc4674 flags:# no_webpage:flags.1?true silent:flags.5?true random_id:long ttl:int message:string media:flags.9?DecryptedMessageMedia entities:flags.7?Vector<MessageEntity> via_bot_name:flags.11?string reply_to_random_id:flags.3?long grouped_id:flags.17?long = secret.DecryptedMessage;
```

* ID : `#91cc4674`
* Schema : Secret chats , Layer 73
* LiveProto TL : [tl.liveproto.dev/constructor/secret.decryptedMessage/](https://tl.liveproto.dev/constructor/secret.decryptedMessage/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `no_webpage` | `true` | Flag `flags.1` |  |
| `silent` | `true` | Flag `flags.5` |  |
| `random_id` | `long` | Required |  |
| `ttl` | `int` | Required |  |
| `message` | `string` | Required |  |
| `media` | [`DecryptedMessageMedia`](../../type/secret.DecryptedMessageMedia/README.md) | Optional `flags.9` |  |
| `entities` | `Vector<`[`MessageEntity`](../../type/secret.MessageEntity/README.md)`>` | Optional `flags.7` |  |
| `via_bot_name` | `string` | Optional `flags.11` |  |
| `reply_to_random_id` | `long` | Optional `flags.3` |  |
| `grouped_id` | `long` | Optional `flags.17` |  |

## Type

[`secret.DecryptedMessage`](../../type/secret.DecryptedMessage/README.md)

Other constructors of this type : [`secret.decryptedMessageService`](../../constructor/secret.decryptedMessageService/README.md)

## Earlier versions

| Layer | Signature |
| --- | --- |
| 45 | `secret.decryptedMessage#36b091de flags:# random_id:long ttl:int message:string media:flags.9?DecryptedMessageMedia entities:flags.7?Vector<MessageEntity> via_bot_name:flags.11?string reply_to_random_id:flags.3?long = secret.DecryptedMessage;` |
| 17 | `secret.decryptedMessage#204d3878 random_id:long ttl:int message:string media:DecryptedMessageMedia = secret.DecryptedMessage;` |
| 8 | `secret.decryptedMessage#1f814f1f random_id:long random_bytes:bytes message:string media:DecryptedMessageMedia = secret.DecryptedMessage;` |

## Related

[`secret.decryptedMessageLayer`](../../constructor/secret.decryptedMessageLayer/README.md) , [`secret.decryptedMessageService`](../../constructor/secret.decryptedMessageService/README.md) , [`secret.decryptedMessageActionNoop`](../../constructor/secret.decryptedMessageActionNoop/README.md) , [`secret.decryptedMessageActionResend`](../../constructor/secret.decryptedMessageActionResend/README.md) , [`secret.decryptedMessageActionTyping`](../../constructor/secret.decryptedMessageActionTyping/README.md) , [`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) , [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) , [`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md)
