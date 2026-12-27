[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / Reactions

# messages.Reactions

A set of message reactions

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.Reactions/](https://tl.liveproto.dev/type/messages.Reactions/)
* Telegram docs : [core.telegram.org/type/messages.Reactions](https://core.telegram.org/type/messages.Reactions)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.reactionsNotModified`](../../constructor/messages.reactionsNotModified/README.md) | `#b06fdbdf` | The server-side list of message reactions hasn't changed |
| [`messages.reactions`](../../constructor/messages.reactions/README.md) | `#eafdf716` | List of message reactions |

## Signature

```tl
messages.reactionsNotModified#b06fdbdf = messages.Reactions;
messages.reactions#eafdf716 hash:long reactions:Vector<Reaction> = messages.Reactions;
```

## Used by

### Returned by 3

[`messages.getDefaultTagReactions`](../../method/messages.getDefaultTagReactions/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md) , [`messages.getTopReactions`](../../method/messages.getTopReactions/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
