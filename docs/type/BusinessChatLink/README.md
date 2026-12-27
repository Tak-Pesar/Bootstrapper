[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BusinessChatLink

# BusinessChatLink

Contains info about a business chat deep link created by the current account

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BusinessChatLink/](https://tl.liveproto.dev/type/BusinessChatLink/)
* Telegram docs : [core.telegram.org/type/BusinessChatLink](https://core.telegram.org/type/BusinessChatLink)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`businessChatLink`](../../constructor/businessChatLink/README.md) | `#b4ae666f` | Contains info about a business chat deep link created by the current account |

## Signature

```tl
businessChatLink#b4ae666f flags:# link:string message:string entities:flags.0?Vector<MessageEntity> title:flags.1?string views:int = BusinessChatLink;
```

## Used by

### Returned by 2

[`account.createBusinessChatLink`](../../method/account.createBusinessChatLink/README.md) , [`account.editBusinessChatLink`](../../method/account.editBusinessChatLink/README.md)

### Contained in 1

[`account.businessChatLinks`](../../constructor/account.businessChatLinks/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
