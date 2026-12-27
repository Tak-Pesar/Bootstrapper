[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / enableBackup

# wallet.enableBackup

```tl
wallet.enableBackup#4500c525 flags:# parts:Vector<bytes> new_public_key:flags.1?bytes proof:flags.2?WalletOwnershipProof = WalletState;
```

* ID : `#4500c525`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.enableBackup/](https://tl.liveproto.dev/method/wallet.enableBackup/)
* Telegram docs : [core.telegram.org/method/wallet.enableBackup](https://core.telegram.org/method/wallet.enableBackup)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `parts` | `Vector<bytes>` | Required |  |
| `new_public_key` | `bytes` | Optional `flags.1` |  |
| `proof` | [`WalletOwnershipProof`](../../type/WalletOwnershipProof/README.md) | Optional `flags.2` |  |

## Result

[`WalletState`](../../type/WalletState/README.md)

Constructors that can be returned : [`walletStateEmpty`](../../constructor/walletStateEmpty/README.md) , [`walletState`](../../constructor/walletState/README.md)

## Related

[`wallet.disableBackup`](../../method/wallet.disableBackup/README.md) , [`wallet.getBackupHolderDcs`](../../method/wallet.getBackupHolderDcs/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
