[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / promoData

# help.promoData

A set of useful suggestions and a PSA/MTProxy sponsored peer, see here for more info

```tl
help.promoData#8a4d87a flags:# proxy:flags.0?true expires:int peer:flags.3?Peer psa_type:flags.1?string psa_message:flags.2?string pending_suggestions:Vector<string> dismissed_suggestions:Vector<string> custom_pending_suggestion:flags.4?PendingSuggestion chats:Vector<Chat> users:Vector<User> = help.PromoData;
```

* ID : `#08a4d87a`
* Schema : API , Layer 233
* Added : [Layer 113](../../layer/113/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.promoData/](https://tl.liveproto.dev/constructor/help.promoData/)
* Telegram docs : [core.telegram.org/constructor/help.promoData](https://core.telegram.org/constructor/help.promoData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `proxy` | `true` | Flag `flags.0` | Set when connecting using an MTProxy that has configured an associated peer (that will be passed in peer, i.e. the channel that sponsored the MTProxy) that should be pinned on top of the chat list |
| `expires` | `int` | Required | Unixtime when to re-invoke [help.getPromoData](../../method/help.getPromoData/README.md) |
| `peer` | [`Peer`](../../type/Peer/README.md) | Optional `flags.3` | MTProxy/PSA peer |
| `psa_type` | `string` | Optional `flags.1` | For Public Service Announcement peers, indicates the type of the PSA |
| `psa_message` | `string` | Optional `flags.2` | For Public Service Announcement peers, contains the PSA itself |
| `pending_suggestions` | `Vector<string>` | Required | Contains a list of pending suggestions |
| `dismissed_suggestions` | `Vector<string>` | Required | Contains a list of inverted suggestions |
| `custom_pending_suggestion` | [`PendingSuggestion`](../../type/PendingSuggestion/README.md) | Optional `flags.4` | Contains a list of custom pending suggestions |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chat info |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | User info |

## Type

[`help.PromoData`](../../type/help.PromoData/README.md)

Other constructors of this type : [`help.promoDataEmpty`](../../constructor/help.promoDataEmpty/README.md)

## Related

[`help.promoDataEmpty`](../../constructor/help.promoDataEmpty/README.md) , [`help.premiumPromo`](../../constructor/help.premiumPromo/README.md)

## Layer history

* [Layer 203](../../layer/203/README.md) : Changed
* [Layer 113](../../layer/113/README.md) : Added
