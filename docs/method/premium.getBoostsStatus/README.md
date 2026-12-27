[Overview](../../README.md) / [Methods](../../methods.md) / [premium](../../methods.md#premium) / getBoostsStatus

# premium.getBoostsStatus

Gets the current number of boosts of a channel/supergroup

```tl
premium.getBoostsStatus#42f1f61 peer:InputPeer = premium.BoostsStatus;
```

* ID : `#042f1f61`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/method/premium.getBoostsStatus/](https://tl.liveproto.dev/method/premium.getBoostsStatus/)
* Telegram docs : [core.telegram.org/method/premium.getBoostsStatus](https://core.telegram.org/method/premium.getBoostsStatus)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer |

## Result

[`premium.BoostsStatus`](../../type/premium.BoostsStatus/README.md)

Constructors that can be returned : [`premium.boostsStatus`](../../constructor/premium.boostsStatus/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`premium.getBoostsList`](../../method/premium.getBoostsList/README.md) , [`premium.getMyBoosts`](../../method/premium.getMyBoosts/README.md) , [`premium.getUserBoosts`](../../method/premium.getUserBoosts/README.md) , [`premium.applyBoost`](../../method/premium.applyBoost/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
