[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getSavedStarGifts

# payments.getSavedStarGifts

Fetch the full list of gifts owned, received or hosted by a peer

```tl
payments.getSavedStarGifts#a319e569 flags:# exclude_unsaved:flags.0?true exclude_saved:flags.1?true exclude_unlimited:flags.2?true exclude_unique:flags.4?true sort_by_value:flags.5?true exclude_upgradable:flags.7?true exclude_unupgradable:flags.8?true peer_color_available:flags.9?true exclude_hosted:flags.10?true peer:InputPeer collection_id:flags.6?int offset:string limit:int = payments.SavedStarGifts;
```

* ID : `#a319e569`
* Schema : API , Layer 233
* Added : [Layer 198](../../layer/198/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getSavedStarGifts/](https://tl.liveproto.dev/method/payments.getSavedStarGifts/)
* Telegram docs : [core.telegram.org/method/payments.getSavedStarGifts](https://core.telegram.org/method/payments.getSavedStarGifts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `exclude_unsaved` | `true` | Flag `flags.0` | Exclude gifts not pinned on the profile |
| `exclude_saved` | `true` | Flag `flags.1` | Exclude gifts pinned on the profile |
| `exclude_unlimited` | `true` | Flag `flags.2` | Exclude gifts that do not have the [starGift](../../constructor/starGift/README.md).limited flag set |
| `exclude_unique` | `true` | Flag `flags.4` | Exclude collectible gifts |
| `sort_by_value` | `true` | Flag `flags.5` | If set, sorts the gifts by price instead of reception date |
| `exclude_upgradable` | `true` | Flag `flags.7` | Exclude gifts that can be upgraded to collectible gifts |
| `exclude_unupgradable` | `true` | Flag `flags.8` | Exclude gifts that cannot be upgraded to collectible gifts |
| `peer_color_available` | `true` | Flag `flags.9` | If set, only returns collectible gifts whose palette can be used as a collectible message palette |
| `exclude_hosted` | `true` | Flag `flags.10` | If set, excludes hosted collectible gifts , returning only gifts owned or received by peer |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Fetch only gifts owned, received or hosted by the specified peer, such as: a user, with peer=[inputPeerUser](../../constructor/inputPeerUser/README.md); a channel, with peer=[inputPeerChannel](../../constructor/inputPeerChannel/README.md); a connected business user (when executing the method as a bot, over the business connection), with peer=[inputPeerUser](../../constructor/inputPeerUser/README.md) |
| `collection_id` | `int` | Optional `flags.6` | Only returns gifts within the specified collection |
| `offset` | `string` | Required | Offset for pagination |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`payments.SavedStarGifts`](../../type/payments.SavedStarGifts/README.md)

Constructors that can be returned : [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `COLLECTION_ID_INVALID` | The specified collection ID is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.getStarsGiftOptions`](../../method/payments.getStarsGiftOptions/README.md) , [`payments.getUniqueStarGift`](../../method/payments.getUniqueStarGift/README.md) , [`payments.getStarGiftActiveAuctions`](../../method/payments.getStarGiftActiveAuctions/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 212](../../layer/212/README.md) : Changed
* [Layer 210](../../layer/210/README.md) : Changed
* [Layer 198](../../layer/198/README.md) : Added
