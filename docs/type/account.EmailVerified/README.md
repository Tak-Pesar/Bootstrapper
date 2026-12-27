[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / EmailVerified

# account.EmailVerified

Email verification status

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.EmailVerified/](https://tl.liveproto.dev/type/account.EmailVerified/)
* Telegram docs : [core.telegram.org/type/account.EmailVerified](https://core.telegram.org/type/account.EmailVerified)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.emailVerified`](../../constructor/account.emailVerified/README.md) | `#2b96cd1b` | The email was verified correctly |
| [`account.emailVerifiedLogin`](../../constructor/account.emailVerifiedLogin/README.md) | `#e1bb0d61` | The email was verified correctly, and a login code was just sent to it |

## Signature

```tl
account.emailVerified#2b96cd1b email:string = account.EmailVerified;
account.emailVerifiedLogin#e1bb0d61 email:string sent_code:auth.SentCode = account.EmailVerified;
```

## Used by

### Returned by 1

[`account.verifyEmail`](../../method/account.verifyEmail/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
