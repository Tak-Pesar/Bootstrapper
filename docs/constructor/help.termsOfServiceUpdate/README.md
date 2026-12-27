[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / termsOfServiceUpdate

# help.termsOfServiceUpdate

Info about an update of telegram's terms of service. If the terms of service are declined, then the [account.deleteAccount](../../method/account.deleteAccount/README.md) method should be called with the reason "Decline ToS update"

```tl
help.termsOfServiceUpdate#28ecf961 expires:int terms_of_service:help.TermsOfService = help.TermsOfServiceUpdate;
```

* ID : `#28ecf961`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.termsOfServiceUpdate/](https://tl.liveproto.dev/constructor/help.termsOfServiceUpdate/)
* Telegram docs : [core.telegram.org/constructor/help.termsOfServiceUpdate](https://core.telegram.org/constructor/help.termsOfServiceUpdate)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `expires` | `int` | Required | New TOS updates will have to be queried using [help.getTermsOfServiceUpdate](../../method/help.getTermsOfServiceUpdate/README.md) in expires seconds |
| `terms_of_service` | [`help.TermsOfService`](../../type/help.TermsOfService/README.md) | Required | New terms of service |

## Type

[`help.TermsOfServiceUpdate`](../../type/help.TermsOfServiceUpdate/README.md)

Other constructors of this type : [`help.termsOfServiceUpdateEmpty`](../../constructor/help.termsOfServiceUpdateEmpty/README.md)

## Related

[`help.termsOfServiceUpdateEmpty`](../../constructor/help.termsOfServiceUpdateEmpty/README.md) , [`help.termsOfService`](../../constructor/help.termsOfService/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
