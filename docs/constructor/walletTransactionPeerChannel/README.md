[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / walletTransactionPeerChannel

# walletTransactionPeerChannel

```tl
walletTransactionPeerChannel#54e70c31 flags:# channel_id:long address:string domain:flags.0?string = WalletTransactionPeer;
```

* ID : `#54e70c31`
* Schema : API , Layer 233
* Added : [Layer 232](../../layer/232/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/walletTransactionPeerChannel/](https://tl.liveproto.dev/constructor/walletTransactionPeerChannel/)
* Telegram docs : [core.telegram.org/constructor/walletTransactionPeerChannel](https://core.telegram.org/constructor/walletTransactionPeerChannel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `channel_id` | `long` | Required |  |
| `address` | `string` | Required |  |
| `domain` | `string` | Optional `flags.0` |  |

## Type

[`WalletTransactionPeer`](../../type/WalletTransactionPeer/README.md)

Other constructors of this type : [`walletTransactionPeerUser`](../../constructor/walletTransactionPeerUser/README.md) , [`walletTransactionPeerAddress`](../../constructor/walletTransactionPeerAddress/README.md) , [`walletTransactionPeerOnramp`](../../constructor/walletTransactionPeerOnramp/README.md) , [`walletTransactionPeerUnsupported`](../../constructor/walletTransactionPeerUnsupported/README.md) , [`walletTransactionPeerTelegramGift`](../../constructor/walletTransactionPeerTelegramGift/README.md)

## Related

[`walletTransactionPeerAddress`](../../constructor/walletTransactionPeerAddress/README.md) , [`walletTransactionPeerOnramp`](../../constructor/walletTransactionPeerOnramp/README.md) , [`walletTransactionPeerUnsupported`](../../constructor/walletTransactionPeerUnsupported/README.md) , [`walletTransactionPeerUser`](../../constructor/walletTransactionPeerUser/README.md) , [`walletTransactionPeerTelegramGift`](../../constructor/walletTransactionPeerTelegramGift/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md) , [`walletTransaction`](../../constructor/walletTransaction/README.md) , [`inputPeerChannel`](../../constructor/inputPeerChannel/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Added
