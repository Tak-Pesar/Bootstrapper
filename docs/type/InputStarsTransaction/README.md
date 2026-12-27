[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputStarsTransaction

# InputStarsTransaction

Used to fetch info about a Telegram Star transaction

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputStarsTransaction/](https://tl.liveproto.dev/type/InputStarsTransaction/)
* Telegram docs : [core.telegram.org/type/InputStarsTransaction](https://core.telegram.org/type/InputStarsTransaction)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputStarsTransaction`](../../constructor/inputStarsTransaction/README.md) | `#206ae6d1` | Used to fetch info about a Telegram Star transaction |

## Signature

```tl
inputStarsTransaction#206ae6d1 flags:# refund:flags.0?true id:string = InputStarsTransaction;
```

## Used by

### Accepted by 1

[`payments.getStarsTransactionsByID`](../../method/payments.getStarsTransactionsByID/README.md)

## Layer history

* [Layer 183](../../layer/183/README.md) : Added
