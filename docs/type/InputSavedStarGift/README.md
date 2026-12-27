[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputSavedStarGift

# InputSavedStarGift

Points to a gift

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputSavedStarGift/](https://tl.liveproto.dev/type/InputSavedStarGift/)
* Telegram docs : [core.telegram.org/type/InputSavedStarGift](https://core.telegram.org/type/InputSavedStarGift)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputSavedStarGiftUser`](../../constructor/inputSavedStarGiftUser/README.md) | `#69279795` | A gift received in a private chat with another user |
| [`inputSavedStarGiftChat`](../../constructor/inputSavedStarGiftChat/README.md) | `#f101aa7f` | A gift received by a channel we own |
| [`inputSavedStarGiftSlug`](../../constructor/inputSavedStarGiftSlug/README.md) | `#2085c238` | Points to a collectible gift obtained from a collectible gift link |

## Signature

```tl
inputSavedStarGiftUser#69279795 msg_id:int = InputSavedStarGift;
inputSavedStarGiftChat#f101aa7f peer:InputPeer saved_id:long = InputSavedStarGift;
inputSavedStarGiftSlug#2085c238 slug:string = InputSavedStarGift;
```

## Used by

### Accepted by 13

[`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.createStarGiftCollection`](../../method/payments.createStarGiftCollection/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getStarGiftWithdrawalUrl`](../../method/payments.getStarGiftWithdrawalUrl/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md) , [`payments.toggleStarGiftsPinnedToTop`](../../method/payments.toggleStarGiftsPinnedToTop/README.md) , [`payments.transferStarGift`](../../method/payments.transferStarGift/README.md) , [`payments.updateStarGiftCollection`](../../method/payments.updateStarGiftCollection/README.md) , [`payments.updateStarGiftPrice`](../../method/payments.updateStarGiftPrice/README.md) , [`payments.upgradeStarGift`](../../method/payments.upgradeStarGift/README.md) , [`payments.withdrawStarGift`](../../method/payments.withdrawStarGift/README.md)

### Contained in 4

[`inputInvoiceStarGiftDropOriginalDetails`](../../constructor/inputInvoiceStarGiftDropOriginalDetails/README.md) , [`inputInvoiceStarGiftTransfer`](../../constructor/inputInvoiceStarGiftTransfer/README.md) , [`inputInvoiceStarGiftUpgrade`](../../constructor/inputInvoiceStarGiftUpgrade/README.md) , [`inputShareThemeGift`](../../constructor/inputShareThemeGift/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Added
