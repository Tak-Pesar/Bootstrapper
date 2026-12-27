[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / StarGiftAuctionState

# payments.StarGiftAuctionState

Describes a collectible gift auction

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.StarGiftAuctionState/](https://tl.liveproto.dev/type/payments.StarGiftAuctionState/)
* Telegram docs : [core.telegram.org/type/payments.StarGiftAuctionState](https://core.telegram.org/type/payments.StarGiftAuctionState)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.starGiftAuctionState`](../../constructor/payments.starGiftAuctionState/README.md) | `#6b39f4ec` | Describes a collectible gift auction |

## Signature

```tl
payments.starGiftAuctionState#6b39f4ec gift:StarGift state:StarGiftAuctionState user_state:StarGiftAuctionUserState timeout:int users:Vector<User> chats:Vector<Chat> = payments.StarGiftAuctionState;
```

## Used by

### Returned by 1

[`payments.getStarGiftAuctionState`](../../method/payments.getStarGiftAuctionState/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
