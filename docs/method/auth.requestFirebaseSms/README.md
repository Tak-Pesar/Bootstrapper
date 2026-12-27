[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / requestFirebaseSms

# auth.requestFirebaseSms

Request an SMS code via Firebase

```tl
auth.requestFirebaseSms#8e39261e flags:# phone_number:string phone_code_hash:string safety_net_token:flags.0?string play_integrity_token:flags.2?string ios_push_secret:flags.1?string = Bool;
```

* ID : `#8e39261e`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.requestFirebaseSms/](https://tl.liveproto.dev/method/auth.requestFirebaseSms/)
* Telegram docs : [core.telegram.org/method/auth.requestFirebaseSms](https://core.telegram.org/method/auth.requestFirebaseSms)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `phone_number` | `string` | Required | Phone number |
| `phone_code_hash` | `string` | Required | Phone code hash returned by [auth.sendCode](../../method/auth.sendCode/README.md) |
| `safety_net_token` | `string` | Optional `flags.0` | On Android, a JWS object obtained as described in the auth documentation |
| `play_integrity_token` | `string` | Optional `flags.2` | On Android, an object obtained as described in the auth documentation |
| `ios_push_secret` | `string` | Optional `flags.1` | Secret token received via an apple push notification |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PHONE_CODE_EMPTY` | phone\_code is missing |
| 400 | `PHONE_NUMBER_INVALID` | The phone number is invalid |

## Related

[`auth.finishFirebasePnvLogin`](../../method/auth.finishFirebasePnvLogin/README.md) , [`auth.firebasePnvSignUp`](../../method/auth.firebasePnvSignUp/README.md) , [`auth.initFirebasePnvLogin`](../../method/auth.initFirebasePnvLogin/README.md)

## Layer history

* [Layer 180](../../layer/180/README.md) : Changed
* [Layer 152](../../layer/152/README.md) : Added
