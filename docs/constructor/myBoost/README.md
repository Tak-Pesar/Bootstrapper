[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / myBoost

# myBoost

Contains information about a single boost slot

```tl
myBoost#c448415c flags:# slot:int peer:flags.0?Peer date:int expires:int cooldown_until_date:flags.1?int = MyBoost;
```

* ID : `#c448415c`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/myBoost/](https://tl.liveproto.dev/constructor/myBoost/)
* Telegram docs : [core.telegram.org/constructor/myBoost](https://core.telegram.org/constructor/myBoost)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `slot` | `int` | Required | Boost slot ID |
| `peer` | [`Peer`](../../type/Peer/README.md) | Optional `flags.0` | If set, indicates this slot is currently occupied, i.e. we are boosting this peer. Note that we can assign multiple boost slots to the same peer |
| `date` | `int` | Required | When (unixtime) we started boosting the peer, 0 otherwise |
| `expires` | `int` | Required | Indicates the (unixtime) expiration date of the boost in peer (0 if peer is not set) |
| `cooldown_until_date` | `int` | Optional `flags.1` | If peer is set, indicates the (unixtime) date after which this boost can be reassigned to another channel |

## Type

[`MyBoost`](../../type/MyBoost/README.md)

## Related

[`boost`](../../constructor/boost/README.md) , [`messageActionBoostApply`](../../constructor/messageActionBoostApply/README.md) , [`updateBotChatBoost`](../../constructor/updateBotChatBoost/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
