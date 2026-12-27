[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / WalletTransactionPeer

# WalletTransactionPeer

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/WalletTransactionPeer/](https://tl.liveproto.dev/type/WalletTransactionPeer/)
* Telegram docs : [core.telegram.org/type/WalletTransactionPeer](https://core.telegram.org/type/WalletTransactionPeer)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`walletTransactionPeerUser`](../../constructor/walletTransactionPeerUser/README.md) | `#d4ea706d` |  |
| [`walletTransactionPeerAddress`](../../constructor/walletTransactionPeerAddress/README.md) | `#062cc1bc` |  |
| [`walletTransactionPeerOnramp`](../../constructor/walletTransactionPeerOnramp/README.md) | `#e595186e` |  |
| [`walletTransactionPeerUnsupported`](../../constructor/walletTransactionPeerUnsupported/README.md) | `#728bed5a` |  |
| [`walletTransactionPeerChannel`](../../constructor/walletTransactionPeerChannel/README.md) | `#54e70c31` |  |
| [`walletTransactionPeerTelegramGift`](../../constructor/walletTransactionPeerTelegramGift/README.md) | `#f4729499` |  |

## Signature

```tl
walletTransactionPeerUser#d4ea706d flags:# user_id:long address:string domain:flags.0?string = WalletTransactionPeer;
walletTransactionPeerAddress#62cc1bc flags:# address:string domain:flags.0?string = WalletTransactionPeer;
walletTransactionPeerOnramp#e595186e flags:# address:string domain:flags.0?string provider_name:string = WalletTransactionPeer;
walletTransactionPeerUnsupported#728bed5a = WalletTransactionPeer;
walletTransactionPeerChannel#54e70c31 flags:# channel_id:long address:string domain:flags.0?string = WalletTransactionPeer;
walletTransactionPeerTelegramGift#f4729499 flags:# own_profile:flags.0?true = WalletTransactionPeer;
```

## Used by

### Contained in 1

[`walletTransaction`](../../constructor/walletTransaction/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
