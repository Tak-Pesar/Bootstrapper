[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftUnique

# starGiftUnique

Represents a collectible star gift, see here for more info

```tl
starGiftUnique#85f0a9cd flags:# require_premium:flags.6?true resale_ton_only:flags.7?true theme_available:flags.9?true burned:flags.14?true crafted:flags.15?true id:long gift_id:long title:string slug:string num:int owner_id:flags.0?Peer owner_name:flags.1?string owner_address:flags.2?string attributes:Vector<StarGiftAttribute> availability_issued:int availability_total:int gift_address:flags.3?string resell_amount:flags.4?Vector<StarsAmount> released_by:flags.5?Peer value_amount:flags.8?long value_currency:flags.8?string value_usd_amount:flags.8?long theme_peer:flags.10?Peer peer_color:flags.11?PeerColor host_id:flags.12?Peer offer_min_stars:flags.13?int craft_chance_permille:flags.16?int = StarGift;
```

* ID : `#85f0a9cd`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftUnique/](https://tl.liveproto.dev/constructor/starGiftUnique/)
* Telegram docs : [core.telegram.org/constructor/starGiftUnique](https://core.telegram.org/constructor/starGiftUnique)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `require_premium` | `true` | Flag `flags.6` | This gift can only be bought by users with a Premium subscription |
| `resale_ton_only` | `true` | Flag `flags.7` | Whether the gift can be bought only using Grams |
| `theme_available` | `true` | Flag `flags.9` | A chat theme associated to this gift is available, see here for more info on how to use it |
| `burned` | `true` | Flag `flags.14` | This gift was already used as an ingredient for crafting another collectible gift |
| `crafted` | `true` | Flag `flags.15` | This collectible gift was obtained by crafting , not by upgrading a regular gift |
| `id` | `long` | Required | Unique identifier of this collectible gift |
| `gift_id` | `long` | Required | ID of the regular gift from which this gift was upgraded (all collectible gifts upgraded from the same gift will have the same gift\_id, with different attributes) |
| `title` | `string` | Required | Collectible title |
| `slug` | `string` | Required | Slug that can be used to create a collectible gift deep link , or elsewhere in the API where a collectible slug is accepted |
| `num` | `int` | Required | Unique identifier of this collectible gift among all (already upgraded) collectible gifts of the same type |
| `owner_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.0` | The owner of the gift |
| `owner_name` | `string` | Optional `flags.1` | The name of the owner if neither owner\_id nor owner\_address are set |
| `owner_address` | `string` | Optional `flags.2` | For NFTs on the TON blockchain, contains the address of the owner (append it to the ton\_blockchain\_explorer\_url client configuration value to obtain a link with information about the address) |
| `attributes` | `Vector<`[`StarGiftAttribute`](../../type/StarGiftAttribute/README.md)`>` | Required | Collectible attributes |
| `availability_issued` | `int` | Required | Total number of gifts of the same type that were upgraded to a collectible gift |
| `availability_total` | `int` | Required | Total number of gifts of the same type that can be upgraded or were already upgraded to a collectible gift |
| `gift_address` | `string` | Optional `flags.3` | For NFTs on the TON blockchain, contains the address of the NFT (append it to the ton\_blockchain\_explorer\_url client configuration value to obtain a link with information about the address) |
| `resell_amount` | `Vector<`[`StarsAmount`](../../type/StarsAmount/README.md)`>` | Optional `flags.4` | Resale price of the gift |
| `released_by` | [`Peer`](../../type/Peer/README.md) | Optional `flags.5` | This gift was released by the specified peer |
| `value_amount` | `long` | Optional `flags.8` | Estimated price of the gift |
| `value_currency` | `string` | Optional `flags.8` | Currency for the gift's estimated price |
| `value_usd_amount` | `long` | Optional `flags.8` | Estimated price of the gift in USD cents |
| `theme_peer` | [`Peer`](../../type/Peer/README.md) | Optional `flags.10` | The current chat where the associated chat theme is installed, if any (gift-based themes can only be installed in one chat at a time) |
| `peer_color` | [`PeerColor`](../../type/PeerColor/README.md) | Optional `flags.11` | Can contain a collectible message palette |
| `host_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.12` | If set, the gift is currently hosted on the specified user or channel profile , while ownership remains with the TON wallet in owner\_address |
| `offer_min_stars` | `int` | Optional `flags.13` | If set, you can send a purchase offer for this gift : the minimum offer price is specified in this flag |
| `craft_chance_permille` | `int` | Optional `flags.16` | Success probability, per 1000, contributed by this gift when it is used for crafting |

## Type

[`StarGift`](../../type/StarGift/README.md)

Other constructors of this type : [`starGift`](../../constructor/starGift/README.md)

## Related

[`messageActionStarGiftUnique`](../../constructor/messageActionStarGiftUnique/README.md) , [`webPageAttributeUniqueStarGift`](../../constructor/webPageAttributeUniqueStarGift/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`savedStarGift`](../../constructor/savedStarGift/README.md) , [`starGiftBackground`](../../constructor/starGiftBackground/README.md) , [`starGiftCollection`](../../constructor/starGiftCollection/README.md) , [`starsGiftOption`](../../constructor/starsGiftOption/README.md) , [`chatThemeUniqueGift`](../../constructor/chatThemeUniqueGift/README.md)

## Layer history

* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 222](../../layer/222/README.md) : Changed
* [Layer 220](../../layer/220/README.md) : Changed
* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 214](../../layer/214/README.md) : Changed
* [Layer 212](../../layer/212/README.md) : Changed
* [Layer 211](../../layer/211/README.md) : Changed
* [Layer 210](../../layer/210/README.md) : Changed
* [Layer 207](../../layer/207/README.md) : Changed
* [Layer 203](../../layer/203/README.md) : Changed
* [Layer 199](../../layer/199/README.md) : Changed
* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 197](../../layer/197/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
