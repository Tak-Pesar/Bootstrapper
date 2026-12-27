[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / TermsOfServiceUpdate

# help.TermsOfServiceUpdate

Update of Telegram's terms of service

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.TermsOfServiceUpdate/](https://tl.liveproto.dev/type/help.TermsOfServiceUpdate/)
* Telegram docs : [core.telegram.org/type/help.TermsOfServiceUpdate](https://core.telegram.org/type/help.TermsOfServiceUpdate)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.termsOfServiceUpdateEmpty`](../../constructor/help.termsOfServiceUpdateEmpty/README.md) | `#e3309f7f` | No changes were made to telegram's terms of service |
| [`help.termsOfServiceUpdate`](../../constructor/help.termsOfServiceUpdate/README.md) | `#28ecf961` | Info about an update of telegram's terms of service. If the terms of service are declined, then the account.deleteAccount method should be called wit… |

## Signature

```tl
help.termsOfServiceUpdateEmpty#e3309f7f expires:int = help.TermsOfServiceUpdate;
help.termsOfServiceUpdate#28ecf961 expires:int terms_of_service:help.TermsOfService = help.TermsOfServiceUpdate;
```

## Used by

### Returned by 1

[`help.getTermsOfServiceUpdate`](../../method/help.getTermsOfServiceUpdate/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
