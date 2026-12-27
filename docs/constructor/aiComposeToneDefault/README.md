[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / aiComposeToneDefault

# aiComposeToneDefault

A built-in, default AI composer tone , identified by a string identifier rather than by a numeric ID

```tl
aiComposeToneDefault#9bad6414 tone:string emoji_id:long title:string = AiComposeTone;
```

* ID : `#9bad6414`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/aiComposeToneDefault/](https://tl.liveproto.dev/constructor/aiComposeToneDefault/)
* Telegram docs : [core.telegram.org/constructor/aiComposeToneDefault](https://core.telegram.org/constructor/aiComposeToneDefault)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `tone` | `string` | Required | String identifier of the built-in tone, to be passed to [inputAiComposeToneDefault](../../constructor/inputAiComposeToneDefault/README.md) |
| `emoji_id` | `long` | Required | Custom emoji ID of the tone's icon |
| `title` | `string` | Required | Localized, human-readable name of the tone |

## Type

[`AiComposeTone`](../../type/AiComposeTone/README.md)

Other constructors of this type : [`aiComposeTone`](../../constructor/aiComposeTone/README.md)

## Related

[`inputAiComposeToneDefault`](../../constructor/inputAiComposeToneDefault/README.md) , [`aiComposeTone`](../../constructor/aiComposeTone/README.md) , [`aiComposeToneExample`](../../constructor/aiComposeToneExample/README.md) , [`updateAiComposeTones`](../../constructor/updateAiComposeTones/README.md) , [`inputAiComposeToneID`](../../constructor/inputAiComposeToneID/README.md) , [`inputAiComposeToneSlug`](../../constructor/inputAiComposeToneSlug/README.md) , [`inputAiComposeToneSingleUse`](../../constructor/inputAiComposeToneSingleUse/README.md) , [`webPageAttributeAiComposeTone`](../../constructor/webPageAttributeAiComposeTone/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
