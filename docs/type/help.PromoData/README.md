[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / PromoData

# help.PromoData

Info about pinned MTProxy or Public Service Announcement peers

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.PromoData/](https://tl.liveproto.dev/type/help.PromoData/)
* Telegram docs : [core.telegram.org/type/help.PromoData](https://core.telegram.org/type/help.PromoData)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.promoDataEmpty`](../../constructor/help.promoDataEmpty/README.md) | `#98f6ac75` | No PSA/MTProxy info is available |
| [`help.promoData`](../../constructor/help.promoData/README.md) | `#08a4d87a` | A set of useful suggestions and a PSA/MTProxy sponsored peer, see here for more info |

## Signature

```tl
help.promoDataEmpty#98f6ac75 expires:int = help.PromoData;
help.promoData#8a4d87a flags:# proxy:flags.0?true expires:int peer:flags.3?Peer psa_type:flags.1?string psa_message:flags.2?string pending_suggestions:Vector<string> dismissed_suggestions:Vector<string> custom_pending_suggestion:flags.4?PendingSuggestion chats:Vector<Chat> users:Vector<User> = help.PromoData;
```

## Used by

### Returned by 1

[`help.getPromoData`](../../method/help.getPromoData/README.md)

## Layer history

* [Layer 113](../../layer/113/README.md) : Added
