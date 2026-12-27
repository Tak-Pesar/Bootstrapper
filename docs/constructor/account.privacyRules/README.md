[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / privacyRules

# account.privacyRules

Privacy rules

```tl
account.privacyRules#50a04e45 rules:Vector<PrivacyRule> chats:Vector<Chat> users:Vector<User> = account.PrivacyRules;
```

* ID : `#50a04e45`
* Schema : API , Layer 233
* Added : [Layer 19](../../layer/19/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.privacyRules/](https://tl.liveproto.dev/constructor/account.privacyRules/)
* Telegram docs : [core.telegram.org/constructor/account.privacyRules](https://core.telegram.org/constructor/account.privacyRules)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `rules` | `Vector<`[`PrivacyRule`](../../type/PrivacyRule/README.md)`>` | Required | Privacy rules |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats to which the rules apply |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users to which the rules apply |

## Type

[`account.PrivacyRules`](../../type/account.PrivacyRules/README.md)

## Layer history

* [Layer 100](../../layer/100/README.md) : Changed
* [Layer 19](../../layer/19/README.md) : Added
