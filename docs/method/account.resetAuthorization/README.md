[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / resetAuthorization

# account.resetAuthorization

Log out an active authorized session by its hash

```tl
account.resetAuthorization#df77f3bc hash:long = Bool;
```

* ID : `#df77f3bc`
* Schema : API , Layer 233
* Added : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.resetAuthorization/](https://tl.liveproto.dev/method/account.resetAuthorization/)
* Telegram docs : [core.telegram.org/method/account.resetAuthorization](https://core.telegram.org/method/account.resetAuthorization)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Session hash |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 406 | `FRESH_RESET_AUTHORISATION_FORBIDDEN` | You can't logout other sessions if less than 24 hours have passed since you logged on the current session |
| 400 | `HASH_INVALID` | The provided hash is invalid |

## Related

[`account.resetWebAuthorization`](../../method/account.resetWebAuthorization/README.md) , [`account.resetWebAuthorizations`](../../method/account.resetWebAuthorizations/README.md) , [`account.acceptAuthorization`](../../method/account.acceptAuthorization/README.md) , [`account.getAuthorizations`](../../method/account.getAuthorizations/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.getAuthorizationForm`](../../method/account.getAuthorizationForm/README.md) , [`account.getWebAuthorizations`](../../method/account.getWebAuthorizations/README.md) , [`account.setAuthorizationTTL`](../../method/account.setAuthorizationTTL/README.md)

## Layer history

* [Layer 27](../../layer/27/README.md) : Added
