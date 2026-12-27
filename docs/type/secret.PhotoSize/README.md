[Overview](../../README.md) / [Types](../../types.md) / [secret](../../types.md#secret) / PhotoSize

# secret.PhotoSize

* Schema : Secret chats
* LiveProto TL : [tl.liveproto.dev/type/secret.PhotoSize/](https://tl.liveproto.dev/type/secret.PhotoSize/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secret.photoSizeEmpty`](../../constructor/secret.photoSizeEmpty/README.md) | `#0e17e23c` |  |
| [`secret.photoSize`](../../constructor/secret.photoSize/README.md) | `#77bfb61b` |  |
| [`secret.photoCachedSize`](../../constructor/secret.photoCachedSize/README.md) | `#e9a734fa` |  |

## Signature

```tl
secret.photoSizeEmpty#e17e23c type:string = secret.PhotoSize;
secret.photoSize#77bfb61b type:string location:FileLocation w:int h:int size:int = secret.PhotoSize;
secret.photoCachedSize#e9a734fa type:string location:FileLocation w:int h:int bytes:bytes = secret.PhotoSize;
```

## Used by

### Contained in 1

[`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md)
