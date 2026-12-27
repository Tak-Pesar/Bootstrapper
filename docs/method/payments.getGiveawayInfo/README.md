[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getGiveawayInfo

# payments.getGiveawayInfo

Obtain information about a Telegram Premium giveaway

```tl
payments.getGiveawayInfo#f4239425 peer:InputPeer msg_id:int = payments.GiveawayInfo;
```

* ID : `#f4239425`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getGiveawayInfo/](https://tl.liveproto.dev/method/payments.getGiveawayInfo/)
* Telegram docs : [core.telegram.org/method/payments.getGiveawayInfo](https://core.telegram.org/method/payments.getGiveawayInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer where the giveaway was posted |
| `msg_id` | `int` | Required | Message ID of the [messageActionGiveawayLaunch](../../constructor/messageActionGiveawayLaunch/README.md) service message |

## Result

[`payments.GiveawayInfo`](../../type/payments.GiveawayInfo/README.md)

Constructors that can be returned : [`payments.giveawayInfo`](../../constructor/payments.giveawayInfo/README.md) , [`payments.giveawayInfoResults`](../../constructor/payments.giveawayInfoResults/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.getSavedInfo`](../../method/payments.getSavedInfo/README.md) , [`payments.getStarsGiveawayOptions`](../../method/payments.getStarsGiveawayOptions/README.md) , [`payments.getUniqueStarGiftValueInfo`](../../method/payments.getUniqueStarGiftValueInfo/README.md) , [`payments.clearSavedInfo`](../../method/payments.clearSavedInfo/README.md) , [`payments.launchPrepaidGiveaway`](../../method/payments.launchPrepaidGiveaway/README.md) , [`payments.validateRequestedInfo`](../../method/payments.validateRequestedInfo/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
