[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / EmailVerifyPurpose

# EmailVerifyPurpose

Email verification purpose

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/EmailVerifyPurpose/](https://tl.liveproto.dev/type/EmailVerifyPurpose/)
* Telegram docs : [core.telegram.org/type/EmailVerifyPurpose](https://core.telegram.org/type/EmailVerifyPurpose)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`emailVerifyPurposeLoginSetup`](../../constructor/emailVerifyPurposeLoginSetup/README.md) | `#4345be73` | Email verification purpose: setup login email |
| [`emailVerifyPurposeLoginChange`](../../constructor/emailVerifyPurposeLoginChange/README.md) | `#527d22eb` | Email verification purpose: change login email |
| [`emailVerifyPurposePassport`](../../constructor/emailVerifyPurposePassport/README.md) | `#bbf51685` | Verify an email for use in telegram passport |

## Signature

```tl
emailVerifyPurposeLoginSetup#4345be73 phone_number:string phone_code_hash:string = EmailVerifyPurpose;
emailVerifyPurposeLoginChange#527d22eb = EmailVerifyPurpose;
emailVerifyPurposePassport#bbf51685 = EmailVerifyPurpose;
```

## Used by

### Accepted by 2

[`account.sendVerifyEmailCode`](../../method/account.sendVerifyEmailCode/README.md) , [`account.verifyEmail`](../../method/account.verifyEmail/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
