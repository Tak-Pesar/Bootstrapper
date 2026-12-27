[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / secureCredentialsEncrypted

# secureCredentialsEncrypted

Encrypted credentials required to decrypt telegram passport data

```tl
secureCredentialsEncrypted#33f0ea47 data:bytes hash:bytes secret:bytes = SecureCredentialsEncrypted;
```

* ID : `#33f0ea47`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/secureCredentialsEncrypted/](https://tl.liveproto.dev/constructor/secureCredentialsEncrypted/)
* Telegram docs : [core.telegram.org/constructor/secureCredentialsEncrypted](https://core.telegram.org/constructor/secureCredentialsEncrypted)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `data` | `bytes` | Required | Encrypted JSON-serialized data with unique user's payload, data hashes and secrets required for EncryptedPassportElement decryption and authentication, as described in decrypting data |
| `hash` | `bytes` | Required | Data hash for data authentication as described in decrypting data |
| `secret` | `bytes` | Required | Secret, encrypted with the bot's public RSA key, required for data decryption as described in decrypting data |

## Type

[`SecureCredentialsEncrypted`](../../type/SecureCredentialsEncrypted/README.md)

## Related

[`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedFile`](../../constructor/encryptedFile/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`secureData`](../../constructor/secureData/README.md) , [`secureFile`](../../constructor/secureFile/README.md) , [`secureValue`](../../constructor/secureValue/README.md) , [`encryptedChatDiscarded`](../../constructor/encryptedChatDiscarded/README.md) , [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
