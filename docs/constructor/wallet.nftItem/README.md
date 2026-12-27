[Overview](../../README.md) / [Constructors](../../constructors.md) / [wallet](../../constructors.md#wallet) / nftItem

# wallet.nftItem

```tl
wallet.nftItem#173dfaf3 flags:# collection_address:flags.0?string address:string owner_address:string index:string name:flags.1?string description:flags.2?string image:flags.3?WebDocument image_small:flags.4?WebDocument content_url:flags.5?WebDocument lottie:flags.6?WebDocument attributes:flags.7?Vector<wallet.NftAttribute> extra:flags.8?DataJSON gift:flags.9?StarGift = wallet.NftItem;
```

* ID : `#173dfaf3`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/wallet.nftItem/](https://tl.liveproto.dev/constructor/wallet.nftItem/)
* Telegram docs : [core.telegram.org/constructor/wallet.nftItem](https://core.telegram.org/constructor/wallet.nftItem)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `collection_address` | `string` | Optional `flags.0` |  |
| `address` | `string` | Required |  |
| `owner_address` | `string` | Required |  |
| `index` | `string` | Required |  |
| `name` | `string` | Optional `flags.1` |  |
| `description` | `string` | Optional `flags.2` |  |
| `image` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.3` |  |
| `image_small` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.4` |  |
| `content_url` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.5` |  |
| `lottie` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.6` |  |
| `attributes` | `Vector<`[`wallet.NftAttribute`](../../type/wallet.NftAttribute/README.md)`>` | Optional `flags.7` |  |
| `extra` | [`DataJSON`](../../type/DataJSON/README.md) | Optional `flags.8` |  |
| `gift` | [`StarGift`](../../type/StarGift/README.md) | Optional `flags.9` |  |

## Type

[`wallet.NftItem`](../../type/wallet.NftItem/README.md)

## Related

[`wallet.nftItems`](../../constructor/wallet.nftItems/README.md) , [`wallet.nftAttribute`](../../constructor/wallet.nftAttribute/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Changed
* [Layer 230](../../layer/230/README.md) : Added
