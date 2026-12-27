[Overview](../../README.md) / [Constructors](../../constructors.md) / [stats](../../constructors.md#stats) / publicForwards

# stats.publicForwards

Contains info about the forwards of a story as a message to public chats and reposts by public channels

```tl
stats.publicForwards#93037e20 flags:# count:int forwards:Vector<PublicForward> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = stats.PublicForwards;
```

* ID : `#93037e20`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stats.publicForwards/](https://tl.liveproto.dev/constructor/stats.publicForwards/)
* Telegram docs : [core.telegram.org/constructor/stats.publicForwards](https://core.telegram.org/constructor/stats.publicForwards)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `count` | `int` | Required | Total number of results |
| `forwards` | `Vector<`[`PublicForward`](../../type/PublicForward/README.md)`>` | Required | Info about the forwards of a story |
| `next_offset` | `string` | Optional `flags.0` | Offset used for pagination |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`stats.PublicForwards`](../../type/stats.PublicForwards/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
