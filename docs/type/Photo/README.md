[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Photo

# Photo

Object describes a photo

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Photo/](https://tl.liveproto.dev/type/Photo/)
* Telegram docs : [core.telegram.org/type/Photo](https://core.telegram.org/type/Photo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`photoEmpty`](../../constructor/photoEmpty/README.md) | `#2331b22d` | Empty constructor, non-existent photo |
| [`photo`](../../constructor/photo/README.md) | `#fb197a65` | Photo |

## Signature

```tl
photoEmpty#2331b22d id:long = Photo;
photo#fb197a65 flags:# has_stickers:flags.0?true id:long access_hash:long file_reference:bytes date:int sizes:Vector<PhotoSize> video_sizes:flags.1?Vector<VideoSize> dc_id:int = Photo;
```

## Used by

### Contained in 25

[`botApp`](../../constructor/botApp/README.md) , [`botInfo`](../../constructor/botInfo/README.md) , [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`channelAdminLogEventActionChangePhoto`](../../constructor/channelAdminLogEventActionChangePhoto/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`chatInvite`](../../constructor/chatInvite/README.md) , [`communityFull`](../../constructor/communityFull/README.md) , [`game`](../../constructor/game/README.md) , [`messageActionChatEditPhoto`](../../constructor/messageActionChatEditPhoto/README.md) , [`messageActionSuggestProfilePhoto`](../../constructor/messageActionSuggestProfilePhoto/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`page`](../../constructor/page/README.md) , [`photos.photo`](../../constructor/photos.photo/README.md) , [`photos.photos`](../../constructor/photos.photos/README.md) , [`photos.photosSlice`](../../constructor/photos.photosSlice/README.md) , [`requestedPeerChannel`](../../constructor/requestedPeerChannel/README.md) , [`requestedPeerChat`](../../constructor/requestedPeerChat/README.md) , [`requestedPeerUser`](../../constructor/requestedPeerUser/README.md) , [`richMessage`](../../constructor/richMessage/README.md) , [`sponsoredMessage`](../../constructor/sponsoredMessage/README.md) , [`storyAlbum`](../../constructor/storyAlbum/README.md) , [`userFull`](../../constructor/userFull/README.md) , [`webPage`](../../constructor/webPage/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
