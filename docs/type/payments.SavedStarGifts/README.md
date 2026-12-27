[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / SavedStarGifts

# payments.SavedStarGifts

Represents a list of gifts

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.SavedStarGifts/](https://tl.liveproto.dev/type/payments.SavedStarGifts/)
* Telegram docs : [core.telegram.org/type/payments.SavedStarGifts](https://core.telegram.org/type/payments.SavedStarGifts)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) | `#95f389b1` | Represents a list of gifts |

## Signature

```tl
payments.savedStarGifts#95f389b1 flags:# count:int chat_notifications_enabled:flags.1?Bool gifts:Vector<SavedStarGift> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = payments.SavedStarGifts;
```

## Used by

### Returned by 3

[`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Added
