[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / resetWebAuthorization

# account.resetWebAuthorization

Log out an active web telegram login session

```tl
account.resetWebAuthorization#2d01b9ef hash:long = Bool;
```

* ID : `#2d01b9ef`
* Schema : API , Layer 233
* Added : [Layer 76](../../layer/76/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.resetWebAuthorization/](https://tl.liveproto.dev/method/account.resetWebAuthorization/)
* Telegram docs : [core.telegram.org/method/account.resetWebAuthorization](https://core.telegram.org/method/account.resetWebAuthorization)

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
| 400 | `HASH_INVALID` | The provided hash is invalid |

## Related

[`account.resetWebAuthorizations`](../../method/account.resetWebAuthorizations/README.md) , [`account.getWebAuthorizations`](../../method/account.getWebAuthorizations/README.md) , [`account.resetAuthorization`](../../method/account.resetAuthorization/README.md) , [`account.acceptAuthorization`](../../method/account.acceptAuthorization/README.md) , [`account.getAuthorizations`](../../method/account.getAuthorizations/README.md) , [`account.changeAuthorizationSettings`](../../method/account.changeAuthorizationSettings/README.md) , [`account.getAuthorizationForm`](../../method/account.getAuthorizationForm/README.md) , [`account.setAuthorizationTTL`](../../method/account.setAuthorizationTTL/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Added
