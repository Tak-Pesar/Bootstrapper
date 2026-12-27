[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / connectedBotStarRef

# connectedBotStarRef

Info about an active affiliate program we have with a Mini App

```tl
connectedBotStarRef#19a13f71 flags:# revoked:flags.1?true url:string date:int bot_id:long commission_permille:int duration_months:flags.0?int participants:long revenue:long = ConnectedBotStarRef;
```

* ID : `#19a13f71`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/connectedBotStarRef/](https://tl.liveproto.dev/constructor/connectedBotStarRef/)
* Telegram docs : [core.telegram.org/constructor/connectedBotStarRef](https://core.telegram.org/constructor/connectedBotStarRef)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `revoked` | `true` | Flag `flags.1` | If set, this affiliation was revoked by the affiliate using [payments.editConnectedStarRefBot](../../method/payments.editConnectedStarRefBot/README.md), or by the affiliation program owner using [bots.updateStarRefProgram](../../method/bots.updateStarRefProgram/README.md) |
| `url` | `string` | Required | Referral link to be shared |
| `date` | `int` | Required | When did we affiliate with bot\_id |
| `bot_id` | `long` | Required | ID of the mini app that created the affiliate program |
| `commission_permille` | `int` | Required | The number of Telegram Stars received by the affiliate for each 1000 Telegram Stars received by bot\_id |
| `duration_months` | `int` | Optional `flags.0` | Number of months the program will be active; if not set, there is no expiration date |
| `participants` | `long` | Required | The number of users that used the affiliate program |
| `revenue` | `long` | Required | The number of Telegram Stars that were earned by the affiliate program |

## Type

[`ConnectedBotStarRef`](../../type/ConnectedBotStarRef/README.md)

## Related

[`connectedBot`](../../constructor/connectedBot/README.md) , [`starRefProgram`](../../constructor/starRefProgram/README.md) , [`updateBotStarsSubscription`](../../constructor/updateBotStarsSubscription/README.md) , [`starsTransactionPeerPremiumBot`](../../constructor/starsTransactionPeerPremiumBot/README.md) , [`inputInvoiceBusinessBotTransferStars`](../../constructor/inputInvoiceBusinessBotTransferStars/README.md) , [`botApp`](../../constructor/botApp/README.md) , [`botCommand`](../../constructor/botCommand/README.md) , [`botInfo`](../../constructor/botInfo/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
