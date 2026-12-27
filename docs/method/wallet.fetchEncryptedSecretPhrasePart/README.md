[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / fetchEncryptedSecretPhrasePart

# wallet.fetchEncryptedSecretPhrasePart

```tl
wallet.fetchEncryptedSecretPhrasePart#f53925cf token:string public_key:bytes = wallet.EncryptedSecretPhrasePart;
```

* ID : `#f53925cf`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.fetchEncryptedSecretPhrasePart/](https://tl.liveproto.dev/method/wallet.fetchEncryptedSecretPhrasePart/)
* Telegram docs : [core.telegram.org/method/wallet.fetchEncryptedSecretPhrasePart](https://core.telegram.org/method/wallet.fetchEncryptedSecretPhrasePart)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `token` | `string` | Required |  |
| `public_key` | `bytes` | Required |  |

## Result

[`wallet.EncryptedSecretPhrasePart`](../../type/wallet.EncryptedSecretPhrasePart/README.md)

Constructors that can be returned : [`wallet.encryptedSecretPhrasePart`](../../constructor/wallet.encryptedSecretPhrasePart/README.md)

## Related

[`wallet.exportSecretPhrase`](../../method/wallet.exportSecretPhrase/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
