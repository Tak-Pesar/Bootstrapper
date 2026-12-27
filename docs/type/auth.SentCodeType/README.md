[Overview](../../README.md) / [Types](../../types.md) / [auth](../../types.md#auth) / SentCodeType

# auth.SentCodeType

Type of the verification code that was sent

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/auth.SentCodeType/](https://tl.liveproto.dev/type/auth.SentCodeType/)
* Telegram docs : [core.telegram.org/type/auth.SentCodeType](https://core.telegram.org/type/auth.SentCodeType)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) | `#3dbb5986` | The code was sent through the telegram app |
| [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md) | `#c000bba2` | The code was sent via SMS |
| [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) | `#5353e5a7` | The code will be sent via a phone call: a synthesized voice will tell the user which verification code to input |
| [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md) | `#ab03c6d9` | The code will be sent via a flash phone call, that will be closed immediately. The phone code will then be the phone number itself, just make sure th… |
| [`auth.sentCodeTypeMissedCall`](../../constructor/auth.sentCodeTypeMissedCall/README.md) | `#82006484` | The code will be sent via a flash phone call, that will be closed immediately. The last digits of the phone number that calls are the code that must… |
| [`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md) | `#f450f59b` | The code was sent via the previously configured login email |
| [`auth.sentCodeTypeSetUpEmailRequired`](../../constructor/auth.sentCodeTypeSetUpEmailRequired/README.md) | `#a5491dea` | The user should add and verify an email address in order to login as described here |
| [`auth.sentCodeTypeFragmentSms`](../../constructor/auth.sentCodeTypeFragmentSms/README.md) | `#d9565c39` | The code was delivered via fragment.com |
| [`auth.sentCodeTypeFirebaseSms`](../../constructor/auth.sentCodeTypeFirebaseSms/README.md) | `#009fd736` | An authentication code should be delivered via SMS after Firebase attestation, as described in the auth documentation |
| [`auth.sentCodeTypeSmsWord`](../../constructor/auth.sentCodeTypeSmsWord/README.md) | `#a416ac81` | The code was sent via SMS as a secret word, starting with the letter specified in beginning |
| [`auth.sentCodeTypeSmsPhrase`](../../constructor/auth.sentCodeTypeSmsPhrase/README.md) | `#b37794af` | The code was sent via SMS as a secret phrase starting with the word specified in beginning |

## Signature

```tl
auth.sentCodeTypeApp#3dbb5986 length:int = auth.SentCodeType;
auth.sentCodeTypeSms#c000bba2 length:int = auth.SentCodeType;
auth.sentCodeTypeCall#5353e5a7 length:int = auth.SentCodeType;
auth.sentCodeTypeFlashCall#ab03c6d9 pattern:string = auth.SentCodeType;
auth.sentCodeTypeMissedCall#82006484 prefix:string length:int = auth.SentCodeType;
auth.sentCodeTypeEmailCode#f450f59b flags:# apple_signin_allowed:flags.0?true google_signin_allowed:flags.1?true email_pattern:string length:int reset_available_period:flags.3?int reset_pending_date:flags.4?int = auth.SentCodeType;
auth.sentCodeTypeSetUpEmailRequired#a5491dea flags:# apple_signin_allowed:flags.0?true google_signin_allowed:flags.1?true = auth.SentCodeType;
auth.sentCodeTypeFragmentSms#d9565c39 url:string length:int = auth.SentCodeType;
auth.sentCodeTypeFirebaseSms#9fd736 flags:# nonce:flags.0?bytes play_integrity_project_id:flags.2?long play_integrity_nonce:flags.2?bytes receipt:flags.1?string push_timeout:flags.1?int length:int = auth.SentCodeType;
auth.sentCodeTypeSmsWord#a416ac81 flags:# beginning:flags.0?string = auth.SentCodeType;
auth.sentCodeTypeSmsPhrase#b37794af flags:# beginning:flags.0?string = auth.SentCodeType;
```

## Used by

### Contained in 1

[`auth.sentCode`](../../constructor/auth.sentCode/README.md)

## Layer history

* [Layer 50](../../layer/50/README.md) : Added
