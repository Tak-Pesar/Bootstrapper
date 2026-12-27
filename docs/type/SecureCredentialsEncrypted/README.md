[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SecureCredentialsEncrypted

# SecureCredentialsEncrypted

Encrypted secure credentials

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SecureCredentialsEncrypted/](https://tl.liveproto.dev/type/SecureCredentialsEncrypted/)
* Telegram docs : [core.telegram.org/type/SecureCredentialsEncrypted](https://core.telegram.org/type/SecureCredentialsEncrypted)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secureCredentialsEncrypted`](../../constructor/secureCredentialsEncrypted/README.md) | `#33f0ea47` | Encrypted credentials required to decrypt telegram passport data |

## Signature

```tl
secureCredentialsEncrypted#33f0ea47 data:bytes hash:bytes secret:bytes = SecureCredentialsEncrypted;
```

## Used by

### Accepted by 1

[`account.acceptAuthorization`](../../method/account.acceptAuthorization/README.md)

### Contained in 1

[`messageActionSecureValuesSentMe`](../../constructor/messageActionSecureValuesSentMe/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
