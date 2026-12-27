[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / boost

# boost

Info about one or more boosts applied by a specific user

```tl
boost#4b3e14d6 flags:# gift:flags.1?true giveaway:flags.2?true unclaimed:flags.3?true id:string user_id:flags.0?long giveaway_msg_id:flags.2?int date:int expires:int used_gift_slug:flags.4?string multiplier:flags.5?int stars:flags.6?long = Boost;
```

* ID : `#4b3e14d6`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/boost/](https://tl.liveproto.dev/constructor/boost/)
* Telegram docs : [core.telegram.org/constructor/boost](https://core.telegram.org/constructor/boost)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `gift` | `true` | Flag `flags.1` | Whether this boost was applied because the channel/supergroup directly gifted a subscription to the user |
| `giveaway` | `true` | Flag `flags.2` | Whether this boost was applied because the user was chosen in a giveaway started by the channel/supergroup |
| `unclaimed` | `true` | Flag `flags.3` | If set, the user hasn't yet invoked [payments.applyGiftCode](../../method/payments.applyGiftCode/README.md) to claim a subscription gifted directly or in a giveaway by the channel |
| `id` | `string` | Required | Unique ID for this set of boosts |
| `user_id` | `long` | Optional `flags.0` | ID of the user that applied the boost |
| `giveaway_msg_id` | `int` | Optional `flags.2` | The message ID of the giveaway |
| `date` | `int` | Required | When was the boost applied |
| `expires` | `int` | Required | When does the boost expire |
| `used_gift_slug` | `string` | Optional `flags.4` | The created Telegram Premium gift code, only set if either gift or giveaway are set AND it is either a gift code for the currently logged in user or if it was already claimed |
| `multiplier` | `int` | Optional `flags.5` | If set, this boost counts as multiplier boosts, otherwise it counts as a single boost |
| `stars` | `long` | Optional `flags.6` | Number of Telegram Stars distributed among the winners of the giveaway |

## Type

[`Boost`](../../type/Boost/README.md)

## Related

[`myBoost`](../../constructor/myBoost/README.md) , [`messageActionBoostApply`](../../constructor/messageActionBoostApply/README.md) , [`updateBotChatBoost`](../../constructor/updateBotChatBoost/README.md)

## Layer history

* [Layer 187](../../layer/187/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Added
