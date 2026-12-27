[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatPhoto

# chatPhoto

Group profile photo

```tl
chatPhoto#1c6e1c11 flags:# has_video:flags.0?true photo_id:long stripped_thumb:flags.1?bytes dc_id:int = ChatPhoto;
```

* ID : `#1c6e1c11`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatPhoto/](https://tl.liveproto.dev/constructor/chatPhoto/)
* Telegram docs : [core.telegram.org/constructor/chatPhoto](https://core.telegram.org/constructor/chatPhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `has_video` | `true` | Flag `flags.0` | Whether the user has an animated profile picture |
| `photo_id` | `long` | Required | Photo ID |
| `stripped_thumb` | `bytes` | Optional `flags.1` | Stripped thumbnail |
| `dc_id` | `int` | Required | DC where this photo is stored |

## Type

[`ChatPhoto`](../../type/ChatPhoto/README.md)

Other constructors of this type : [`chatPhotoEmpty`](../../constructor/chatPhotoEmpty/README.md)

## Related

[`chatPhotoEmpty`](../../constructor/chatPhotoEmpty/README.md) , [`inputChatPhoto`](../../constructor/inputChatPhoto/README.md) , [`inputChatPhotoEmpty`](../../constructor/inputChatPhotoEmpty/README.md) , [`inputChatUploadedPhoto`](../../constructor/inputChatUploadedPhoto/README.md) , [`inputMessagesFilterChatPhotos`](../../constructor/inputMessagesFilterChatPhotos/README.md) , [`messageActionChatDeletePhoto`](../../constructor/messageActionChatDeletePhoto/README.md) , [`messageActionChatEditPhoto`](../../constructor/messageActionChatEditPhoto/README.md) , [`chat`](../../constructor/chat/README.md)

## Layer history

* [Layer 128](../../layer/128/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 116](../../layer/116/README.md) : Changed
* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
