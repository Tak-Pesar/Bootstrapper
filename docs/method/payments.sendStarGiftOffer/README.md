[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / sendStarGiftOffer

# payments.sendStarGiftOffer

Send an offer to purchase a collectible gift , see here for the full flow

```tl
payments.sendStarGiftOffer#8fb86b41 flags:# peer:InputPeer slug:string price:StarsAmount duration:int random_id:long allow_paid_stars:flags.0?long = Updates;
```

* ID : `#8fb86b41`
* Schema : API , Layer 233
* Added : [Layer 220](../../layer/220/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.sendStarGiftOffer/](https://tl.liveproto.dev/method/payments.sendStarGiftOffer/)
* Telegram docs : [core.telegram.org/method/payments.sendStarGiftOffer](https://core.telegram.org/method/payments.sendStarGiftOffer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Owner of the collectible gift: equal to [starGiftUnique](../../constructor/starGiftUnique/README.md).owner\_id |
| `slug` | `string` | Required | Identifier of the collectible gift: equal to [starGiftUnique](../../constructor/starGiftUnique/README.md).slug |
| `price` | [`StarsAmount`](../../type/StarsAmount/README.md) | Required | Offer price, in stars or TON |
| `duration` | `int` | Required | Duration of the offer, in seconds: must be one of 21600, 43200, 86400, 129600, 172800, or 259200; can also be 120 in test mode |
| `random_id` | `long` | Required | Random 64-bit identifier used to avoid sending the same offer twice in case of network issues. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `allow_paid_stars` | `long` | Optional `flags.0` | If the destination peer has paid messages enabled, specifies the amount of Telegram Stars the sending user has agreed to pay in order to send the offer (in addition to the amount for the offer itself, contained in price) |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `INPUT_STARS_AMOUNT_INVALID` | The specified offer amount in stars is invalid, see here for the allowed range |
| 400 | `INPUT_STARS_NANOS_INVALID` | The specified offer amount in nanotons is invalid, see here for the allowed range |
| 400 | `INVOICE_INVALID` | The specified invoice is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `RESELL_STARS_TOO_FEW` | The offered price is too low |
| 400 | `RESELL_STARS_TOO_MUCH` | The offered price is too high |
| 400 | `STARGIFT_OFFER_INVALID` | The specified offer amount is invalid |
| 400 | `STARGIFT_OFFER_NOT_ALLOWED` | You can't send a purchase offer for this gift |
| 400 | `STARGIFT_SLUG_INVALID` | The specified gift slug is invalid |

## Related

[`payments.resolveStarGiftOffer`](../../method/payments.resolveStarGiftOffer/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Added
