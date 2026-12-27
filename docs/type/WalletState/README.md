[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / WalletState

# WalletState

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/WalletState/](https://tl.liveproto.dev/type/WalletState/)
* Telegram docs : [core.telegram.org/type/WalletState](https://core.telegram.org/type/WalletState)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`walletStateEmpty`](../../constructor/walletStateEmpty/README.md) | `#9cb9b2ec` |  |
| [`walletState`](../../constructor/walletState/README.md) | `#95c5346b` |  |

## Signature

```tl
walletStateEmpty#9cb9b2ec flags:# creating:flags.0?true = WalletState;
walletState#95c5346b flags:# backup_enabled:flags.0?true can_export_phrase:flags.1?true can_enable_backup:flags.2?true address:string public_key:bytes balance:long = WalletState;
```

## Used by

### Returned by 4

[`wallet.disableBackup`](../../method/wallet.disableBackup/README.md) , [`wallet.enableBackup`](../../method/wallet.enableBackup/README.md) , [`wallet.getState`](../../method/wallet.getState/README.md) , [`wallet.replaceWallet`](../../method/wallet.replaceWallet/README.md)

### Contained in 1

[`updateWalletState`](../../constructor/updateWalletState/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
