[Overview](../../README.md) / [Constructors](../../constructors.md) / [secret](../../constructors.md#secret) / decryptedMessageMediaDocument

# secret.decryptedMessageMediaDocument

```tl
secret.decryptedMessageMediaDocument#6abd9782 thumb:bytes thumb_w:int thumb_h:int mime_type:string size:long key:bytes iv:bytes attributes:Vector<DocumentAttribute> caption:string = secret.DecryptedMessageMedia;
```

* ID : `#6abd9782`
* Schema : Secret chats , Layer 143
* LiveProto TL : [tl.liveproto.dev/constructor/secret.decryptedMessageMediaDocument/](https://tl.liveproto.dev/constructor/secret.decryptedMessageMediaDocument/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `thumb` | `bytes` | Required |  |
| `thumb_w` | `int` | Required |  |
| `thumb_h` | `int` | Required |  |
| `mime_type` | `string` | Required |  |
| `size` | `long` | Required |  |
| `key` | `bytes` | Required |  |
| `iv` | `bytes` | Required |  |
| `attributes` | `Vector<`[`DocumentAttribute`](../../type/secret.DocumentAttribute/README.md)`>` | Required |  |
| `caption` | `string` | Required |  |

## Type

[`secret.DecryptedMessageMedia`](../../type/secret.DecryptedMessageMedia/README.md)

Other constructors of this type : [`secret.decryptedMessageMediaEmpty`](../../constructor/secret.decryptedMessageMediaEmpty/README.md) , [`secret.decryptedMessageMediaPhoto`](../../constructor/secret.decryptedMessageMediaPhoto/README.md) , [`secret.decryptedMessageMediaVideo`](../../constructor/secret.decryptedMessageMediaVideo/README.md) , [`secret.decryptedMessageMediaGeoPoint`](../../constructor/secret.decryptedMessageMediaGeoPoint/README.md) , [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) , [`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) , [`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md) , [`secret.decryptedMessageMediaVenue`](../../constructor/secret.decryptedMessageMediaVenue/README.md) , [`secret.decryptedMessageMediaWebPage`](../../constructor/secret.decryptedMessageMediaWebPage/README.md)

## Earlier versions

| Layer | Signature |
| --- | --- |
| 45 | `secret.decryptedMessageMediaDocument#7afe8ae2 thumb:bytes thumb_w:int thumb_h:int mime_type:string size:int key:bytes iv:bytes attributes:Vector<DocumentAttribute> caption:string = secret.DecryptedMessageMedia;` |
| 8 | `secret.decryptedMessageMediaDocument#b095434b thumb:bytes thumb_w:int thumb_h:int file_name:string mime_type:string size:int key:bytes iv:bytes = secret.DecryptedMessageMedia;` |

## Related

[`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md) , [`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) , [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) , [`secret.decryptedMessageMediaEmpty`](../../constructor/secret.decryptedMessageMediaEmpty/README.md) , [`secret.decryptedMessageMediaPhoto`](../../constructor/secret.decryptedMessageMediaPhoto/README.md) , [`secret.decryptedMessageMediaVenue`](../../constructor/secret.decryptedMessageMediaVenue/README.md) , [`secret.decryptedMessageMediaVideo`](../../constructor/secret.decryptedMessageMediaVideo/README.md) , [`secret.decryptedMessageMediaGeoPoint`](../../constructor/secret.decryptedMessageMediaGeoPoint/README.md)
