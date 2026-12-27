[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarsAmount

# StarsAmount

Describes a real (i.e. possibly decimal) amount of Telegram Stars

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarsAmount/](https://tl.liveproto.dev/type/StarsAmount/)
* Telegram docs : [core.telegram.org/type/StarsAmount](https://core.telegram.org/type/StarsAmount)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starsAmount`](../../constructor/starsAmount/README.md) | `#bbb6b4a3` | Describes a real (i.e. possibly decimal) amount of Telegram Stars |
| [`starsTonAmount`](../../constructor/starsTonAmount/README.md) | `#74aee3e0` | Describes an amount of Gram in nanograms (i.e. 1/1\_000\_000\_000 of a Gram) |

## Signature

```tl
starsAmount#bbb6b4a3 amount:long nanos:int = StarsAmount;
starsTonAmount#74aee3e0 amount:long = StarsAmount;
```

## Used by

### Accepted by 2

[`payments.sendStarGiftOffer`](../../method/payments.sendStarGiftOffer/README.md) , [`payments.updateStarGiftPrice`](../../method/payments.updateStarGiftPrice/README.md)

### Contained in 12

[`messageActionStarGiftPurchaseOffer`](../../constructor/messageActionStarGiftPurchaseOffer/README.md) , [`messageActionStarGiftPurchaseOfferDeclined`](../../constructor/messageActionStarGiftPurchaseOfferDeclined/README.md) , [`messageActionStarGiftUnique`](../../constructor/messageActionStarGiftUnique/README.md) , [`messageActionSuggestedPostApproval`](../../constructor/messageActionSuggestedPostApproval/README.md) , [`messageActionSuggestedPostSuccess`](../../constructor/messageActionSuggestedPostSuccess/README.md) , [`payments.starsStatus`](../../constructor/payments.starsStatus/README.md) , [`starGiftUnique`](../../constructor/starGiftUnique/README.md) , [`starRefProgram`](../../constructor/starRefProgram/README.md) , [`starsRevenueStatus`](../../constructor/starsRevenueStatus/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md) , [`suggestedPost`](../../constructor/suggestedPost/README.md) , [`updateStarsBalance`](../../constructor/updateStarsBalance/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
