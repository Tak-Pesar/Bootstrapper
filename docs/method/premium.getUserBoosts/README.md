[Overview](../../README.md) / [Methods](../../methods.md) / [premium](../../methods.md#premium) / getUserBoosts

# premium.getUserBoosts

Returns the lists of boost that were applied to a channel/supergroup by a specific user (admins only)

```tl
premium.getUserBoosts#39854d1f peer:InputPeer user_id:InputUser = premium.BoostsList;
```

* ID : `#39854d1f`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/method/premium.getUserBoosts/](https://tl.liveproto.dev/method/premium.getUserBoosts/)
* Telegram docs : [core.telegram.org/method/premium.getUserBoosts](https://core.telegram.org/method/premium.getUserBoosts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The channel/supergroup |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user |

## Result

[`premium.BoostsList`](../../type/premium.BoostsList/README.md)

Constructors that can be returned : [`premium.boostsList`](../../constructor/premium.boostsList/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`premium.getBoostsList`](../../method/premium.getBoostsList/README.md) , [`premium.getBoostsStatus`](../../method/premium.getBoostsStatus/README.md) , [`premium.getMyBoosts`](../../method/premium.getMyBoosts/README.md) , [`premium.applyBoost`](../../method/premium.applyBoost/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
