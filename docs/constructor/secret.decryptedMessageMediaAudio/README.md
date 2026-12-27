[Overview](../../README.md) / [Constructors](../../constructors.md) / [secret](../../constructors.md#secret) / decryptedMessageMediaAudio

# secret.decryptedMessageMediaAudio

```tl
secret.decryptedMessageMediaAudio#57e0a9cb duration:int mime_type:string size:int key:bytes iv:bytes = secret.DecryptedMessageMedia;
```

* ID : `#57e0a9cb`
* Schema : Secret chats , Layer 17
* LiveProto TL : [tl.liveproto.dev/constructor/secret.decryptedMessageMediaAudio/](https://tl.liveproto.dev/constructor/secret.decryptedMessageMediaAudio/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `duration` | `int` | Required |  |
| `mime_type` | `string` | Required |  |
| `size` | `int` | Required |  |
| `key` | `bytes` | Required |  |
| `iv` | `bytes` | Required |  |

## Type

[`secret.DecryptedMessageMedia`](../../type/secret.DecryptedMessageMedia/README.md)

Other constructors of this type : [`secret.decryptedMessageMediaEmpty`](../../constructor/secret.decryptedMessageMediaEmpty/README.md) , [`secret.decryptedMessageMediaPhoto`](../../constructor/secret.decryptedMessageMediaPhoto/README.md) , [`secret.decryptedMessageMediaVideo`](../../constructor/secret.decryptedMessageMediaVideo/README.md) , [`secret.decryptedMessageMediaGeoPoint`](../../constructor/secret.decryptedMessageMediaGeoPoint/README.md) , [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) , [`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md) , [`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md) , [`secret.decryptedMessageMediaVenue`](../../constructor/secret.decryptedMessageMediaVenue/README.md) , [`secret.decryptedMessageMediaWebPage`](../../constructor/secret.decryptedMessageMediaWebPage/README.md)

## Earlier versions

| Layer | Signature |
| --- | --- |
| 8 | `secret.decryptedMessageMediaAudio#6080758f duration:int size:int key:bytes iv:bytes = secret.DecryptedMessageMedia;` |

## Related

[`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) , [`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md) , [`secret.decryptedMessageMediaEmpty`](../../constructor/secret.decryptedMessageMediaEmpty/README.md) , [`secret.decryptedMessageMediaPhoto`](../../constructor/secret.decryptedMessageMediaPhoto/README.md) , [`secret.decryptedMessageMediaVenue`](../../constructor/secret.decryptedMessageMediaVenue/README.md) , [`secret.decryptedMessageMediaVideo`](../../constructor/secret.decryptedMessageMediaVideo/README.md) , [`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md) , [`secret.decryptedMessageMediaGeoPoint`](../../constructor/secret.decryptedMessageMediaGeoPoint/README.md)
