[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / resaleStarGifts

# payments.resaleStarGifts

List of gifts currently on resale

```tl
payments.resaleStarGifts#947a12df flags:# count:int gifts:Vector<StarGift> next_offset:flags.0?string attributes:flags.1?Vector<StarGiftAttribute> attributes_hash:flags.1?long chats:Vector<Chat> counters:flags.2?Vector<StarGiftAttributeCounter> users:Vector<User> = payments.ResaleStarGifts;
```

* ID : `#947a12df`
* Schema : API , Layer 233
* Added : [Layer 203](../../layer/203/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.resaleStarGifts/](https://tl.liveproto.dev/constructor/payments.resaleStarGifts/)
* Telegram docs : [core.telegram.org/constructor/payments.resaleStarGifts](https://core.telegram.org/constructor/payments.resaleStarGifts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `count` | `int` | Required | Total number of results |
| `gifts` | `Vector<`[`StarGift`](../../type/StarGift/README.md)`>` | Required | Collectible gifts on resale (may be less than count, in which case next\_offset will be set) |
| `next_offset` | `string` | Optional `flags.0` | Offset for pagination, pass this to [payments.getResaleStarGifts](../../method/payments.getResaleStarGifts/README.md).offset to fetch the next results |
| `attributes` | `Vector<`[`StarGiftAttribute`](../../type/StarGiftAttribute/README.md)`>` | Optional `flags.1` | Possible gift attributes, only set if [payments.getResaleStarGifts](../../method/payments.getResaleStarGifts/README.md).attributes\_hash is set (on the first call, it must be equal to 0) |
| `attributes_hash` | `long` | Optional `flags.1` | Hash of the attributes field, pass this to [payments.getResaleStarGifts](../../method/payments.getResaleStarGifts/README.md).attributes\_hash to avoid returning any attributes (flag not set) if they haven't changed |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in the attributes |
| `counters` | `Vector<`[`StarGiftAttributeCounter`](../../type/StarGiftAttributeCounter/README.md)`>` | Optional `flags.2` | Indicates the total number of gifts that have a specific attribute, only set if [payments.getResaleStarGifts](../../method/payments.getResaleStarGifts/README.md).offset is empty (since this field is not related to the current result page but to all of them, it's only returned on the first page) |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in the attributes |

## Type

[`payments.ResaleStarGifts`](../../type/payments.ResaleStarGifts/README.md)

## Related

[`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.starGiftActiveAuctions`](../../constructor/payments.starGiftActiveAuctions/README.md) , [`payments.starGiftAuctionState`](../../constructor/payments.starGiftAuctionState/README.md) , [`payments.starGiftDepositPayload`](../../constructor/payments.starGiftDepositPayload/README.md)

## Layer history

* [Layer 203](../../layer/203/README.md) : Added
