[Overview](../../README.md) / [Constructors](../../constructors.md) / [wallet](../../constructors.md#wallet) / card

# wallet.card

```tl
wallet.card#8ed043b1 flags:# stickers:flags.0?Vector<wallet.CardSticker> bg_nft_item:flags.1?wallet.NftItem address:string balance:long = wallet.Card;
```

* ID : `#8ed043b1`
* Schema : API , Layer 233
* Added : [Layer 232](../../layer/232/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/wallet.card/](https://tl.liveproto.dev/constructor/wallet.card/)
* Telegram docs : [core.telegram.org/constructor/wallet.card](https://core.telegram.org/constructor/wallet.card)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `stickers` | `Vector<`[`wallet.CardSticker`](../../type/wallet.CardSticker/README.md)`>` | Optional `flags.0` |  |
| `bg_nft_item` | [`wallet.NftItem`](../../type/wallet.NftItem/README.md) | Optional `flags.1` |  |
| `address` | `string` | Required |  |
| `balance` | `long` | Required |  |

## Type

[`wallet.Card`](../../type/wallet.Card/README.md)

## Related

[`wallet.cardSticker`](../../constructor/wallet.cardSticker/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Added
