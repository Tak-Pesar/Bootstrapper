[Overview](../../README.md) / [Layers](../../layers.md) / Layer 33

# Layer 33

Compared with layer 32

* Date : 2015-08-12
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/8511181508d19eab5aea77c88d6f28670f68b482/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 32](../../layer/32/README.md)
* Next : [Layer 34](../../layer/34/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/33/](https://tl.liveproto.dev/layer/33/)

## Methods `+1 ~1`

### Added 1

```diff
+ help.getAppChangelog#5bab7fb2 device_model:string system_version:string app_version:string lang_code:string = help.AppChangelog;
```

### Changed 1

```diff
- photos.getUserPhotos#b7ee553c user_id:InputUser offset:int max_id:int limit:int = photos.Photos;
+ photos.getUserPhotos#91cd32a8 user_id:InputUser offset:int max_id:long limit:int = photos.Photos;
```

[`photos.getUserPhotos`](../../method/photos.getUserPhotos/README.md)

## Constructors `+5 ~3 -4`

### Added 5

```diff
+ help.appChangelog#4668e6bd text:string = help.AppChangelog;
+ help.appChangelogEmpty#af7e0394 = help.AppChangelog;
+ inputMessagesFilterUrl#7ef0dd87 = MessagesFilter;
+ inputPeerUser#7b8e7de6 user_id:int access_hash:long = InputPeer;
+ inputUser#d8292816 user_id:int access_hash:long = InputUser;
```

[`inputMessagesFilterUrl`](../../constructor/inputMessagesFilterUrl/README.md) , [`inputPeerUser`](../../constructor/inputPeerUser/README.md) , [`inputUser`](../../constructor/inputUser/README.md)

### Changed 3

```diff
- audio#c7ac6496 id:long access_hash:long user_id:int date:int duration:int mime_type:string size:int dc_id:int = Audio;
+ audio#f9e35055 id:long access_hash:long date:int duration:int mime_type:string size:int dc_id:int = Audio;
- photo#c3838076 id:long access_hash:long user_id:int date:int geo:GeoPoint sizes:Vector<PhotoSize> = Photo;
+ photo#cded42fe id:long access_hash:long date:int sizes:Vector<PhotoSize> = Photo;
- video#ee9f4a4d id:long access_hash:long user_id:int date:int duration:int size:int thumb:PhotoSize dc_id:int w:int h:int = Video;
+ video#f72887d3 id:long access_hash:long date:int duration:int mime_type:string size:int thumb:PhotoSize dc_id:int w:int h:int = Video;
```

[`photo`](../../constructor/photo/README.md)

### Removed 4

```diff
- inputPeerContact#1023dbe8 user_id:int = InputPeer;
- inputPeerForeign#9b447325 user_id:int access_hash:long = InputPeer;
- inputUserContact#86e94f65 user_id:int = InputUser;
- inputUserForeign#655e74ff user_id:int access_hash:long = InputUser;
```

## Types `+1`

### Added 1

`help.AppChangelog`
