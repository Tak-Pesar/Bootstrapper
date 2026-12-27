[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PasswordKdfAlgo

# PasswordKdfAlgo

Key derivation function to use when generating the password hash for SRP two-factor authorization

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PasswordKdfAlgo/](https://tl.liveproto.dev/type/PasswordKdfAlgo/)
* Telegram docs : [core.telegram.org/type/PasswordKdfAlgo](https://core.telegram.org/type/PasswordKdfAlgo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`passwordKdfAlgoUnknown`](../../constructor/passwordKdfAlgoUnknown/README.md) | `#d45ab096` | Unknown KDF (most likely, the client is outdated and does not support the specified KDF algorithm) |
| [`passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow`](../../constructor/passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow/README.md) | `#3a912d4a` | This key derivation algorithm defines that SRP 2FA login must be used |

## Signature

```tl
passwordKdfAlgoUnknown#d45ab096 = PasswordKdfAlgo;
passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow#3a912d4a salt1:bytes salt2:bytes g:int p:bytes = PasswordKdfAlgo;
```

## Used by

### Contained in 2

[`account.password`](../../constructor/account.password/README.md) , [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md)

## Layer history

* [Layer 83](../../layer/83/README.md) : Added
