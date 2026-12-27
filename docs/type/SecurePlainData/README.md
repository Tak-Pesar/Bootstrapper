[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SecurePlainData

# SecurePlainData

Plaintext verified passport data

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SecurePlainData/](https://tl.liveproto.dev/type/SecurePlainData/)
* Telegram docs : [core.telegram.org/type/SecurePlainData](https://core.telegram.org/type/SecurePlainData)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`securePlainPhone`](../../constructor/securePlainPhone/README.md) | `#7d6099dd` | Phone number to use in telegram passport: it must be verified, first |
| [`securePlainEmail`](../../constructor/securePlainEmail/README.md) | `#21ec5a5f` | Email address to use in telegram passport: it must be verified, first |

## Signature

```tl
securePlainPhone#7d6099dd phone:string = SecurePlainData;
securePlainEmail#21ec5a5f email:string = SecurePlainData;
```

## Used by

### Contained in 2

[`inputSecureValue`](../../constructor/inputSecureValue/README.md) , [`secureValue`](../../constructor/secureValue/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
