[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / termsOfServiceUpdateEmpty

# help.termsOfServiceUpdateEmpty

No changes were made to telegram's terms of service

```tl
help.termsOfServiceUpdateEmpty#e3309f7f expires:int = help.TermsOfServiceUpdate;
```

* ID : `#e3309f7f`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.termsOfServiceUpdateEmpty/](https://tl.liveproto.dev/constructor/help.termsOfServiceUpdateEmpty/)
* Telegram docs : [core.telegram.org/constructor/help.termsOfServiceUpdateEmpty](https://core.telegram.org/constructor/help.termsOfServiceUpdateEmpty)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `expires` | `int` | Required | New TOS updates will have to be queried using [help.getTermsOfServiceUpdate](../../method/help.getTermsOfServiceUpdate/README.md) in expires seconds |

## Type

[`help.TermsOfServiceUpdate`](../../type/help.TermsOfServiceUpdate/README.md)

Other constructors of this type : [`help.termsOfServiceUpdate`](../../constructor/help.termsOfServiceUpdate/README.md)

## Related

[`help.termsOfServiceUpdate`](../../constructor/help.termsOfServiceUpdate/README.md) , [`help.termsOfService`](../../constructor/help.termsOfService/README.md) , [`help.promoDataEmpty`](../../constructor/help.promoDataEmpty/README.md) , [`help.userInfoEmpty`](../../constructor/help.userInfoEmpty/README.md) , [`help.deepLinkInfoEmpty`](../../constructor/help.deepLinkInfoEmpty/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
