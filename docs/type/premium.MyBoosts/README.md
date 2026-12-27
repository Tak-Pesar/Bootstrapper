[Overview](../../README.md) / [Types](../../types.md) / [premium](../../types.md#premium) / MyBoosts

# premium.MyBoosts

A list of peers we are currently boosting, and how many boost slots we have left

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/premium.MyBoosts/](https://tl.liveproto.dev/type/premium.MyBoosts/)
* Telegram docs : [core.telegram.org/type/premium.MyBoosts](https://core.telegram.org/type/premium.MyBoosts)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`premium.myBoosts`](../../constructor/premium.myBoosts/README.md) | `#9ae228e2` | A list of peers we are currently boosting, and how many boost slots we have left |

## Signature

```tl
premium.myBoosts#9ae228e2 my_boosts:Vector<MyBoost> chats:Vector<Chat> users:Vector<User> = premium.MyBoosts;
```

## Used by

### Returned by 2

[`premium.applyBoost`](../../method/premium.applyBoost/README.md) , [`premium.getMyBoosts`](../../method/premium.getMyBoosts/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
