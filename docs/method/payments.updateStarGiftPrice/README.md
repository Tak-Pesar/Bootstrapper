[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / updateStarGiftPrice

# payments.updateStarGiftPrice

A collectible gift we own can be put up for sale on the gift marketplace with this method, see here for more info

```tl
payments.updateStarGiftPrice#edbe6ccb stargift:InputSavedStarGift resell_amount:StarsAmount = Updates;
```

* ID : `#edbe6ccb`
* Schema : API , Layer 233
* Added : [Layer 203](../../layer/203/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.updateStarGiftPrice/](https://tl.liveproto.dev/method/payments.updateStarGiftPrice/)
* Telegram docs : [core.telegram.org/method/payments.updateStarGiftPrice](https://core.telegram.org/method/payments.updateStarGiftPrice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stargift` | [`InputSavedStarGift`](../../type/InputSavedStarGift/README.md) | Required | The gift to resell |
| `resell_amount` | [`StarsAmount`](../../type/StarsAmount/README.md) | Required | Resale price of the gift |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `SAVED_ID_EMPTY` | The passed [inputSavedStarGiftChat](../../constructor/inputSavedStarGiftChat/README.md).saved\_id is empty |
| 400 | `STARGIFT_NOT_FOUND` | The specified gift was not found |

## Related

[`payments.updateStarGiftCollection`](../../method/payments.updateStarGiftCollection/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Changed
* [Layer 203](../../layer/203/README.md) : Added
