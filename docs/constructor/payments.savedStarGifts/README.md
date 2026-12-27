[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / savedStarGifts

# payments.savedStarGifts

Represents a list of gifts

```tl
payments.savedStarGifts#95f389b1 flags:# count:int chat_notifications_enabled:flags.1?Bool gifts:Vector<SavedStarGift> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = payments.SavedStarGifts;
```

* ID : `#95f389b1`
* Schema : API , Layer 233
* Added : [Layer 198](../../layer/198/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.savedStarGifts/](https://tl.liveproto.dev/constructor/payments.savedStarGifts/)
* Telegram docs : [core.telegram.org/constructor/payments.savedStarGifts](https://core.telegram.org/constructor/payments.savedStarGifts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `count` | `int` | Required | Total number of results (can be less than the returned gifts, in which case next\_offset will be set) |
| `chat_notifications_enabled` | [`Bool`](../../type/Bool/README.md) | Optional `flags.1` | Ternary value: can be not set, set&amp;true, set&amp;false. Can only be set for channels we own: the value indicates whether we enabled gift notifications for this channel |
| `gifts` | `Vector<`[`SavedStarGift`](../../type/SavedStarGift/README.md)`>` | Required | Gifts |
| `next_offset` | `string` | Optional `flags.0` | Offset to pass to [payments.getSavedStarGifts](../../method/payments.getSavedStarGifts/README.md) to fetch the next page of results |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Channels mentioned in gifts |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in gifts |

## Type

[`payments.SavedStarGifts`](../../type/payments.SavedStarGifts/README.md)

## Related

[`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.starGiftActiveAuctions`](../../constructor/payments.starGiftActiveAuctions/README.md) , [`payments.starGiftAuctionState`](../../constructor/payments.starGiftAuctionState/README.md) , [`payments.starGiftDepositPayload`](../../constructor/payments.starGiftDepositPayload/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Added
