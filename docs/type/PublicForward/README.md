[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PublicForward

# PublicForward

Contains info about the forwards of a story as a message to public chats and reposts by public channels

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PublicForward/](https://tl.liveproto.dev/type/PublicForward/)
* Telegram docs : [core.telegram.org/type/PublicForward](https://core.telegram.org/type/PublicForward)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`publicForwardMessage`](../../constructor/publicForwardMessage/README.md) | `#01f2bf4a` | Contains info about a forward of a story as a message |
| [`publicForwardStory`](../../constructor/publicForwardStory/README.md) | `#edf3add0` | Contains info about a forward of a story as a repost by a public channel |

## Signature

```tl
publicForwardMessage#1f2bf4a message:Message = PublicForward;
publicForwardStory#edf3add0 peer:Peer story:StoryItem = PublicForward;
```

## Used by

### Contained in 1

[`stats.publicForwards`](../../constructor/stats.publicForwards/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
