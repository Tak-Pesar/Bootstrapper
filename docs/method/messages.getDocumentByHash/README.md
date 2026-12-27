[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getDocumentByHash

# messages.getDocumentByHash

Get a document by its SHA256 hash, mainly used for gifs

```tl
messages.getDocumentByHash#b1f2061f sha256:bytes size:long mime_type:string = Document;
```

* ID : `#b1f2061f`
* Schema : API , Layer 233
* Added : [Layer 44](../../layer/44/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getDocumentByHash/](https://tl.liveproto.dev/method/messages.getDocumentByHash/)
* Telegram docs : [core.telegram.org/method/messages.getDocumentByHash](https://core.telegram.org/method/messages.getDocumentByHash)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `sha256` | `bytes` | Required | SHA256 of file |
| `size` | `long` | Required | Size of the file in bytes |
| `mime_type` | `string` | Required | Mime type |

## Result

[`Document`](../../type/Document/README.md)

Constructors that can be returned : [`documentEmpty`](../../constructor/documentEmpty/README.md) , [`document`](../../constructor/document/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `SHA256_HASH_INVALID` | The provided SHA256 hash is invalid |

## Related

[`messages.getCustomEmojiDocuments`](../../method/messages.getCustomEmojiDocuments/README.md)

## Layer history

* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 44](../../layer/44/README.md) : Added
