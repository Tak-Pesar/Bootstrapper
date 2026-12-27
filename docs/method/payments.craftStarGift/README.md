[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / craftStarGift

# payments.craftStarGift

Craft a new collectible gift by combining 1 to 4 owned collectible gifts of the same base gift type

```tl
payments.craftStarGift#b0f9684f stargift:Vector<InputSavedStarGift> = Updates;
```

* ID : `#b0f9684f`
* Schema : API , Layer 233
* Added : [Layer 222](../../layer/222/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.craftStarGift/](https://tl.liveproto.dev/method/payments.craftStarGift/)
* Telegram docs : [core.telegram.org/method/payments.craftStarGift](https://core.telegram.org/method/payments.craftStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `stargift` | `Vector<`[`InputSavedStarGift`](../../type/InputSavedStarGift/README.md)`>` | Required | 1 to 4 owned collectible gifts of the same type to use for crafting . The first gift's ID is reused if crafting succeeds |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `SAVED_ID_EMPTY` | The passed [inputSavedStarGiftChat](../../constructor/inputSavedStarGiftChat/README.md).saved\_id is empty |

## Related

[`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md) , [`payments.transferStarGift`](../../method/payments.transferStarGift/README.md)

## Layer history

* [Layer 222](../../layer/222/README.md) : Added
