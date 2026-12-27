[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / resolveStarGiftOffer

# payments.resolveStarGiftOffer

Accept or decline a previously received collectible gift purchase offer , see here for the full flow

```tl
payments.resolveStarGiftOffer#e9ce781c flags:# decline:flags.0?true offer_msg_id:int = Updates;
```

* ID : `#e9ce781c`
* Schema : API , Layer 233
* Added : [Layer 220](../../layer/220/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.resolveStarGiftOffer/](https://tl.liveproto.dev/method/payments.resolveStarGiftOffer/)
* Telegram docs : [core.telegram.org/method/payments.resolveStarGiftOffer](https://core.telegram.org/method/payments.resolveStarGiftOffer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `decline` | `true` | Flag `flags.0` | If set, declines the offer; otherwise, accepts it |
| `offer_msg_id` | `int` | Required | Identifier of the [messageActionStarGiftPurchaseOffer](../../constructor/messageActionStarGiftPurchaseOffer/README.md) service message describing the offer to act upon |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |

## Related

[`payments.sendStarGiftOffer`](../../method/payments.sendStarGiftOffer/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Added
