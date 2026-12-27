[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputAiComposeTone

# InputAiComposeTone

References an AI composer tone , either a built-in default tone or a custom one (by ID or slug)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputAiComposeTone/](https://tl.liveproto.dev/type/InputAiComposeTone/)
* Telegram docs : [core.telegram.org/type/InputAiComposeTone](https://core.telegram.org/type/InputAiComposeTone)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputAiComposeToneDefault`](../../constructor/inputAiComposeToneDefault/README.md) | `#1fe9a9bf` | References a built-in, default AI composer tone by its string identifier |
| [`inputAiComposeToneID`](../../constructor/inputAiComposeToneID/README.md) | `#0773c080` | References a custom AI composer tone by its ID and access hash |
| [`inputAiComposeToneSlug`](../../constructor/inputAiComposeToneSlug/README.md) | `#1fa01357` | References a custom AI composer tone by its public slug, used when opening an AI compose tone link |
| [`inputAiComposeToneSingleUse`](../../constructor/inputAiComposeToneSingleUse/README.md) | `#0e0c35af` |  |

## Signature

```tl
inputAiComposeToneDefault#1fe9a9bf tone:string = InputAiComposeTone;
inputAiComposeToneID#773c080 id:long access_hash:long = InputAiComposeTone;
inputAiComposeToneSlug#1fa01357 slug:string = InputAiComposeTone;
inputAiComposeToneSingleUse#e0c35af custom_prompt:string = InputAiComposeTone;
```

## Used by

### Accepted by 7

[`aicompose.deleteTone`](../../method/aicompose.deleteTone/README.md) , [`aicompose.getTone`](../../method/aicompose.getTone/README.md) , [`aicompose.getToneExample`](../../method/aicompose.getToneExample/README.md) , [`aicompose.saveTone`](../../method/aicompose.saveTone/README.md) , [`aicompose.updateTone`](../../method/aicompose.updateTone/README.md) , [`messages.composeMessageWithAI`](../../method/messages.composeMessageWithAI/README.md) , [`messages.composeRichMessageWithAI`](../../method/messages.composeRichMessageWithAI/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
