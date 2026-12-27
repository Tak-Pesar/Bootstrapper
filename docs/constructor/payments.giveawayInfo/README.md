[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / giveawayInfo

# payments.giveawayInfo

Contains info about an ongoing giveaway

```tl
payments.giveawayInfo#4367daa0 flags:# participating:flags.0?true preparing_results:flags.3?true start_date:int joined_too_early_date:flags.1?int admin_disallowed_chat_id:flags.2?long disallowed_country:flags.4?string = payments.GiveawayInfo;
```

* ID : `#4367daa0`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.giveawayInfo/](https://tl.liveproto.dev/constructor/payments.giveawayInfo/)
* Telegram docs : [core.telegram.org/constructor/payments.giveawayInfo](https://core.telegram.org/constructor/payments.giveawayInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `participating` | `true` | Flag `flags.0` | The current user is participating in the giveaway |
| `preparing_results` | `true` | Flag `flags.3` | If set, the giveaway has ended and the results are being prepared |
| `start_date` | `int` | Required | When was the giveaway started |
| `joined_too_early_date` | `int` | Optional `flags.1` | The current user can't participate in the giveaway, because they were already a member of the channel when the giveaway started, and the only\_new\_subscribers was set when starting the giveaway |
| `admin_disallowed_chat_id` | `long` | Optional `flags.2` | If set, the current user can't participate in the giveaway, because they are an administrator in one of the channels (ID specified in this flag) that created the giveaway |
| `disallowed_country` | `string` | Optional `flags.4` | If set, the current user can't participate in this giveaway, because their phone number is from the specified disallowed country (specified as a two-letter ISO 3166-1 alpha-2 country code) |

## Type

[`payments.GiveawayInfo`](../../type/payments.GiveawayInfo/README.md)

Other constructors of this type : [`payments.giveawayInfoResults`](../../constructor/payments.giveawayInfoResults/README.md)

## Related

[`payments.giveawayInfoResults`](../../constructor/payments.giveawayInfoResults/README.md) , [`payments.savedInfo`](../../constructor/payments.savedInfo/README.md) , [`payments.validatedRequestedInfo`](../../constructor/payments.validatedRequestedInfo/README.md) , [`payments.uniqueStarGiftValueInfo`](../../constructor/payments.uniqueStarGiftValueInfo/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
