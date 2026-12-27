[Overview](../../README.md) / [Types](../../types.md) / [stories](../../types.md#stories) / CanSendStoryCount

# stories.CanSendStoryCount

Contains the number of available active story slots (equal to the value of the story\_expiring\_limit\_\* client configuration parameter minus the number of currently active stories)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/stories.CanSendStoryCount/](https://tl.liveproto.dev/type/stories.CanSendStoryCount/)
* Telegram docs : [core.telegram.org/type/stories.CanSendStoryCount](https://core.telegram.org/type/stories.CanSendStoryCount)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`stories.canSendStoryCount`](../../constructor/stories.canSendStoryCount/README.md) | `#c387c04e` | Contains the number of available active story slots (equal to the value of the story\_expiring\_limit\_\* client configuration parameter minus the number… |

## Signature

```tl
stories.canSendStoryCount#c387c04e count_remains:int = stories.CanSendStoryCount;
```

## Used by

### Returned by 1

[`stories.canSendStory`](../../method/stories.canSendStory/README.md)

## Layer history

* [Layer 203](../../layer/203/README.md) : Added
