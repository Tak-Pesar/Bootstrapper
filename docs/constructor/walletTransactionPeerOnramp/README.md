[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / walletTransactionPeerOnramp

# walletTransactionPeerOnramp

```tl
walletTransactionPeerOnramp#e595186e flags:# address:string domain:flags.0?string provider_name:string = WalletTransactionPeer;
```

* ID : `#e595186e`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/walletTransactionPeerOnramp/](https://tl.liveproto.dev/constructor/walletTransactionPeerOnramp/)
* Telegram docs : [core.telegram.org/constructor/walletTransactionPeerOnramp](https://core.telegram.org/constructor/walletTransactionPeerOnramp)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `address` | `string` | Required |  |
| `domain` | `string` | Optional `flags.0` |  |
| `provider_name` | `string` | Required |  |

## Type

[`WalletTransactionPeer`](../../type/WalletTransactionPeer/README.md)

Other constructors of this type : [`walletTransactionPeerUser`](../../constructor/walletTransactionPeerUser/README.md) , [`walletTransactionPeerAddress`](../../constructor/walletTransactionPeerAddress/README.md) , [`walletTransactionPeerUnsupported`](../../constructor/walletTransactionPeerUnsupported/README.md) , [`walletTransactionPeerChannel`](../../constructor/walletTransactionPeerChannel/README.md) , [`walletTransactionPeerTelegramGift`](../../constructor/walletTransactionPeerTelegramGift/README.md)

## Related

[`walletTransactionPeerAddress`](../../constructor/walletTransactionPeerAddress/README.md) , [`walletTransactionPeerChannel`](../../constructor/walletTransactionPeerChannel/README.md) , [`walletTransactionPeerUnsupported`](../../constructor/walletTransactionPeerUnsupported/README.md) , [`walletTransactionPeerUser`](../../constructor/walletTransactionPeerUser/README.md) , [`walletTransactionPeerTelegramGift`](../../constructor/walletTransactionPeerTelegramGift/README.md) , [`walletTransaction`](../../constructor/walletTransaction/README.md) , [`starsTransactionPeer`](../../constructor/starsTransactionPeer/README.md) , [`starsTransactionPeerAds`](../../constructor/starsTransactionPeerAds/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
