[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / aiComposeToneExample

# aiComposeToneExample

An example showing how an AI composer tone rephrases a message, used as a preview in the tone picker

```tl
aiComposeToneExample#f1d628ec from:TextWithEntities to:TextWithEntities = AiComposeToneExample;
```

* ID : `#f1d628ec`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/aiComposeToneExample/](https://tl.liveproto.dev/constructor/aiComposeToneExample/)
* Telegram docs : [core.telegram.org/constructor/aiComposeToneExample](https://core.telegram.org/constructor/aiComposeToneExample)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `from` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | The original, un-transformed sample message |
| `to` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | The same sample message after being rephrased with this tone |

## Type

[`AiComposeToneExample`](../../type/AiComposeToneExample/README.md)

## Related

[`aiComposeTone`](../../constructor/aiComposeTone/README.md) , [`aiComposeToneDefault`](../../constructor/aiComposeToneDefault/README.md) , [`updateAiComposeTones`](../../constructor/updateAiComposeTones/README.md) , [`inputAiComposeToneDefault`](../../constructor/inputAiComposeToneDefault/README.md) , [`inputAiComposeToneID`](../../constructor/inputAiComposeToneID/README.md) , [`inputAiComposeToneSlug`](../../constructor/inputAiComposeToneSlug/README.md) , [`inputAiComposeToneSingleUse`](../../constructor/inputAiComposeToneSingleUse/README.md) , [`webPageAttributeAiComposeTone`](../../constructor/webPageAttributeAiComposeTone/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
