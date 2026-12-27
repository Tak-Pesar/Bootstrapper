[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / deleteAccount

# account.deleteAccount

Delete the user's account from the telegram servers

```tl
account.deleteAccount#a2c0cf74 flags:# reason:string password:flags.0?InputCheckPasswordSRP = Bool;
```

* ID : `#a2c0cf74`
* Schema : API , Layer 233
* Added : [Layer 19](../../layer/19/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.deleteAccount/](https://tl.liveproto.dev/method/account.deleteAccount/)
* Telegram docs : [core.telegram.org/method/account.deleteAccount](https://core.telegram.org/method/account.deleteAccount)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `reason` | `string` | Required | Why is the account being deleted, can be empty |
| `password` | [`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md) | Optional `flags.0` | 2FA password: this field can be omitted even for accounts with 2FA enabled: in this case account account deletion will be delayed by 7 days as specified in the docs |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 420 | `2FA_CONFIRM_WAIT_%d` | Since this account is active and protected by a 2FA password, we will delete it in 1 week for security purposes. You can cancel this process at any time, you'll be able to reset your account in %d seconds |
| 400 | `PASSWORD_HASH_INVALID` | The provided password hash is invalid |

## Related

[`account.getAccountTTL`](../../method/account.getAccountTTL/README.md) , [`account.setAccountTTL`](../../method/account.setAccountTTL/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Changed
* [Layer 19](../../layer/19/README.md) : Added
