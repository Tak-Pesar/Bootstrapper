[Overview](../../README.md) / [Constructors](../../constructors.md) / [secret](../../constructors.md#secret) / decryptedMessageMediaPhoto

# secret.decryptedMessageMediaPhoto

```tl
secret.decryptedMessageMediaPhoto#f1fa8d78 thumb:bytes thumb_w:int thumb_h:int w:int h:int size:int key:bytes iv:bytes caption:string = secret.DecryptedMessageMedia;
```

* ID : `#f1fa8d78`
* Schema : Secret chats , Layer 45
* LiveProto TL : [tl.liveproto.dev/constructor/secret.decryptedMessageMediaPhoto/](https://tl.liveproto.dev/constructor/secret.decryptedMessageMediaPhoto/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `thumb` | `bytes` | Required |  |
| `thumb_w` | `int` | Required |  |
| `thumb_h` | `int` | Required |  |
| `w` | `int` | Required |  |
| `h` | `int` | Required |  |
| `size` | `int` | Required |  |
| `key` | `bytes` | Required |  |
| `iv` | `bytes` | Required |  |
| `caption` | `string` | Required |  |

## Type

[`secret.DecryptedMessageMedia`](../../type/secret.DecryptedMessageMedia/README.md)

Other constructors of this type : [`secret.decryptedMessageMediaEmpty`](../../constructor/secret.decryptedMessageMediaEmpty/README.md) , [`secret.decryptedMessageMediaVideo`](../../constructor/secret.decryptedMessageMediaVideo/README.md) , [`secret.decryptedMessageMediaGeoPoint`](../../constructor/secret.decryptedMessageMediaGeoPoint/README.md) , [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) , [`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md) , [`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) , [`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md) , [`secret.decryptedMessageMediaVenue`](../../constructor/secret.decryptedMessageMediaVenue/README.md) , [`secret.decryptedMessageMediaWebPage`](../../constructor/secret.decryptedMessageMediaWebPage/README.md)

## Earlier versions

| Layer | Signature |
| --- | --- |
| 8 | `secret.decryptedMessageMediaPhoto#32798a8c thumb:bytes thumb_w:int thumb_h:int w:int h:int size:int key:bytes iv:bytes = secret.DecryptedMessageMedia;` |

## Related

[`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) , [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) , [`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md) , [`secret.decryptedMessageMediaEmpty`](../../constructor/secret.decryptedMessageMediaEmpty/README.md) , [`secret.decryptedMessageMediaVenue`](../../constructor/secret.decryptedMessageMediaVenue/README.md) , [`secret.decryptedMessageMediaVideo`](../../constructor/secret.decryptedMessageMediaVideo/README.md) , [`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md) , [`secret.decryptedMessageMediaGeoPoint`](../../constructor/secret.decryptedMessageMediaGeoPoint/README.md)
