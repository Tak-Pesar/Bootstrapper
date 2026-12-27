[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / dropTempAuthKeys

# auth.dropTempAuthKeys

Delete all temporary authorization keys except for the ones specified

```tl
auth.dropTempAuthKeys#8e48a188 except_auth_keys:Vector<long> = Bool;
```

* ID : `#8e48a188`
* Schema : API , Layer 233
* Added : [Layer 56](../../layer/56/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.dropTempAuthKeys/](https://tl.liveproto.dev/method/auth.dropTempAuthKeys/)
* Telegram docs : [core.telegram.org/method/auth.dropTempAuthKeys](https://core.telegram.org/method/auth.dropTempAuthKeys)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `except_auth_keys` | `Vector<long>` | Required | The auth keys that shouldn't be dropped |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`auth.bindTempAuthKey`](../../method/auth.bindTempAuthKey/README.md) , [`auth.checkPaidAuth`](../../method/auth.checkPaidAuth/README.md)

## Layer history

* [Layer 56](../../layer/56/README.md) : Added
