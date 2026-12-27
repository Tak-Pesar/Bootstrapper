[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / walletState

# walletState

```tl
walletState#95c5346b flags:# backup_enabled:flags.0?true can_export_phrase:flags.1?true can_enable_backup:flags.2?true address:string public_key:bytes balance:long = WalletState;
```

* ID : `#95c5346b`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/walletState/](https://tl.liveproto.dev/constructor/walletState/)
* Telegram docs : [core.telegram.org/constructor/walletState](https://core.telegram.org/constructor/walletState)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `backup_enabled` | `true` | Flag `flags.0` |  |
| `can_export_phrase` | `true` | Flag `flags.1` |  |
| `can_enable_backup` | `true` | Flag `flags.2` |  |
| `address` | `string` | Required |  |
| `public_key` | `bytes` | Required |  |
| `balance` | `long` | Required |  |

## Type

[`WalletState`](../../type/WalletState/README.md)

Other constructors of this type : [`walletStateEmpty`](../../constructor/walletStateEmpty/README.md)

## Related

[`updateWalletState`](../../constructor/updateWalletState/README.md) , [`walletStateEmpty`](../../constructor/walletStateEmpty/README.md) , [`userWallet`](../../constructor/userWallet/README.md) , [`walletTransaction`](../../constructor/walletTransaction/README.md) , [`inputWalletImported`](../../constructor/inputWalletImported/README.md) , [`inputWalletNew`](../../constructor/inputWalletNew/README.md) , [`walletOwnershipProof`](../../constructor/walletOwnershipProof/README.md) , [`walletUserAddress`](../../constructor/walletUserAddress/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
