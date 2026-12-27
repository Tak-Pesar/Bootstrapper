[Overview](../../README.md) / [Constructors](../../constructors.md) / [secret](../../constructors.md#secret) / decryptedMessageMediaVideo

# secret.decryptedMessageMediaVideo

```tl
secret.decryptedMessageMediaVideo#970c8c0e thumb:bytes thumb_w:int thumb_h:int duration:int mime_type:string w:int h:int size:int key:bytes iv:bytes caption:string = secret.DecryptedMessageMedia;
```

* ID : `#970c8c0e`
* Schema : Secret chats , Layer 45
* LiveProto TL : [tl.liveproto.dev/constructor/secret.decryptedMessageMediaVideo/](https://tl.liveproto.dev/constructor/secret.decryptedMessageMediaVideo/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `thumb` | `bytes` | Required |  |
| `thumb_w` | `int` | Required |  |
| `thumb_h` | `int` | Required |  |
| `duration` | `int` | Required |  |
| `mime_type` | `string` | Required |  |
| `w` | `int` | Required |  |
| `h` | `int` | Required |  |
| `size` | `int` | Required |  |
| `key` | `bytes` | Required |  |
| `iv` | `bytes` | Required |  |
| `caption` | `string` | Required |  |

## Type

[`secret.DecryptedMessageMedia`](../../type/secret.DecryptedMessageMedia/README.md)

Other constructors of this type : [`secret.decryptedMessageMediaEmpty`](../../constructor/secret.decryptedMessageMediaEmpty/README.md) , [`secret.decryptedMessageMediaPhoto`](../../constructor/secret.decryptedMessageMediaPhoto/README.md) , [`secret.decryptedMessageMediaGeoPoint`](../../constructor/secret.decryptedMessageMediaGeoPoint/README.md) , [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) , [`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md) , [`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) , [`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md) , [`secret.decryptedMessageMediaVenue`](../../constructor/secret.decryptedMessageMediaVenue/README.md) , [`secret.decryptedMessageMediaWebPage`](../../constructor/secret.decryptedMessageMediaWebPage/README.md)

## Earlier versions

| Layer | Signature |
| --- | --- |
| 17 | `secret.decryptedMessageMediaVideo#524a415d thumb:bytes thumb_w:int thumb_h:int duration:int mime_type:string w:int h:int size:int key:bytes iv:bytes = secret.DecryptedMessageMedia;` |
| 8 | `secret.decryptedMessageMediaVideo#4cee6ef3 thumb:bytes thumb_w:int thumb_h:int duration:int w:int h:int size:int key:bytes iv:bytes = secret.DecryptedMessageMedia;` |

## Related

[`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) , [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) , [`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md) , [`secret.decryptedMessageMediaEmpty`](../../constructor/secret.decryptedMessageMediaEmpty/README.md) , [`secret.decryptedMessageMediaPhoto`](../../constructor/secret.decryptedMessageMediaPhoto/README.md) , [`secret.decryptedMessageMediaVenue`](../../constructor/secret.decryptedMessageMediaVenue/README.md) , [`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md) , [`secret.decryptedMessageMediaGeoPoint`](../../constructor/secret.decryptedMessageMediaGeoPoint/README.md)
