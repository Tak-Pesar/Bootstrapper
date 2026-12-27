[Overview](../../README.md) / [Layers](../../layers.md) / Layer 2

# Layer 2

Compared with layer 1

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/2.json)
* Files : `2.json`
* Previous : [Layer 1](../../layer/1/README.md)
* Next : [Layer 3](../../layer/3/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/2/](https://tl.liveproto.dev/layer/2/)

## Methods `+2 -1`

### Added 2

```diff
+ invokeWithLayer2#289dd1f6 {X:Type} query:!X = X;
+ photos.getUserPhotos#b7ee553c user_id:InputUser offset:int max_id:int limit:int = photos.Photos;
```

[`photos.getUserPhotos`](../../method/photos.getUserPhotos/README.md)

### Removed 1

```diff
- invokeWithLayer1#53835315 {X:Type} query:!X = X;
```

## Constructors `~4`

### Changed 4

```diff
- inputPeerNotifySettings#3cf4b1be mute_until:int sound:string show_previews:Bool events:InputPeerNotifyEvents = InputPeerNotifySettings;
+ inputPeerNotifySettings#46a2ce98 mute_until:int sound:string show_previews:Bool events_mask:int = InputPeerNotifySettings;
- peerNotifySettings#ddbcd4a5 mute_until:int sound:string show_previews:Bool events:PeerNotifyEvents = PeerNotifySettings;
+ peerNotifySettings#8d5e11ee mute_until:int sound:string show_previews:Bool events_mask:int = PeerNotifySettings;
- updateUserPhoto#bb8ba607 user_id:int photo:UserProfilePhoto = Update;
+ updateUserPhoto#95313b0c user_id:int date:int photo:UserProfilePhoto previous:Bool = Update;
- userProfilePhoto#990d1493 photo_small:FileLocation photo_big:FileLocation = UserProfilePhoto;
+ userProfilePhoto#d559d8c8 photo_id:long photo_small:FileLocation photo_big:FileLocation = UserProfilePhoto;
```

[`inputPeerNotifySettings`](../../constructor/inputPeerNotifySettings/README.md) , [`peerNotifySettings`](../../constructor/peerNotifySettings/README.md) , [`userProfilePhoto`](../../constructor/userProfilePhoto/README.md)
