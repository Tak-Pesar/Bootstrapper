[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Boost

# Boost

Info about one or more boosts applied by a specific user

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Boost/](https://tl.liveproto.dev/type/Boost/)
* Telegram docs : [core.telegram.org/type/Boost](https://core.telegram.org/type/Boost)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`boost`](../../constructor/boost/README.md) | `#4b3e14d6` | Info about one or more boosts applied by a specific user |

## Signature

```tl
boost#4b3e14d6 flags:# gift:flags.1?true giveaway:flags.2?true unclaimed:flags.3?true id:string user_id:flags.0?long giveaway_msg_id:flags.2?int date:int expires:int used_gift_slug:flags.4?string multiplier:flags.5?int stars:flags.6?long = Boost;
```

## Used by

### Contained in 2

[`premium.boostsList`](../../constructor/premium.boostsList/README.md) , [`updateBotChatBoost`](../../constructor/updateBotChatBoost/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
