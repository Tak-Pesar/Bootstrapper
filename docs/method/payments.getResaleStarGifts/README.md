[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getResaleStarGifts

# payments.getResaleStarGifts

Get collectible gifts of a specific type currently on resale, see here for more info

```tl
payments.getResaleStarGifts#7a5fa236 flags:# sort_by_price:flags.1?true sort_by_num:flags.2?true for_craft:flags.4?true stars_only:flags.5?true attributes_hash:flags.0?long gift_id:long attributes:flags.3?Vector<StarGiftAttributeId> offset:string limit:int = payments.ResaleStarGifts;
```

* ID : `#7a5fa236`
* Schema : API , Layer 233
* Added : [Layer 203](../../layer/203/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getResaleStarGifts/](https://tl.liveproto.dev/method/payments.getResaleStarGifts/)
* Telegram docs : [core.telegram.org/method/payments.getResaleStarGifts](https://core.telegram.org/method/payments.getResaleStarGifts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `sort_by_price` | `true` | Flag `flags.1` | Sort gifts by price (ascending) |
| `sort_by_num` | `true` | Flag `flags.2` | Sort gifts by number (ascending) |
| `for_craft` | `true` | Flag `flags.4` | Only return collectible gifts that can be bought and used for crafting ; render each returned gift's [starGiftUnique](../../constructor/starGiftUnique/README.md).craft\_chance\_permille as its crafting success contribution |
| `stars_only` | `true` | Flag `flags.5` | Only return gifts that can be bought using Stars |
| `attributes_hash` | `long` | Optional `flags.0` | If a previous call to the method was made and [payments.resaleStarGifts](../../constructor/payments.resaleStarGifts/README.md).attributes\_hash was set, pass it here to avoid returning any results if they haven't changed. Otherwise, set this flag and pass 0 to return [payments.resaleStarGifts](../../constructor/payments.resaleStarGifts/README.md).attributes\_hash and [payments.resaleStarGifts](../../constructor/payments.resaleStarGifts/README.md).attributes, these two fields will not be set if this flag is not set |
| `gift_id` | `long` | Required | Mandatory identifier of the base gift from which the collectible gift was upgraded |
| `attributes` | `Vector<`[`StarGiftAttributeId`](../../type/StarGiftAttributeId/README.md)`>` | Optional `flags.3` | Optionally filter gifts with the specified attributes. If no attributes of a specific type are specified, all attributes of that type are allowed |
| `offset` | `string` | Required | Offset for pagination. If not equal to an empty string, [payments.resaleStarGifts](../../constructor/payments.resaleStarGifts/README.md).counters will not be set to avoid returning the counters every time a new page is fetched |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`payments.ResaleStarGifts`](../../type/payments.ResaleStarGifts/README.md)

Constructors that can be returned : [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STARGIFT_ATTRIBUTE_INVALID` | One of the specified star gift attributes is invalid |
| 400 | `STARGIFT_INVALID` | The passed gift is invalid |

## Related

[`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.getStarsGiftOptions`](../../method/payments.getStarsGiftOptions/README.md) , [`payments.getUniqueStarGift`](../../method/payments.getUniqueStarGift/README.md) , [`payments.getStarGiftActiveAuctions`](../../method/payments.getStarGiftActiveAuctions/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 222](../../layer/222/README.md) : Changed
* [Layer 203](../../layer/203/README.md) : Added
