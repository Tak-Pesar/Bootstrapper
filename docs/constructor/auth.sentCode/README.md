[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / sentCode

# auth.sentCode

Contains info about a sent verification code

```tl
auth.sentCode#5e002502 flags:# type:auth.SentCodeType phone_code_hash:string next_type:flags.1?auth.CodeType timeout:flags.2?int = auth.SentCode;
```

* ID : `#5e002502`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.sentCode/](https://tl.liveproto.dev/constructor/auth.sentCode/)
* Telegram docs : [core.telegram.org/constructor/auth.sentCode](https://core.telegram.org/constructor/auth.sentCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `type` | [`auth.SentCodeType`](../../type/auth.SentCodeType/README.md) | Required | Phone code type |
| `phone_code_hash` | `string` | Required | Phone code hash, to be stored and later re-used with [auth.signIn](../../method/auth.signIn/README.md) |
| `next_type` | [`auth.CodeType`](../../type/auth.CodeType/README.md) | Optional `flags.1` | Phone code type that will be sent next, if the phone code is not received within timeout seconds: to send it use [auth.resendCode](../../method/auth.resendCode/README.md) |
| `timeout` | `int` | Optional `flags.2` | Timeout for reception of the phone code |

## Type

[`auth.SentCode`](../../type/auth.SentCode/README.md)

Other constructors of this type : [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md)

## Related

[`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md) , [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) , [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md)

## Layer history

* [Layer 104](../../layer/104/README.md) : Changed
* [Layer 80](../../layer/80/README.md) : Changed
* [Layer 50](../../layer/50/README.md) : Changed
* [Layer 12](../../layer/12/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
