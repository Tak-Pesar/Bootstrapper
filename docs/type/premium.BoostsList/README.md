[Overview](../../README.md) / [Types](../../types.md) / [premium](../../types.md#premium) / BoostsList

# premium.BoostsList

List of boosts that were applied to a peer by multiple users

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/premium.BoostsList/](https://tl.liveproto.dev/type/premium.BoostsList/)
* Telegram docs : [core.telegram.org/type/premium.BoostsList](https://core.telegram.org/type/premium.BoostsList)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`premium.boostsList`](../../constructor/premium.boostsList/README.md) | `#86f8613c` | List of boosts that were applied to a peer by multiple users |

## Signature

```tl
premium.boostsList#86f8613c flags:# count:int boosts:Vector<Boost> next_offset:flags.0?string users:Vector<User> = premium.BoostsList;
```

## Used by

### Returned by 2

[`premium.getBoostsList`](../../method/premium.getBoostsList/README.md) , [`premium.getUserBoosts`](../../method/premium.getUserBoosts/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
