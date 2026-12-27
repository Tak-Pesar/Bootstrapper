[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarsGiftOptions

# payments.getStarsGiftOptions

Obtain a list of Telegram Stars gift options as [starsGiftOption](../../constructor/starsGiftOption/README.md) constructors

```tl
payments.getStarsGiftOptions#d3c96bc8 flags:# user_id:flags.0?InputUser = Vector<StarsGiftOption>;
```

* ID : `#d3c96bc8`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarsGiftOptions/](https://tl.liveproto.dev/method/payments.getStarsGiftOptions/)
* Telegram docs : [core.telegram.org/method/payments.getStarsGiftOptions](https://core.telegram.org/method/payments.getStarsGiftOptions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Optional `flags.0` | Receiver of the gift (optional) |

## Result

`Vector<`[`StarsGiftOption`](../../type/StarsGiftOption/README.md)`>`

Constructors that can be returned : [`starsGiftOption`](../../constructor/starsGiftOption/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `USER_GIFT_UNAVAILABLE` | Gifts are not available in the current region (stars\_gifts\_enabled is equal to false) |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.getStarsGiveawayOptions`](../../method/payments.getStarsGiveawayOptions/README.md) , [`payments.getStarsTopupOptions`](../../method/payments.getStarsTopupOptions/README.md)

## Layer history

* [Layer 185](../../layer/185/README.md) : Added
