[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SecurePasswordKdfAlgo

# SecurePasswordKdfAlgo

KDF algorithm to use for computing telegram passport hash

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SecurePasswordKdfAlgo/](https://tl.liveproto.dev/type/SecurePasswordKdfAlgo/)
* Telegram docs : [core.telegram.org/type/SecurePasswordKdfAlgo](https://core.telegram.org/type/SecurePasswordKdfAlgo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`securePasswordKdfAlgoUnknown`](../../constructor/securePasswordKdfAlgoUnknown/README.md) | `#004a8537` | Unknown KDF algo (most likely the client has to be updated) |
| [`securePasswordKdfAlgoPBKDF2HMACSHA512iter100000`](../../constructor/securePasswordKdfAlgoPBKDF2HMACSHA512iter100000/README.md) | `#bbf2dda0` | PBKDF2 with SHA512 and 100000 iterations KDF algo |
| [`securePasswordKdfAlgoSHA512`](../../constructor/securePasswordKdfAlgoSHA512/README.md) | `#86471d92` | SHA512 KDF algo |

## Signature

```tl
securePasswordKdfAlgoUnknown#4a8537 = SecurePasswordKdfAlgo;
securePasswordKdfAlgoPBKDF2HMACSHA512iter100000#bbf2dda0 salt:bytes = SecurePasswordKdfAlgo;
securePasswordKdfAlgoSHA512#86471d92 salt:bytes = SecurePasswordKdfAlgo;
```

## Used by

### Contained in 2

[`account.password`](../../constructor/account.password/README.md) , [`secureSecretSettings`](../../constructor/secureSecretSettings/README.md)

## Layer history

* [Layer 83](../../layer/83/README.md) : Added
