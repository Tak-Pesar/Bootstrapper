[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChatPhoto

# ChatPhoto

Object defines a group profile photo

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChatPhoto/](https://tl.liveproto.dev/type/ChatPhoto/)
* Telegram docs : [core.telegram.org/type/ChatPhoto](https://core.telegram.org/type/ChatPhoto)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`chatPhotoEmpty`](../../constructor/chatPhotoEmpty/README.md) | `#37c1011c` | Group photo is not set |
| [`chatPhoto`](../../constructor/chatPhoto/README.md) | `#1c6e1c11` | Group profile photo |

## Signature

```tl
chatPhotoEmpty#37c1011c = ChatPhoto;
chatPhoto#1c6e1c11 flags:# has_video:flags.0?true photo_id:long stripped_thumb:flags.1?bytes dc_id:int = ChatPhoto;
```

## Used by

### Contained in 4

[`channel`](../../constructor/channel/README.md) , [`chat`](../../constructor/chat/README.md) , [`community`](../../constructor/community/README.md) , [`folder`](../../constructor/folder/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
