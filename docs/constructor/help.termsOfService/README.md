[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / termsOfService

# help.termsOfService

Info about the latest telegram Terms Of Service

```tl
help.termsOfService#780a0310 flags:# popup:flags.0?true id:DataJSON text:string entities:Vector<MessageEntity> min_age_confirm:flags.1?int = help.TermsOfService;
```

* ID : `#780a0310`
* Schema : API , Layer 233
* Added : [Layer 43](../../layer/43/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.termsOfService/](https://tl.liveproto.dev/constructor/help.termsOfService/)
* Telegram docs : [core.telegram.org/constructor/help.termsOfService](https://core.telegram.org/constructor/help.termsOfService)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `popup` | `true` | Flag `flags.0` | Whether a prompt must be showed to the user, in order to accept the new terms |
| `id` | [`DataJSON`](../../type/DataJSON/README.md) | Required | ID of the new terms |
| `text` | `string` | Required | Text of the new terms |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Required | Message entities for styled text |
| `min_age_confirm` | `int` | Optional `flags.1` | Minimum age required to sign up to telegram, the user must confirm that they is older than the minimum age |

## Type

[`help.TermsOfService`](../../type/help.TermsOfService/README.md)

## Related

[`help.termsOfServiceUpdate`](../../constructor/help.termsOfServiceUpdate/README.md) , [`help.termsOfServiceUpdateEmpty`](../../constructor/help.termsOfServiceUpdateEmpty/README.md)

## Layer history

* [Layer 80](../../layer/80/README.md) : Changed
* [Layer 43](../../layer/43/README.md) : Added
