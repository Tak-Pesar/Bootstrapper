[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / toggleStarGiftsPinnedToTop

# payments.toggleStarGiftsPinnedToTop

Pins a received gift on top of the profile of the user or owned channels by using payments.toggleStarGiftsPinnedToTop

```tl
payments.toggleStarGiftsPinnedToTop#1513e7b0 peer:InputPeer stargift:Vector<InputSavedStarGift> = Bool;
```

* ID : `#1513e7b0`
* Schema : API , Layer 233
* Added : [Layer 200](../../layer/200/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.toggleStarGiftsPinnedToTop/](https://tl.liveproto.dev/method/payments.toggleStarGiftsPinnedToTop/)
* Telegram docs : [core.telegram.org/method/payments.toggleStarGiftsPinnedToTop](https://core.telegram.org/method/payments.toggleStarGiftsPinnedToTop)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer where to pin the gift |
| `stargift` | `Vector<`[`InputSavedStarGift`](../../type/InputSavedStarGift/README.md)`>` | Required | The gift to pin |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.toggleChatStarGiftNotifications`](../../method/payments.toggleChatStarGiftNotifications/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md)

## Layer history

* [Layer 200](../../layer/200/README.md) : Added
