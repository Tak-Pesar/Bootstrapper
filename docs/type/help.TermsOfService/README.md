[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / TermsOfService

# help.TermsOfService

Contains info about the latest telegram Terms Of Service

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.TermsOfService/](https://tl.liveproto.dev/type/help.TermsOfService/)
* Telegram docs : [core.telegram.org/type/help.TermsOfService](https://core.telegram.org/type/help.TermsOfService)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.termsOfService`](../../constructor/help.termsOfService/README.md) | `#780a0310` | Info about the latest telegram Terms Of Service |

## Signature

```tl
help.termsOfService#780a0310 flags:# popup:flags.0?true id:DataJSON text:string entities:Vector<MessageEntity> min_age_confirm:flags.1?int = help.TermsOfService;
```

## Used by

### Contained in 2

[`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md) , [`help.termsOfServiceUpdate`](../../constructor/help.termsOfServiceUpdate/README.md)

## Layer history

* [Layer 43](../../layer/43/README.md) : Added
