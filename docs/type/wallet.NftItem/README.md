[Overview](../../README.md) / [Types](../../types.md) / [wallet](../../types.md#wallet) / NftItem

# wallet.NftItem

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/wallet.NftItem/](https://tl.liveproto.dev/type/wallet.NftItem/)
* Telegram docs : [core.telegram.org/type/wallet.NftItem](https://core.telegram.org/type/wallet.NftItem)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`wallet.nftItem`](../../constructor/wallet.nftItem/README.md) | `#173dfaf3` |  |

## Signature

```tl
wallet.nftItem#173dfaf3 flags:# collection_address:flags.0?string address:string owner_address:string index:string name:flags.1?string description:flags.2?string image:flags.3?WebDocument image_small:flags.4?WebDocument content_url:flags.5?WebDocument lottie:flags.6?WebDocument attributes:flags.7?Vector<wallet.NftAttribute> extra:flags.8?DataJSON gift:flags.9?StarGift = wallet.NftItem;
```

## Used by

### Contained in 4

[`wallet.card`](../../constructor/wallet.card/README.md) , [`wallet.cardSticker`](../../constructor/wallet.cardSticker/README.md) , [`wallet.nftItems`](../../constructor/wallet.nftItems/README.md) , [`walletTransaction`](../../constructor/walletTransaction/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
