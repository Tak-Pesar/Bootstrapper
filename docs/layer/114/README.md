[Overview](../../README.md) / [Layers](../../layers.md) / Layer 114

# Layer 114

Compared with layer 113

* Date : 2020-06-01
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/33c1c48ad9abb40454403fda0a0691899a5197d1/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 113](../../layer/113/README.md)
* Next : [Layer 115](../../layer/115/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/114/](https://tl.liveproto.dev/layer/114/)

## Methods `+1`

### Added 1

```diff
+ phone.sendSignalingData#ff7a9383 peer:InputPhoneCall data:bytes = Bool;
```

[`phone.sendSignalingData`](../../method/phone.sendSignalingData/README.md)

## Constructors `+2 ~1`

### Added 2

```diff
+ updatePhoneCallSignalingData#2661bf09 phone_call_id:long data:bytes = Update;
+ videoSize#435bb987 type:string location:FileLocation w:int h:int size:int = VideoSize;
```

[`updatePhoneCallSignalingData`](../../constructor/updatePhoneCallSignalingData/README.md) , [`videoSize`](../../constructor/videoSize/README.md)

### Changed 1

```diff
- document#9ba29cc1 flags:# id:long access_hash:long file_reference:bytes date:int mime_type:string size:int thumbs:flags.0?Vector<PhotoSize> dc_id:int attributes:Vector<DocumentAttribute> = Document;
+ document#1e87342b flags:# id:long access_hash:long file_reference:bytes date:int mime_type:string size:int thumbs:flags.0?Vector<PhotoSize> video_thumbs:flags.1?Vector<VideoSize> dc_id:int attributes:Vector<DocumentAttribute> = Document;
```

[`document`](../../constructor/document/README.md)

## Types `+1`

### Added 1

[`VideoSize`](../../type/VideoSize/README.md)
