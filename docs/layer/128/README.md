[Overview](../../README.md) / [Layers](../../layers.md) / Layer 128

# Layer 128

Compared with layer 127

* Date : 2021-05-24
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/b7f6fc9a2da200780a337b8a0ddcf76ef5ea7409/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 127](../../layer/127/README.md)
* Next : [Layer 129](../../layer/129/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/128/](https://tl.liveproto.dev/layer/128/)

The previous layer was archived from another official client , so a few of these differences belong to the client and not to the layer : tdlib/td , telegramdesktop/tdesktop

## Methods `~2`

### Changed 2

```diff
- phone.editGroupCallParticipant#d975eb80 flags:# muted:flags.0?true call:InputGroupCall participant:InputPeer volume:flags.1?int raise_hand:flags.2?Bool = Updates;
+ phone.editGroupCallParticipant#aec610e4 flags:# call:InputGroupCall participant:InputPeer muted:flags.0?Bool volume:flags.1?int raise_hand:flags.2?Bool video_muted:flags.3?Bool = Updates;
- phone.joinGroupCall#b132ff7b flags:# muted:flags.0?true call:InputGroupCall join_as:InputPeer invite_hash:flags.1?string params:DataJSON = Updates;
+ phone.joinGroupCall#b132ff7b flags:# muted:flags.0?true video_muted:flags.2?true call:InputGroupCall join_as:InputPeer invite_hash:flags.1?string params:DataJSON = Updates;
```

[`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md)

## Constructors `+1 ~9 -1`

### Added 1

```diff
+ null#56730bcc = Null;
```

[`null`](../../constructor/null/README.md)

### Changed 9

```diff
- chatPhoto#4790ee05 flags:# has_video:flags.0?true photo_small:FileLocation photo_big:FileLocation stripped_thumb:flags.1?bytes dc_id:int = ChatPhoto;
+ chatPhoto#1c6e1c11 flags:# has_video:flags.0?true photo_id:long stripped_thumb:flags.1?bytes dc_id:int = ChatPhoto;
- groupCallParticipant#b96b25ee flags:# muted:flags.0?true left:flags.1?true can_self_unmute:flags.2?true just_joined:flags.4?true versioned:flags.5?true min:flags.8?true muted_by_you:flags.9?true volume_by_admin:flags.10?true self:flags.12?true peer:Peer date:int active_date:flags.3?int source:int volume:flags.7?int about:flags.11?string raise_hand_rating:flags.13?long params:flags.6?DataJSON = GroupCallParticipant;
+ groupCallParticipant#b96b25ee flags:# muted:flags.0?true left:flags.1?true can_self_unmute:flags.2?true just_joined:flags.4?true versioned:flags.5?true min:flags.8?true muted_by_you:flags.9?true volume_by_admin:flags.10?true self:flags.12?true video_muted:flags.14?true peer:Peer date:int active_date:flags.3?int source:int volume:flags.7?int about:flags.11?string raise_hand_rating:flags.13?long params:flags.6?DataJSON = GroupCallParticipant;
- inputPeerPhotoFileLocation#27d69997 flags:# big:flags.0?true peer:InputPeer volume_id:long local_id:int = InputFileLocation;
+ inputPeerPhotoFileLocation#37257e99 flags:# big:flags.0?true peer:InputPeer photo_id:long = InputFileLocation;
- inputStickerSetThumb#dbaeae9 stickerset:InputStickerSet volume_id:long local_id:int = InputFileLocation;
+ inputStickerSetThumb#9d84f3db stickerset:InputStickerSet thumb_version:int = InputFileLocation;
- photoCachedSize#e9a734fa type:string location:FileLocation w:int h:int bytes:bytes = PhotoSize;
+ photoCachedSize#21e1ad6 type:string w:int h:int bytes:bytes = PhotoSize;
- photoSize#77bfb61b type:string location:FileLocation w:int h:int size:int = PhotoSize;
+ photoSize#75c78e60 type:string w:int h:int size:int = PhotoSize;
- photoSizeProgressive#5aa86a51 type:string location:FileLocation w:int h:int sizes:Vector<int> = PhotoSize;
+ photoSizeProgressive#fa3efb95 type:string w:int h:int sizes:Vector<int> = PhotoSize;
- userProfilePhoto#cc656077 flags:# has_video:flags.0?true photo_id:long photo_small:FileLocation photo_big:FileLocation stripped_thumb:flags.1?bytes dc_id:int = UserProfilePhoto;
+ userProfilePhoto#82d1f706 flags:# has_video:flags.0?true photo_id:long stripped_thumb:flags.1?bytes dc_id:int = UserProfilePhoto;
- videoSize#e831c556 flags:# type:string location:FileLocation w:int h:int size:int video_start_ts:flags.0?double = VideoSize;
+ videoSize#de33b094 flags:# type:string w:int h:int size:int video_start_ts:flags.0?double = VideoSize;
```

[`chatPhoto`](../../constructor/chatPhoto/README.md) , [`groupCallParticipant`](../../constructor/groupCallParticipant/README.md) , [`inputPeerPhotoFileLocation`](../../constructor/inputPeerPhotoFileLocation/README.md) , [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md) , [`photoCachedSize`](../../constructor/photoCachedSize/README.md) , [`photoSize`](../../constructor/photoSize/README.md) , [`photoSizeProgressive`](../../constructor/photoSizeProgressive/README.md) , [`userProfilePhoto`](../../constructor/userProfilePhoto/README.md) , [`videoSize`](../../constructor/videoSize/README.md)

### Removed 1

```diff
- fileLocationToBeDeprecated#bc7fc6cd volume_id:long local_id:int = FileLocation;
```

## Types `+1 -1`

### Added 1

[`Null`](../../type/Null/README.md)

### Removed 1

`FileLocation`
