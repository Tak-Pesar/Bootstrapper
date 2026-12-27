[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / businessChatLinks

# account.businessChatLinks

Contains info about business chat deep links created by the current account

```tl
account.businessChatLinks#ec43a2d1 links:Vector<BusinessChatLink> chats:Vector<Chat> users:Vector<User> = account.BusinessChatLinks;
```

* ID : `#ec43a2d1`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.businessChatLinks/](https://tl.liveproto.dev/constructor/account.businessChatLinks/)
* Telegram docs : [core.telegram.org/constructor/account.businessChatLinks](https://core.telegram.org/constructor/account.businessChatLinks)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `links` | `Vector<`[`BusinessChatLink`](../../type/BusinessChatLink/README.md)`>` | Required | Links |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`account.BusinessChatLinks`](../../type/account.BusinessChatLinks/README.md)

## Related

[`account.resolvedBusinessChatLinks`](../../constructor/account.resolvedBusinessChatLinks/README.md) , [`account.chatThemes`](../../constructor/account.chatThemes/README.md) , [`account.chatThemesNotModified`](../../constructor/account.chatThemesNotModified/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
