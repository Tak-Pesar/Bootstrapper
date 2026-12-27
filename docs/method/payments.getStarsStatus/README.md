[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarsStatus

# payments.getStarsStatus

Get the current Telegram Stars balance of the current account (with peer=[inputPeerSelf](../../constructor/inputPeerSelf/README.md)), or the stars balance of the bot or channel specified in peer

```tl
payments.getStarsStatus#4ea9b3bf flags:# ton:flags.0?true peer:InputPeer = payments.StarsStatus;
```

* ID : `#4ea9b3bf`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarsStatus/](https://tl.liveproto.dev/method/payments.getStarsStatus/)
* Telegram docs : [core.telegram.org/method/payments.getStarsStatus](https://core.telegram.org/method/payments.getStarsStatus)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `ton` | `true` | Flag `flags.0` | If set, returns the channel/ad revenue balance in nanograms |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer of which to get the balance |

## Result

[`payments.StarsStatus`](../../type/payments.StarsStatus/README.md)

Constructors that can be returned : [`payments.starsStatus`](../../constructor/payments.starsStatus/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `BOT_ACCESS_FORBIDDEN` | The specified method can be used over a business connection for some operations, but the specified query attempted an operation that is not allowed over a business connection |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md) , [`payments.getStarsTransactions`](../../method/payments.getStarsTransactions/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md)

## Layer history

* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 181](../../layer/181/README.md) : Added
