[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / emailVerifyPurposeLoginSetup

# emailVerifyPurposeLoginSetup

Email verification purpose: setup login email

```tl
emailVerifyPurposeLoginSetup#4345be73 phone_number:string phone_code_hash:string = EmailVerifyPurpose;
```

* ID : `#4345be73`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/emailVerifyPurposeLoginSetup/](https://tl.liveproto.dev/constructor/emailVerifyPurposeLoginSetup/)
* Telegram docs : [core.telegram.org/constructor/emailVerifyPurposeLoginSetup](https://core.telegram.org/constructor/emailVerifyPurposeLoginSetup)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_number` | `string` | Required | Phone number |
| `phone_code_hash` | `string` | Required | Phone code hash as specified by the documentation |

## Type

[`EmailVerifyPurpose`](../../type/EmailVerifyPurpose/README.md)

Other constructors of this type : [`emailVerifyPurposeLoginChange`](../../constructor/emailVerifyPurposeLoginChange/README.md) , [`emailVerifyPurposePassport`](../../constructor/emailVerifyPurposePassport/README.md)

## Related

[`emailVerifyPurposeLoginChange`](../../constructor/emailVerifyPurposeLoginChange/README.md) , [`emailVerifyPurposePassport`](../../constructor/emailVerifyPurposePassport/README.md) , [`textEmail`](../../constructor/textEmail/README.md) , [`emailVerificationApple`](../../constructor/emailVerificationApple/README.md) , [`emailVerificationCode`](../../constructor/emailVerificationCode/README.md) , [`emailVerificationGoogle`](../../constructor/emailVerificationGoogle/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`securePlainEmail`](../../constructor/securePlainEmail/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
