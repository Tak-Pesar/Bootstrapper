[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starsRating

# starsRating

Represents the profile's star rating, see here for more info

```tl
starsRating#1b0e4f07 flags:# level:int current_level_stars:long stars:long next_level_stars:flags.0?long = StarsRating;
```

* ID : `#1b0e4f07`
* Schema : API , Layer 233
* Added : [Layer 210](../../layer/210/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starsRating/](https://tl.liveproto.dev/constructor/starsRating/)
* Telegram docs : [core.telegram.org/constructor/starsRating](https://core.telegram.org/constructor/starsRating)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `level` | `int` | Required | The current level, may be negative |
| `current_level_stars` | `long` | Required | The numerical value of the rating required for the current level |
| `stars` | `long` | Required | Numerical value of the current rating |
| `next_level_stars` | `long` | Optional `flags.0` | The numerical value of the rating required for the next level |

## Type

[`StarsRating`](../../type/StarsRating/README.md)

## Related

[`starGift`](../../constructor/starGift/README.md) , [`starsAmount`](../../constructor/starsAmount/README.md) , [`starsSubscription`](../../constructor/starsSubscription/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputStarsTransaction`](../../constructor/inputStarsTransaction/README.md) , [`prepaidStarsGiveaway`](../../constructor/prepaidStarsGiveaway/README.md) , [`savedStarGift`](../../constructor/savedStarGift/README.md)

## Layer history

* [Layer 210](../../layer/210/README.md) : Added
