[Overview](../../README.md) / [Methods](../../methods.md) / [premium](../../methods.md#premium) / getBoostsList

# premium.getBoostsList

Obtains info about the boosts that were applied to a certain channel or supergroup (admins only)

```tl
premium.getBoostsList#60f67660 flags:# gifts:flags.0?true peer:InputPeer offset:string limit:int = premium.BoostsList;
```

* ID : `#60f67660`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/method/premium.getBoostsList/](https://tl.liveproto.dev/method/premium.getBoostsList/)
* Telegram docs : [core.telegram.org/method/premium.getBoostsList](https://core.telegram.org/method/premium.getBoostsList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `gifts` | `true` | Flag `flags.0` | Whether to return only info about boosts received from gift codes and giveaways created by the channel/supergroup |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The channel/supergroup |
| `offset` | `string` | Required | Offset for pagination, obtained from [premium.boostsList](../../constructor/premium.boostsList/README.md).next\_offset |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`premium.BoostsList`](../../type/premium.BoostsList/README.md)

Constructors that can be returned : [`premium.boostsList`](../../constructor/premium.boostsList/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`premium.getBoostsStatus`](../../method/premium.getBoostsStatus/README.md) , [`premium.getMyBoosts`](../../method/premium.getMyBoosts/README.md) , [`premium.getUserBoosts`](../../method/premium.getUserBoosts/README.md) , [`premium.applyBoost`](../../method/premium.applyBoost/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
