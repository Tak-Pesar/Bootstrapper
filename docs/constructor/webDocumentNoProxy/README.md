[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / webDocumentNoProxy

# webDocumentNoProxy

Remote document that can be downloaded without proxying through telegram

```tl
webDocumentNoProxy#f9c8bcc6 url:string size:int mime_type:string attributes:Vector<DocumentAttribute> = WebDocument;
```

* ID : `#f9c8bcc6`
* Schema : API , Layer 233
* Added : [Layer 76](../../layer/76/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/webDocumentNoProxy/](https://tl.liveproto.dev/constructor/webDocumentNoProxy/)
* Telegram docs : [core.telegram.org/constructor/webDocumentNoProxy](https://core.telegram.org/constructor/webDocumentNoProxy)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | Document URL |
| `size` | `int` | Required | File size |
| `mime_type` | `string` | Required | MIME type |
| `attributes` | `Vector<`[`DocumentAttribute`](../../type/DocumentAttribute/README.md)`>` | Required | Attributes for media types |

## Type

[`WebDocument`](../../type/WebDocument/README.md)

Other constructors of this type : [`webDocument`](../../constructor/webDocument/README.md)

## Related

[`webDocument`](../../constructor/webDocument/README.md) , [`inputWebDocument`](../../constructor/inputWebDocument/README.md) , [`document`](../../constructor/document/README.md) , [`documentEmpty`](../../constructor/documentEmpty/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`webAuthorization`](../../constructor/webAuthorization/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Added
