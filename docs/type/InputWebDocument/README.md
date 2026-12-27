[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputWebDocument

# InputWebDocument

Specifies a document that will have to be downloaded from the URL by the telegram servers

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputWebDocument/](https://tl.liveproto.dev/type/InputWebDocument/)
* Telegram docs : [core.telegram.org/type/InputWebDocument](https://core.telegram.org/type/InputWebDocument)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputWebDocument`](../../constructor/inputWebDocument/README.md) | `#9bed434d` | The document |

## Signature

```tl
inputWebDocument#9bed434d url:string size:int mime_type:string attributes:Vector<DocumentAttribute> = InputWebDocument;
```

## Used by

### Contained in 3

[`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
