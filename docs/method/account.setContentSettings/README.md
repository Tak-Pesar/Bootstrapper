[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / setContentSettings

# account.setContentSettings

Set sensitive content settings (for viewing or hiding NSFW content)

```tl
account.setContentSettings#b574b16b flags:# sensitive_enabled:flags.0?true = Bool;
```

* ID : `#b574b16b`
* Schema : API , Layer 233
* Added : [Layer 107](../../layer/107/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.setContentSettings/](https://tl.liveproto.dev/method/account.setContentSettings/)
* Telegram docs : [core.telegram.org/method/account.setContentSettings](https://core.telegram.org/method/account.setContentSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `sensitive_enabled` | `true` | Flag `flags.0` | Enable NSFW content |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `SENSITIVE_CHANGE_FORBIDDEN` | You can't change your sensitive content settings |

## Related

[`account.getContentSettings`](../../method/account.getContentSettings/README.md) , [`account.setGlobalPrivacySettings`](../../method/account.setGlobalPrivacySettings/README.md) , [`account.setReactionsNotifySettings`](../../method/account.setReactionsNotifySettings/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.getNotifySettings`](../../method/account.getNotifySettings/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.resetNotifySettings`](../../method/account.resetNotifySettings/README.md) , [`account.updateNotifySettings`](../../method/account.updateNotifySettings/README.md)

## Layer history

* [Layer 107](../../layer/107/README.md) : Added
