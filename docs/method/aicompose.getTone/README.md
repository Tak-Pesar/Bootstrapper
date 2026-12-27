[Overview](../../README.md) / [Methods](../../methods.md) / [aicompose](../../methods.md#aicompose) / getTone

# aicompose.getTone

Fetch information about a single AI composer tone , for example to resolve a shared tone deep link

```tl
aicompose.getTone#b2e8ba03 tone:InputAiComposeTone = aicompose.Tones;
```

* ID : `#b2e8ba03`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/aicompose.getTone/](https://tl.liveproto.dev/method/aicompose.getTone/)
* Telegram docs : [core.telegram.org/method/aicompose.getTone](https://core.telegram.org/method/aicompose.getTone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `tone` | [`InputAiComposeTone`](../../type/InputAiComposeTone/README.md) | Required | The tone to fetch |

## Result

[`aicompose.Tones`](../../type/aicompose.Tones/README.md)

Constructors that can be returned : [`aicompose.tonesNotModified`](../../constructor/aicompose.tonesNotModified/README.md) , [`aicompose.tones`](../../constructor/aicompose.tones/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `AICOMPOSE_TONE_INVALID` | The specified tone is invalid |

## Related

[`aicompose.getTones`](../../method/aicompose.getTones/README.md) , [`aicompose.getToneExample`](../../method/aicompose.getToneExample/README.md) , [`aicompose.createTone`](../../method/aicompose.createTone/README.md) , [`aicompose.deleteTone`](../../method/aicompose.deleteTone/README.md) , [`aicompose.saveTone`](../../method/aicompose.saveTone/README.md) , [`aicompose.updateTone`](../../method/aicompose.updateTone/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
