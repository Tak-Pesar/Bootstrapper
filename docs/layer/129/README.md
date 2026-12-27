[Overview](../../README.md) / [Layers](../../layers.md) / Layer 129

# Layer 129

Compared with layer 128

* Date : 2021-06-09
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/70f0cce34035f4469420baba394bc72358debfc8/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 128](../../layer/128/README.md)
* Next : [Layer 130](../../layer/130/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/129/](https://tl.liveproto.dev/layer/129/)

## Methods `+2 ~3`

### Added 2

```diff
+ phone.joinGroupCallPresentation#cbea6bc4 call:InputGroupCall params:DataJSON = Updates;
+ phone.leaveGroupCallPresentation#1c50d144 call:InputGroupCall = Updates;
```

[`phone.joinGroupCallPresentation`](../../method/phone.joinGroupCallPresentation/README.md) , [`phone.leaveGroupCallPresentation`](../../method/phone.leaveGroupCallPresentation/README.md)

### Changed 3

```diff
- phone.checkGroupCall#b74a7bea call:InputGroupCall source:int = Bool;
+ phone.checkGroupCall#b59cf977 call:InputGroupCall sources:Vector<int> = Vector<int>;
- phone.editGroupCallParticipant#aec610e4 flags:# call:InputGroupCall participant:InputPeer muted:flags.0?Bool volume:flags.1?int raise_hand:flags.2?Bool video_muted:flags.3?Bool = Updates;
+ phone.editGroupCallParticipant#a5273abf flags:# call:InputGroupCall participant:InputPeer muted:flags.0?Bool volume:flags.1?int raise_hand:flags.2?Bool video_stopped:flags.3?Bool video_paused:flags.4?Bool presentation_paused:flags.5?Bool = Updates;
- phone.joinGroupCall#b132ff7b flags:# muted:flags.0?true video_muted:flags.2?true call:InputGroupCall join_as:InputPeer invite_hash:flags.1?string params:DataJSON = Updates;
+ phone.joinGroupCall#b132ff7b flags:# muted:flags.0?true video_stopped:flags.2?true call:InputGroupCall join_as:InputPeer invite_hash:flags.1?string params:DataJSON = Updates;
```

[`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.editGroupCallParticipant`](../../method/phone.editGroupCallParticipant/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md)

## Constructors `+3 ~7`

### Added 3

```diff
+ groupCallParticipantVideo#78e41663 flags:# paused:flags.0?true endpoint:string source_groups:Vector<GroupCallParticipantVideoSourceGroup> = GroupCallParticipantVideo;
+ groupCallParticipantVideoSourceGroup#dcb118b7 semantics:string sources:Vector<int> = GroupCallParticipantVideoSourceGroup;
+ updateGroupCallConnection#b783982 flags:# presentation:flags.0?true params:DataJSON = Update;
```

[`groupCallParticipantVideo`](../../constructor/groupCallParticipantVideo/README.md) , [`groupCallParticipantVideoSourceGroup`](../../constructor/groupCallParticipantVideoSourceGroup/README.md) , [`updateGroupCallConnection`](../../constructor/updateGroupCallConnection/README.md)

### Changed 7

```diff
- groupCall#c95c6654 flags:# join_muted:flags.1?true can_change_join_muted:flags.2?true join_date_asc:flags.6?true schedule_start_subscribed:flags.8?true id:long access_hash:long participants_count:int params:flags.0?DataJSON title:flags.3?string stream_dc_id:flags.4?int record_start_date:flags.5?int schedule_date:flags.7?int version:int = GroupCall;
+ groupCall#653dbaad flags:# join_muted:flags.1?true can_change_join_muted:flags.2?true join_date_asc:flags.6?true schedule_start_subscribed:flags.8?true can_start_video:flags.9?true id:long access_hash:long participants_count:int title:flags.3?string stream_dc_id:flags.4?int record_start_date:flags.5?int schedule_date:flags.7?int version:int = GroupCall;
- groupCallParticipant#b96b25ee flags:# muted:flags.0?true left:flags.1?true can_self_unmute:flags.2?true just_joined:flags.4?true versioned:flags.5?true min:flags.8?true muted_by_you:flags.9?true volume_by_admin:flags.10?true self:flags.12?true video_muted:flags.14?true peer:Peer date:int active_date:flags.3?int source:int volume:flags.7?int about:flags.11?string raise_hand_rating:flags.13?long params:flags.6?DataJSON = GroupCallParticipant;
+ groupCallParticipant#eba636fe flags:# muted:flags.0?true left:flags.1?true can_self_unmute:flags.2?true just_joined:flags.4?true versioned:flags.5?true min:flags.8?true muted_by_you:flags.9?true volume_by_admin:flags.10?true self:flags.12?true video_joined:flags.15?true peer:Peer date:int active_date:flags.3?int source:int volume:flags.7?int about:flags.11?string raise_hand_rating:flags.13?long video:flags.6?GroupCallParticipantVideo presentation:flags.14?GroupCallParticipantVideo = GroupCallParticipant;
- help.appUpdate#1da7158f flags:# can_not_skip:flags.0?true id:int version:string text:string entities:Vector<MessageEntity> document:flags.1?Document url:flags.2?string = help.AppUpdate;
+ help.appUpdate#ccbbce30 flags:# can_not_skip:flags.0?true id:int version:string text:string entities:Vector<MessageEntity> document:flags.1?Document url:flags.2?string sticker:flags.3?Document = help.AppUpdate;
- inputWallPaperNoFile#8427bbac = InputWallPaper;
+ inputWallPaperNoFile#967a462e id:long = InputWallPaper;
- updateMessagePollVote#42f88f2c poll_id:long user_id:int options:Vector<bytes> = Update;
+ updateMessagePollVote#37f69f0b poll_id:long user_id:int options:Vector<bytes> qts:int = Update;
- wallPaperNoFile#8af40b25 flags:# default:flags.1?true dark:flags.4?true settings:flags.2?WallPaperSettings = WallPaper;
+ wallPaperNoFile#e0804116 id:long flags:# default:flags.1?true dark:flags.4?true settings:flags.2?WallPaperSettings = WallPaper;
- wallPaperSettings#5086cf8 flags:# blur:flags.1?true motion:flags.2?true background_color:flags.0?int second_background_color:flags.4?int intensity:flags.3?int rotation:flags.4?int = WallPaperSettings;
+ wallPaperSettings#1dc1bca4 flags:# blur:flags.1?true motion:flags.2?true background_color:flags.0?int second_background_color:flags.4?int third_background_color:flags.5?int fourth_background_color:flags.6?int intensity:flags.3?int rotation:flags.4?int = WallPaperSettings;
```

[`groupCall`](../../constructor/groupCall/README.md) , [`groupCallParticipant`](../../constructor/groupCallParticipant/README.md) , [`help.appUpdate`](../../constructor/help.appUpdate/README.md) , [`inputWallPaperNoFile`](../../constructor/inputWallPaperNoFile/README.md) , [`updateMessagePollVote`](../../constructor/updateMessagePollVote/README.md) , [`wallPaperNoFile`](../../constructor/wallPaperNoFile/README.md) , [`wallPaperSettings`](../../constructor/wallPaperSettings/README.md)

## Types `+2`

### Added 2

[`GroupCallParticipantVideo`](../../type/GroupCallParticipantVideo/README.md) , [`GroupCallParticipantVideoSourceGroup`](../../type/GroupCallParticipantVideoSourceGroup/README.md)
