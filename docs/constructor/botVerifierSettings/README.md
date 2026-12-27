[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botVerifierSettings

# botVerifierSettings

Info about the current verifier bot

```tl
botVerifierSettings#a12aefff flags:# can_modify_custom_description:flags.1?true icon:long company:string custom_description:flags.0?TextWithEntities = BotVerifierSettings;
```

* ID : `#a12aefff`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botVerifierSettings/](https://tl.liveproto.dev/constructor/botVerifierSettings/)
* Telegram docs : [core.telegram.org/constructor/botVerifierSettings](https://core.telegram.org/constructor/botVerifierSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `can_modify_custom_description` | `true` | Flag `flags.1` | Indicates whether the bot is allowed to set a custom description field for individual verified peers, different from the custom\_description provided here |
| `icon` | `long` | Required | Verification icon |
| `company` | `string` | Required | The name of the organization that provides the verification |
| `custom_description` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags.0` | An optional default description for the verification |

## Type

[`BotVerifierSettings`](../../type/BotVerifierSettings/README.md)

## Related

[`botAppSettings`](../../constructor/botAppSettings/README.md) , [`botApp`](../../constructor/botApp/README.md) , [`botCommand`](../../constructor/botCommand/README.md) , [`botInfo`](../../constructor/botInfo/README.md) , [`botVerification`](../../constructor/botVerification/README.md) , [`codeSettings`](../../constructor/codeSettings/README.md) , [`connectedBot`](../../constructor/connectedBot/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
