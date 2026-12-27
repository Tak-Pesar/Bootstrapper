[Overview](../../README.md) / [Methods](../../methods.md) / [aicompose](../../methods.md#aicompose) / deleteTone

# aicompose.deleteTone

Permanently delete a custom AI composer tone created by the current user

```tl
aicompose.deleteTone#dd39316a tone:InputAiComposeTone = Bool;
```

* ID : `#dd39316a`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/aicompose.deleteTone/](https://tl.liveproto.dev/method/aicompose.deleteTone/)
* Telegram docs : [core.telegram.org/method/aicompose.deleteTone](https://core.telegram.org/method/aicompose.deleteTone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `tone` | [`InputAiComposeTone`](../../type/InputAiComposeTone/README.md) | Required | The tone to delete |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `AICOMPOSE_TONE_INVALID` | The specified tone is invalid |

## Related

[`aicompose.createTone`](../../method/aicompose.createTone/README.md) , [`aicompose.getTone`](../../method/aicompose.getTone/README.md) , [`aicompose.getTones`](../../method/aicompose.getTones/README.md) , [`aicompose.saveTone`](../../method/aicompose.saveTone/README.md) , [`aicompose.updateTone`](../../method/aicompose.updateTone/README.md) , [`aicompose.getToneExample`](../../method/aicompose.getToneExample/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
