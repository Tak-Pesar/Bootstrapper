[Overview](../../README.md) / [Methods](../../methods.md) / [aicompose](../../methods.md#aicompose) / createTone

# aicompose.createTone

Create a new custom AI composer tone

```tl
aicompose.createTone#4aa83913 flags:# display_author:flags.0?true emoji_id:long title:string prompt:string = AiComposeTone;
```

* ID : `#4aa83913`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/aicompose.createTone/](https://tl.liveproto.dev/method/aicompose.createTone/)
* Telegram docs : [core.telegram.org/method/aicompose.createTone](https://core.telegram.org/method/aicompose.createTone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `display_author` | `true` | Flag `flags.0` | If set, the current user will be publicly credited as the author of the tone |
| `emoji_id` | `long` | Required | Custom emoji ID of the tone's icon |
| `title` | `string` | Required | Human-readable tone name, up to aicompose\_tone\_title\_length\_max UTF-8 characters long |
| `prompt` | `string` | Required | The prompt that describes how the AI should rephrase messages using this tone, up to aicompose\_tone\_prompt\_length\_max UTF-8 characters long |

## Result

[`AiComposeTone`](../../type/AiComposeTone/README.md)

Constructors that can be returned : [`aiComposeTone`](../../constructor/aiComposeTone/README.md) , [`aiComposeToneDefault`](../../constructor/aiComposeToneDefault/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `AICOMPOSE_TONE_TITLE_INVALID` | The specified tone title is invalid |

## Related

[`aicompose.deleteTone`](../../method/aicompose.deleteTone/README.md) , [`aicompose.getTone`](../../method/aicompose.getTone/README.md) , [`aicompose.getTones`](../../method/aicompose.getTones/README.md) , [`aicompose.saveTone`](../../method/aicompose.saveTone/README.md) , [`aicompose.updateTone`](../../method/aicompose.updateTone/README.md) , [`aicompose.getToneExample`](../../method/aicompose.getToneExample/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
