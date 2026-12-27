[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / StarGiftActiveAuctions

# payments.StarGiftActiveAuctions

List of currently active gift auctions where the user has placed a bid, or an indication that the locally cached list hasn't changed

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.StarGiftActiveAuctions/](https://tl.liveproto.dev/type/payments.StarGiftActiveAuctions/)
* Telegram docs : [core.telegram.org/type/payments.StarGiftActiveAuctions](https://core.telegram.org/type/payments.StarGiftActiveAuctions)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.starGiftActiveAuctionsNotModified`](../../constructor/payments.starGiftActiveAuctionsNotModified/README.md) | `#db33dad0` | The list of currently active gift auctions where the user has placed a bid hasn't changed |
| [`payments.starGiftActiveAuctions`](../../constructor/payments.starGiftActiveAuctions/README.md) | `#aef6abbc` | Describes all currently active gift auctions where the user has placed a bid |

## Signature

```tl
payments.starGiftActiveAuctionsNotModified#db33dad0 = payments.StarGiftActiveAuctions;
payments.starGiftActiveAuctions#aef6abbc auctions:Vector<StarGiftActiveAuctionState> users:Vector<User> chats:Vector<Chat> = payments.StarGiftActiveAuctions;
```

## Used by

### Returned by 1

[`payments.getStarGiftActiveAuctions`](../../method/payments.getStarGiftActiveAuctions/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
