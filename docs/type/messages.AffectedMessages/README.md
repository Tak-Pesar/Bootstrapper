[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / AffectedMessages

# messages.AffectedMessages

Messages affected by changes

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.AffectedMessages/](https://tl.liveproto.dev/type/messages.AffectedMessages/)
* Telegram docs : [core.telegram.org/type/messages.AffectedMessages](https://core.telegram.org/type/messages.AffectedMessages)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) | `#84d19185` | Events affected by operation |

## Signature

```tl
messages.affectedMessages#84d19185 pts:int pts_count:int = messages.AffectedMessages;
```

## Used by

### Returned by 4

[`channels.deleteMessages`](../../method/channels.deleteMessages/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.readMessageContents`](../../method/messages.readMessageContents/README.md)

## Layer history

* [Layer 25](../../layer/25/README.md) : Added
