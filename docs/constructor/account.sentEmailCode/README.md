[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / sentEmailCode

# account.sentEmailCode

The sent email code

```tl
account.sentEmailCode#811f854f email_pattern:string length:int = account.SentEmailCode;
```

* ID : `#811f854f`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.sentEmailCode/](https://tl.liveproto.dev/constructor/account.sentEmailCode/)
* Telegram docs : [core.telegram.org/constructor/account.sentEmailCode](https://core.telegram.org/constructor/account.sentEmailCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `email_pattern` | `string` | Required | The email (to which the code was sent) must match this pattern |
| `length` | `int` | Required | The length of the verification code |

## Type

[`account.SentEmailCode`](../../type/account.SentEmailCode/README.md)

## Related

[`account.emailVerified`](../../constructor/account.emailVerified/README.md) , [`account.emailVerifiedLogin`](../../constructor/account.emailVerifiedLogin/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
