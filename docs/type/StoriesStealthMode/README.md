[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / StoriesStealthMode

# StoriesStealthMode

Story stealth mode status

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/StoriesStealthMode/](https://tl.liveproto.dev/type/StoriesStealthMode/)
* Telegram docs : [core.telegram.org/type/StoriesStealthMode](https://core.telegram.org/type/StoriesStealthMode)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`storiesStealthMode`](../../constructor/storiesStealthMode/README.md) | `#712e27fd` | Information about the current stealth mode session |

## Signature

```tl
storiesStealthMode#712e27fd flags:# active_until_date:flags.0?int cooldown_until_date:flags.1?int = StoriesStealthMode;
```

## Used by

### Contained in 3

[`stories.allStories`](../../constructor/stories.allStories/README.md) , [`stories.allStoriesNotModified`](../../constructor/stories.allStoriesNotModified/README.md) , [`updateStoriesStealthMode`](../../constructor/updateStoriesStealthMode/README.md)

## Layer history

* [Layer 161](../../layer/161/README.md) : Added
