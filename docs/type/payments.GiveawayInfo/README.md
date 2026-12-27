[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / GiveawayInfo

# payments.GiveawayInfo

Info about a Telegram Premium Giveaway

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.GiveawayInfo/](https://tl.liveproto.dev/type/payments.GiveawayInfo/)
* Telegram docs : [core.telegram.org/type/payments.GiveawayInfo](https://core.telegram.org/type/payments.GiveawayInfo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.giveawayInfo`](../../constructor/payments.giveawayInfo/README.md) | `#4367daa0` | Contains info about an ongoing giveaway |
| [`payments.giveawayInfoResults`](../../constructor/payments.giveawayInfoResults/README.md) | `#e175e66f` | A giveaway has ended |

## Signature

```tl
payments.giveawayInfo#4367daa0 flags:# participating:flags.0?true preparing_results:flags.3?true start_date:int joined_too_early_date:flags.1?int admin_disallowed_chat_id:flags.2?long disallowed_country:flags.4?string = payments.GiveawayInfo;
payments.giveawayInfoResults#e175e66f flags:# winner:flags.0?true refunded:flags.1?true start_date:int gift_code_slug:flags.3?string stars_prize:flags.4?long finish_date:int winners_count:int activated_count:flags.2?int = payments.GiveawayInfo;
```

## Used by

### Returned by 1

[`payments.getGiveawayInfo`](../../method/payments.getGiveawayInfo/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
