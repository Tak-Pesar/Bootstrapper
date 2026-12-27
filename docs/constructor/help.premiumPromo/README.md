[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / premiumPromo

# help.premiumPromo

Telegram Premium promotion information

```tl
help.premiumPromo#5334759c status_text:string status_entities:Vector<MessageEntity> video_sections:Vector<string> videos:Vector<Document> period_options:Vector<PremiumSubscriptionOption> users:Vector<User> = help.PremiumPromo;
```

* ID : `#5334759c`
* Schema : API , Layer 233
* Added : [Layer 143](../../layer/143/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.premiumPromo/](https://tl.liveproto.dev/constructor/help.premiumPromo/)
* Telegram docs : [core.telegram.org/constructor/help.premiumPromo](https://core.telegram.org/constructor/help.premiumPromo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `status_text` | `string` | Required | Description of the current state of the user's Telegram Premium subscription |
| `status_entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Required | Message entities for styled text |
| `video_sections` | `Vector<string>` | Required | A list of premium feature identifiers , associated to each video |
| `videos` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required | A list of videos |
| `period_options` | `Vector<`[`PremiumSubscriptionOption`](../../type/PremiumSubscriptionOption/README.md)`>` | Required | Telegram Premium subscription options |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Related user information |

## Type

[`help.PremiumPromo`](../../type/help.PremiumPromo/README.md)

## Related

[`help.promoData`](../../constructor/help.promoData/README.md) , [`help.promoDataEmpty`](../../constructor/help.promoDataEmpty/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 143](../../layer/143/README.md) : Added
