[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / refundStarsCharge

# payments.refundStarsCharge

Refund a Telegram Stars transaction, see here for more info

```tl
payments.refundStarsCharge#25ae8f4a user_id:InputUser charge_id:string = Updates;
```

* ID : `#25ae8f4a`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.refundStarsCharge/](https://tl.liveproto.dev/method/payments.refundStarsCharge/)
* Telegram docs : [core.telegram.org/method/payments.refundStarsCharge](https://core.telegram.org/method/payments.refundStarsCharge)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | User to refund |
| `charge_id` | `string` | Required | Transaction ID |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHARGE_ALREADY_REFUNDED` | The transaction was already refunded |
| 400 | `CHARGE_ID_EMPTY` | The specified charge\_id is empty |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`payments.changeStarsSubscription`](../../method/payments.changeStarsSubscription/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.fulfillStarsSubscription`](../../method/payments.fulfillStarsSubscription/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md)

## Layer history

* [Layer 181](../../layer/181/README.md) : Added
