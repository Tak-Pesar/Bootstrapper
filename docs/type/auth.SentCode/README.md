[Overview](../../README.md) / [Types](../../types.md) / [auth](../../types.md#auth) / SentCode

# auth.SentCode

Contains info on a confirmation code message sent via SMS, phone call or Telegram

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/auth.SentCode/](https://tl.liveproto.dev/type/auth.SentCode/)
* Telegram docs : [core.telegram.org/type/auth.SentCode](https://core.telegram.org/type/auth.SentCode)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`auth.sentCode`](../../constructor/auth.sentCode/README.md) | `#5e002502` | Contains info about a sent verification code |
| [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md) | `#2390fe44` | The user successfully authorized using future auth tokens |
| [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md) | `#f8827ebf` | Official apps may receive this constructor, indicating that due to the high cost of SMS verification codes for the user's country/provider, the user… |

## Signature

```tl
auth.sentCode#5e002502 flags:# type:auth.SentCodeType phone_code_hash:string next_type:flags.1?auth.CodeType timeout:flags.2?int = auth.SentCode;
auth.sentCodeSuccess#2390fe44 authorization:auth.Authorization = auth.SentCode;
auth.sentCodePaymentRequired#f8827ebf store_product:string phone_code_hash:string support_email_address:string support_email_subject:string premium_days:int currency:string amount:long = auth.SentCode;
```

## Used by

### Returned by 7

[`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`account.sendConfirmPhoneCode`](../../method/account.sendConfirmPhoneCode/README.md) , [`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md) , [`auth.checkPaidAuth`](../../method/auth.checkPaidAuth/README.md) , [`auth.resendCode`](../../method/auth.resendCode/README.md) , [`auth.resetLoginEmail`](../../method/auth.resetLoginEmail/README.md) , [`auth.sendCode`](../../method/auth.sendCode/README.md)

### Contained in 2

[`account.emailVerifiedLogin`](../../constructor/account.emailVerifiedLogin/README.md) , [`updateSentPhoneCode`](../../constructor/updateSentPhoneCode/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
