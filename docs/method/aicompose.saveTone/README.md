[Overview](../../README.md) / [Methods](../../methods.md) / [aicompose](../../methods.md#aicompose) / saveTone

# aicompose.saveTone

Install or uninstall an AI composer tone , adding it to or removing it from the list of saved tones of the current user

```tl
aicompose.saveTone#1782cbb1 tone:InputAiComposeTone unsave:Bool = Bool;
```

* ID : `#1782cbb1`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/aicompose.saveTone/](https://tl.liveproto.dev/method/aicompose.saveTone/)
* Telegram docs : [core.telegram.org/method/aicompose.saveTone](https://core.telegram.org/method/aicompose.saveTone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `tone` | [`InputAiComposeTone`](../../type/InputAiComposeTone/README.md) | Required | The tone to save or unsave |
| `unsave` | [`Bool`](../../type/Bool/README.md) | Required | If false, installs (saves) the tone; if true, uninstalls (unsaves) it |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `AICOMPOSE_TONE_INVALID` | The specified tone is invalid |

## Related

[`aicompose.createTone`](../../method/aicompose.createTone/README.md) , [`aicompose.deleteTone`](../../method/aicompose.deleteTone/README.md) , [`aicompose.getTone`](../../method/aicompose.getTone/README.md) , [`aicompose.getTones`](../../method/aicompose.getTones/README.md) , [`aicompose.updateTone`](../../method/aicompose.updateTone/README.md) , [`aicompose.getToneExample`](../../method/aicompose.getToneExample/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
