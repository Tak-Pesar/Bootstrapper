[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / bindTempAuthKey

# auth.bindTempAuthKey

Binds a temporary authorization key temp\_auth\_key\_id to the permanent authorization key perm\_auth\_key\_id

```tl
auth.bindTempAuthKey#cdd42a05 perm_auth_key_id:long nonce:long expires_at:int encrypted_message:bytes = Bool;
```

* ID : `#cdd42a05`
* Schema : API , Layer 233
* Added : [Layer 18](../../layer/18/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.bindTempAuthKey/](https://tl.liveproto.dev/method/auth.bindTempAuthKey/)
* Telegram docs : [core.telegram.org/method/auth.bindTempAuthKey](https://core.telegram.org/method/auth.bindTempAuthKey)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `perm_auth_key_id` | `long` | Required | Permanent auth\_key\_id to bind to |
| `nonce` | `long` | Required | Random long from Binding message contents |
| `expires_at` | `int` | Required | Unix timestamp to invalidate temporary key, see Binding message contents |
| `encrypted_message` | `bytes` | Required | See Generating encrypted\_message |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ENCRYPTED_MESSAGE_INVALID` | Encrypted message invalid |
| 400 | `EXPIRES_AT_INVALID` | The specified expires\_at timestamp is invalid |
| 400 | `TEMP_AUTH_KEY_ALREADY_BOUND` | The passed temporary key is already bound to another perm\_auth\_key\_id |
| 400 | `TEMP_AUTH_KEY_EMPTY` | No temporary auth key provided |

## Related

[`auth.dropTempAuthKeys`](../../method/auth.dropTempAuthKeys/README.md) , [`auth.checkPaidAuth`](../../method/auth.checkPaidAuth/README.md)

## Layer history

* [Layer 18](../../layer/18/README.md) : Added
