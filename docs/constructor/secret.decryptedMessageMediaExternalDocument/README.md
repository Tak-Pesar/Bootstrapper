[Overview](../../README.md) / [Constructors](../../constructors.md) / [secret](../../constructors.md#secret) / decryptedMessageMediaExternalDocument

# secret.decryptedMessageMediaExternalDocument

```tl
secret.decryptedMessageMediaExternalDocument#fa95b0dd id:long access_hash:long date:int mime_type:string size:int thumb:PhotoSize dc_id:int attributes:Vector<DocumentAttribute> = secret.DecryptedMessageMedia;
```

* ID : `#fa95b0dd`
* Schema : Secret chats , Layer 23
* LiveProto TL : [tl.liveproto.dev/constructor/secret.decryptedMessageMediaExternalDocument/](https://tl.liveproto.dev/constructor/secret.decryptedMessageMediaExternalDocument/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required |  |
| `access_hash` | `long` | Required |  |
| `date` | `int` | Required |  |
| `mime_type` | `string` | Required |  |
| `size` | `int` | Required |  |
| `thumb` | [`PhotoSize`](../../type/secret.PhotoSize/README.md) | Required |  |
| `dc_id` | `int` | Required |  |
| `attributes` | `Vector<`[`DocumentAttribute`](../../type/secret.DocumentAttribute/README.md)`>` | Required |  |

## Type

[`secret.DecryptedMessageMedia`](../../type/secret.DecryptedMessageMedia/README.md)

Other constructors of this type : [`secret.decryptedMessageMediaEmpty`](../../constructor/secret.decryptedMessageMediaEmpty/README.md) , [`secret.decryptedMessageMediaPhoto`](../../constructor/secret.decryptedMessageMediaPhoto/README.md) , [`secret.decryptedMessageMediaVideo`](../../constructor/secret.decryptedMessageMediaVideo/README.md) , [`secret.decryptedMessageMediaGeoPoint`](../../constructor/secret.decryptedMessageMediaGeoPoint/README.md) , [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) , [`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md) , [`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) , [`secret.decryptedMessageMediaVenue`](../../constructor/secret.decryptedMessageMediaVenue/README.md) , [`secret.decryptedMessageMediaWebPage`](../../constructor/secret.decryptedMessageMediaWebPage/README.md)

## Related

[`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md) , [`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) , [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) , [`secret.decryptedMessageMediaEmpty`](../../constructor/secret.decryptedMessageMediaEmpty/README.md) , [`secret.decryptedMessageMediaPhoto`](../../constructor/secret.decryptedMessageMediaPhoto/README.md) , [`secret.decryptedMessageMediaVenue`](../../constructor/secret.decryptedMessageMediaVenue/README.md) , [`secret.decryptedMessageMediaVideo`](../../constructor/secret.decryptedMessageMediaVideo/README.md) , [`secret.decryptedMessageMediaGeoPoint`](../../constructor/secret.decryptedMessageMediaGeoPoint/README.md)
