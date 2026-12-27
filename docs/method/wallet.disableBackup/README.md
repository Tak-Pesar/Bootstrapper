[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / disableBackup

# wallet.disableBackup

```tl
wallet.disableBackup#b0bf0da flags:# password:flags.0?InputCheckPasswordSRP new_public_key:flags.1?bytes proof:flags.2?WalletOwnershipProof = WalletState;
```

* ID : `#0b0bf0da`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.disableBackup/](https://tl.liveproto.dev/method/wallet.disableBackup/)
* Telegram docs : [core.telegram.org/method/wallet.disableBackup](https://core.telegram.org/method/wallet.disableBackup)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `password` | [`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md) | Optional `flags.0` |  |
| `new_public_key` | `bytes` | Optional `flags.1` |  |
| `proof` | [`WalletOwnershipProof`](../../type/WalletOwnershipProof/README.md) | Optional `flags.2` |  |

## Result

[`WalletState`](../../type/WalletState/README.md)

Constructors that can be returned : [`walletStateEmpty`](../../constructor/walletStateEmpty/README.md) , [`walletState`](../../constructor/walletState/README.md)

## Related

[`wallet.enableBackup`](../../method/wallet.enableBackup/README.md) , [`wallet.getBackupHolderDcs`](../../method/wallet.getBackupHolderDcs/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
