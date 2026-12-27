[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow

# passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow

This key derivation algorithm defines that SRP 2FA login must be used

```tl
passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow#3a912d4a salt1:bytes salt2:bytes g:int p:bytes = PasswordKdfAlgo;
```

* ID : `#3a912d4a`
* Schema : API , Layer 233
* Added : [Layer 84](../../layer/84/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow/](https://tl.liveproto.dev/constructor/passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow/)
* Telegram docs : [core.telegram.org/constructor/passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow](https://core.telegram.org/constructor/passwordKdfAlgoSHA256SHA256PBKDF2HMACSHA512iter100000SHA256ModPow)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `salt1` | `bytes` | Required | One of two salts used by the derivation function (see SRP 2FA login) |
| `salt2` | `bytes` | Required | One of two salts used by the derivation function (see SRP 2FA login) |
| `g` | `int` | Required | Base (see SRP 2FA login) |
| `p` | `bytes` | Required | 2048-bit modulus (see SRP 2FA login) |

## Type

[`PasswordKdfAlgo`](../../type/PasswordKdfAlgo/README.md)

Other constructors of this type : [`passwordKdfAlgoUnknown`](../../constructor/passwordKdfAlgoUnknown/README.md)

## Related

[`securePasswordKdfAlgoPBKDF2HMACSHA512iter100000`](../../constructor/securePasswordKdfAlgoPBKDF2HMACSHA512iter100000/README.md) , [`securePasswordKdfAlgoSHA512`](../../constructor/securePasswordKdfAlgoSHA512/README.md) , [`passwordKdfAlgoUnknown`](../../constructor/passwordKdfAlgoUnknown/README.md) , [`securePasswordKdfAlgoUnknown`](../../constructor/securePasswordKdfAlgoUnknown/README.md) , [`inputCheckPasswordEmpty`](../../constructor/inputCheckPasswordEmpty/README.md) , [`inputCheckPasswordSRP`](../../constructor/inputCheckPasswordSRP/README.md) , [`pageBlockHeading2`](../../constructor/pageBlockHeading2/README.md) , [`privacyKeyPhoneP2P`](../../constructor/privacyKeyPhoneP2P/README.md)

## Layer history

* [Layer 84](../../layer/84/README.md) : Added
