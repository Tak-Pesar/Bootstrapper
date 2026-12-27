[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / createBusinessChatLink

# account.createBusinessChatLink

Create a business chat deep link

```tl
account.createBusinessChatLink#8851e68e link:InputBusinessChatLink = BusinessChatLink;
```

* ID : `#8851e68e`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.createBusinessChatLink/](https://tl.liveproto.dev/method/account.createBusinessChatLink/)
* Telegram docs : [core.telegram.org/method/account.createBusinessChatLink](https://core.telegram.org/method/account.createBusinessChatLink)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `link` | [`InputBusinessChatLink`](../../type/InputBusinessChatLink/README.md) | Required | Info about the link to create |

## Result

[`BusinessChatLink`](../../type/BusinessChatLink/README.md)

Constructors that can be returned : [`businessChatLink`](../../constructor/businessChatLink/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHATLINKS_TOO_MUCH` | Too many business chat links were created, please delete some older links |
| 400 | `DOCUMENT_INVALID` | The specified document is invalid |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |

## Related

[`account.deleteBusinessChatLink`](../../method/account.deleteBusinessChatLink/README.md) , [`account.editBusinessChatLink`](../../method/account.editBusinessChatLink/README.md) , [`account.getBusinessChatLinks`](../../method/account.getBusinessChatLinks/README.md) , [`account.resolveBusinessChatLink`](../../method/account.resolveBusinessChatLink/README.md) , [`account.getChatThemes`](../../method/account.getChatThemes/README.md) , [`account.updateBusinessIntro`](../../method/account.updateBusinessIntro/README.md) , [`account.updateBusinessLocation`](../../method/account.updateBusinessLocation/README.md) , [`account.getBotBusinessConnection`](../../method/account.getBotBusinessConnection/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
