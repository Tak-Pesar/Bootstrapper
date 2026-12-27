[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starsAmount

# starsAmount

Describes a real (i.e. possibly decimal) amount of Telegram Stars

```tl
starsAmount#bbb6b4a3 amount:long nanos:int = StarsAmount;
```

* ID : `#bbb6b4a3`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starsAmount/](https://tl.liveproto.dev/constructor/starsAmount/)
* Telegram docs : [core.telegram.org/constructor/starsAmount](https://core.telegram.org/constructor/starsAmount)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `amount` | `long` | Required | The integer amount of Telegram Stars |
| `nanos` | `int` | Required | The decimal amount of Telegram Stars, expressed as nanostars (i.e. 1 nanostar is equal to 1/1\_000\_000\_000th (one billionth) of a Telegram Star). This field may also be negative (the allowed range is from -999\_999\_999 to 999\_999\_999) |

## Type

[`StarsAmount`](../../type/StarsAmount/README.md)

Other constructors of this type : [`starsTonAmount`](../../constructor/starsTonAmount/README.md)

## Related

[`starsTonAmount`](../../constructor/starsTonAmount/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`starsRating`](../../constructor/starsRating/README.md) , [`starsSubscription`](../../constructor/starsSubscription/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputStarsTransaction`](../../constructor/inputStarsTransaction/README.md) , [`prepaidStarsGiveaway`](../../constructor/prepaidStarsGiveaway/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
