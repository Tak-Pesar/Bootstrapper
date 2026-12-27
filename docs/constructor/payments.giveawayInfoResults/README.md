[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / giveawayInfoResults

# payments.giveawayInfoResults

A giveaway has ended

```tl
payments.giveawayInfoResults#e175e66f flags:# winner:flags.0?true refunded:flags.1?true start_date:int gift_code_slug:flags.3?string stars_prize:flags.4?long finish_date:int winners_count:int activated_count:flags.2?int = payments.GiveawayInfo;
```

* ID : `#e175e66f`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.giveawayInfoResults/](https://tl.liveproto.dev/constructor/payments.giveawayInfoResults/)
* Telegram docs : [core.telegram.org/constructor/payments.giveawayInfoResults](https://core.telegram.org/constructor/payments.giveawayInfoResults)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `winner` | `true` | Flag `flags.0` | Whether we're one of the winners of this giveaway |
| `refunded` | `true` | Flag `flags.1` | Whether the giveaway was canceled and was fully refunded |
| `start_date` | `int` | Required | Start date of the giveaway |
| `gift_code_slug` | `string` | Optional `flags.3` | If we're one of the winners of this giveaway, contains the Premium gift code, see here for more info on the full giveaway flow |
| `stars_prize` | `long` | Optional `flags.4` | If we're one of the winners of this Telegram Star giveaway, the number Telegram Stars we won |
| `finish_date` | `int` | Required | End date of the giveaway. May be bigger than the end date specified in parameters of the giveaway |
| `winners_count` | `int` | Required | Number of winners in the giveaway |
| `activated_count` | `int` | Optional `flags.2` | Number of winners, which activated their gift codes |

## Type

[`payments.GiveawayInfo`](../../type/payments.GiveawayInfo/README.md)

Other constructors of this type : [`payments.giveawayInfo`](../../constructor/payments.giveawayInfo/README.md)

## Related

[`payments.giveawayInfo`](../../constructor/payments.giveawayInfo/README.md) , [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md) , [`payments.savedInfo`](../../constructor/payments.savedInfo/README.md) , [`payments.validatedRequestedInfo`](../../constructor/payments.validatedRequestedInfo/README.md) , [`payments.uniqueStarGiftValueInfo`](../../constructor/payments.uniqueStarGiftValueInfo/README.md) , [`payments.checkCanSendGiftResultFail`](../../constructor/payments.checkCanSendGiftResultFail/README.md) , [`payments.checkCanSendGiftResultOk`](../../constructor/payments.checkCanSendGiftResultOk/README.md)

## Layer history

* [Layer 187](../../layer/187/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Added
