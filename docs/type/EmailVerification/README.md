[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / EmailVerification

# EmailVerification

Email verification code or token

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/EmailVerification/](https://tl.liveproto.dev/type/EmailVerification/)
* Telegram docs : [core.telegram.org/type/EmailVerification](https://core.telegram.org/type/EmailVerification)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`emailVerificationCode`](../../constructor/emailVerificationCode/README.md) | `#922e55a9` | Email verification code |
| [`emailVerificationGoogle`](../../constructor/emailVerificationGoogle/README.md) | `#db909ec2` | Google ID email verification token |
| [`emailVerificationApple`](../../constructor/emailVerificationApple/README.md) | `#96d074fd` | Apple ID email verification token |

## Signature

```tl
emailVerificationCode#922e55a9 code:string = EmailVerification;
emailVerificationGoogle#db909ec2 token:string = EmailVerification;
emailVerificationApple#96d074fd token:string = EmailVerification;
```

## Used by

### Accepted by 2

[`account.verifyEmail`](../../method/account.verifyEmail/README.md) , [`auth.signIn`](../../method/auth.signIn/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
