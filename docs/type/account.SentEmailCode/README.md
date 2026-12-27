[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / SentEmailCode

# account.SentEmailCode

The email code that was sent

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.SentEmailCode/](https://tl.liveproto.dev/type/account.SentEmailCode/)
* Telegram docs : [core.telegram.org/type/account.SentEmailCode](https://core.telegram.org/type/account.SentEmailCode)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.sentEmailCode`](../../constructor/account.sentEmailCode/README.md) | `#811f854f` | The sent email code |

## Signature

```tl
account.sentEmailCode#811f854f email_pattern:string length:int = account.SentEmailCode;
```

## Used by

### Returned by 1

[`account.sendVerifyEmailCode`](../../method/account.sendVerifyEmailCode/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
