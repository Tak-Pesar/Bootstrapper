[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / upgradeStarGift

# payments.upgradeStarGift

Upgrade a gift to a collectible gift: can only be used if the upgrade was already paid by the gift sender; see here for more info on the full flow (including the different flow to use in case the upgrade was not paid by the gift sender)

```tl
payments.upgradeStarGift#aed6e4f5 flags:# keep_original_details:flags.0?true stargift:InputSavedStarGift = Updates;
```

* ID : `#aed6e4f5`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.upgradeStarGift/](https://tl.liveproto.dev/method/payments.upgradeStarGift/)
* Telegram docs : [core.telegram.org/method/payments.upgradeStarGift](https://core.telegram.org/method/payments.upgradeStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `keep_original_details` | `true` | Flag `flags.0` | Set this flag to keep the original gift text, sender and receiver in the upgraded gift as a [starGiftAttributeOriginalDetails](../../constructor/starGiftAttributeOriginalDetails/README.md) attribute |
| `stargift` | [`InputSavedStarGift`](../../type/InputSavedStarGift/README.md) | Required | The gift to upgrade |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PAYMENT_REQUIRED` | Payment is required for this action, see here for more info |
| 400 | `SAVED_ID_EMPTY` | The passed [inputSavedStarGiftChat](../../constructor/inputSavedStarGiftChat/README.md).saved\_id is empty |
| 400 | `STARGIFT_ALREADY_CONVERTED` | The specified star gift was already converted to Stars |
| 400 | `STARGIFT_ALREADY_UPGRADED` | The specified gift was already upgraded to a collectible gift |
| 400 | `STARGIFT_UPGRADE_UNAVAILABLE` | A received gift can only be upgraded to a collectible gift if the [messageActionStarGift](../../constructor/messageActionStarGift/README.md)/[savedStarGift](../../constructor/savedStarGift/README.md).can\_upgrade flag is set |

## Related

[`payments.getStarGiftUpgradeAttributes`](../../method/payments.getStarGiftUpgradeAttributes/README.md) , [`payments.getStarGiftUpgradePreview`](../../method/payments.getStarGiftUpgradePreview/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
