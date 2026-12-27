[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / sentCodeTypeFirebaseSms

# auth.sentCodeTypeFirebaseSms

An authentication code should be delivered via SMS after Firebase attestation, as described in the auth documentation

```tl
auth.sentCodeTypeFirebaseSms#9fd736 flags:# nonce:flags.0?bytes play_integrity_project_id:flags.2?long play_integrity_nonce:flags.2?bytes receipt:flags.1?string push_timeout:flags.1?int length:int = auth.SentCodeType;
```

* ID : `#009fd736`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.sentCodeTypeFirebaseSms/](https://tl.liveproto.dev/constructor/auth.sentCodeTypeFirebaseSms/)
* Telegram docs : [core.telegram.org/constructor/auth.sentCodeTypeFirebaseSms](https://core.telegram.org/constructor/auth.sentCodeTypeFirebaseSms)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `nonce` | `bytes` | Optional `flags.0` | On Android, the nonce to be used as described in the auth documentation |
| `play_integrity_project_id` | `long` | Optional `flags.2` | Google Play Integrity project ID |
| `play_integrity_nonce` | `bytes` | Optional `flags.2` | Play Integrity API nonce |
| `receipt` | `string` | Optional `flags.1` | On iOS, must be compared with the receipt extracted from the received push notification |
| `push_timeout` | `int` | Optional `flags.1` | On iOS: if a push notification with the ios\_push\_secret isn't received within push\_timeout seconds, the next\_type authentication method must be used, with [auth.resendCode](../../method/auth.resendCode/README.md) |
| `length` | `int` | Required | Length of the code that will be delivered |

## Type

[`auth.SentCodeType`](../../type/auth.SentCodeType/README.md)

Other constructors of this type : [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md) , [`auth.sentCodeTypeMissedCall`](../../constructor/auth.sentCodeTypeMissedCall/README.md) , [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) , [`auth.sentCodeTypeSetUpEmailRequired`](../../constructor/auth.sentCodeTypeSetUpEmailRequired/README.md) , [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md) , [`auth.sentCodeTypeSmsWord`](../../constructor/auth.sentCodeTypeSmsWord/README.md) , [`auth.sentCodeTypeSmsPhrase`](../../constructor/auth.sentCodeTypeSmsPhrase/README.md)

## Related

[`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) , [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md) , [`auth.sentCodeTypeSmsPhrase`](../../constructor/auth.sentCodeTypeSmsPhrase/README.md) , [`auth.sentCodeTypeSmsWord`](../../constructor/auth.sentCodeTypeSmsWord/README.md) , [`auth.codeTypeSms`](../../constructor/auth.codeTypeSms/README.md) , [`auth.codeTypeFragmentSms`](../../constructor/auth.codeTypeFragmentSms/README.md) , [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md)

## Layer history

* [Layer 183](../../layer/183/README.md) : Changed
* [Layer 180](../../layer/180/README.md) : Changed
* [Layer 152](../../layer/152/README.md) : Added
