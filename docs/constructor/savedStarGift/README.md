[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / savedStarGift

# savedStarGift

Represents a gift owned by a peer

```tl
savedStarGift#41df43fc flags:# name_hidden:flags.0?true unsaved:flags.5?true refunded:flags.9?true can_upgrade:flags.10?true pinned_to_top:flags.12?true upgrade_separate:flags.17?true from_id:flags.1?Peer date:int gift:StarGift message:flags.2?TextWithEntities msg_id:flags.3?int saved_id:flags.11?long convert_stars:flags.4?long upgrade_stars:flags.6?long can_export_at:flags.7?int transfer_stars:flags.8?long can_transfer_at:flags.13?int can_resell_at:flags.14?int collection_id:flags.15?Vector<int> prepaid_upgrade_hash:flags.16?string drop_original_details_stars:flags.18?long gift_num:flags.19?int can_craft_at:flags.20?int = SavedStarGift;
```

* ID : `#41df43fc`
* Schema : API , Layer 233
* Added : [Layer 198](../../layer/198/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/savedStarGift/](https://tl.liveproto.dev/constructor/savedStarGift/)
* Telegram docs : [core.telegram.org/constructor/savedStarGift](https://core.telegram.org/constructor/savedStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `name_hidden` | `true` | Flag `flags.0` | If set, the gift sender in from\_id and the message are set only for the receiver of the gift |
| `unsaved` | `true` | Flag `flags.5` | If set, the gift is not pinned on the user's profile |
| `refunded` | `true` | Flag `flags.9` | This gift was upgraded to a collectible gift and then re-downgraded to a regular gift because a request to refund the payment related to the upgrade was made, and the money was returned |
| `can_upgrade` | `true` | Flag `flags.10` | Only set for non-collectible gifts, if they can be upgraded to a collectible gift |
| `pinned_to_top` | `true` | Flag `flags.12` | Whether this gift is pinned on top of the user's profile page |
| `upgrade_separate` | `true` | Flag `flags.17` | If set, someone already separately pre-paid for the upgrade of this gift |
| `from_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.1` | Sender of the gift (unset for anonymous gifts) |
| `date` | `int` | Required | Reception date of the gift |
| `gift` | [`StarGift`](../../type/StarGift/README.md) | Required | The collectible gift |
| `message` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags.2` | Message attached to the gift |
| `msg_id` | `int` | Optional `flags.3` | For gifts received by users, ID to use in [inputSavedStarGiftUser](../../constructor/inputSavedStarGiftUser/README.md) constructors |
| `saved_id` | `long` | Optional `flags.11` | For gifts received by channels, ID to use in [inputSavedStarGiftChat](../../constructor/inputSavedStarGiftChat/README.md) constructors |
| `convert_stars` | `long` | Optional `flags.4` | For non-collectible gifts, the receiver of this gift may convert it to this many Telegram Stars, instead of displaying it on their profile page |
| `upgrade_stars` | `long` | Optional `flags.6` | Only for pre-paid non-collectible gifts, the number of Telegram Stars the sender has already paid to convert the gift into a collectible gift (this is different from the meaning of the flag in [messageActionStarGift](../../constructor/messageActionStarGift/README.md), where it signals the upgrade price for not yet upgraded gifts) |
| `can_export_at` | `int` | Optional `flags.7` | If set, indicates that the current gift can't be exported to the TON blockchain yet: the owner will be able to export it at the specified unixtime |
| `transfer_stars` | `long` | Optional `flags.8` | If set, indicates that the gift can be transferred to another user by paying the specified amount of stars |
| `can_transfer_at` | `int` | Optional `flags.13` | If set, indicates that the current gift can't be transferred yet: the owner will be able to transfer it at the specified unixtime |
| `can_resell_at` | `int` | Optional `flags.14` | If set, indicates that the current gift can't be resold yet: the owner will be able to put it up for sale at the specified unixtime |
| `collection_id` | `Vector<int>` | Optional `flags.15` | IDs of the collections that this gift is a part of |
| `prepaid_upgrade_hash` | `string` | Optional `flags.16` | Hash to prepay for a gift upgrade separately |
| `drop_original_details_stars` | `long` | Optional `flags.18` | If set, the [starGiftAttributeOriginalDetails](../../constructor/starGiftAttributeOriginalDetails/README.md) attribute of this gift may be removed by paying the specified amount of stars, see here for the full flow |
| `gift_num` | `int` | Optional `flags.19` | Collectible number assigned to the gift, if already known |
| `can_craft_at` | `int` | Optional `flags.20` | If set, this gift can be used for crafting only starting from the specified unixtime |

## Type

[`SavedStarGift`](../../type/SavedStarGift/README.md)

## Related

[`inputSavedStarGiftChat`](../../constructor/inputSavedStarGiftChat/README.md) , [`inputSavedStarGiftSlug`](../../constructor/inputSavedStarGiftSlug/README.md) , [`inputSavedStarGiftUser`](../../constructor/inputSavedStarGiftUser/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`starGiftBackground`](../../constructor/starGiftBackground/README.md) , [`starGiftCollection`](../../constructor/starGiftCollection/README.md) , [`starGiftUnique`](../../constructor/starGiftUnique/README.md) , [`starsGiftOption`](../../constructor/starsGiftOption/README.md)

## Layer history

* [Layer 222](../../layer/222/README.md) : Changed
* [Layer 220](../../layer/220/README.md) : Changed
* [Layer 215](../../layer/215/README.md) : Changed
* [Layer 213](../../layer/213/README.md) : Changed
* [Layer 212](../../layer/212/README.md) : Changed
* [Layer 210](../../layer/210/README.md) : Changed
* [Layer 203](../../layer/203/README.md) : Changed
* [Layer 200](../../layer/200/README.md) : Changed
* [Layer 198](../../layer/198/README.md) : Added
