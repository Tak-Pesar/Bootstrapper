[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MessageViews

# MessageViews

View, forward counter + info about replies of a specific message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MessageViews/](https://tl.liveproto.dev/type/MessageViews/)
* Telegram docs : [core.telegram.org/type/MessageViews](https://core.telegram.org/type/MessageViews)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messageViews`](../../constructor/messageViews/README.md) | `#455b853d` | View, forward counter + info about replies of a specific message |

## Signature

```tl
messageViews#455b853d flags:# views:flags.0?int forwards:flags.1?int replies:flags.2?MessageReplies = MessageViews;
```

## Used by

### Contained in 1

[`messages.messageViews`](../../constructor/messages.messageViews/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Added
