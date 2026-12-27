[Overview](../../README.md) / [Types](../../types.md) / [secret](../../types.md#secret) / FileLocation

# secret.FileLocation

* Schema : Secret chats
* LiveProto TL : [tl.liveproto.dev/type/secret.FileLocation/](https://tl.liveproto.dev/type/secret.FileLocation/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`secret.fileLocationUnavailable`](../../constructor/secret.fileLocationUnavailable/README.md) | `#7c596b46` |  |
| [`secret.fileLocation`](../../constructor/secret.fileLocation/README.md) | `#53d69076` |  |

## Signature

```tl
secret.fileLocationUnavailable#7c596b46 volume_id:long local_id:int secret:long = secret.FileLocation;
secret.fileLocation#53d69076 dc_id:int volume_id:long local_id:int secret:long = secret.FileLocation;
```

## Used by

### Contained in 2

[`secret.photoCachedSize`](../../constructor/secret.photoCachedSize/README.md) , [`secret.photoSize`](../../constructor/secret.photoSize/README.md)
