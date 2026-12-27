[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / webDocument

# webDocument

Remote document

```tl
webDocument#1c570ed1 url:string access_hash:long size:int mime_type:string attributes:Vector<DocumentAttribute> = WebDocument;
```

* ID : `#1c570ed1`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/webDocument/](https://tl.liveproto.dev/constructor/webDocument/)
* Telegram docs : [core.telegram.org/constructor/webDocument](https://core.telegram.org/constructor/webDocument)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | Document URL |
| `access_hash` | `long` | Required | Access hash |
| `size` | `int` | Required | File size |
| `mime_type` | `string` | Required | MIME type |
| `attributes` | `Vector<`[`DocumentAttribute`](../../type/DocumentAttribute/README.md)`>` | Required | Attributes for media types |

## Type

[`WebDocument`](../../type/WebDocument/README.md)

Other constructors of this type : [`webDocumentNoProxy`](../../constructor/webDocumentNoProxy/README.md)

## Related

[`inputWebDocument`](../../constructor/inputWebDocument/README.md) , [`webDocumentNoProxy`](../../constructor/webDocumentNoProxy/README.md) , [`document`](../../constructor/document/README.md) , [`documentEmpty`](../../constructor/documentEmpty/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`webAuthorization`](../../constructor/webAuthorization/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`documentAttributeAnimated`](../../constructor/documentAttributeAnimated/README.md)

## Layer history

* [Layer 82](../../layer/82/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Added
