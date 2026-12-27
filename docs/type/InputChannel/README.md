[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputChannel

# InputChannel

Represents a channel

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputChannel/](https://tl.liveproto.dev/type/InputChannel/)
* Telegram docs : [core.telegram.org/type/InputChannel](https://core.telegram.org/type/InputChannel)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputChannelEmpty`](../../constructor/inputChannelEmpty/README.md) | `#ee8c1e86` | Represents the absence of a channel |
| [`inputChannel`](../../constructor/inputChannel/README.md) | `#f35aec28` | Represents a channel |
| [`inputChannelFromMessage`](../../constructor/inputChannelFromMessage/README.md) | `#5b934f9d` | Defines a min channel that was seen in a certain message of a certain chat |

## Signature

```tl
inputChannelEmpty#ee8c1e86 = InputChannel;
inputChannel#f35aec28 channel_id:long access_hash:long = InputChannel;
inputChannelFromMessage#5b934f9d peer:InputPeer msg_id:int channel_id:long = InputChannel;
```

## Used by

### Accepted by 64

[`account.updatePersonalChannel`](../../method/account.updatePersonalChannel/README.md) , [`channels.checkUsername`](../../method/channels.checkUsername/README.md) , [`channels.convertToGigagroup`](../../method/channels.convertToGigagroup/README.md) , [`channels.deactivateAllUsernames`](../../method/channels.deactivateAllUsernames/README.md) , [`channels.deleteChannel`](../../method/channels.deleteChannel/README.md) , [`channels.deleteHistory`](../../method/channels.deleteHistory/README.md) , [`channels.deleteMessages`](../../method/channels.deleteMessages/README.md) , [`channels.deleteParticipantHistory`](../../method/channels.deleteParticipantHistory/README.md) , [`channels.editAdmin`](../../method/channels.editAdmin/README.md) , [`channels.editBanned`](../../method/channels.editBanned/README.md) , [`channels.editLocation`](../../method/channels.editLocation/README.md) , [`channels.editPhoto`](../../method/channels.editPhoto/README.md) , [`channels.editTitle`](../../method/channels.editTitle/README.md) , [`channels.exportMessageLink`](../../method/channels.exportMessageLink/README.md) , [`channels.getAdminLog`](../../method/channels.getAdminLog/README.md) , [`channels.getChannelRecommendations`](../../method/channels.getChannelRecommendations/README.md) , [`channels.getChannels`](../../method/channels.getChannels/README.md) , [`channels.getFullChannel`](../../method/channels.getFullChannel/README.md) , [`channels.getMessageAuthor`](../../method/channels.getMessageAuthor/README.md) , [`channels.getMessages`](../../method/channels.getMessages/README.md) , [`channels.getParticipant`](../../method/channels.getParticipant/README.md) , [`channels.getParticipants`](../../method/channels.getParticipants/README.md) , [`channels.inviteToChannel`](../../method/channels.inviteToChannel/README.md) , [`channels.joinChannel`](../../method/channels.joinChannel/README.md) , [`channels.leaveChannel`](../../method/channels.leaveChannel/README.md) , [`channels.readHistory`](../../method/channels.readHistory/README.md) , [`channels.readMessageContents`](../../method/channels.readMessageContents/README.md) , [`channels.reorderUsernames`](../../method/channels.reorderUsernames/README.md) , [`channels.reportAntiSpamFalsePositive`](../../method/channels.reportAntiSpamFalsePositive/README.md) , [`channels.reportSpam`](../../method/channels.reportSpam/README.md) , [`channels.restrictSponsoredMessages`](../../method/channels.restrictSponsoredMessages/README.md) , [`channels.setBoostsToUnblockRestrictions`](../../method/channels.setBoostsToUnblockRestrictions/README.md) , [`channels.setDiscussionGroup`](../../method/channels.setDiscussionGroup/README.md) , [`channels.setEmojiStickers`](../../method/channels.setEmojiStickers/README.md) , [`channels.setMainProfileTab`](../../method/channels.setMainProfileTab/README.md) , [`channels.setStickers`](../../method/channels.setStickers/README.md) , [`channels.toggleAntiSpam`](../../method/channels.toggleAntiSpam/README.md) , [`channels.toggleAutotranslation`](../../method/channels.toggleAutotranslation/README.md) , [`channels.toggleForum`](../../method/channels.toggleForum/README.md) , [`channels.toggleJoinRequest`](../../method/channels.toggleJoinRequest/README.md) , [`channels.toggleJoinToSend`](../../method/channels.toggleJoinToSend/README.md) , [`channels.toggleParticipantsHidden`](../../method/channels.toggleParticipantsHidden/README.md) , [`channels.togglePreHistoryHidden`](../../method/channels.togglePreHistoryHidden/README.md) , [`channels.toggleSignatures`](../../method/channels.toggleSignatures/README.md) , [`channels.toggleSlowMode`](../../method/channels.toggleSlowMode/README.md) , [`channels.toggleUsername`](../../method/channels.toggleUsername/README.md) , [`channels.toggleViewForumAsMessages`](../../method/channels.toggleViewForumAsMessages/README.md) , [`channels.updateColor`](../../method/channels.updateColor/README.md) , [`channels.updateEmojiStatus`](../../method/channels.updateEmojiStatus/README.md) , [`channels.updatePaidMessagesPrice`](../../method/channels.updatePaidMessagesPrice/README.md) , [`channels.updateUsername`](../../method/channels.updateUsername/README.md) , [`communities.getParticipantJoinedChats`](../../method/communities.getParticipantJoinedChats/README.md) , [`communities.getPeerLinkRequests`](../../method/communities.getPeerLinkRequests/README.md) , [`communities.toggleAllPeerLinkRequestApproval`](../../method/communities.toggleAllPeerLinkRequestApproval/README.md) , [`communities.toggleCommunityCollapsedInDialogs`](../../method/communities.toggleCommunityCollapsedInDialogs/README.md) , [`communities.toggleParticipantBanned`](../../method/communities.toggleParticipantBanned/README.md) , [`communities.togglePeerLink`](../../method/communities.togglePeerLink/README.md) , [`communities.togglePeerLinkRequestApproval`](../../method/communities.togglePeerLinkRequestApproval/README.md) , [`messages.searchGlobal`](../../method/messages.searchGlobal/README.md) , [`stats.getBroadcastStats`](../../method/stats.getBroadcastStats/README.md) , [`stats.getMegagroupStats`](../../method/stats.getMegagroupStats/README.md) , [`stats.getMessagePublicForwards`](../../method/stats.getMessagePublicForwards/README.md) , [`stats.getMessageStats`](../../method/stats.getMessageStats/README.md) , [`updates.getChannelDifference`](../../method/updates.getChannelDifference/README.md)

### Contained in 4

[`chat`](../../constructor/chat/README.md) , [`inputDialogPeerCommunity`](../../constructor/inputDialogPeerCommunity/README.md) , [`inputMediaAreaChannelPost`](../../constructor/inputMediaAreaChannelPost/README.md) , [`inputNotifyCommunity`](../../constructor/inputNotifyCommunity/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
