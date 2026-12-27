[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / AiComposeTone

# AiComposeTone

An AI composer tone , used to rephrase messages in a specific style with the AI message composer

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/AiComposeTone/](https://tl.liveproto.dev/type/AiComposeTone/)
* Telegram docs : [core.telegram.org/type/AiComposeTone](https://core.telegram.org/type/AiComposeTone)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`aiComposeTone`](../../constructor/aiComposeTone/README.md) | `#cff63ea9` | A custom AI composer tone , used to rephrase messages in a specific style with the AI message composer |
| [`aiComposeToneDefault`](../../constructor/aiComposeToneDefault/README.md) | `#9bad6414` | A built-in, default AI composer tone , identified by a string identifier rather than by a numeric ID |

## Signature

```tl
aiComposeTone#cff63ea9 flags:# creator:flags.0?true id:long access_hash:long slug:string title:string emoji_id:flags.1?long prompt:flags.4?string installs_count:flags.2?int author_id:flags.3?long example_english:flags.5?AiComposeToneExample = AiComposeTone;
aiComposeToneDefault#9bad6414 tone:string emoji_id:long title:string = AiComposeTone;
```

## Used by

### Returned by 2

[`aicompose.createTone`](../../method/aicompose.createTone/README.md) , [`aicompose.updateTone`](../../method/aicompose.updateTone/README.md)

### Contained in 1

[`aicompose.tones`](../../constructor/aicompose.tones/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
