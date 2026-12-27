[Overview](../../README.md) / [Layers](../../layers.md) / Layer 116

# Layer 116

Compared with layer 115

* Date : 2020-07-25
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/1a9c241b9614aea6792d576689577ec8e06c44b7/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 115](../../layer/115/README.md)
* Next : [Layer 117](../../layer/117/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/116/](https://tl.liveproto.dev/layer/116/)

## Methods `+4 ~1`

### Added 4

```diff
+ account.getGlobalPrivacySettings#eb2b4cf6 = GlobalPrivacySettings;
+ account.setGlobalPrivacySettings#1edaaac2 settings:GlobalPrivacySettings = GlobalPrivacySettings;
+ help.dismissSuggestion#77fa99f suggestion:string = Bool;
+ stats.getMegagroupStats#dcdf8607 flags:# dark:flags.0?true channel:InputChannel = stats.MegagroupStats;
```

[`account.getGlobalPrivacySettings`](../../method/account.getGlobalPrivacySettings/README.md) , [`account.setGlobalPrivacySettings`](../../method/account.setGlobalPrivacySettings/README.md) , [`help.dismissSuggestion`](../../method/help.dismissSuggestion/README.md) , [`stats.getMegagroupStats`](../../method/stats.getMegagroupStats/README.md)

### Changed 1

```diff
- photos.uploadProfilePhoto#4f32c098 file:InputFile = photos.Photo;
+ photos.uploadProfilePhoto#89f30f69 flags:# file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double = photos.Photo;
```

[`photos.uploadProfilePhoto`](../../method/photos.uploadProfilePhoto/README.md)

## Constructors `+6 ~7`

### Added 6

```diff
+ globalPrivacySettings#bea2f424 flags:# archive_and_mute_new_noncontact_peers:flags.0?Bool = GlobalPrivacySettings;
+ stats.megagroupStats#ef7ff916 period:StatsDateRangeDays members:StatsAbsValueAndPrev messages:StatsAbsValueAndPrev viewers:StatsAbsValueAndPrev posters:StatsAbsValueAndPrev growth_graph:StatsGraph members_graph:StatsGraph new_members_by_source_graph:StatsGraph languages_graph:StatsGraph messages_graph:StatsGraph actions_graph:StatsGraph top_hours_graph:StatsGraph weekdays_graph:StatsGraph top_posters:Vector<StatsGroupTopPoster> top_admins:Vector<StatsGroupTopAdmin> top_inviters:Vector<StatsGroupTopInviter> users:Vector<User> = stats.MegagroupStats;
+ statsGroupTopAdmin#6014f412 user_id:int deleted:int kicked:int banned:int = StatsGroupTopAdmin;
+ statsGroupTopInviter#31962a4c user_id:int invitations:int = StatsGroupTopInviter;
+ statsGroupTopPoster#18f3d0f7 user_id:int messages:int avg_chars:int = StatsGroupTopPoster;
+ updateChannelParticipant#65d2b464 flags:# channel_id:int date:int user_id:int prev_participant:flags.0?ChannelParticipant new_participant:flags.1?ChannelParticipant qts:int = Update;
```

[`globalPrivacySettings`](../../constructor/globalPrivacySettings/README.md) , [`stats.megagroupStats`](../../constructor/stats.megagroupStats/README.md) , [`statsGroupTopAdmin`](../../constructor/statsGroupTopAdmin/README.md) , [`statsGroupTopInviter`](../../constructor/statsGroupTopInviter/README.md) , [`statsGroupTopPoster`](../../constructor/statsGroupTopPoster/README.md) , [`updateChannelParticipant`](../../constructor/updateChannelParticipant/README.md)

### Changed 7

```diff
- chatPhoto#475cdbd5 photo_small:FileLocation photo_big:FileLocation dc_id:int = ChatPhoto;
+ chatPhoto#d20b9f3c flags:# has_video:flags.0?true photo_small:FileLocation photo_big:FileLocation dc_id:int = ChatPhoto;
- encryptedChatRequested#c878527e id:int access_hash:long date:int admin_id:int participant_id:int g_a:bytes = EncryptedChat;
+ encryptedChatRequested#62718a82 flags:# folder_id:flags.0?int id:int access_hash:long date:int admin_id:int participant_id:int g_a:bytes = EncryptedChat;
- inputChatUploadedPhoto#927c55b4 file:InputFile = InputChatPhoto;
+ inputChatUploadedPhoto#c642724e flags:# file:flags.0?InputFile video:flags.1?InputFile video_start_ts:flags.2?double = InputChatPhoto;
- peerSettings#818426cd flags:# report_spam:flags.0?true add_contact:flags.1?true block_contact:flags.2?true share_contact:flags.3?true need_contacts_exception:flags.4?true report_geo:flags.5?true = PeerSettings;
+ peerSettings#733f2961 flags:# report_spam:flags.0?true add_contact:flags.1?true block_contact:flags.2?true share_contact:flags.3?true need_contacts_exception:flags.4?true report_geo:flags.5?true autoarchived:flags.7?true geo_distance:flags.6?int = PeerSettings;
- photo#d07504a5 flags:# has_stickers:flags.0?true id:long access_hash:long file_reference:bytes date:int sizes:Vector<PhotoSize> dc_id:int = Photo;
+ photo#fb197a65 flags:# has_stickers:flags.0?true id:long access_hash:long file_reference:bytes date:int sizes:Vector<PhotoSize> video_sizes:flags.1?Vector<VideoSize> dc_id:int = Photo;
- userProfilePhoto#ecd75d8c photo_id:long photo_small:FileLocation photo_big:FileLocation dc_id:int = UserProfilePhoto;
+ userProfilePhoto#69d3ab26 flags:# has_video:flags.0?true photo_id:long photo_small:FileLocation photo_big:FileLocation dc_id:int = UserProfilePhoto;
- videoSize#435bb987 type:string location:FileLocation w:int h:int size:int = VideoSize;
+ videoSize#e831c556 flags:# type:string location:FileLocation w:int h:int size:int video_start_ts:flags.0?double = VideoSize;
```

[`chatPhoto`](../../constructor/chatPhoto/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`inputChatUploadedPhoto`](../../constructor/inputChatUploadedPhoto/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md) , [`photo`](../../constructor/photo/README.md) , [`userProfilePhoto`](../../constructor/userProfilePhoto/README.md) , [`videoSize`](../../constructor/videoSize/README.md)

## Types `+5`

### Added 5

[`GlobalPrivacySettings`](../../type/GlobalPrivacySettings/README.md) , [`stats.MegagroupStats`](../../type/stats.MegagroupStats/README.md) , [`StatsGroupTopAdmin`](../../type/StatsGroupTopAdmin/README.md) , [`StatsGroupTopInviter`](../../type/StatsGroupTopInviter/README.md) , [`StatsGroupTopPoster`](../../type/StatsGroupTopPoster/README.md)
