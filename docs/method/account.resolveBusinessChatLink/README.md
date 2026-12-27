[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / resolveBusinessChatLink

# account.resolveBusinessChatLink

Resolve a business chat deep link

```tl
account.resolveBusinessChatLink#5492e5ee slug:string = account.ResolvedBusinessChatLinks;
```

* ID : `#5492e5ee`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.resolveBusinessChatLink/](https://tl.liveproto.dev/method/account.resolveBusinessChatLink/)
* Telegram docs : [core.telegram.org/method/account.resolveBusinessChatLink](https://core.telegram.org/method/account.resolveBusinessChatLink)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `slug` | `string` | Required | Slug of the link, obtained as specified here |

## Result

[`account.ResolvedBusinessChatLinks`](../../type/account.ResolvedBusinessChatLinks/README.md)

Constructors that can be returned : [`account.resolvedBusinessChatLinks`](../../constructor/account.resolvedBusinessChatLinks/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHATLINK_SLUG_EMPTY` | The specified slug is empty |
| 400 | `CHATLINK_SLUG_EXPIRED` | The specified business chat link has expired |

## Related

[`account.createBusinessChatLink`](../../method/account.createBusinessChatLink/README.md) , [`account.deleteBusinessChatLink`](../../method/account.deleteBusinessChatLink/README.md) , [`account.editBusinessChatLink`](../../method/account.editBusinessChatLink/README.md) , [`account.getBusinessChatLinks`](../../method/account.getBusinessChatLinks/README.md) , [`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.updateBusinessIntro`](../../method/account.updateBusinessIntro/README.md) , [`account.updateBusinessLocation`](../../method/account.updateBusinessLocation/README.md) , [`account.getBotBusinessConnection`](../../method/account.getBotBusinessConnection/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
