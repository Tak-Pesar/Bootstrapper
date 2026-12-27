[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BotInlineResult

# BotInlineResult

Results of an inline query

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BotInlineResult/](https://tl.liveproto.dev/type/BotInlineResult/)
* Telegram docs : [core.telegram.org/type/BotInlineResult](https://core.telegram.org/type/BotInlineResult)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`botInlineResult`](../../constructor/botInlineResult/README.md) | `#11965f3a` | Generic result |
| [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) | `#17db940b` | Media result |

## Signature

```tl
botInlineResult#11965f3a flags:# id:string type:string title:flags.1?string description:flags.2?string url:flags.3?string thumb:flags.4?WebDocument content:flags.5?WebDocument send_message:BotInlineMessage = BotInlineResult;
botInlineMediaResult#17db940b flags:# id:string type:string photo:flags.0?Photo document:flags.1?Document title:flags.2?string description:flags.3?string send_message:BotInlineMessage = BotInlineResult;
```

## Used by

### Contained in 2

[`messages.botResults`](../../constructor/messages.botResults/README.md) , [`messages.preparedInlineMessage`](../../constructor/messages.preparedInlineMessage/README.md)

## Layer history

* [Layer 45](../../layer/45/README.md) : Added
