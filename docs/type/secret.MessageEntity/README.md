[Overview](../../README.md) / [Types](../../types.md) / [secret](../../types.md#secret) / MessageEntity

# secret.MessageEntity

* Schema : Secret chats
* LiveProto TL : [tl.liveproto.dev/type/secret.MessageEntity/](https://tl.liveproto.dev/type/secret.MessageEntity/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secret.messageEntityUnknown`](../../constructor/secret.messageEntityUnknown/README.md) | `#bb92ba95` |  |
| [`secret.messageEntityMention`](../../constructor/secret.messageEntityMention/README.md) | `#fa04579d` |  |
| [`secret.messageEntityHashtag`](../../constructor/secret.messageEntityHashtag/README.md) | `#6f635b0d` |  |
| [`secret.messageEntityBotCommand`](../../constructor/secret.messageEntityBotCommand/README.md) | `#6cef8ac7` |  |
| [`secret.messageEntityUrl`](../../constructor/secret.messageEntityUrl/README.md) | `#6ed02538` |  |
| [`secret.messageEntityEmail`](../../constructor/secret.messageEntityEmail/README.md) | `#64e475c2` |  |
| [`secret.messageEntityBold`](../../constructor/secret.messageEntityBold/README.md) | `#bd610bc9` |  |
| [`secret.messageEntityItalic`](../../constructor/secret.messageEntityItalic/README.md) | `#826f8b60` |  |
| [`secret.messageEntityCode`](../../constructor/secret.messageEntityCode/README.md) | `#28a20571` |  |
| [`secret.messageEntityPre`](../../constructor/secret.messageEntityPre/README.md) | `#73924be0` |  |
| [`secret.messageEntityTextUrl`](../../constructor/secret.messageEntityTextUrl/README.md) | `#76a6d327` |  |
| [`secret.messageEntityUnderline`](../../constructor/secret.messageEntityUnderline/README.md) | `#9c4e7e8b` |  |
| [`secret.messageEntityStrike`](../../constructor/secret.messageEntityStrike/README.md) | `#bf0693d4` |  |
| [`secret.messageEntityBlockquote`](../../constructor/secret.messageEntityBlockquote/README.md) | `#020df5d0` |  |
| [`secret.messageEntitySpoiler`](../../constructor/secret.messageEntitySpoiler/README.md) | `#32ca960f` |  |
| [`secret.messageEntityCustomEmoji`](../../constructor/secret.messageEntityCustomEmoji/README.md) | `#c8cf05f8` |  |

## Signature

```tl
secret.messageEntityUnknown#bb92ba95 offset:int length:int = secret.MessageEntity;
secret.messageEntityMention#fa04579d offset:int length:int = secret.MessageEntity;
secret.messageEntityHashtag#6f635b0d offset:int length:int = secret.MessageEntity;
secret.messageEntityBotCommand#6cef8ac7 offset:int length:int = secret.MessageEntity;
secret.messageEntityUrl#6ed02538 offset:int length:int = secret.MessageEntity;
secret.messageEntityEmail#64e475c2 offset:int length:int = secret.MessageEntity;
secret.messageEntityBold#bd610bc9 offset:int length:int = secret.MessageEntity;
secret.messageEntityItalic#826f8b60 offset:int length:int = secret.MessageEntity;
secret.messageEntityCode#28a20571 offset:int length:int = secret.MessageEntity;
secret.messageEntityPre#73924be0 offset:int length:int language:string = secret.MessageEntity;
secret.messageEntityTextUrl#76a6d327 offset:int length:int url:string = secret.MessageEntity;
secret.messageEntityUnderline#9c4e7e8b offset:int length:int = secret.MessageEntity;
secret.messageEntityStrike#bf0693d4 offset:int length:int = secret.MessageEntity;
secret.messageEntityBlockquote#20df5d0 offset:int length:int = secret.MessageEntity;
secret.messageEntitySpoiler#32ca960f offset:int length:int = secret.MessageEntity;
secret.messageEntityCustomEmoji#c8cf05f8 offset:int length:int document_id:long = secret.MessageEntity;
```

## Used by

### Contained in 1

[`secret.decryptedMessage`](../../constructor/secret.decryptedMessage/README.md)
