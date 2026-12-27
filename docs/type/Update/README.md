[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Update

# Update

Object contains info on events occurred

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Update/](https://tl.liveproto.dev/type/Update/)
* Telegram docs : [core.telegram.org/type/Update](https://core.telegram.org/type/Update)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`updateNewMessage`](../../constructor/updateNewMessage/README.md) | `#1f2b0afd` | New message in a private chat or in a basic group |
| [`updateMessageID`](../../constructor/updateMessageID/README.md) | `#4e90bfd6` | Sent message with random\_id client identifier was assigned an identifier |
| [`updateDeleteMessages`](../../constructor/updateDeleteMessages/README.md) | `#a20db0e5` | Messages were deleted |
| [`updateUserTyping`](../../constructor/updateUserTyping/README.md) | `#2a17bf5c` | The user is preparing a message; typing, recording, uploading, etc. This update is valid for 6 seconds. If no further updates of this kind are receiv… |
| [`updateChatUserTyping`](../../constructor/updateChatUserTyping/README.md) | `#83487af0` | The user is preparing a message in a group; typing, recording, uploading, etc. This update is valid for 6 seconds. If no further updates of this kind… |
| [`updateChatParticipants`](../../constructor/updateChatParticipants/README.md) | `#07761198` | The participants of a basic group changed |
| [`updateUserStatus`](../../constructor/updateUserStatus/README.md) | `#e5bdf8de` | Contact status update |
| [`updateUserName`](../../constructor/updateUserName/README.md) | `#a7848924` | Changes the user's first name, last name and username |
| [`updateNewAuthorization`](../../constructor/updateNewAuthorization/README.md) | `#8951abef` | A new session logged into the current user's account through an unknown device |
| [`updateNewEncryptedMessage`](../../constructor/updateNewEncryptedMessage/README.md) | `#12bcbd9a` | New encrypted message |
| [`updateEncryptedChatTyping`](../../constructor/updateEncryptedChatTyping/README.md) | `#1710f156` | Interlocutor is typing a message in an encrypted chat. Update period is 6 second. If upon this time there is no repeated update, it shall be consider… |
| [`updateEncryption`](../../constructor/updateEncryption/README.md) | `#b4a2e88d` | Change of state in an encrypted chat |
| [`updateEncryptedMessagesRead`](../../constructor/updateEncryptedMessagesRead/README.md) | `#38fe25b7` | Communication history in an encrypted chat was marked as read |
| [`updateChatParticipantAdd`](../../constructor/updateChatParticipantAdd/README.md) | `#3dda5451` | New group member |
| [`updateChatParticipantDelete`](../../constructor/updateChatParticipantDelete/README.md) | `#e32f3d77` | A member has left the basic group |
| [`updateDcOptions`](../../constructor/updateDcOptions/README.md) | `#8e5e9873` | Changes in the data center configuration options |
| [`updateNotifySettings`](../../constructor/updateNotifySettings/README.md) | `#bec268ef` | Changes in notification settings |
| [`updateServiceNotification`](../../constructor/updateServiceNotification/README.md) | `#ebe46819` | A service message for the user |
| [`updatePrivacy`](../../constructor/updatePrivacy/README.md) | `#ee3b272a` | Privacy rules were changed |
| [`updateUserPhone`](../../constructor/updateUserPhone/README.md) | `#05492a13` | A user's phone number was changed |
| [`updateReadHistoryInbox`](../../constructor/updateReadHistoryInbox/README.md) | `#9e84bc99` | Incoming messages were read |
| [`updateReadHistoryOutbox`](../../constructor/updateReadHistoryOutbox/README.md) | `#2f2f21bf` | Outgoing messages were read |
| [`updateWebPage`](../../constructor/updateWebPage/README.md) | `#7f891213` | An instant view webpage preview was generated |
| [`updateReadMessagesContents`](../../constructor/updateReadMessagesContents/README.md) | `#f8227181` | Contents of messages in the common message box were read (emitted specifically for messages like voice messages or video, only once the media is watc… |
| [`updateChannelTooLong`](../../constructor/updateChannelTooLong/README.md) | `#108d941f` | There are new updates in the specified channel, the client must fetch them manually by invoking updates.getChannelDifference as specified in the docu… |
| [`updateChannel`](../../constructor/updateChannel/README.md) | `#635b4c09` | Channel/supergroup (channel and/or channelFull) information was updated |
| [`updateNewChannelMessage`](../../constructor/updateNewChannelMessage/README.md) | `#62ba04d9` | A new message was sent in a channel/supergroup |
| [`updateReadChannelInbox`](../../constructor/updateReadChannelInbox/README.md) | `#922e6e10` | Incoming messages in a channel/supergroup were read |
| [`updateDeleteChannelMessages`](../../constructor/updateDeleteChannelMessages/README.md) | `#c32d5b12` | Some messages in a supergroup/channel were deleted |
| [`updateChannelMessageViews`](../../constructor/updateChannelMessageViews/README.md) | `#f226ac08` | The view counter of a message in a channel has changed |
| [`updateChatParticipantAdmin`](../../constructor/updateChatParticipantAdmin/README.md) | `#d7ca61a2` | Admin permissions of a user in a basic group were changed |
| [`updateNewStickerSet`](../../constructor/updateNewStickerSet/README.md) | `#688a30aa` | A new stickerset was installed |
| [`updateStickerSetsOrder`](../../constructor/updateStickerSetsOrder/README.md) | `#0bb2d201` | The order of stickersets was changed |
| [`updateStickerSets`](../../constructor/updateStickerSets/README.md) | `#31c24808` | Installed stickersets have changed, the client should refetch them as described in the docs |
| [`updateSavedGifs`](../../constructor/updateSavedGifs/README.md) | `#9375341e` | The saved gif list has changed, the client should refetch it using messages.getSavedGifs |
| [`updateBotInlineQuery`](../../constructor/updateBotInlineQuery/README.md) | `#496f379c` | An incoming inline query |
| [`updateBotInlineSend`](../../constructor/updateBotInlineSend/README.md) | `#12f12a07` | The result of an inline query that was chosen by a user and sent to their chat partner. Please see our documentation on the feedback collecting for d… |
| [`updateEditChannelMessage`](../../constructor/updateEditChannelMessage/README.md) | `#1b3f4df7` | A message was edited in a channel/supergroup |
| [`updateBotCallbackQuery`](../../constructor/updateBotCallbackQuery/README.md) | `#b9cfc48d` | A callback button was pressed, and the button data was sent to the bot that created the button |
| [`updateEditMessage`](../../constructor/updateEditMessage/README.md) | `#e40370a3` | A message was edited |
| [`updateInlineBotCallbackQuery`](../../constructor/updateInlineBotCallbackQuery/README.md) | `#691e9052` | This notification is received by bots when a button is pressed |
| [`updateReadChannelOutbox`](../../constructor/updateReadChannelOutbox/README.md) | `#b75f99a9` | Outgoing messages in a channel/supergroup were read |
| [`updateDraftMessage`](../../constructor/updateDraftMessage/README.md) | `#edfc111e` | Notifies a change of a message draft |
| [`updateReadFeaturedStickers`](../../constructor/updateReadFeaturedStickers/README.md) | `#571d2742` | Some featured stickers were marked as read |
| [`updateRecentStickers`](../../constructor/updateRecentStickers/README.md) | `#9a422c20` | The recent sticker list was updated |
| [`updateConfig`](../../constructor/updateConfig/README.md) | `#a229dd06` | The server-side configuration has changed; the client should re-fetch the config using help.getConfig and help.getAppConfig |
| [`updatePtsChanged`](../../constructor/updatePtsChanged/README.md) | `#3354678f` | Common message box sequence PTS has changed, state has to be refetched using updates.getState |
| [`updateChannelWebPage`](../../constructor/updateChannelWebPage/README.md) | `#2f2ba99f` | A webpage preview of a link in a channel/supergroup message was generated |
| [`updateDialogPinned`](../../constructor/updateDialogPinned/README.md) | `#6e6fe51c` | A dialog was pinned/unpinned |
| [`updatePinnedDialogs`](../../constructor/updatePinnedDialogs/README.md) | `#fa0f3ca2` | Pinned dialogs were updated |
| [`updateBotWebhookJSON`](../../constructor/updateBotWebhookJSON/README.md) | `#8317c0c3` | A new incoming event; for bots only |
| [`updateBotWebhookJSONQuery`](../../constructor/updateBotWebhookJSONQuery/README.md) | `#9b9240a6` | A new incoming query; for bots only |
| [`updateBotShippingQuery`](../../constructor/updateBotShippingQuery/README.md) | `#b5aefd7d` | This object contains information about an incoming shipping query |
| [`updateBotPrecheckoutQuery`](../../constructor/updateBotPrecheckoutQuery/README.md) | `#8caa9a96` | This object contains information about an incoming pre-checkout query |
| [`updatePhoneCall`](../../constructor/updatePhoneCall/README.md) | `#ab0f6b1e` | An incoming phone call |
| [`updateLangPackTooLong`](../../constructor/updateLangPackTooLong/README.md) | `#46560264` | A language pack has changed, the client should manually fetch the changed strings using langpack.getDifference |
| [`updateLangPack`](../../constructor/updateLangPack/README.md) | `#56022f4d` | Language pack updated |
| [`updateFavedStickers`](../../constructor/updateFavedStickers/README.md) | `#e511996d` | The list of favorited stickers was changed, the client should call messages.getFavedStickers to refetch the new list |
| [`updateChannelReadMessagesContents`](../../constructor/updateChannelReadMessagesContents/README.md) | `#25f324f7` | The specified channel/supergroup messages were read (emitted specifically for messages like voice messages or video, only once the media is watched a… |
| [`updateContactsReset`](../../constructor/updateContactsReset/README.md) | `#7084a7be` | All contacts were deleted |
| [`updateChannelAvailableMessages`](../../constructor/updateChannelAvailableMessages/README.md) | `#b23fc698` | The history of a channel/supergroup was hidden |
| [`updateDialogUnreadMark`](../../constructor/updateDialogUnreadMark/README.md) | `#b658f23e` | The manual unread mark of a chat was changed |
| [`updateMessagePoll`](../../constructor/updateMessagePoll/README.md) | `#d64c522b` | The results of a poll have changed |
| [`updateChatDefaultBannedRights`](../../constructor/updateChatDefaultBannedRights/README.md) | `#54c01850` | Default banned rights in a basic group were updated |
| [`updateFolderPeers`](../../constructor/updateFolderPeers/README.md) | `#19360dc0` | The peer list of a peer folder was updated |
| [`updatePeerSettings`](../../constructor/updatePeerSettings/README.md) | `#6a7e7366` | Settings of a certain peer have changed |
| [`updatePeerLocated`](../../constructor/updatePeerLocated/README.md) | `#b4afcfb0` | List of peers near you was updated |
| [`updateNewScheduledMessage`](../../constructor/updateNewScheduledMessage/README.md) | `#39a51dfb` | A message was added to the schedule queue of a chat |
| [`updateDeleteScheduledMessages`](../../constructor/updateDeleteScheduledMessages/README.md) | `#f2a71983` | Some scheduled messages were deleted (or sent) from the schedule queue of a chat |
| [`updateTheme`](../../constructor/updateTheme/README.md) | `#8216fba3` | A cloud theme was updated |
| [`updateGeoLiveViewed`](../../constructor/updateGeoLiveViewed/README.md) | `#871fb939` | Live geoposition message was viewed |
| [`updateLoginToken`](../../constructor/updateLoginToken/README.md) | `#564fe691` | A login token (for login via QR code) was accepted |
| [`updateMessagePollVote`](../../constructor/updateMessagePollVote/README.md) | `#7699f014` | A specific peer has voted in a poll (this update can only be received by a bot) |
| [`updateDialogFilter`](../../constructor/updateDialogFilter/README.md) | `#26ffde7d` | A new folder was added |
| [`updateDialogFilterOrder`](../../constructor/updateDialogFilterOrder/README.md) | `#a5d72105` | New folder order |
| [`updateDialogFilters`](../../constructor/updateDialogFilters/README.md) | `#3504914f` | Clients should update folder info |
| [`updatePhoneCallSignalingData`](../../constructor/updatePhoneCallSignalingData/README.md) | `#2661bf09` | Incoming phone call signaling payload |
| [`updateChannelMessageForwards`](../../constructor/updateChannelMessageForwards/README.md) | `#d29a27f4` | The forward counter of a message in a channel has changed |
| [`updateReadChannelDiscussionInbox`](../../constructor/updateReadChannelDiscussionInbox/README.md) | `#d6b19546` | Incoming comments in a discussion thread were marked as read |
| [`updateReadChannelDiscussionOutbox`](../../constructor/updateReadChannelDiscussionOutbox/README.md) | `#695c9e7c` | Outgoing comments in a discussion thread were marked as read |
| [`updatePeerBlocked`](../../constructor/updatePeerBlocked/README.md) | `#ebe07752` | We blocked a peer, see here for more info on blocklists |
| [`updateChannelUserTyping`](../../constructor/updateChannelUserTyping/README.md) | `#8c88c923` | A user is typing in a supergroup, channel or message thread |
| [`updatePinnedMessages`](../../constructor/updatePinnedMessages/README.md) | `#ed85eab5` | Some messages were pinned in a chat |
| [`updatePinnedChannelMessages`](../../constructor/updatePinnedChannelMessages/README.md) | `#5bb98608` | Messages were pinned/unpinned in a channel/supergroup |
| [`updateChat`](../../constructor/updateChat/README.md) | `#f89a6a4e` | Chat (chat and/or chatFull) information was updated |
| [`updateGroupCallParticipants`](../../constructor/updateGroupCallParticipants/README.md) | `#f2ebdb4e` | The participant list of a group call has changed |
| [`updateGroupCall`](../../constructor/updateGroupCall/README.md) | `#9d2216e0` | Indicates that group call information changed, see applying group call updates |
| [`updatePeerHistoryTTL`](../../constructor/updatePeerHistoryTTL/README.md) | `#bb9bb9a5` | The Time-To-Live for messages sent by the current user in a specific chat has changed |
| [`updateChatParticipant`](../../constructor/updateChatParticipant/README.md) | `#d087663a` | A user has joined or left a specific basic group : this update can only be received by bots, see here for the user version of this update |
| [`updateChannelParticipant`](../../constructor/updateChannelParticipant/README.md) | `#985d3abb` | A participant has left, joined, was banned or admined in a channel or supergroup |
| [`updateBotStopped`](../../constructor/updateBotStopped/README.md) | `#c4870a49` | A bot was stopped or re-started |
| [`updateGroupCallConnection`](../../constructor/updateGroupCallConnection/README.md) | `#0b783982` | Connection parameters returned after joining a group call, see presentations and stream mode |
| [`updateBotCommands`](../../constructor/updateBotCommands/README.md) | `#4d712f2e` | The command set of a certain bot in a certain chat has changed |
| [`updatePendingJoinRequests`](../../constructor/updatePendingJoinRequests/README.md) | `#7063c3db` | Someone has requested to join a chat or channel |
| [`updateBotChatInviteRequester`](../../constructor/updateBotChatInviteRequester/README.md) | `#7cb34d79` | Someone has requested to join a chat or channel (bots only, users will receive an updatePendingJoinRequests, instead) |
| [`updateMessageReactions`](../../constructor/updateMessageReactions/README.md) | `#1e297bfa` | New message reactions are available |
| [`updateAttachMenuBots`](../../constructor/updateAttachMenuBots/README.md) | `#17b7a20b` | The list of installed attachment menu entries has changed, use messages.getAttachMenuBots to fetch the updated list |
| [`updateWebViewResultSent`](../../constructor/updateWebViewResultSent/README.md) | `#1592b79d` | Indicates to a bot that a webview was closed and an inline message was sent on behalf of the user using messages.sendWebViewResultMessage |
| [`updateBotMenuButton`](../../constructor/updateBotMenuButton/README.md) | `#14b85813` | The menu button behavior for the specified bot has changed |
| [`updateSavedRingtones`](../../constructor/updateSavedRingtones/README.md) | `#74d8be99` | The list of saved notification sounds has changed, use account.getSavedRingtones to fetch the new list |
| [`updateTranscribedAudio`](../../constructor/updateTranscribedAudio/README.md) | `#0084cd5a` | A pending voice message transcription initiated with messages.transcribeAudio was updated |
| [`updateReadFeaturedEmojiStickers`](../../constructor/updateReadFeaturedEmojiStickers/README.md) | `#fb4c496c` | Some featured custom emoji stickers were marked as read |
| [`updateUserEmojiStatus`](../../constructor/updateUserEmojiStatus/README.md) | `#28373599` | The emoji status of a certain user has changed |
| [`updateRecentEmojiStatuses`](../../constructor/updateRecentEmojiStatuses/README.md) | `#30f443db` | The list of recent emoji statuses has changed |
| [`updateRecentReactions`](../../constructor/updateRecentReactions/README.md) | `#6f7863f4` | The list of recent message reactions has changed |
| [`updateMoveStickerSetToTop`](../../constructor/updateMoveStickerSetToTop/README.md) | `#86fccf85` | A stickerset was just moved to top, see here for more info |
| [`updateMessageExtendedMedia`](../../constructor/updateMessageExtendedMedia/README.md) | `#d5a41724` | You bought a paid media : this update contains the revealed media |
| [`updateUser`](../../constructor/updateUser/README.md) | `#20529438` | User (user and/or userFull) information was updated |
| [`updateAutoSaveSettings`](../../constructor/updateAutoSaveSettings/README.md) | `#ec05b097` | Media autosave settings have changed and must be refetched using account.getAutoSaveSettings |
| [`updateStory`](../../constructor/updateStory/README.md) | `#75b3b798` | A new story was posted |
| [`updateReadStories`](../../constructor/updateReadStories/README.md) | `#f74e932b` | Stories of a specific peer were marked as read |
| [`updateStoryID`](../../constructor/updateStoryID/README.md) | `#1bf335b9` | A story was successfully uploaded |
| [`updateStoriesStealthMode`](../../constructor/updateStoriesStealthMode/README.md) | `#2c084dc1` | Indicates that stories stealth mode was activated |
| [`updateSentStoryReaction`](../../constructor/updateSentStoryReaction/README.md) | `#7d627683` | Indicates we reacted to a story |
| [`updateBotChatBoost`](../../constructor/updateBotChatBoost/README.md) | `#904dd49c` | A channel/supergroup boost has changed (bots only) |
| [`updateChannelViewForumAsMessages`](../../constructor/updateChannelViewForumAsMessages/README.md) | `#07b68920` |  |
| [`updatePeerWallpaper`](../../constructor/updatePeerWallpaper/README.md) | `#ae3f101d` | The wallpaper of a given peer has changed |
| [`updateBotMessageReaction`](../../constructor/updateBotMessageReaction/README.md) | `#ac21d3ce` | Bots only: a user has changed their reactions on a message with public reactions |
| [`updateBotMessageReactions`](../../constructor/updateBotMessageReactions/README.md) | `#09cb7759` | Bots only: the number of reactions on a message with anonymous reactions has changed |
| [`updateSavedDialogPinned`](../../constructor/updateSavedDialogPinned/README.md) | `#aeaf9e74` | A saved message dialog was pinned/unpinned |
| [`updatePinnedSavedDialogs`](../../constructor/updatePinnedSavedDialogs/README.md) | `#686c85a6` | Pinned saved dialogs were updated |
| [`updateSavedReactionTags`](../../constructor/updateSavedReactionTags/README.md) | `#39c67432` | The list of reaction tag names assigned by the user has changed and should be refetched using messages.getSavedReactionTags |
| [`updateSmsJob`](../../constructor/updateSmsJob/README.md) | `#f16269d4` | A new SMS job was received |
| [`updateQuickReplies`](../../constructor/updateQuickReplies/README.md) | `#f9470ab2` | Info about or the order of quick reply shortcuts was changed |
| [`updateNewQuickReply`](../../constructor/updateNewQuickReply/README.md) | `#f53da717` | A new quick reply shortcut was created |
| [`updateDeleteQuickReply`](../../constructor/updateDeleteQuickReply/README.md) | `#53e6f1ec` | A quick reply shortcut was deleted. This will not emit updateDeleteQuickReplyMessages updates, even if all the messages in the shortcut are also dele… |
| [`updateQuickReplyMessage`](../../constructor/updateQuickReplyMessage/README.md) | `#3e050d0f` | A new message was added to a quick reply shortcut |
| [`updateDeleteQuickReplyMessages`](../../constructor/updateDeleteQuickReplyMessages/README.md) | `#566fe7cd` | One or more messages in a quick reply shortcut were deleted |
| [`updateBotBusinessConnect`](../../constructor/updateBotBusinessConnect/README.md) | `#8ae5c97a` | Connecting or disconnecting a business bot or changing the connection settings will emit an updateBotBusinessConnect update to the bot, with the new… |
| [`updateBotNewBusinessMessage`](../../constructor/updateBotNewBusinessMessage/README.md) | `#9ddb347c` | A message was received via a connected business chat |
| [`updateBotEditBusinessMessage`](../../constructor/updateBotEditBusinessMessage/README.md) | `#07df587c` | A message was edited in a connected business chat |
| [`updateBotDeleteBusinessMessage`](../../constructor/updateBotDeleteBusinessMessage/README.md) | `#a02a982e` | A message was deleted in a connected business chat |
| [`updateNewStoryReaction`](../../constructor/updateNewStoryReaction/README.md) | `#1824e40b` | Represents a new reaction to a story |
| [`updateStarsBalance`](../../constructor/updateStarsBalance/README.md) | `#4e80a379` | The current account's Telegram Stars balance has changed |
| [`updateBusinessBotCallbackQuery`](../../constructor/updateBusinessBotCallbackQuery/README.md) | `#1ea2fda7` | A callback button sent via a business connection was pressed, and the button data was sent to the bot that created the button |
| [`updateStarsRevenueStatus`](../../constructor/updateStarsRevenueStatus/README.md) | `#a584b019` | The Telegram Star balance of a channel/bot we own has changed |
| [`updateBotPurchasedPaidMedia`](../../constructor/updateBotPurchasedPaidMedia/README.md) | `#283bd312` | Bots only: a user has purchased a paid media |
| [`updatePaidReactionPrivacy`](../../constructor/updatePaidReactionPrivacy/README.md) | `#8b725fce` | Contains the current default paid reaction privacy, see here for more info |
| [`updateSentPhoneCode`](../../constructor/updateSentPhoneCode/README.md) | `#504aa18f` | A paid login SMS code was successfully sent |
| [`updateGroupCallChainBlocks`](../../constructor/updateGroupCallChainBlocks/README.md) | `#a477288f` | Contains conference call blockchain blocks, see handling E2E group call updates |
| [`updateReadMonoForumInbox`](../../constructor/updateReadMonoForumInbox/README.md) | `#77b0e372` | Incoming messages in a monoforum topic were read |
| [`updateReadMonoForumOutbox`](../../constructor/updateReadMonoForumOutbox/README.md) | `#a4a79376` | Outgoing messages in a monoforum were read |
| [`updateMonoForumNoPaidException`](../../constructor/updateMonoForumNoPaidException/README.md) | `#9f812b08` | An admin has (un)exempted this monoforum topic from payment to send messages using account.toggleNoPaidMessagesException |
| [`updateGroupCallMessage`](../../constructor/updateGroupCallMessage/README.md) | `#d8326f0d` | A new message, reaction, paid comment or donation was received through the in-call message overlay |
| [`updateGroupCallEncryptedMessage`](../../constructor/updateGroupCallEncryptedMessage/README.md) | `#c957a766` | A new E2E-encrypted message or emoji reaction was received in a conference call, see here for the decryption process |
| [`updatePinnedForumTopic`](../../constructor/updatePinnedForumTopic/README.md) | `#683b2c52` | A forum topic was pinned or unpinned |
| [`updatePinnedForumTopics`](../../constructor/updatePinnedForumTopics/README.md) | `#def143d0` | The pinned topics of a forum have changed |
| [`updateDeleteGroupCallMessages`](../../constructor/updateDeleteGroupCallMessages/README.md) | `#3e85e92c` | Indicates that messages were deleted from the in-call message overlay of a video chat/livestream or live story, including in RTMP mode |
| [`updateStarGiftAuctionState`](../../constructor/updateStarGiftAuctionState/README.md) | `#48e246c2` | Contains updates to auction state, see here for more info on how to enable these updates |
| [`updateStarGiftAuctionUserState`](../../constructor/updateStarGiftAuctionUserState/README.md) | `#dc58f31e` | Contains updates to auction state related to the current user, see here for more info on how to enable these updates |
| [`updateEmojiGameInfo`](../../constructor/updateEmojiGameInfo/README.md) | `#fb9c547a` | Dice game update |
| [`updateStarGiftCraftFail`](../../constructor/updateStarGiftCraftFail/README.md) | `#ac072444` | Indicates that a crafting attempt did not produce a new collectible gift |
| [`updateChatParticipantRank`](../../constructor/updateChatParticipantRank/README.md) | `#bd8367b9` | The tag of a participant of a basic group has changed |
| [`updateManagedBot`](../../constructor/updateManagedBot/README.md) | `#4880ed9a` | Manager bots only: a bot managed by the currently logged in bot was created or updated |
| [`updateBotGuestChatQuery`](../../constructor/updateBotGuestChatQuery/README.md) | `#cdd4093d` | Sent to guest bots when a user invokes the bot as a guest in a chat. The bot should reply by invoking messages.setBotGuestChatResult, see here for mo… |
| [`updateAiComposeTones`](../../constructor/updateAiComposeTones/README.md) | `#8c0f91fb` | The list of saved AI composer tones of the current user has changed, and should be refetched using aicompose.getTones |
| [`updateJoinChatWebViewDecision`](../../constructor/updateJoinChatWebViewDecision/README.md) | `#bdac7e70` |  |
| [`updateNewBotConnection`](../../constructor/updateNewBotConnection/README.md) | `#b22083a6` |  |
| [`updateWebBrowserSettings`](../../constructor/updateWebBrowserSettings/README.md) | `#c39a2ade` |  |
| [`updateWebBrowserException`](../../constructor/updateWebBrowserException/README.md) | `#140502d1` |  |
| [`updateNewEphemeralMessage`](../../constructor/updateNewEphemeralMessage/README.md) | `#20bcbba1` |  |
| [`updateDeleteEphemeralMessages`](../../constructor/updateDeleteEphemeralMessages/README.md) | `#56dbfcf8` |  |
| [`updateEditEphemeralMessage`](../../constructor/updateEditEphemeralMessage/README.md) | `#4bbb8f01` |  |
| [`updateEphemeralBotCallbackQuery`](../../constructor/updateEphemeralBotCallbackQuery/README.md) | `#7c1079d6` |  |
| [`updateBotStarsSubscription`](../../constructor/updateBotStarsSubscription/README.md) | `#6c0d8e23` |  |
| [`updateWalletState`](../../constructor/updateWalletState/README.md) | `#6ac3f2aa` |  |
| [`updateSentWalletTransaction`](../../constructor/updateSentWalletTransaction/README.md) | `#b1434d4a` |  |
| [`updateWalletGaslessInfo`](../../constructor/updateWalletGaslessInfo/README.md) | `#a8ae1cac` |  |
| [`updateWalletTonConnectSession`](../../constructor/updateWalletTonConnectSession/README.md) | `#50a38e0e` |  |
| [`updateWalletTonConnectPendingDisconnect`](../../constructor/updateWalletTonConnectPendingDisconnect/README.md) | `#d1ee8199` |  |
| [`updateEditForumTopic`](../../constructor/updateEditForumTopic/README.md) | `#2366665c` |  |
| [`updateBotWidgetQuery`](../../constructor/updateBotWidgetQuery/README.md) | `#b373fe68` |  |
| [`updateInlineBotWidgetQuery`](../../constructor/updateInlineBotWidgetQuery/README.md) | `#a5f07e08` |  |
| [`updateBotWidgetCopyQuery`](../../constructor/updateBotWidgetCopyQuery/README.md) | `#fa89bef7` |  |
| [`updateMessageWidgetData`](../../constructor/updateMessageWidgetData/README.md) | `#bbb078dd` |  |
| [`updateTranscribedAudioFile`](../../constructor/updateTranscribedAudioFile/README.md) | `#734c2e7b` |  |

## Signature

```tl
updateNewMessage#1f2b0afd message:Message pts:int pts_count:int = Update;
updateMessageID#4e90bfd6 id:int random_id:long = Update;
updateDeleteMessages#a20db0e5 messages:Vector<int> pts:int pts_count:int = Update;
updateUserTyping#2a17bf5c flags:# user_id:long top_msg_id:flags.0?int action:SendMessageAction = Update;
updateChatUserTyping#83487af0 chat_id:long from_id:Peer action:SendMessageAction = Update;
updateChatParticipants#7761198 participants:ChatParticipants = Update;
updateUserStatus#e5bdf8de user_id:long status:UserStatus = Update;
updateUserName#a7848924 user_id:long first_name:string last_name:string usernames:Vector<Username> = Update;
updateNewAuthorization#8951abef flags:# unconfirmed:flags.0?true hash:long date:flags.0?int device:flags.0?string location:flags.0?string = Update;
updateNewEncryptedMessage#12bcbd9a message:EncryptedMessage qts:int = Update;
updateEncryptedChatTyping#1710f156 chat_id:int = Update;
updateEncryption#b4a2e88d chat:EncryptedChat date:int = Update;
updateEncryptedMessagesRead#38fe25b7 chat_id:int max_date:int date:int = Update;
updateChatParticipantAdd#3dda5451 chat_id:long user_id:long inviter_id:long date:int version:int = Update;
updateChatParticipantDelete#e32f3d77 chat_id:long user_id:long version:int = Update;
updateDcOptions#8e5e9873 dc_options:Vector<DcOption> = Update;
updateNotifySettings#bec268ef peer:NotifyPeer notify_settings:PeerNotifySettings = Update;
updateServiceNotification#ebe46819 flags:# popup:flags.0?true invert_media:flags.2?true inbox_date:flags.1?int type:string message:string media:MessageMedia entities:Vector<MessageEntity> = Update;
updatePrivacy#ee3b272a key:PrivacyKey rules:Vector<PrivacyRule> = Update;
updateUserPhone#5492a13 user_id:long phone:string = Update;
updateReadHistoryInbox#9e84bc99 flags:# folder_id:flags.0?int peer:Peer top_msg_id:flags.1?int max_id:int still_unread_count:int pts:int pts_count:int = Update;
updateReadHistoryOutbox#2f2f21bf peer:Peer max_id:int pts:int pts_count:int = Update;
updateWebPage#7f891213 webpage:WebPage pts:int pts_count:int = Update;
updateReadMessagesContents#f8227181 flags:# messages:Vector<int> pts:int pts_count:int date:flags.0?int = Update;
updateChannelTooLong#108d941f flags:# channel_id:long pts:flags.0?int = Update;
updateChannel#635b4c09 channel_id:long = Update;
updateNewChannelMessage#62ba04d9 message:Message pts:int pts_count:int = Update;
updateReadChannelInbox#922e6e10 flags:# folder_id:flags.0?int channel_id:long max_id:int still_unread_count:int pts:int = Update;
updateDeleteChannelMessages#c32d5b12 channel_id:long messages:Vector<int> pts:int pts_count:int = Update;
updateChannelMessageViews#f226ac08 channel_id:long id:int views:int = Update;
updateChatParticipantAdmin#d7ca61a2 chat_id:long user_id:long is_admin:Bool version:int = Update;
updateNewStickerSet#688a30aa stickerset:messages.StickerSet = Update;
updateStickerSetsOrder#bb2d201 flags:# masks:flags.0?true emojis:flags.1?true order:Vector<long> = Update;
updateStickerSets#31c24808 flags:# masks:flags.0?true emojis:flags.1?true = Update;
updateSavedGifs#9375341e = Update;
updateBotInlineQuery#496f379c flags:# query_id:long user_id:long query:string geo:flags.0?GeoPoint peer_type:flags.1?InlineQueryPeerType offset:string = Update;
updateBotInlineSend#12f12a07 flags:# user_id:long query:string geo:flags.0?GeoPoint id:string msg_id:flags.1?InputBotInlineMessageID = Update;
updateEditChannelMessage#1b3f4df7 message:Message pts:int pts_count:int = Update;
updateBotCallbackQuery#b9cfc48d flags:# query_id:long user_id:long peer:Peer msg_id:int chat_instance:long data:flags.0?bytes game_short_name:flags.1?string = Update;
updateEditMessage#e40370a3 message:Message pts:int pts_count:int = Update;
updateInlineBotCallbackQuery#691e9052 flags:# query_id:long user_id:long msg_id:InputBotInlineMessageID chat_instance:long data:flags.0?bytes game_short_name:flags.1?string = Update;
updateReadChannelOutbox#b75f99a9 channel_id:long max_id:int = Update;
updateDraftMessage#edfc111e flags:# peer:Peer top_msg_id:flags.0?int saved_peer_id:flags.1?Peer draft:DraftMessage = Update;
updateReadFeaturedStickers#571d2742 = Update;
updateRecentStickers#9a422c20 = Update;
updateConfig#a229dd06 = Update;
updatePtsChanged#3354678f = Update;
updateChannelWebPage#2f2ba99f channel_id:long webpage:WebPage pts:int pts_count:int = Update;
updateDialogPinned#6e6fe51c flags:# pinned:flags.0?true folder_id:flags.1?int peer:DialogPeer = Update;
updatePinnedDialogs#fa0f3ca2 flags:# folder_id:flags.1?int order:flags.0?Vector<DialogPeer> = Update;
updateBotWebhookJSON#8317c0c3 data:DataJSON = Update;
updateBotWebhookJSONQuery#9b9240a6 query_id:long data:DataJSON timeout:int = Update;
updateBotShippingQuery#b5aefd7d query_id:long user_id:long payload:bytes shipping_address:PostAddress = Update;
updateBotPrecheckoutQuery#8caa9a96 flags:# query_id:long user_id:long payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string currency:string total_amount:long = Update;
updatePhoneCall#ab0f6b1e phone_call:PhoneCall = Update;
updateLangPackTooLong#46560264 lang_code:string = Update;
updateLangPack#56022f4d difference:LangPackDifference = Update;
updateFavedStickers#e511996d = Update;
updateChannelReadMessagesContents#25f324f7 flags:# channel_id:long top_msg_id:flags.0?int saved_peer_id:flags.1?Peer messages:Vector<int> = Update;
updateContactsReset#7084a7be = Update;
updateChannelAvailableMessages#b23fc698 channel_id:long available_min_id:int = Update;
updateDialogUnreadMark#b658f23e flags:# unread:flags.0?true peer:DialogPeer saved_peer_id:flags.1?Peer = Update;
updateMessagePoll#d64c522b flags:# peer:flags.1?Peer msg_id:flags.1?int top_msg_id:flags.2?int poll_id:long poll:flags.0?Poll results:PollResults = Update;
updateChatDefaultBannedRights#54c01850 peer:Peer default_banned_rights:ChatBannedRights version:int = Update;
updateFolderPeers#19360dc0 folder_peers:Vector<FolderPeer> pts:int pts_count:int = Update;
updatePeerSettings#6a7e7366 peer:Peer settings:PeerSettings = Update;
updatePeerLocated#b4afcfb0 peers:Vector<PeerLocated> = Update;
updateNewScheduledMessage#39a51dfb message:Message = Update;
updateDeleteScheduledMessages#f2a71983 flags:# peer:Peer messages:Vector<int> sent_messages:flags.0?Vector<int> = Update;
updateTheme#8216fba3 theme:Theme = Update;
updateGeoLiveViewed#871fb939 peer:Peer msg_id:int = Update;
updateLoginToken#564fe691 = Update;
updateMessagePollVote#7699f014 poll_id:long peer:Peer options:Vector<bytes> positions:Vector<int> qts:int = Update;
updateDialogFilter#26ffde7d flags:# id:int filter:flags.0?DialogFilter = Update;
updateDialogFilterOrder#a5d72105 order:Vector<int> = Update;
updateDialogFilters#3504914f = Update;
updatePhoneCallSignalingData#2661bf09 phone_call_id:long data:bytes = Update;
updateChannelMessageForwards#d29a27f4 channel_id:long id:int forwards:int = Update;
updateReadChannelDiscussionInbox#d6b19546 flags:# channel_id:long top_msg_id:int read_max_id:int broadcast_id:flags.0?long broadcast_post:flags.0?int = Update;
updateReadChannelDiscussionOutbox#695c9e7c channel_id:long top_msg_id:int read_max_id:int = Update;
updatePeerBlocked#ebe07752 flags:# blocked:flags.0?true blocked_my_stories_from:flags.1?true peer_id:Peer = Update;
updateChannelUserTyping#8c88c923 flags:# channel_id:long top_msg_id:flags.0?int from_id:Peer action:SendMessageAction = Update;
updatePinnedMessages#ed85eab5 flags:# pinned:flags.0?true peer:Peer messages:Vector<int> pts:int pts_count:int = Update;
updatePinnedChannelMessages#5bb98608 flags:# pinned:flags.0?true channel_id:long messages:Vector<int> pts:int pts_count:int = Update;
updateChat#f89a6a4e chat_id:long = Update;
updateGroupCallParticipants#f2ebdb4e call:InputGroupCall participants:Vector<GroupCallParticipant> version:int = Update;
updateGroupCall#9d2216e0 flags:# live_story:flags.2?true peer:flags.1?Peer call:GroupCall = Update;
updatePeerHistoryTTL#bb9bb9a5 flags:# peer:Peer ttl_period:flags.0?int = Update;
updateChatParticipant#d087663a flags:# chat_id:long date:int actor_id:long user_id:long prev_participant:flags.0?ChatParticipant new_participant:flags.1?ChatParticipant invite:flags.2?ExportedChatInvite qts:int = Update;
updateChannelParticipant#985d3abb flags:# via_chatlist:flags.3?true channel_id:long date:int actor_id:long user_id:long prev_participant:flags.0?ChannelParticipant new_participant:flags.1?ChannelParticipant invite:flags.2?ExportedChatInvite qts:int = Update;
updateBotStopped#c4870a49 user_id:long date:int stopped:Bool qts:int = Update;
updateGroupCallConnection#b783982 flags:# presentation:flags.0?true params:DataJSON = Update;
updateBotCommands#4d712f2e peer:Peer bot_id:long commands:Vector<BotCommand> = Update;
updatePendingJoinRequests#7063c3db peer:Peer requests_pending:int recent_requesters:Vector<long> = Update;
updateBotChatInviteRequester#7cb34d79 flags:# peer:Peer date:int user_id:long about:string invite:ExportedChatInvite qts:int query_id:flags.0?long = Update;
updateMessageReactions#1e297bfa flags:# peer:Peer msg_id:int top_msg_id:flags.0?int saved_peer_id:flags.1?Peer reactions:MessageReactions = Update;
updateAttachMenuBots#17b7a20b = Update;
updateWebViewResultSent#1592b79d query_id:long = Update;
updateBotMenuButton#14b85813 bot_id:long button:BotMenuButton = Update;
updateSavedRingtones#74d8be99 = Update;
updateTranscribedAudio#84cd5a flags:# pending:flags.0?true peer:Peer msg_id:int transcription_id:long text:string = Update;
updateReadFeaturedEmojiStickers#fb4c496c = Update;
updateUserEmojiStatus#28373599 user_id:long emoji_status:EmojiStatus = Update;
updateRecentEmojiStatuses#30f443db = Update;
updateRecentReactions#6f7863f4 = Update;
updateMoveStickerSetToTop#86fccf85 flags:# masks:flags.0?true emojis:flags.1?true stickerset:long = Update;
updateMessageExtendedMedia#d5a41724 peer:Peer msg_id:int extended_media:Vector<MessageExtendedMedia> = Update;
updateUser#20529438 user_id:long = Update;
updateAutoSaveSettings#ec05b097 = Update;
updateStory#75b3b798 peer:Peer story:StoryItem = Update;
updateReadStories#f74e932b peer:Peer max_id:int = Update;
updateStoryID#1bf335b9 id:int random_id:long = Update;
updateStoriesStealthMode#2c084dc1 stealth_mode:StoriesStealthMode = Update;
updateSentStoryReaction#7d627683 peer:Peer story_id:int reaction:Reaction = Update;
updateBotChatBoost#904dd49c peer:Peer boost:Boost qts:int = Update;
updateChannelViewForumAsMessages#7b68920 channel_id:long enabled:Bool = Update;
updatePeerWallpaper#ae3f101d flags:# wallpaper_overridden:flags.1?true peer:Peer wallpaper:flags.0?WallPaper = Update;
updateBotMessageReaction#ac21d3ce peer:Peer msg_id:int date:int actor:Peer old_reactions:Vector<Reaction> new_reactions:Vector<Reaction> qts:int = Update;
updateBotMessageReactions#9cb7759 peer:Peer msg_id:int date:int reactions:Vector<ReactionCount> qts:int = Update;
updateSavedDialogPinned#aeaf9e74 flags:# pinned:flags.0?true peer:DialogPeer = Update;
updatePinnedSavedDialogs#686c85a6 flags:# order:flags.0?Vector<DialogPeer> = Update;
updateSavedReactionTags#39c67432 = Update;
updateSmsJob#f16269d4 job_id:string = Update;
updateQuickReplies#f9470ab2 quick_replies:Vector<QuickReply> = Update;
updateNewQuickReply#f53da717 quick_reply:QuickReply = Update;
updateDeleteQuickReply#53e6f1ec shortcut_id:int = Update;
updateQuickReplyMessage#3e050d0f message:Message = Update;
updateDeleteQuickReplyMessages#566fe7cd shortcut_id:int messages:Vector<int> = Update;
updateBotBusinessConnect#8ae5c97a connection:BotBusinessConnection qts:int = Update;
updateBotNewBusinessMessage#9ddb347c flags:# connection_id:string message:Message reply_to_message:flags.0?Message qts:int = Update;
updateBotEditBusinessMessage#7df587c flags:# connection_id:string message:Message reply_to_message:flags.0?Message qts:int = Update;
updateBotDeleteBusinessMessage#a02a982e connection_id:string peer:Peer messages:Vector<int> qts:int = Update;
updateNewStoryReaction#1824e40b story_id:int peer:Peer reaction:Reaction = Update;
updateStarsBalance#4e80a379 balance:StarsAmount = Update;
updateBusinessBotCallbackQuery#1ea2fda7 flags:# query_id:long user_id:long connection_id:string message:Message reply_to_message:flags.2?Message chat_instance:long data:flags.0?bytes = Update;
updateStarsRevenueStatus#a584b019 peer:Peer status:StarsRevenueStatus = Update;
updateBotPurchasedPaidMedia#283bd312 user_id:long payload:string qts:int = Update;
updatePaidReactionPrivacy#8b725fce private:PaidReactionPrivacy = Update;
updateSentPhoneCode#504aa18f sent_code:auth.SentCode = Update;
updateGroupCallChainBlocks#a477288f call:InputGroupCall sub_chain_id:int blocks:Vector<bytes> next_offset:int = Update;
updateReadMonoForumInbox#77b0e372 channel_id:long saved_peer_id:Peer read_max_id:int = Update;
updateReadMonoForumOutbox#a4a79376 channel_id:long saved_peer_id:Peer read_max_id:int = Update;
updateMonoForumNoPaidException#9f812b08 flags:# exception:flags.0?true channel_id:long saved_peer_id:Peer = Update;
updateGroupCallMessage#d8326f0d call:InputGroupCall message:GroupCallMessage = Update;
updateGroupCallEncryptedMessage#c957a766 call:InputGroupCall from_id:Peer encrypted_message:bytes = Update;
updatePinnedForumTopic#683b2c52 flags:# pinned:flags.0?true peer:Peer topic_id:int = Update;
updatePinnedForumTopics#def143d0 flags:# peer:Peer order:flags.0?Vector<int> = Update;
updateDeleteGroupCallMessages#3e85e92c call:InputGroupCall messages:Vector<int> = Update;
updateStarGiftAuctionState#48e246c2 gift_id:long state:StarGiftAuctionState = Update;
updateStarGiftAuctionUserState#dc58f31e gift_id:long user_state:StarGiftAuctionUserState = Update;
updateEmojiGameInfo#fb9c547a info:messages.EmojiGameInfo = Update;
updateStarGiftCraftFail#ac072444 = Update;
updateChatParticipantRank#bd8367b9 chat_id:long user_id:long rank:string version:int = Update;
updateManagedBot#4880ed9a user_id:long bot_id:long qts:int = Update;
updateBotGuestChatQuery#cdd4093d flags:# query_id:long message:Message reference_messages:flags.0?Vector<Message> qts:int = Update;
updateAiComposeTones#8c0f91fb = Update;
updateJoinChatWebViewDecision#bdac7e70 peer:Peer query_id:long result:JoinChatBotResult = Update;
updateNewBotConnection#b22083a6 flags:# confirmed:flags.0?true bot_id:long date:flags.1?int device:flags.1?string location:flags.1?string = Update;
updateWebBrowserSettings#c39a2ade flags:# open_external_browser:flags.0?true display_close_button:flags.1?true = Update;
updateWebBrowserException#140502d1 flags:# delete:flags.1?true open_external_browser:flags.0?Bool exception:WebDomainException = Update;
updateNewEphemeralMessage#20bcbba1 message:EphemeralMessage = Update;
updateDeleteEphemeralMessages#56dbfcf8 peer:Peer ids:Vector<int> = Update;
updateEditEphemeralMessage#4bbb8f01 message:EphemeralMessage = Update;
updateEphemeralBotCallbackQuery#7c1079d6 flags:# query_id:long user_id:long peer:flags.0?Peer msg_id:int data:bytes chat_instance:flags.1?long message:EphemeralMessage = Update;
updateBotStarsSubscription#6c0d8e23 flags:# canceled:flags.0?true payment_failed:flags.1?true restored:flags.2?true user_id:long payload:bytes qts:int = Update;
updateWalletState#6ac3f2aa state:WalletState = Update;
updateSentWalletTransaction#b1434d4a flags:# gasless:flags.0?true msg_hash:string transaction:flags.1?WalletTransaction = Update;
updateWalletGaslessInfo#a8ae1cac flags:# available:flags.0?true left:int reset_at:int min_amount:long relayer_address:string = Update;
updateWalletTonConnectSession#50a38e0e session:TonConnectSession = Update;
updateWalletTonConnectPendingDisconnect#d1ee8199 session_ids:Vector<long> = Update;
updateEditForumTopic#2366665c flags:# peer:Peer topic_id:int title:flags.0?string icon_emoji_id:flags.1?long closed:flags.2?Bool hidden:flags.3?Bool = Update;
updateBotWidgetQuery#b373fe68 flags:# query_id:long query_type:WidgetQueryType user_id:long peer:Peer msg_id:int chat_instance:long chat_type:string data:bytes widget_id:flags.0?long wallet_card:flags.1?wallet.Card = Update;
updateInlineBotWidgetQuery#a5f07e08 flags:# query_id:long query_type:WidgetQueryType user_id:long inline_message_id:InputBotInlineMessageID chat_instance:long chat_type:string data:bytes widget_id:flags.0?long wallet_card:flags.1?wallet.Card = Update;
updateBotWidgetCopyQuery#fa89bef7 flags:# query_id:long query_type:WidgetQueryType user_id:long data:bytes widget_id:long wallet_card:flags.1?wallet.Card = Update;
updateMessageWidgetData#bbb078dd flags:# peer:Peer msg_id:int public_data:flags.0?string public_data_hash:flags.0?long chat_data:flags.1?string pts:int pts_count:int = Update;
updateTranscribedAudioFile#734c2e7b flags:# pending:flags.0?true transcription_id:long text:string = Update;
```

## Used by

### Contained in 6

[`updates`](../../constructor/updates/README.md) , [`updates.channelDifference`](../../constructor/updates.channelDifference/README.md) , [`updates.difference`](../../constructor/updates.difference/README.md) , [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updateShort`](../../constructor/updateShort/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
