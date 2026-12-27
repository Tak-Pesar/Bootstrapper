[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / setPrivacy

# account.setPrivacy

Change privacy settings of current account

```tl
account.setPrivacy#c9f81ce8 key:InputPrivacyKey rules:Vector<InputPrivacyRule> = account.PrivacyRules;
```

* ID : `#c9f81ce8`
* Schema : API , Layer 233
* Added : [Layer 19](../../layer/19/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.setPrivacy/](https://tl.liveproto.dev/method/account.setPrivacy/)
* Telegram docs : [core.telegram.org/method/account.setPrivacy](https://core.telegram.org/method/account.setPrivacy)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `key` | [`InputPrivacyKey`](../../type/InputPrivacyKey/README.md) | Required | New privacy rule |
| `rules` | `Vector<`[`InputPrivacyRule`](../../type/InputPrivacyRule/README.md)`>` | Required | Peers to which the privacy rule will apply |

## Result

[`account.PrivacyRules`](../../type/account.PrivacyRules/README.md)

Constructors that can be returned : [`account.privacyRules`](../../constructor/account.privacyRules/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PRIVACY_KEY_INVALID` | The privacy key is invalid |
| 400 | `PRIVACY_TOO_LONG` | Too many privacy rules were specified, the current limit is 1000 |
| 400 | `PRIVACY_VALUE_INVALID` | The specified privacy rule combination is invalid |

## Related

[`account.setGlobalPrivacySettings`](../../method/account.setGlobalPrivacySettings/README.md) , [`account.getPrivacy`](../../method/account.getPrivacy/README.md) , [`account.getGlobalPrivacySettings`](../../method/account.getGlobalPrivacySettings/README.md)

## Layer history

* [Layer 19](../../layer/19/README.md) : Added
