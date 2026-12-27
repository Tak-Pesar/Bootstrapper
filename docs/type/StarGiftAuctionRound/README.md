[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StarGiftAuctionRound

# StarGiftAuctionRound

Describes one or more rounds of a collectible gift auction , optionally extendable

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StarGiftAuctionRound/](https://tl.liveproto.dev/type/StarGiftAuctionRound/)
* Telegram docs : [core.telegram.org/type/StarGiftAuctionRound](https://core.telegram.org/type/StarGiftAuctionRound)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`starGiftAuctionRound`](../../constructor/starGiftAuctionRound/README.md) | `#3aae0528` | Describes one or more collectible gift auction rounds |
| [`starGiftAuctionRoundExtendable`](../../constructor/starGiftAuctionRoundExtendable/README.md) | `#0aa021e5` | Describes one or more extendable collectible gift auction rounds |

## Signature

```tl
starGiftAuctionRound#3aae0528 num:int duration:int = StarGiftAuctionRound;
starGiftAuctionRoundExtendable#aa021e5 num:int duration:int extend_top:int extend_window:int = StarGiftAuctionRound;
```

## Used by

### Contained in 1

[`starGiftAuctionState`](../../constructor/starGiftAuctionState/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Added
