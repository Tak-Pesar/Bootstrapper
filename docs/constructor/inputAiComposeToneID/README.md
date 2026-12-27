[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputAiComposeToneID

# inputAiComposeToneID

References a custom AI composer tone by its ID and access hash

```tl
inputAiComposeToneID#773c080 id:long access_hash:long = InputAiComposeTone;
```

* ID : `#0773c080`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputAiComposeToneID/](https://tl.liveproto.dev/constructor/inputAiComposeToneID/)
* Telegram docs : [core.telegram.org/constructor/inputAiComposeToneID](https://core.telegram.org/constructor/inputAiComposeToneID)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Tone identifier, as returned in [aiComposeTone](../../constructor/aiComposeTone/README.md).id |
| `access_hash` | `long` | Required | Tone access hash, as returned in [aiComposeTone](../../constructor/aiComposeTone/README.md).access\_hash |

## Type

[`InputAiComposeTone`](../../type/InputAiComposeTone/README.md)

Other constructors of this type : [`inputAiComposeToneDefault`](../../constructor/inputAiComposeToneDefault/README.md) , [`inputAiComposeToneSlug`](../../constructor/inputAiComposeToneSlug/README.md) , [`inputAiComposeToneSingleUse`](../../constructor/inputAiComposeToneSingleUse/README.md)

## Related

[`inputAiComposeToneDefault`](../../constructor/inputAiComposeToneDefault/README.md) , [`inputAiComposeToneSlug`](../../constructor/inputAiComposeToneSlug/README.md) , [`inputAiComposeToneSingleUse`](../../constructor/inputAiComposeToneSingleUse/README.md) , [`aiComposeTone`](../../constructor/aiComposeTone/README.md) , [`aiComposeToneDefault`](../../constructor/aiComposeToneDefault/README.md) , [`aiComposeToneExample`](../../constructor/aiComposeToneExample/README.md) , [`updateAiComposeTones`](../../constructor/updateAiComposeTones/README.md) , [`webPageAttributeAiComposeTone`](../../constructor/webPageAttributeAiComposeTone/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
