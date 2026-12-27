[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botInlineMediaResult

# botInlineMediaResult

Media result

```tl
botInlineMediaResult#17db940b flags:# id:string type:string photo:flags.0?Photo document:flags.1?Document title:flags.2?string description:flags.3?string send_message:BotInlineMessage = BotInlineResult;
```

* ID : `#17db940b`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botInlineMediaResult/](https://tl.liveproto.dev/constructor/botInlineMediaResult/)
* Telegram docs : [core.telegram.org/constructor/botInlineMediaResult](https://core.telegram.org/constructor/botInlineMediaResult)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `string` | Required | Result ID |
| `type` | `string` | Required | Result type (see bot API docs) |
| `photo` | [`Photo`](../../type/Photo/README.md) | Optional `flags.0` | If type is photo, the photo to send |
| `document` | [`Document`](../../type/Document/README.md) | Optional `flags.1` | If type is document, the document to send |
| `title` | `string` | Optional `flags.2` | Result title |
| `description` | `string` | Optional `flags.3` | Description |
| `send_message` | [`BotInlineMessage`](../../type/BotInlineMessage/README.md) | Required | Depending on the type and on the constructor, contains the caption of the media or the content of the message to be sent instead of the media |

## Type

[`BotInlineResult`](../../type/BotInlineResult/README.md)

Other constructors of this type : [`botInlineResult`](../../constructor/botInlineResult/README.md)

## Related

[`botInlineResult`](../../constructor/botInlineResult/README.md) , [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`inputBotInlineResultDocument`](../../constructor/inputBotInlineResultDocument/README.md)

## Layer history

* [Layer 51](../../layer/51/README.md) : Added
