[Overview](../../README.md) / [Types](../../types.md) / [stats](../../types.md#stats) / PublicForwards

# stats.PublicForwards

Contains info about the forwards of a story as a message to public chats and reposts by public channels

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/stats.PublicForwards/](https://tl.liveproto.dev/type/stats.PublicForwards/)
* Telegram docs : [core.telegram.org/type/stats.PublicForwards](https://core.telegram.org/type/stats.PublicForwards)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`stats.publicForwards`](../../constructor/stats.publicForwards/README.md) | `#93037e20` | Contains info about the forwards of a story as a message to public chats and reposts by public channels |

## Signature

```tl
stats.publicForwards#93037e20 flags:# count:int forwards:Vector<PublicForward> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = stats.PublicForwards;
```

## Used by

### Returned by 2

[`stats.getMessagePublicForwards`](../../method/stats.getMessagePublicForwards/README.md) , [`stats.getStoryPublicForwards`](../../method/stats.getStoryPublicForwards/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
