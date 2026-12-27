[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MyBoost

# MyBoost

Contains information about a single boost slot

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MyBoost/](https://tl.liveproto.dev/type/MyBoost/)
* Telegram docs : [core.telegram.org/type/MyBoost](https://core.telegram.org/type/MyBoost)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`myBoost`](../../constructor/myBoost/README.md) | `#c448415c` | Contains information about a single boost slot |

## Signature

```tl
myBoost#c448415c flags:# slot:int peer:flags.0?Peer date:int expires:int cooldown_until_date:flags.1?int = MyBoost;
```

## Used by

### Contained in 1

[`premium.myBoosts`](../../constructor/premium.myBoosts/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
