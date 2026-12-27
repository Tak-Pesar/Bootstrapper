[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGift

# starGift

Represents a star gift, see here for more info

```tl
starGift#313a9547 flags:# limited:flags.0?true sold_out:flags.1?true birthday:flags.2?true require_premium:flags.7?true limited_per_user:flags.8?true peer_color_available:flags.10?true auction:flags.11?true id:long sticker:Document stars:long availability_remains:flags.0?int availability_total:flags.0?int availability_resale:flags.4?long convert_stars:long first_sale_date:flags.1?int last_sale_date:flags.1?int upgrade_stars:flags.3?long resell_min_stars:flags.4?long title:flags.5?string released_by:flags.6?Peer per_user_total:flags.8?int per_user_remains:flags.8?int locked_until_date:flags.9?int auction_slug:flags.11?string gifts_per_round:flags.11?int auction_start_date:flags.11?int upgrade_variants:flags.12?int background:flags.13?StarGiftBackground = StarGift;
```

* ID : `#313a9547`
* Schema : API , Layer 233
* Added : [Layer 189](../../layer/189/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGift/](https://tl.liveproto.dev/constructor/starGift/)
* Telegram docs : [core.telegram.org/constructor/starGift](https://core.telegram.org/constructor/starGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `limited` | `true` | Flag `flags.0` | Whether this is a limited-supply gift |
| `sold_out` | `true` | Flag `flags.1` | Whether this gift sold out and cannot be bought anymore |
| `birthday` | `true` | Flag `flags.2` | Whether this is a birthday-themed gift |
| `require_premium` | `true` | Flag `flags.7` | This gift can only be bought by users with a Premium subscription |
| `limited_per_user` | `true` | Flag `flags.8` | If set, the maximum number of gifts of this type that can be owned by a single user is limited and specified in per\_user\_total, and the remaining slots for the current user in per\_user\_remains |
| `peer_color_available` | `true` | Flag `flags.10` | If set, collectible gifts of this type may be used to generate a message color palette and pattern |
| `auction` | `true` | Flag `flags.11` | If set, this is a collectible gift that can only be bought through a collectible gift auction |
| `id` | `long` | Required | Identifier of the gift |
| `sticker` | [`Document`](../../type/Document/README.md) | Required | Sticker that represents the gift |
| `stars` | `long` | Required | Price of the gift in Telegram Stars |
| `availability_remains` | `int` | Optional `flags.0` | For limited-supply gifts: the remaining number of gifts that may be bought |
| `availability_total` | `int` | Optional `flags.0` | For limited-supply gifts: the total number of gifts that was available in the initial supply |
| `availability_resale` | `long` | Optional `flags.4` | The total number of (upgraded to collectibles) gifts of this type currently on resale |
| `convert_stars` | `long` | Required | The receiver of this gift may convert it to this many Telegram Stars, instead of displaying it on their profile page.convert\_stars will be equal to stars only if the gift was bought using recently bought Telegram Stars, otherwise it will be less than stars |
| `first_sale_date` | `int` | Optional `flags.1` | For sold out gifts only: when was the gift first bought |
| `last_sale_date` | `int` | Optional `flags.1` | For sold out gifts only: when was the gift last bought |
| `upgrade_stars` | `long` | Optional `flags.3` | The number of Telegram Stars the user can pay to convert the gift into a collectible gift |
| `resell_min_stars` | `long` | Optional `flags.4` | The minimum price in Stars for gifts of this type currently on resale |
| `title` | `string` | Optional `flags.5` | Title of the gift |
| `released_by` | [`Peer`](../../type/Peer/README.md) | Optional `flags.6` | This gift was released by the specified peer |
| `per_user_total` | `int` | Optional `flags.8` | Maximum number of gifts of this type that can be owned by any user |
| `per_user_remains` | `int` | Optional `flags.8` | Remaining number of gifts of this type that can be owned by the current user |
| `locked_until_date` | `int` | Optional `flags.9` | If set, the specified gift possibly cannot be sent until the specified date, see here for the full flow |
| `auction_slug` | `string` | Optional `flags.11` | Always set for gifts that can be bought on auctions , contains the auction deep link slug |
| `gifts_per_round` | `int` | Optional `flags.11` | Always set for gifts that can be bought on auctions , contains the number of gifts of this kind that are distributed on every round |
| `auction_start_date` | `int` | Optional `flags.11` | Always set for gifts that can be bought on auctions , contains the UNIX timestamp indicating when will the auction start (or when the auction started, if it points to the past) |
| `upgrade_variants` | `int` | Optional `flags.12` | Total number of possible collectible variants for this gift type |
| `background` | [`StarGiftBackground`](../../type/StarGiftBackground/README.md) | Optional `flags.13` | Default background palette for this gift type, used when rendering gift cards and previews before a specific collectible backdrop is chosen |

## Type

[`StarGift`](../../type/StarGift/README.md)

Other constructors of this type : [`starGiftUnique`](../../constructor/starGiftUnique/README.md)

## Related

[`savedStarGift`](../../constructor/savedStarGift/README.md) , [`starGiftBackground`](../../constructor/starGiftBackground/README.md) , [`starGiftCollection`](../../constructor/starGiftCollection/README.md) , [`starGiftUnique`](../../constructor/starGiftUnique/README.md) , [`starsGiftOption`](../../constructor/starsGiftOption/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`mediaAreaStarGift`](../../constructor/mediaAreaStarGift/README.md)

## Layer history

* [Layer 235](../../layer/235/README.md) : Changed
* [Layer 220](../../layer/220/README.md) : Changed
* [Layer 218](../../layer/218/README.md) : Changed
* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 213](../../layer/213/README.md) : Changed
* [Layer 210](../../layer/210/README.md) : Changed
* [Layer 207](../../layer/207/README.md) : Changed
* [Layer 203](../../layer/203/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 193](../../layer/193/README.md) : Changed
* [Layer 191](../../layer/191/README.md) : Changed
* [Layer 189](../../layer/189/README.md) : Added
