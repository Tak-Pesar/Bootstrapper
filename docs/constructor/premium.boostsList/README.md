[Overview](../../README.md) / [Constructors](../../constructors.md) / [premium](../../constructors.md#premium) / boostsList

# premium.boostsList

List of boosts that were applied to a peer by multiple users

```tl
premium.boostsList#86f8613c flags:# count:int boosts:Vector<Boost> next_offset:flags.0?string users:Vector<User> = premium.BoostsList;
```

* ID : `#86f8613c`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/premium.boostsList/](https://tl.liveproto.dev/constructor/premium.boostsList/)
* Telegram docs : [core.telegram.org/constructor/premium.boostsList](https://core.telegram.org/constructor/premium.boostsList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `count` | `int` | Required | Total number of results |
| `boosts` | `Vector<`[`Boost`](../../type/Boost/README.md)`>` | Required | Boosts |
| `next_offset` | `string` | Optional `flags.0` | Offset that can be used for pagination |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`premium.BoostsList`](../../type/premium.BoostsList/README.md)

## Related

[`premium.boostsStatus`](../../constructor/premium.boostsStatus/README.md) , [`premium.myBoosts`](../../constructor/premium.myBoosts/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
