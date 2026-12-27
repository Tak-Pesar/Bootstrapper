[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / ResaleStarGifts

# payments.ResaleStarGifts

List of gifts currently on resale

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.ResaleStarGifts/](https://tl.liveproto.dev/type/payments.ResaleStarGifts/)
* Telegram docs : [core.telegram.org/type/payments.ResaleStarGifts](https://core.telegram.org/type/payments.ResaleStarGifts)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) | `#947a12df` | List of gifts currently on resale |

## Signature

```tl
payments.resaleStarGifts#947a12df flags:# count:int gifts:Vector<StarGift> next_offset:flags.0?string attributes:flags.1?Vector<StarGiftAttribute> attributes_hash:flags.1?long chats:Vector<Chat> counters:flags.2?Vector<StarGiftAttributeCounter> users:Vector<User> = payments.ResaleStarGifts;
```

## Used by

### Returned by 1

[`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md)

## Layer history

* [Layer 203](../../layer/203/README.md) : Added
