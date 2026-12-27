[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / setCardStickers

# wallet.setCardStickers

```tl
wallet.setCardStickers#68509ac flags:# stickers:Vector<InputWalletCardSticker> bg_nft_address:flags.0?string = wallet.Card;
```

* ID : `#068509ac`
* Schema : API , Layer 233
* Added : [Layer 232](../../layer/232/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.setCardStickers/](https://tl.liveproto.dev/method/wallet.setCardStickers/)
* Telegram docs : [core.telegram.org/method/wallet.setCardStickers](https://core.telegram.org/method/wallet.setCardStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `stickers` | `Vector<`[`InputWalletCardSticker`](../../type/InputWalletCardSticker/README.md)`>` | Required |  |
| `bg_nft_address` | `string` | Optional `flags.0` |  |

## Result

[`wallet.Card`](../../type/wallet.Card/README.md)

Constructors that can be returned : [`wallet.card`](../../constructor/wallet.card/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Added
