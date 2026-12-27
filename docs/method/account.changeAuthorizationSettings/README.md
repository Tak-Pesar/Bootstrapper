[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / changeAuthorizationSettings

# account.changeAuthorizationSettings

Change settings related to a session

```tl
account.changeAuthorizationSettings#40f48462 flags:# confirmed:flags.3?true hash:long encrypted_requests_disabled:flags.0?Bool call_requests_disabled:flags.1?Bool = Bool;
```

* ID : `#40f48462`
* Schema : API , Layer 233
* Added : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.changeAuthorizationSettings/](https://tl.liveproto.dev/method/account.changeAuthorizationSettings/)
* Telegram docs : [core.telegram.org/method/account.changeAuthorizationSettings](https://core.telegram.org/method/account.changeAuthorizationSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `confirmed` | `true` | Flag `flags.3` | If set, confirms a newly logged in session |
| `hash` | `long` | Required | Session ID from the authorization constructor, fetchable using [account.getAuthorizations](../../method/account.getAuthorizations/README.md) |
| `encrypted_requests_disabled` | [`Bool`](../../type/Bool/README.md) | Optional `flags.0` | Whether to enable or disable receiving encrypted chats: if the flag is not set, the previous setting is not changed |
| `call_requests_disabled` | [`Bool`](../../type/Bool/README.md) | Optional `flags.1` | Whether to enable or disable receiving calls: if the flag is not set, the previous setting is not changed |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `HASH_INVALID` | The provided hash is invalid |

## Related

[`account.acceptAuthorization`](../../method/account.acceptAuthorization/README.md) , [`account.getAuthorizations`](../../method/account.getAuthorizations/README.md) , [`account.resetAuthorization`](../../method/account.resetAuthorization/README.md) , [`account.getAuthorizationForm`](../../method/account.getAuthorizationForm/README.md) , [`account.getContentSettings`](../../method/account.getContentSettings/README.md) , [`account.getNotifySettings`](../../method/account.getNotifySettings/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.getWebAuthorizations`](../../method/account.getWebAuthorizations/README.md)

## Layer history

* [Layer 163](../../layer/163/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Added
