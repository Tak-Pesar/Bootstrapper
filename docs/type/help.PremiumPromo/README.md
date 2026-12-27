[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / PremiumPromo

# help.PremiumPromo

Telegram Premium promotion information

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.PremiumPromo/](https://tl.liveproto.dev/type/help.PremiumPromo/)
* Telegram docs : [core.telegram.org/type/help.PremiumPromo](https://core.telegram.org/type/help.PremiumPromo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.premiumPromo`](../../constructor/help.premiumPromo/README.md) | `#5334759c` | Telegram Premium promotion information |

## Signature

```tl
help.premiumPromo#5334759c status_text:string status_entities:Vector<MessageEntity> video_sections:Vector<string> videos:Vector<Document> period_options:Vector<PremiumSubscriptionOption> users:Vector<User> = help.PremiumPromo;
```

## Used by

### Returned by 1

[`help.getPremiumPromo`](../../method/help.getPremiumPromo/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Added
