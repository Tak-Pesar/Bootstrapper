[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / setAuthorizationTTL

# account.setAuthorizationTTL

Set time-to-live of current session

```tl
account.setAuthorizationTTL#bf899aa0 authorization_ttl_days:int = Bool;
```

* ID : `#bf899aa0`
* Schema : API , Layer 233
* Added : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.setAuthorizationTTL/](https://tl.liveproto.dev/method/account.setAuthorizationTTL/)
* Telegram docs : [core.telegram.org/method/account.setAuthorizationTTL](https://core.telegram.org/method/account.setAuthorizationTTL)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `authorization_ttl_days` | `int` | Required | Time-to-live of current session in days |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 406 | `FRESH_RESET_AUTHORISATION_FORBIDDEN` | You can't logout other sessions if less than 24 hours have passed since you logged on the current session |
| 400 | `TTL_DAYS_INVALID` | The provided TTL is invalid |

## Related

[`account.setAccountTTL`](../../method/account.setAccountTTL/README.md) , [`account.acceptAuthorization`](../../method/account.acceptAuthorization/README.md) , [`account.getAuthorizations`](../../method/account.getAuthorizations/README.md) , [`account.resetAuthorization`](../../method/account.resetAuthorization/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.getAccountTTL`](../../method/account.getAccountTTL/README.md) , [`account.getAuthorizationForm`](../../method/account.getAuthorizationForm/README.md) , [`account.getWebAuthorizations`](../../method/account.getWebAuthorizations/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Added
