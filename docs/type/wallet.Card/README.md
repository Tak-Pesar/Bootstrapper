[Overview](../../README.md) / [Types](../../types.md) / [wallet](../../types.md#wallet) / Card

# wallet.Card

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/wallet.Card/](https://tl.liveproto.dev/type/wallet.Card/)
* Telegram docs : [core.telegram.org/type/wallet.Card](https://core.telegram.org/type/wallet.Card)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`wallet.card`](../../constructor/wallet.card/README.md) | `#8ed043b1` |  |

## Signature

```tl
wallet.card#8ed043b1 flags:# stickers:flags.0?Vector<wallet.CardSticker> bg_nft_item:flags.1?wallet.NftItem address:string balance:long = wallet.Card;
```

## Used by

### Returned by 1

[`wallet.setCardStickers`](../../method/wallet.setCardStickers/README.md)

### Contained in 4

[`updateBotWidgetCopyQuery`](../../constructor/updateBotWidgetCopyQuery/README.md) , [`updateBotWidgetQuery`](../../constructor/updateBotWidgetQuery/README.md) , [`updateInlineBotWidgetQuery`](../../constructor/updateInlineBotWidgetQuery/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Added
