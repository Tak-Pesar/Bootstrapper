[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / setReactionsNotifySettings

# account.setReactionsNotifySettings

Change the reaction notification settings

```tl
account.setReactionsNotifySettings#316ce548 settings:ReactionsNotifySettings = ReactionsNotifySettings;
```

* ID : `#316ce548`
* Schema : API , Layer 233
* Added : [Layer 178](../../layer/178/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.setReactionsNotifySettings/](https://tl.liveproto.dev/method/account.setReactionsNotifySettings/)
* Telegram docs : [core.telegram.org/method/account.setReactionsNotifySettings](https://core.telegram.org/method/account.setReactionsNotifySettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `settings` | [`ReactionsNotifySettings`](../../type/ReactionsNotifySettings/README.md) | Required | New reaction notification settings |

## Result

[`ReactionsNotifySettings`](../../type/ReactionsNotifySettings/README.md)

Constructors that can be returned : [`reactionsNotifySettings`](../../constructor/reactionsNotifySettings/README.md)

## Related

[`account.getReactionsNotifySettings`](../../method/account.getReactionsNotifySettings/README.md) , [`account.getNotifySettings`](../../method/account.getNotifySettings/README.md) , [`account.resetNotifySettings`](../../method/account.resetNotifySettings/README.md) , [`account.updateNotifySettings`](../../method/account.updateNotifySettings/README.md) , [`account.setContentSettings`](../../method/account.setContentSettings/README.md) , [`account.setGlobalPrivacySettings`](../../method/account.setGlobalPrivacySettings/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.getContentSettings`](../../method/account.getContentSettings/README.md)

## Layer history

* [Layer 178](../../layer/178/README.md) : Added
