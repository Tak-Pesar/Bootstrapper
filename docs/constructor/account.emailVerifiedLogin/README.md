[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / emailVerifiedLogin

# account.emailVerifiedLogin

The email was verified correctly, and a login code was just sent to it

```tl
account.emailVerifiedLogin#e1bb0d61 email:string sent_code:auth.SentCode = account.EmailVerified;
```

* ID : `#e1bb0d61`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.emailVerifiedLogin/](https://tl.liveproto.dev/constructor/account.emailVerifiedLogin/)
* Telegram docs : [core.telegram.org/constructor/account.emailVerifiedLogin](https://core.telegram.org/constructor/account.emailVerifiedLogin)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `email` | `string` | Required | The verified email address |
| `sent_code` | [`auth.SentCode`](../../type/auth.SentCode/README.md) | Required | Info about the sent login code |

## Type

[`account.EmailVerified`](../../type/account.EmailVerified/README.md)

Other constructors of this type : [`account.emailVerified`](../../constructor/account.emailVerified/README.md)

## Related

[`account.emailVerified`](../../constructor/account.emailVerified/README.md) , [`account.sentEmailCode`](../../constructor/account.sentEmailCode/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
