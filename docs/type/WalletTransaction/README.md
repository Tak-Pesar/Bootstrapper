[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / WalletTransaction

# WalletTransaction

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/WalletTransaction/](https://tl.liveproto.dev/type/WalletTransaction/)
* Telegram docs : [core.telegram.org/type/WalletTransaction](https://core.telegram.org/type/WalletTransaction)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`walletTransaction`](../../constructor/walletTransaction/README.md) | `#952dc143` |  |

## Signature

```tl
walletTransaction#952dc143 flags:# incoming:flags.0?true gasless:flags.1?true failed:flags.2?true key_change:flags.5?true comment_encrypted:flags.6?true id:string amount:long fee:long date:int peer:WalletTransactionPeer comment:flags.3?string tx_hash:flags.4?string nft:flags.7?wallet.NftItem = WalletTransaction;
```

## Used by

### Contained in 2

[`updateSentWalletTransaction`](../../constructor/updateSentWalletTransaction/README.md) , [`wallet.transactions`](../../constructor/wallet.transactions/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
