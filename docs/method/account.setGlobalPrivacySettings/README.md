[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / setGlobalPrivacySettings

# account.setGlobalPrivacySettings

Set global privacy settings

```tl
account.setGlobalPrivacySettings#1edaaac2 settings:GlobalPrivacySettings = GlobalPrivacySettings;
```

* ID : `#1edaaac2`
* Schema : API , Layer 233
* Added : [Layer 116](../../layer/116/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.setGlobalPrivacySettings/](https://tl.liveproto.dev/method/account.setGlobalPrivacySettings/)
* Telegram docs : [core.telegram.org/method/account.setGlobalPrivacySettings](https://core.telegram.org/method/account.setGlobalPrivacySettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `settings` | [`GlobalPrivacySettings`](../../type/GlobalPrivacySettings/README.md) | Required | Global privacy settings |

## Result

[`GlobalPrivacySettings`](../../type/GlobalPrivacySettings/README.md)

Constructors that can be returned : [`globalPrivacySettings`](../../constructor/globalPrivacySettings/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `AUTOARCHIVE_NOT_AVAILABLE` | The autoarchive setting is not available at this time: please check the value of the autoarchive\_setting\_available field in client config before calling this method |
| 403 | `BOT_ACCESS_FORBIDDEN` | The specified method can be used over a business connection for some operations, but the specified query attempted an operation that is not allowed over a business connection |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |

## Related

[`account.getGlobalPrivacySettings`](../../method/account.getGlobalPrivacySettings/README.md) , [`account.setPrivacy`](../../method/account.setPrivacy/README.md) , [`account.setContentSettings`](../../method/account.setContentSettings/README.md) , [`account.setReactionsNotifySettings`](../../method/account.setReactionsNotifySettings/README.md) , [`account.getPrivacy`](../../method/account.getPrivacy/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.getContentSettings`](../../method/account.getContentSettings/README.md) , [`account.getNotifySettings`](../../method/account.getNotifySettings/README.md)

## Layer history

* [Layer 116](../../layer/116/README.md) : Added
