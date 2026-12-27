[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / editBusinessChatLink

# account.editBusinessChatLink

Edit a created business chat deep link

```tl
account.editBusinessChatLink#8c3410af slug:string link:InputBusinessChatLink = BusinessChatLink;
```

* ID : `#8c3410af`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.editBusinessChatLink/](https://tl.liveproto.dev/method/account.editBusinessChatLink/)
* Telegram docs : [core.telegram.org/method/account.editBusinessChatLink](https://core.telegram.org/method/account.editBusinessChatLink)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `slug` | `string` | Required | Slug of the link, obtained as specified here |
| `link` | [`InputBusinessChatLink`](../../type/InputBusinessChatLink/README.md) | Required | New link information |

## Result

[`BusinessChatLink`](../../type/BusinessChatLink/README.md)

Constructors that can be returned : [`businessChatLink`](../../constructor/businessChatLink/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHATLINK_SLUG_EMPTY` | The specified slug is empty |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |

## Related

[`account.createBusinessChatLink`](../../method/account.createBusinessChatLink/README.md) , [`account.deleteBusinessChatLink`](../../method/account.deleteBusinessChatLink/README.md) , [`account.getBusinessChatLinks`](../../method/account.getBusinessChatLinks/README.md) , [`account.resolveBusinessChatLink`](../../method/account.resolveBusinessChatLink/README.md) , [`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.updateBusinessIntro`](../../method/account.updateBusinessIntro/README.md) , [`account.updateBusinessLocation`](../../method/account.updateBusinessLocation/README.md) , [`account.getBotBusinessConnection`](../../method/account.getBotBusinessConnection/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
