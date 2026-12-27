[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / exportSecretPhrase

# wallet.exportSecretPhrase

```tl
wallet.exportSecretPhrase#9077c9ac flags:# password:flags.0?InputCheckPasswordSRP = wallet.SecretPhraseParts;
```

* ID : `#9077c9ac`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.exportSecretPhrase/](https://tl.liveproto.dev/method/wallet.exportSecretPhrase/)
* Telegram docs : [core.telegram.org/method/wallet.exportSecretPhrase](https://core.telegram.org/method/wallet.exportSecretPhrase)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `password` | [`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md) | Optional `flags.0` |  |

## Result

[`wallet.SecretPhraseParts`](../../type/wallet.SecretPhraseParts/README.md)

Constructors that can be returned : [`wallet.secretPhraseParts`](../../constructor/wallet.secretPhraseParts/README.md)

## Related

[`wallet.fetchEncryptedSecretPhrasePart`](../../method/wallet.fetchEncryptedSecretPhrasePart/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
