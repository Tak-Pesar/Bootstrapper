[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / setAccountTTL

# account.setAccountTTL

Set account self-destruction period

```tl
account.setAccountTTL#2442485e ttl:AccountDaysTTL = Bool;
```

* ID : `#2442485e`
* Schema : API , Layer 233
* Added : [Layer 19](../../layer/19/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.setAccountTTL/](https://tl.liveproto.dev/method/account.setAccountTTL/)
* Telegram docs : [core.telegram.org/method/account.setAccountTTL](https://core.telegram.org/method/account.setAccountTTL)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `ttl` | [`AccountDaysTTL`](../../type/AccountDaysTTL/README.md) | Required | Time to live in days |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `TTL_DAYS_INVALID` | The provided TTL is invalid |

## Related

[`account.getAccountTTL`](../../method/account.getAccountTTL/README.md) , [`account.setAuthorizationTTL`](../../method/account.setAuthorizationTTL/README.md) , [`account.deleteAccount`](../../method/account.deleteAccount/README.md)

## Layer history

* [Layer 19](../../layer/19/README.md) : Added
