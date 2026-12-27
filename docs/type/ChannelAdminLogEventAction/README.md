[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChannelAdminLogEventAction

# ChannelAdminLogEventAction

Channel admin log event

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChannelAdminLogEventAction/](https://tl.liveproto.dev/type/ChannelAdminLogEventAction/)
* Telegram docs : [core.telegram.org/type/ChannelAdminLogEventAction](https://core.telegram.org/type/ChannelAdminLogEventAction)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`channelAdminLogEventActionChangeTitle`](../../constructor/channelAdminLogEventActionChangeTitle/README.md) | `#e6dfb825` | Channel/supergroup title was changed |
| [`channelAdminLogEventActionChangeAbout`](../../constructor/channelAdminLogEventActionChangeAbout/README.md) | `#55188a2e` | The description was changed |
| [`channelAdminLogEventActionChangeUsername`](../../constructor/channelAdminLogEventActionChangeUsername/README.md) | `#6a4afc38` | Channel/supergroup username was changed |
| [`channelAdminLogEventActionChangePhoto`](../../constructor/channelAdminLogEventActionChangePhoto/README.md) | `#434bd2af` | The channel/supergroup's picture was changed |
| [`channelAdminLogEventActionToggleInvites`](../../constructor/channelAdminLogEventActionToggleInvites/README.md) | `#1b7907ae` | Invites were enabled/disabled |
| [`channelAdminLogEventActionToggleSignatures`](../../constructor/channelAdminLogEventActionToggleSignatures/README.md) | `#26ae0971` | Channel signatures were enabled/disabled |
| [`channelAdminLogEventActionUpdatePinned`](../../constructor/channelAdminLogEventActionUpdatePinned/README.md) | `#e9e82c18` | A message was pinned |
| [`channelAdminLogEventActionEditMessage`](../../constructor/channelAdminLogEventActionEditMessage/README.md) | `#709b2405` | A message was edited |
| [`channelAdminLogEventActionDeleteMessage`](../../constructor/channelAdminLogEventActionDeleteMessage/README.md) | `#42e047bb` | A message was deleted |
| [`channelAdminLogEventActionParticipantJoin`](../../constructor/channelAdminLogEventActionParticipantJoin/README.md) | `#183040d3` | A user has joined the group (in the case of big groups, info of the user that has joined isn't shown) |
| [`channelAdminLogEventActionParticipantLeave`](../../constructor/channelAdminLogEventActionParticipantLeave/README.md) | `#f89777f2` | A user left the channel/supergroup (in the case of big groups, info of the user that has joined isn't shown) |
| [`channelAdminLogEventActionParticipantInvite`](../../constructor/channelAdminLogEventActionParticipantInvite/README.md) | `#e31c34d8` | A user was invited to the group |
| [`channelAdminLogEventActionParticipantToggleBan`](../../constructor/channelAdminLogEventActionParticipantToggleBan/README.md) | `#e6d83d7e` | The banned rights of a user were changed |
| [`channelAdminLogEventActionParticipantToggleAdmin`](../../constructor/channelAdminLogEventActionParticipantToggleAdmin/README.md) | `#d5676710` | The admin rights of a user were changed |
| [`channelAdminLogEventActionChangeStickerSet`](../../constructor/channelAdminLogEventActionChangeStickerSet/README.md) | `#b1c3caa7` | The supergroup's stickerset was changed |
| [`channelAdminLogEventActionTogglePreHistoryHidden`](../../constructor/channelAdminLogEventActionTogglePreHistoryHidden/README.md) | `#5f5c95f1` | The hidden prehistory setting was changed |
| [`channelAdminLogEventActionDefaultBannedRights`](../../constructor/channelAdminLogEventActionDefaultBannedRights/README.md) | `#2df5fc0a` | The default banned rights were modified |
| [`channelAdminLogEventActionStopPoll`](../../constructor/channelAdminLogEventActionStopPoll/README.md) | `#8f079643` | A poll was stopped |
| [`channelAdminLogEventActionChangeLinkedChat`](../../constructor/channelAdminLogEventActionChangeLinkedChat/README.md) | `#050c7ac8` | The linked chat was changed |
| [`channelAdminLogEventActionChangeLocation`](../../constructor/channelAdminLogEventActionChangeLocation/README.md) | `#0e6b76ae` | The geogroup location was changed |
| [`channelAdminLogEventActionToggleSlowMode`](../../constructor/channelAdminLogEventActionToggleSlowMode/README.md) | `#53909779` | Slow mode setting for supergroups was changed |
| [`channelAdminLogEventActionStartGroupCall`](../../constructor/channelAdminLogEventActionStartGroupCall/README.md) | `#23209745` | A group call was started |
| [`channelAdminLogEventActionDiscardGroupCall`](../../constructor/channelAdminLogEventActionDiscardGroupCall/README.md) | `#db9f9140` | A group call was terminated |
| [`channelAdminLogEventActionParticipantMute`](../../constructor/channelAdminLogEventActionParticipantMute/README.md) | `#f92424d2` | A group call participant was muted |
| [`channelAdminLogEventActionParticipantUnmute`](../../constructor/channelAdminLogEventActionParticipantUnmute/README.md) | `#e64429c0` | A group call participant was unmuted |
| [`channelAdminLogEventActionToggleGroupCallSetting`](../../constructor/channelAdminLogEventActionToggleGroupCallSetting/README.md) | `#56d6a247` | Group call settings were changed |
| [`channelAdminLogEventActionParticipantJoinByInvite`](../../constructor/channelAdminLogEventActionParticipantJoinByInvite/README.md) | `#fe9fc158` | A user joined the supergroup/channel using a specific invite link |
| [`channelAdminLogEventActionExportedInviteDelete`](../../constructor/channelAdminLogEventActionExportedInviteDelete/README.md) | `#5a50fca4` | A chat invite was deleted |
| [`channelAdminLogEventActionExportedInviteRevoke`](../../constructor/channelAdminLogEventActionExportedInviteRevoke/README.md) | `#410a134e` | A specific invite link was revoked |
| [`channelAdminLogEventActionExportedInviteEdit`](../../constructor/channelAdminLogEventActionExportedInviteEdit/README.md) | `#e90ebb59` | A chat invite was edited |
| [`channelAdminLogEventActionParticipantVolume`](../../constructor/channelAdminLogEventActionParticipantVolume/README.md) | `#3e7f6847` | channelAdminLogEvent.user\_id has set the volume of participant.peer to participant.volume |
| [`channelAdminLogEventActionChangeHistoryTTL`](../../constructor/channelAdminLogEventActionChangeHistoryTTL/README.md) | `#6e941a38` | The Time-To-Live of messages in this chat was changed |
| [`channelAdminLogEventActionParticipantJoinByRequest`](../../constructor/channelAdminLogEventActionParticipantJoinByRequest/README.md) | `#afb6144a` | A new member was accepted to the chat by an admin |
| [`channelAdminLogEventActionToggleNoForwards`](../../constructor/channelAdminLogEventActionToggleNoForwards/README.md) | `#cb2ac766` | Forwards were enabled or disabled |
| [`channelAdminLogEventActionSendMessage`](../../constructor/channelAdminLogEventActionSendMessage/README.md) | `#278f2868` | A message was posted in a channel |
| [`channelAdminLogEventActionChangeAvailableReactions`](../../constructor/channelAdminLogEventActionChangeAvailableReactions/README.md) | `#be4e0ef8` | The set of allowed message reactions for this channel has changed |
| [`channelAdminLogEventActionChangeUsernames`](../../constructor/channelAdminLogEventActionChangeUsernames/README.md) | `#f04fb3a9` | The list of usernames associated with the channel was changed |
| [`channelAdminLogEventActionToggleForum`](../../constructor/channelAdminLogEventActionToggleForum/README.md) | `#02cc6383` | Forum functionality was enabled or disabled |
| [`channelAdminLogEventActionCreateTopic`](../../constructor/channelAdminLogEventActionCreateTopic/README.md) | `#58707d28` | A forum topic was created |
| [`channelAdminLogEventActionEditTopic`](../../constructor/channelAdminLogEventActionEditTopic/README.md) | `#f06fe208` | A forum topic was edited |
| [`channelAdminLogEventActionDeleteTopic`](../../constructor/channelAdminLogEventActionDeleteTopic/README.md) | `#ae168909` | A forum topic was deleted |
| [`channelAdminLogEventActionPinTopic`](../../constructor/channelAdminLogEventActionPinTopic/README.md) | `#5d8d353b` | A forum topic was pinned or unpinned |
| [`channelAdminLogEventActionToggleAntiSpam`](../../constructor/channelAdminLogEventActionToggleAntiSpam/README.md) | `#64f36dfc` | Native antispam functionality was enabled or disabled |
| [`channelAdminLogEventActionChangePeerColor`](../../constructor/channelAdminLogEventActionChangePeerColor/README.md) | `#5796e780` | The message accent color was changed |
| [`channelAdminLogEventActionChangeProfilePeerColor`](../../constructor/channelAdminLogEventActionChangeProfilePeerColor/README.md) | `#5e477b25` | The profile accent color was changed |
| [`channelAdminLogEventActionChangeWallpaper`](../../constructor/channelAdminLogEventActionChangeWallpaper/README.md) | `#31bb5d52` | The wallpaper was changed |
| [`channelAdminLogEventActionChangeEmojiStatus`](../../constructor/channelAdminLogEventActionChangeEmojiStatus/README.md) | `#3ea9feb1` | The emoji status was changed |
| [`channelAdminLogEventActionChangeEmojiStickerSet`](../../constructor/channelAdminLogEventActionChangeEmojiStickerSet/README.md) | `#46d840ab` | The supergroup's custom emoji stickerset was changed |
| [`channelAdminLogEventActionToggleSignatureProfiles`](../../constructor/channelAdminLogEventActionToggleSignatureProfiles/README.md) | `#60a79c79` | Channel signature profiles were enabled/disabled |
| [`channelAdminLogEventActionParticipantSubExtend`](../../constructor/channelAdminLogEventActionParticipantSubExtend/README.md) | `#64642db3` | A paid subscriber has extended their Telegram Star subscription |
| [`channelAdminLogEventActionToggleAutotranslation`](../../constructor/channelAdminLogEventActionToggleAutotranslation/README.md) | `#c517f77e` | Channel autotranslation was toggled |
| [`channelAdminLogEventActionParticipantEditRank`](../../constructor/channelAdminLogEventActionParticipantEditRank/README.md) | `#5806b4ec` | A participant's tag was changed |

## Signature

```tl
channelAdminLogEventActionChangeTitle#e6dfb825 prev_value:string new_value:string = ChannelAdminLogEventAction;
channelAdminLogEventActionChangeAbout#55188a2e prev_value:string new_value:string = ChannelAdminLogEventAction;
channelAdminLogEventActionChangeUsername#6a4afc38 prev_value:string new_value:string = ChannelAdminLogEventAction;
channelAdminLogEventActionChangePhoto#434bd2af prev_photo:Photo new_photo:Photo = ChannelAdminLogEventAction;
channelAdminLogEventActionToggleInvites#1b7907ae new_value:Bool = ChannelAdminLogEventAction;
channelAdminLogEventActionToggleSignatures#26ae0971 new_value:Bool = ChannelAdminLogEventAction;
channelAdminLogEventActionUpdatePinned#e9e82c18 message:Message = ChannelAdminLogEventAction;
channelAdminLogEventActionEditMessage#709b2405 prev_message:Message new_message:Message = ChannelAdminLogEventAction;
channelAdminLogEventActionDeleteMessage#42e047bb message:Message = ChannelAdminLogEventAction;
channelAdminLogEventActionParticipantJoin#183040d3 = ChannelAdminLogEventAction;
channelAdminLogEventActionParticipantLeave#f89777f2 = ChannelAdminLogEventAction;
channelAdminLogEventActionParticipantInvite#e31c34d8 participant:ChannelParticipant = ChannelAdminLogEventAction;
channelAdminLogEventActionParticipantToggleBan#e6d83d7e prev_participant:ChannelParticipant new_participant:ChannelParticipant = ChannelAdminLogEventAction;
channelAdminLogEventActionParticipantToggleAdmin#d5676710 prev_participant:ChannelParticipant new_participant:ChannelParticipant = ChannelAdminLogEventAction;
channelAdminLogEventActionChangeStickerSet#b1c3caa7 prev_stickerset:InputStickerSet new_stickerset:InputStickerSet = ChannelAdminLogEventAction;
channelAdminLogEventActionTogglePreHistoryHidden#5f5c95f1 new_value:Bool = ChannelAdminLogEventAction;
channelAdminLogEventActionDefaultBannedRights#2df5fc0a prev_banned_rights:ChatBannedRights new_banned_rights:ChatBannedRights = ChannelAdminLogEventAction;
channelAdminLogEventActionStopPoll#8f079643 message:Message = ChannelAdminLogEventAction;
channelAdminLogEventActionChangeLinkedChat#50c7ac8 prev_value:long new_value:long = ChannelAdminLogEventAction;
channelAdminLogEventActionChangeLocation#e6b76ae prev_value:ChannelLocation new_value:ChannelLocation = ChannelAdminLogEventAction;
channelAdminLogEventActionToggleSlowMode#53909779 prev_value:int new_value:int = ChannelAdminLogEventAction;
channelAdminLogEventActionStartGroupCall#23209745 call:InputGroupCall = ChannelAdminLogEventAction;
channelAdminLogEventActionDiscardGroupCall#db9f9140 call:InputGroupCall = ChannelAdminLogEventAction;
channelAdminLogEventActionParticipantMute#f92424d2 participant:GroupCallParticipant = ChannelAdminLogEventAction;
channelAdminLogEventActionParticipantUnmute#e64429c0 participant:GroupCallParticipant = ChannelAdminLogEventAction;
channelAdminLogEventActionToggleGroupCallSetting#56d6a247 join_muted:Bool = ChannelAdminLogEventAction;
channelAdminLogEventActionParticipantJoinByInvite#fe9fc158 flags:# via_chatlist:flags.0?true invite:ExportedChatInvite = ChannelAdminLogEventAction;
channelAdminLogEventActionExportedInviteDelete#5a50fca4 invite:ExportedChatInvite = ChannelAdminLogEventAction;
channelAdminLogEventActionExportedInviteRevoke#410a134e invite:ExportedChatInvite = ChannelAdminLogEventAction;
channelAdminLogEventActionExportedInviteEdit#e90ebb59 prev_invite:ExportedChatInvite new_invite:ExportedChatInvite = ChannelAdminLogEventAction;
channelAdminLogEventActionParticipantVolume#3e7f6847 participant:GroupCallParticipant = ChannelAdminLogEventAction;
channelAdminLogEventActionChangeHistoryTTL#6e941a38 prev_value:int new_value:int = ChannelAdminLogEventAction;
channelAdminLogEventActionParticipantJoinByRequest#afb6144a invite:ExportedChatInvite approved_by:long = ChannelAdminLogEventAction;
channelAdminLogEventActionToggleNoForwards#cb2ac766 new_value:Bool = ChannelAdminLogEventAction;
channelAdminLogEventActionSendMessage#278f2868 message:Message = ChannelAdminLogEventAction;
channelAdminLogEventActionChangeAvailableReactions#be4e0ef8 prev_value:ChatReactions new_value:ChatReactions = ChannelAdminLogEventAction;
channelAdminLogEventActionChangeUsernames#f04fb3a9 prev_value:Vector<string> new_value:Vector<string> = ChannelAdminLogEventAction;
channelAdminLogEventActionToggleForum#2cc6383 new_value:Bool = ChannelAdminLogEventAction;
channelAdminLogEventActionCreateTopic#58707d28 topic:ForumTopic = ChannelAdminLogEventAction;
channelAdminLogEventActionEditTopic#f06fe208 prev_topic:ForumTopic new_topic:ForumTopic = ChannelAdminLogEventAction;
channelAdminLogEventActionDeleteTopic#ae168909 topic:ForumTopic = ChannelAdminLogEventAction;
channelAdminLogEventActionPinTopic#5d8d353b flags:# prev_topic:flags.0?ForumTopic new_topic:flags.1?ForumTopic = ChannelAdminLogEventAction;
channelAdminLogEventActionToggleAntiSpam#64f36dfc new_value:Bool = ChannelAdminLogEventAction;
channelAdminLogEventActionChangePeerColor#5796e780 prev_value:PeerColor new_value:PeerColor = ChannelAdminLogEventAction;
channelAdminLogEventActionChangeProfilePeerColor#5e477b25 prev_value:PeerColor new_value:PeerColor = ChannelAdminLogEventAction;
channelAdminLogEventActionChangeWallpaper#31bb5d52 prev_value:WallPaper new_value:WallPaper = ChannelAdminLogEventAction;
channelAdminLogEventActionChangeEmojiStatus#3ea9feb1 prev_value:EmojiStatus new_value:EmojiStatus = ChannelAdminLogEventAction;
channelAdminLogEventActionChangeEmojiStickerSet#46d840ab prev_stickerset:InputStickerSet new_stickerset:InputStickerSet = ChannelAdminLogEventAction;
channelAdminLogEventActionToggleSignatureProfiles#60a79c79 new_value:Bool = ChannelAdminLogEventAction;
channelAdminLogEventActionParticipantSubExtend#64642db3 prev_participant:ChannelParticipant new_participant:ChannelParticipant = ChannelAdminLogEventAction;
channelAdminLogEventActionToggleAutotranslation#c517f77e new_value:Bool = ChannelAdminLogEventAction;
channelAdminLogEventActionParticipantEditRank#5806b4ec user_id:long prev_rank:string new_rank:string = ChannelAdminLogEventAction;
```

## Used by

### Contained in 1

[`channelAdminLogEvent`](../../constructor/channelAdminLogEvent/README.md)

## Layer history

* [Layer 68](../../layer/68/README.md) : Added
