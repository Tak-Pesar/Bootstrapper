[Overview](../../README.md) / [Methods](../../methods.md) / [premium](../../methods.md#premium) / applyBoost

# premium.applyBoost

Apply one or more boosts to a peer

```tl
premium.applyBoost#6b7da746 flags:# slots:flags.0?Vector<int> peer:InputPeer = premium.MyBoosts;
```

* ID : `#6b7da746`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/method/premium.applyBoost/](https://tl.liveproto.dev/method/premium.applyBoost/)
* Telegram docs : [core.telegram.org/method/premium.applyBoost](https://core.telegram.org/method/premium.applyBoost)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `slots` | `Vector<int>` | Optional `flags.0` | Which boost slots to assign to this peer |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer to boost |

## Result

[`premium.MyBoosts`](../../type/premium.MyBoosts/README.md)

Constructors that can be returned : [`premium.myBoosts`](../../constructor/premium.myBoosts/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOOSTS_EMPTY` | No boost slots were specified |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `SLOTS_EMPTY` | The specified slot list is empty |

## Related

[`premium.getBoostsList`](../../method/premium.getBoostsList/README.md) , [`premium.getBoostsStatus`](../../method/premium.getBoostsStatus/README.md) , [`premium.getMyBoosts`](../../method/premium.getMyBoosts/README.md) , [`premium.getUserBoosts`](../../method/premium.getUserBoosts/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
