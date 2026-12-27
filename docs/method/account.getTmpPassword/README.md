[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getTmpPassword

# account.getTmpPassword

Get temporary payment password

```tl
account.getTmpPassword#449e0b51 password:InputCheckPasswordSRP period:int = account.TmpPassword;
```

* ID : `#449e0b51`
* Schema : API , Layer 233
* Added : [Layer 64](../../layer/64/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getTmpPassword/](https://tl.liveproto.dev/method/account.getTmpPassword/)
* Telegram docs : [core.telegram.org/method/account.getTmpPassword](https://core.telegram.org/method/account.getTmpPassword)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `password` | [`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md) | Required | SRP password parameters |
| `period` | `int` | Required | Time during which the temporary password will be valid, in seconds; should be between 60 and 86400 |

## Result

[`account.TmpPassword`](../../type/account.TmpPassword/README.md)

Constructors that can be returned : [`account.tmpPassword`](../../constructor/account.tmpPassword/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PASSWORD_HASH_INVALID` | The provided password hash is invalid |
| 400 | `SRP_A_INVALID` | The specified [inputCheckPasswordSRP](../../constructor/inputCheckPasswordSRP/README.md).A value is invalid |
| 400 | `TMP_PASSWORD_DISABLED` | The temporary password is disabled |

## Related

[`account.getPassword`](../../method/account.getPassword/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.resetPassword`](../../method/account.resetPassword/README.md) , [`account.cancelPasswordEmail`](../../method/account.cancelPasswordEmail/README.md) , [`account.confirmPasswordEmail`](../../method/account.confirmPasswordEmail/README.md) , [`account.declinePasswordReset`](../../method/account.declinePasswordReset/README.md) , [`account.resendPasswordEmail`](../../method/account.resendPasswordEmail/README.md) , [`account.updatePasswordSettings`](../../method/account.updatePasswordSettings/README.md)

## Layer history

* [Layer 84](../../layer/84/README.md) : Changed
* [Layer 64](../../layer/64/README.md) : Added
