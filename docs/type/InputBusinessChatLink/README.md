[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputBusinessChatLink

# InputBusinessChatLink

Contains info about a business chat deep link to be created by the current account

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputBusinessChatLink/](https://tl.liveproto.dev/type/InputBusinessChatLink/)
* Telegram docs : [core.telegram.org/type/InputBusinessChatLink](https://core.telegram.org/type/InputBusinessChatLink)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputBusinessChatLink`](../../constructor/inputBusinessChatLink/README.md) | `#11679fa7` | Contains info about a business chat deep link to be created by the current account |

## Signature

```tl
inputBusinessChatLink#11679fa7 flags:# message:string entities:flags.0?Vector<MessageEntity> title:flags.1?string = InputBusinessChatLink;
```

## Used by

### Accepted by 2

[`account.createBusinessChatLink`](../../method/account.createBusinessChatLink/README.md) , [`account.editBusinessChatLink`](../../method/account.editBusinessChatLink/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
