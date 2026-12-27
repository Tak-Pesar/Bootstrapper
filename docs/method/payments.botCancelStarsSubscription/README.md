[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / botCancelStarsSubscription

# payments.botCancelStarsSubscription

Cancel a bot subscription

```tl
payments.botCancelStarsSubscription#6dfa0622 flags:# restore:flags.0?true user_id:InputUser charge_id:string = Bool;
```

* ID : `#6dfa0622`
* Schema : API , Layer 233
* Added : [Layer 193](../../layer/193/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.botCancelStarsSubscription/](https://tl.liveproto.dev/method/payments.botCancelStarsSubscription/)
* Telegram docs : [core.telegram.org/method/payments.botCancelStarsSubscription](https://core.telegram.org/method/payments.botCancelStarsSubscription)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `restore` | `true` | Flag `flags.0` | If not set, disables autorenewal of the subscriptions, and prevents the user from reactivating the subscription once the current period expires: a subscription cancelled by the bot will have the [starsSubscription](../../constructor/starsSubscription/README.md).bot\_canceled flag set. The bot can can partially undo this operation by setting this flag: this will allow the user to reactivate the subscription |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The ID of the user whose subscription should be (un)cancelled |
| `charge_id` | `string` | Required | The provider\_charge\_id from the [messageActionPaymentSentMe](../../constructor/messageActionPaymentSentMe/README.md) service message sent to the bot for the first subscription payment |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHARGE_ID_INVALID` | The specified charge\_id is invalid |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`payments.changeStarsSubscription`](../../method/payments.changeStarsSubscription/README.md) , [`payments.fulfillStarsSubscription`](../../method/payments.fulfillStarsSubscription/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md) , [`payments.connectStarRefBot`](../../method/payments.connectStarRefBot/README.md) , [`payments.editConnectedStarRefBot`](../../method/payments.editConnectedStarRefBot/README.md) , [`payments.getConnectedStarRefBot`](../../method/payments.getConnectedStarRefBot/README.md) , [`payments.getConnectedStarRefBots`](../../method/payments.getConnectedStarRefBots/README.md) , [`payments.getSuggestedStarRefBots`](../../method/payments.getSuggestedStarRefBots/README.md)

## Layer history

* [Layer 194](../../layer/194/README.md) : Changed
* [Layer 193](../../layer/193/README.md) : Added
