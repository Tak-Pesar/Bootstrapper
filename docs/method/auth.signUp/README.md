[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / signUp

# auth.signUp

Registers a validated phone number in the system

```tl
auth.signUp#aac7b717 flags:# no_joined_notifications:flags.0?true phone_number:string phone_code_hash:string first_name:string last_name:string = auth.Authorization;
```

* ID : `#aac7b717`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.signUp/](https://tl.liveproto.dev/method/auth.signUp/)
* Telegram docs : [core.telegram.org/method/auth.signUp](https://core.telegram.org/method/auth.signUp)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `no_joined_notifications` | `true` | Flag `flags.0` | If set, users on Telegram that have already added phone\_number to their contacts will not receive signup notifications about this user |
| `phone_number` | `string` | Required | Phone number in the international format |
| `phone_code_hash` | `string` | Required | SMS-message ID |
| `first_name` | `string` | Required | New user first name |
| `last_name` | `string` | Required | New user last name |

## Result

[`auth.Authorization`](../../type/auth.Authorization/README.md)

Constructors that can be returned : [`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FIRSTNAME_INVALID` | The first name is invalid |
| 400 | `LASTNAME_INVALID` | The last name is invalid |
| 400 | `PHONE_CODE_EMPTY` | phone\_code is missing |
| 400 | `PHONE_CODE_EXPIRED` | The phone code you provided has expired |
| 400 | `PHONE_CODE_INVALID` | The provided phone code is invalid |
| 400 | `PHONE_NUMBER_FLOOD` | You asked for the code too many times |
| 406 | `PHONE_NUMBER_INVALID` | The phone number is invalid |
| 400 | `PHONE_NUMBER_OCCUPIED` | The phone number is already in use |

## Related

[`auth.firebasePnvSignUp`](../../method/auth.firebasePnvSignUp/README.md) , [`auth.signIn`](../../method/auth.signIn/README.md)

## Layer history

* [Layer 173](../../layer/173/README.md) : Changed
* [Layer 104](../../layer/104/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
