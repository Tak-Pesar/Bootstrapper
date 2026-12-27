[Overview](../../README.md) / [Constructors](../../constructors.md) / [premium](../../constructors.md#premium) / myBoosts

# premium.myBoosts

A list of peers we are currently boosting, and how many boost slots we have left

```tl
premium.myBoosts#9ae228e2 my_boosts:Vector<MyBoost> chats:Vector<Chat> users:Vector<User> = premium.MyBoosts;
```

* ID : `#9ae228e2`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/premium.myBoosts/](https://tl.liveproto.dev/constructor/premium.myBoosts/)
* Telegram docs : [core.telegram.org/constructor/premium.myBoosts](https://core.telegram.org/constructor/premium.myBoosts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `my_boosts` | `Vector<`[`MyBoost`](../../type/MyBoost/README.md)`>` | Required | Info about boosted peers and remaining boost slots |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Referenced chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Referenced users |

## Type

[`premium.MyBoosts`](../../type/premium.MyBoosts/README.md)

## Related

[`premium.boostsList`](../../constructor/premium.boostsList/README.md) , [`premium.boostsStatus`](../../constructor/premium.boostsStatus/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
