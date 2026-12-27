[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / walletTransaction

# walletTransaction

```tl
walletTransaction#952dc143 flags:# incoming:flags.0?true gasless:flags.1?true failed:flags.2?true key_change:flags.5?true comment_encrypted:flags.6?true id:string amount:long fee:long date:int peer:WalletTransactionPeer comment:flags.3?string tx_hash:flags.4?string nft:flags.7?wallet.NftItem = WalletTransaction;
```

* ID : `#952dc143`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/walletTransaction/](https://tl.liveproto.dev/constructor/walletTransaction/)
* Telegram docs : [core.telegram.org/constructor/walletTransaction](https://core.telegram.org/constructor/walletTransaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `incoming` | `true` | Flag `flags.0` |  |
| `gasless` | `true` | Flag `flags.1` |  |
| `failed` | `true` | Flag `flags.2` |  |
| `key_change` | `true` | Flag `flags.5` |  |
| `comment_encrypted` | `true` | Flag `flags.6` |  |
| `id` | `string` | Required |  |
| `amount` | `long` | Required |  |
| `fee` | `long` | Required |  |
| `date` | `int` | Required |  |
| `peer` | [`WalletTransactionPeer`](../../type/WalletTransactionPeer/README.md) | Required |  |
| `comment` | `string` | Optional `flags.3` |  |
| `tx_hash` | `string` | Optional `flags.4` |  |
| `nft` | [`wallet.NftItem`](../../type/wallet.NftItem/README.md) | Optional `flags.7` |  |

## Type

[`WalletTransaction`](../../type/WalletTransaction/README.md)

## Related

[`updateSentWalletTransaction`](../../constructor/updateSentWalletTransaction/README.md) , [`walletTransactionPeerAddress`](../../constructor/walletTransactionPeerAddress/README.md) , [`walletTransactionPeerChannel`](../../constructor/walletTransactionPeerChannel/README.md) , [`walletTransactionPeerOnramp`](../../constructor/walletTransactionPeerOnramp/README.md) , [`walletTransactionPeerUnsupported`](../../constructor/walletTransactionPeerUnsupported/README.md) , [`walletTransactionPeerUser`](../../constructor/walletTransactionPeerUser/README.md) , [`walletTransactionPeerTelegramGift`](../../constructor/walletTransactionPeerTelegramGift/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 230](../../layer/230/README.md) : Added
