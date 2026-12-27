[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / checkedGiftCode

# payments.checkedGiftCode

Contains info about a Telegram Premium giftcode link

```tl
payments.checkedGiftCode#eb983f8f flags:# via_giveaway:flags.2?true from_id:flags.4?Peer giveaway_msg_id:flags.3?int to_id:flags.0?long date:int days:int used_date:flags.1?int chats:Vector<Chat> users:Vector<User> = payments.CheckedGiftCode;
```

* ID : `#eb983f8f`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.checkedGiftCode/](https://tl.liveproto.dev/constructor/payments.checkedGiftCode/)
* Telegram docs : [core.telegram.org/constructor/payments.checkedGiftCode](https://core.telegram.org/constructor/payments.checkedGiftCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `via_giveaway` | `true` | Flag `flags.2` | Whether this giftcode was created by a giveaway |
| `from_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.4` | The peer that created the gift code |
| `giveaway_msg_id` | `int` | Optional `flags.3` | Message ID of the giveaway in the channel specified in from\_id |
| `to_id` | `long` | Optional `flags.0` | The destination user of the gift |
| `date` | `int` | Required | Creation date of the gift code |
| `days` | `int` | Required | Duration of the gifted Telegram Premium subscription, in days |
| `used_date` | `int` | Optional `flags.1` | When was the giftcode imported, if it was imported |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`payments.CheckedGiftCode`](../../type/payments.CheckedGiftCode/README.md)

## Related

[`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.starGiftActiveAuctions`](../../constructor/payments.starGiftActiveAuctions/README.md) , [`payments.starGiftAuctionState`](../../constructor/payments.starGiftAuctionState/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 168](../../layer/168/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Added
