[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / PrivacyRules

# account.PrivacyRules

Privacy rules

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.PrivacyRules/](https://tl.liveproto.dev/type/account.PrivacyRules/)
* Telegram docs : [core.telegram.org/type/account.PrivacyRules](https://core.telegram.org/type/account.PrivacyRules)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.privacyRules`](../../constructor/account.privacyRules/README.md) | `#50a04e45` | Privacy rules |

## Signature

```tl
account.privacyRules#50a04e45 rules:Vector<PrivacyRule> chats:Vector<Chat> users:Vector<User> = account.PrivacyRules;
```

## Used by

### Returned by 2

[`account.getPrivacy`](../../method/account.getPrivacy/README.md) , [`account.setPrivacy`](../../method/account.setPrivacy/README.md)

## Layer history

* [Layer 19](../../layer/19/README.md) : Added
