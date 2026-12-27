[Overview](../../README.md) / [Types](../../types.md) / [secret](../../types.md#secret) / DecryptedMessage

# secret.DecryptedMessage

* Schema : Secret chats
* LiveProto TL : [tl.liveproto.dev/type/secret.DecryptedMessage/](https://tl.liveproto.dev/type/secret.DecryptedMessage/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secret.decryptedMessage`](../../constructor/secret.decryptedMessage/README.md) | `#91cc4674` |  |
| [`secret.decryptedMessageService`](../../constructor/secret.decryptedMessageService/README.md) | `#73164160` |  |

## Signature

```tl
secret.decryptedMessage#91cc4674 flags:# no_webpage:flags.1?true silent:flags.5?true random_id:long ttl:int message:string media:flags.9?DecryptedMessageMedia entities:flags.7?Vector<MessageEntity> via_bot_name:flags.11?string reply_to_random_id:flags.3?long grouped_id:flags.17?long = secret.DecryptedMessage;
secret.decryptedMessageService#73164160 random_id:long action:DecryptedMessageAction = secret.DecryptedMessage;
```

## Used by

### Contained in 1

[`secret.decryptedMessageLayer`](../../constructor/secret.decryptedMessageLayer/README.md)
