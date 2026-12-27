[Overview](../../README.md) / [Types](../../types.md) / [secret](../../types.md#secret) / DecryptedMessageMedia

# secret.DecryptedMessageMedia

* Schema : Secret chats
* LiveProto TL : [tl.liveproto.dev/type/secret.DecryptedMessageMedia/](https://tl.liveproto.dev/type/secret.DecryptedMessageMedia/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secret.decryptedMessageMediaEmpty`](../../constructor/secret.decryptedMessageMediaEmpty/README.md) | `#089f5c4a` |  |
| [`secret.decryptedMessageMediaPhoto`](../../constructor/secret.decryptedMessageMediaPhoto/README.md) | `#f1fa8d78` |  |
| [`secret.decryptedMessageMediaVideo`](../../constructor/secret.decryptedMessageMediaVideo/README.md) | `#970c8c0e` |  |
| [`secret.decryptedMessageMediaGeoPoint`](../../constructor/secret.decryptedMessageMediaGeoPoint/README.md) | `#35480a59` |  |
| [`secret.decryptedMessageMediaContact`](../../constructor/secret.decryptedMessageMediaContact/README.md) | `#588a0a97` |  |
| [`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md) | `#6abd9782` |  |
| [`secret.decryptedMessageMediaAudio`](../../constructor/secret.decryptedMessageMediaAudio/README.md) | `#57e0a9cb` |  |
| [`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md) | `#fa95b0dd` |  |
| [`secret.decryptedMessageMediaVenue`](../../constructor/secret.decryptedMessageMediaVenue/README.md) | `#8a0df56f` |  |
| [`secret.decryptedMessageMediaWebPage`](../../constructor/secret.decryptedMessageMediaWebPage/README.md) | `#e50511d8` |  |

## Signature

```tl
secret.decryptedMessageMediaEmpty#89f5c4a = secret.DecryptedMessageMedia;
secret.decryptedMessageMediaPhoto#f1fa8d78 thumb:bytes thumb_w:int thumb_h:int w:int h:int size:int key:bytes iv:bytes caption:string = secret.DecryptedMessageMedia;
secret.decryptedMessageMediaVideo#970c8c0e thumb:bytes thumb_w:int thumb_h:int duration:int mime_type:string w:int h:int size:int key:bytes iv:bytes caption:string = secret.DecryptedMessageMedia;
secret.decryptedMessageMediaGeoPoint#35480a59 lat:double long:double = secret.DecryptedMessageMedia;
secret.decryptedMessageMediaContact#588a0a97 phone_number:string first_name:string last_name:string user_id:int = secret.DecryptedMessageMedia;
secret.decryptedMessageMediaDocument#6abd9782 thumb:bytes thumb_w:int thumb_h:int mime_type:string size:long key:bytes iv:bytes attributes:Vector<DocumentAttribute> caption:string = secret.DecryptedMessageMedia;
secret.decryptedMessageMediaAudio#57e0a9cb duration:int mime_type:string size:int key:bytes iv:bytes = secret.DecryptedMessageMedia;
secret.decryptedMessageMediaExternalDocument#fa95b0dd id:long access_hash:long date:int mime_type:string size:int thumb:PhotoSize dc_id:int attributes:Vector<DocumentAttribute> = secret.DecryptedMessageMedia;
secret.decryptedMessageMediaVenue#8a0df56f lat:double long:double title:string address:string provider:string venue_id:string = secret.DecryptedMessageMedia;
secret.decryptedMessageMediaWebPage#e50511d8 url:string = secret.DecryptedMessageMedia;
```

## Used by

### Contained in 1

[`secret.decryptedMessage`](../../constructor/secret.decryptedMessage/README.md)
