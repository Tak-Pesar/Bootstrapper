[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PrepaidGiveaway

# PrepaidGiveaway

Contains info about a prepaid giveaway

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PrepaidGiveaway/](https://tl.liveproto.dev/type/PrepaidGiveaway/)
* Telegram docs : [core.telegram.org/type/PrepaidGiveaway](https://core.telegram.org/type/PrepaidGiveaway)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`prepaidGiveaway`](../../constructor/prepaidGiveaway/README.md) | `#b2539d54` | Contains info about a prepaid giveaway |
| [`prepaidStarsGiveaway`](../../constructor/prepaidStarsGiveaway/README.md) | `#9a9d77e0` | Contains info about a prepaid Telegram Star giveaway |

## Signature

```tl
prepaidGiveaway#b2539d54 id:long months:int quantity:int date:int = PrepaidGiveaway;
prepaidStarsGiveaway#9a9d77e0 id:long stars:long quantity:int boosts:int date:int = PrepaidGiveaway;
```

## Used by

### Contained in 1

[`premium.boostsStatus`](../../constructor/premium.boostsStatus/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
