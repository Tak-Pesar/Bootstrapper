[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / deleteBusinessChatLink

# account.deleteBusinessChatLink

Delete a business chat deep link

```tl
account.deleteBusinessChatLink#60073674 slug:string = Bool;
```

* ID : `#60073674`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.deleteBusinessChatLink/](https://tl.liveproto.dev/method/account.deleteBusinessChatLink/)
* Telegram docs : [core.telegram.org/method/account.deleteBusinessChatLink](https://core.telegram.org/method/account.deleteBusinessChatLink)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `slug` | `string` | Required | Slug of the link, obtained as specified here |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHATLINK_SLUG_EMPTY` | The specified slug is empty |
| 400 | `CHATLINK_SLUG_EXPIRED` | The specified business chat link has expired |

## Related

[`account.createBusinessChatLink`](../../method/account.createBusinessChatLink/README.md) , [`account.editBusinessChatLink`](../../method/account.editBusinessChatLink/README.md) , [`account.getBusinessChatLinks`](../../method/account.getBusinessChatLinks/README.md) , [`account.resolveBusinessChatLink`](../../method/account.resolveBusinessChatLink/README.md) , [`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.updateBusinessIntro`](../../method/account.updateBusinessIntro/README.md) , [`account.updateBusinessLocation`](../../method/account.updateBusinessLocation/README.md) , [`account.getBotBusinessConnection`](../../method/account.getBotBusinessConnection/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
