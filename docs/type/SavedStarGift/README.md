[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SavedStarGift

# SavedStarGift

Represents a gift owned by a peer

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SavedStarGift/](https://tl.liveproto.dev/type/SavedStarGift/)
* Telegram docs : [core.telegram.org/type/SavedStarGift](https://core.telegram.org/type/SavedStarGift)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`savedStarGift`](../../constructor/savedStarGift/README.md) | `#41df43fc` | Represents a gift owned by a peer |

## Signature

```tl
savedStarGift#41df43fc flags:# name_hidden:flags.0?true unsaved:flags.5?true refunded:flags.9?true can_upgrade:flags.10?true pinned_to_top:flags.12?true upgrade_separate:flags.17?true from_id:flags.1?Peer date:int gift:StarGift message:flags.2?TextWithEntities msg_id:flags.3?int saved_id:flags.11?long convert_stars:flags.4?long upgrade_stars:flags.6?long can_export_at:flags.7?int transfer_stars:flags.8?long can_transfer_at:flags.13?int can_resell_at:flags.14?int collection_id:flags.15?Vector<int> prepaid_upgrade_hash:flags.16?string drop_original_details_stars:flags.18?long gift_num:flags.19?int can_craft_at:flags.20?int = SavedStarGift;
```

## Used by

### Contained in 1

[`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Added
