[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / aiComposeTone

# aiComposeTone

A custom AI composer tone , used to rephrase messages in a specific style with the AI message composer

```tl
aiComposeTone#cff63ea9 flags:# creator:flags.0?true id:long access_hash:long slug:string title:string emoji_id:flags.1?long prompt:flags.4?string installs_count:flags.2?int author_id:flags.3?long example_english:flags.5?AiComposeToneExample = AiComposeTone;
```

* ID : `#cff63ea9`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/aiComposeTone/](https://tl.liveproto.dev/constructor/aiComposeTone/)
* Telegram docs : [core.telegram.org/constructor/aiComposeTone](https://core.telegram.org/constructor/aiComposeTone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `creator` | `true` | Flag `flags.0` | Whether the current user is the creator of this tone |
| `id` | `long` | Required | Tone identifier |
| `access_hash` | `long` | Required | Tone access hash |
| `slug` | `string` | Required | Unique tone slug, used to share and install the tone via AI compose tone links |
| `title` | `string` | Required | Human-readable tone name, up to aicompose\_tone\_title\_length\_max UTF-8 characters long |
| `emoji_id` | `long` | Optional `flags.1` | Custom emoji ID of the tone's icon |
| `prompt` | `string` | Optional `flags.4` | The prompt that describes how the AI should rephrase messages using this tone, up to aicompose\_tone\_prompt\_length\_max UTF-8 characters long; only present for tones created by the current user |
| `installs_count` | `int` | Optional `flags.2` | Number of users that have installed this tone |
| `author_id` | `long` | Optional `flags.3` | ID of the user that created this tone, if made public by the author |
| `example_english` | [`AiComposeToneExample`](../../type/AiComposeToneExample/README.md) | Optional `flags.5` | An example showing how a sample English message is rephrased by this tone; use [aicompose.getToneExample](../../method/aicompose.getToneExample/README.md) to fetch more examples |

## Type

[`AiComposeTone`](../../type/AiComposeTone/README.md)

Other constructors of this type : [`aiComposeToneDefault`](../../constructor/aiComposeToneDefault/README.md)

## Related

[`aiComposeToneDefault`](../../constructor/aiComposeToneDefault/README.md) , [`aiComposeToneExample`](../../constructor/aiComposeToneExample/README.md) , [`updateAiComposeTones`](../../constructor/updateAiComposeTones/README.md) , [`inputAiComposeToneDefault`](../../constructor/inputAiComposeToneDefault/README.md) , [`inputAiComposeToneID`](../../constructor/inputAiComposeToneID/README.md) , [`inputAiComposeToneSlug`](../../constructor/inputAiComposeToneSlug/README.md) , [`inputAiComposeToneSingleUse`](../../constructor/inputAiComposeToneSingleUse/README.md) , [`webPageAttributeAiComposeTone`](../../constructor/webPageAttributeAiComposeTone/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
