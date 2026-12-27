[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getPrivacy

# account.getPrivacy

Get privacy settings of current account

```tl
account.getPrivacy#dadbc950 key:InputPrivacyKey = account.PrivacyRules;
```

* ID : `#dadbc950`
* Schema : API , Layer 233
* Added : [Layer 19](../../layer/19/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getPrivacy/](https://tl.liveproto.dev/method/account.getPrivacy/)
* Telegram docs : [core.telegram.org/method/account.getPrivacy](https://core.telegram.org/method/account.getPrivacy)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `key` | [`InputPrivacyKey`](../../type/InputPrivacyKey/README.md) | Required | Peer category whose privacy settings should be fetched |

## Result

[`account.PrivacyRules`](../../type/account.PrivacyRules/README.md)

Constructors that can be returned : [`account.privacyRules`](../../constructor/account.privacyRules/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PRIVACY_KEY_INVALID` | The privacy key is invalid |

## Related

[`account.getGlobalPrivacySettings`](../../method/account.getGlobalPrivacySettings/README.md) , [`account.setPrivacy`](../../method/account.setPrivacy/README.md) , [`account.setGlobalPrivacySettings`](../../method/account.setGlobalPrivacySettings/README.md)

## Layer history

* [Layer 19](../../layer/19/README.md) : Added
