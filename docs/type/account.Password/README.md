[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / Password

# account.Password

Configuration for two-factor authorization

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.Password/](https://tl.liveproto.dev/type/account.Password/)
* Telegram docs : [core.telegram.org/type/account.Password](https://core.telegram.org/type/account.Password)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.password`](../../constructor/account.password/README.md) | `#957b50fb` | Configuration for two-factor authorization |

## Signature

```tl
account.password#957b50fb flags:# has_recovery:flags.0?true has_secure_values:flags.1?true has_password:flags.2?true current_algo:flags.2?PasswordKdfAlgo srp_B:flags.2?bytes srp_id:flags.2?long hint:flags.3?string email_unconfirmed_pattern:flags.4?string new_algo:PasswordKdfAlgo new_secure_algo:SecurePasswordKdfAlgo secure_random:bytes pending_reset_date:flags.5?int login_email_pattern:flags.6?string = account.Password;
```

## Used by

### Returned by 1

[`account.getPassword`](../../method/account.getPassword/README.md)

## Layer history

* [Layer 27](../../layer/27/README.md) : Added
