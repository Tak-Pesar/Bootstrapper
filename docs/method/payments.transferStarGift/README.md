[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / transferStarGift

# payments.transferStarGift

Transfer a collectible gift to another user or channel: can only be used if transfer is free (i.e. [messageActionStarGiftUnique](../../constructor/messageActionStarGiftUnique/README.md).transfer\_stars is not set); see here for more info on the full flow (including the different flow to use in case the transfer isn't free)

```tl
payments.transferStarGift#7f18176a stargift:InputSavedStarGift to_id:InputPeer = Updates;
```

* ID : `#7f18176a`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.transferStarGift/](https://tl.liveproto.dev/method/payments.transferStarGift/)
* Telegram docs : [core.telegram.org/method/payments.transferStarGift](https://core.telegram.org/method/payments.transferStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stargift` | [`InputSavedStarGift`](../../type/InputSavedStarGift/README.md) | Required | The gift to transfer |
| `to_id` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Destination peer |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PAYMENT_REQUIRED` | Payment is required for this action, see here for more info |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `SAVED_ID_EMPTY` | The passed [inputSavedStarGiftChat](../../constructor/inputSavedStarGiftChat/README.md).saved\_id is empty |
| 400 | `STARGIFT_NOT_FOUND` | The specified gift was not found |
| 400 | `STARGIFT_NOT_OWNER` | You're not the owner of the gift you trying to transfer |
| 400 | `STARGIFT_NOT_UNIQUE` | You can't transfer a non-collectible gift |
| 400 | `STARGIFT_OWNER_INVALID` | You cannot transfer or sell a gift owned by another user |
| 400 | `STARGIFT_PEER_INVALID` | The specified [inputSavedStarGiftChat](../../constructor/inputSavedStarGiftChat/README.md).peer is invalid |
| 400 | `STARGIFT_TRANSFER_TOO_EARLY_%d` | You cannot transfer this gift yet, wait %d seconds |

## Related

[`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md) , [`payments.upgradeStarGift`](../../method/payments.upgradeStarGift/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
