[Overview](../../README.md) / [Methods](../../methods.md) / [aicompose](../../methods.md#aicompose) / updateTone

# aicompose.updateTone

Edit a custom AI composer tone previously created by the current user. Only the fields whose flag is set will be modified

```tl
aicompose.updateTone#903bcf59 flags:# tone:InputAiComposeTone display_author:flags.0?Bool emoji_id:flags.1?long title:flags.2?string prompt:flags.3?string = AiComposeTone;
```

* ID : `#903bcf59`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/aicompose.updateTone/](https://tl.liveproto.dev/method/aicompose.updateTone/)
* Telegram docs : [core.telegram.org/method/aicompose.updateTone](https://core.telegram.org/method/aicompose.updateTone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `tone` | [`InputAiComposeTone`](../../type/InputAiComposeTone/README.md) | Required | The tone to edit |
| `display_author` | [`Bool`](../../type/Bool/README.md) | Optional `flags.0` | If set, changes whether the current user is publicly credited as the author of the tone (ternary value, can be not set, set and true, set and false) |
| `emoji_id` | `long` | Optional `flags.1` | If set, the new custom emoji ID of the tone's icon |
| `title` | `string` | Optional `flags.2` | If set, the new human-readable tone name, up to aicompose\_tone\_title\_length\_max UTF-8 characters long |
| `prompt` | `string` | Optional `flags.3` | If set, the new prompt that describes how the AI should rephrase messages using this tone, up to aicompose\_tone\_prompt\_length\_max UTF-8 characters long |

## Result

[`AiComposeTone`](../../type/AiComposeTone/README.md)

Constructors that can be returned : [`aiComposeTone`](../../constructor/aiComposeTone/README.md) , [`aiComposeToneDefault`](../../constructor/aiComposeToneDefault/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `AICOMPOSE_TONE_INVALID` | The specified tone is invalid |

## Related

[`aicompose.createTone`](../../method/aicompose.createTone/README.md) , [`aicompose.deleteTone`](../../method/aicompose.deleteTone/README.md) , [`aicompose.getTone`](../../method/aicompose.getTone/README.md) , [`aicompose.getTones`](../../method/aicompose.getTones/README.md) , [`aicompose.saveTone`](../../method/aicompose.saveTone/README.md) , [`aicompose.getToneExample`](../../method/aicompose.getToneExample/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
