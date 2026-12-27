[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / BusinessChatLinks

# account.BusinessChatLinks

Contains info about business chat deep links created by the current account

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.BusinessChatLinks/](https://tl.liveproto.dev/type/account.BusinessChatLinks/)
* Telegram docs : [core.telegram.org/type/account.BusinessChatLinks](https://core.telegram.org/type/account.BusinessChatLinks)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.businessChatLinks`](../../constructor/account.businessChatLinks/README.md) | `#ec43a2d1` | Contains info about business chat deep links created by the current account |

## Signature

```tl
account.businessChatLinks#ec43a2d1 links:Vector<BusinessChatLink> chats:Vector<Chat> users:Vector<User> = account.BusinessChatLinks;
```

## Used by

### Returned by 1

[`account.getBusinessChatLinks`](../../method/account.getBusinessChatLinks/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
