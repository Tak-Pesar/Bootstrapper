[Overview](../../README.md) / [Methods](../../methods.md) / [aicompose](../../methods.md#aicompose) / getToneExample

# aicompose.getToneExample

Fetch an example showing how an AI composer tone rephrases a sample message, used as a preview in the tone picker

```tl
aicompose.getToneExample#d1b4ab14 tone:InputAiComposeTone num:int = AiComposeToneExample;
```

* ID : `#d1b4ab14`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/aicompose.getToneExample/](https://tl.liveproto.dev/method/aicompose.getToneExample/)
* Telegram docs : [core.telegram.org/method/aicompose.getToneExample](https://core.telegram.org/method/aicompose.getToneExample)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `tone` | [`InputAiComposeTone`](../../type/InputAiComposeTone/README.md) | Required | The tone to preview |
| `num` | `int` | Required | 0-based index of the example to fetch, to cycle through the available examples (there are aicompose\_tone\_examples\_num examples per tone) |

## Result

[`AiComposeToneExample`](../../type/AiComposeToneExample/README.md)

Constructors that can be returned : [`aiComposeToneExample`](../../constructor/aiComposeToneExample/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `AICOMPOSE_TONE_INVALID` | The specified tone is invalid |

## Related

[`aicompose.getTone`](../../method/aicompose.getTone/README.md) , [`aicompose.getTones`](../../method/aicompose.getTones/README.md) , [`aicompose.createTone`](../../method/aicompose.createTone/README.md) , [`aicompose.deleteTone`](../../method/aicompose.deleteTone/README.md) , [`aicompose.saveTone`](../../method/aicompose.saveTone/README.md) , [`aicompose.updateTone`](../../method/aicompose.updateTone/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
