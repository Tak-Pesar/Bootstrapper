[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Username

# Username

Contains information about a username

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Username/](https://tl.liveproto.dev/type/Username/)
* Telegram docs : [core.telegram.org/type/Username](https://core.telegram.org/type/Username)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`username`](../../constructor/username/README.md) | `#b4073647` | Contains information about a username |

## Signature

```tl
username#b4073647 flags:# editable:flags.0?true active:flags.1?true deletable:flags.2?true expired:flags.3?true username:string = Username;
```

## Used by

### Contained in 3

[`channel`](../../constructor/channel/README.md) , [`updateUserName`](../../constructor/updateUserName/README.md) , [`user`](../../constructor/user/README.md)

## Layer history

* [Layer 148](../../layer/148/README.md) : Added
