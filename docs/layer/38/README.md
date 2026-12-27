[Overview](../../README.md) / [Layers](../../layers.md) / Layer 38

# Layer 38

Compared with layer 37

* Date : 2015-09-21
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/72d0271e4d0a6b8243d0bd7f46085ec1c8bb8700/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 37](../../layer/37/README.md)
* Next : [Layer 39](../../layer/39/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/38/](https://tl.liveproto.dev/layer/38/)

## Methods `+27 ~5`

### Added 27

```diff
+ channels.checkUsername#10e6bd2c channel:InputChannel username:string = Bool;
+ channels.createChannel#5521d844 flags:# title:string about:string users:Vector<InputUser> = Updates;
+ channels.deleteChannel#c0111fe3 channel:InputChannel = Updates;
+ channels.deleteMessages#84c1fd4e channel:InputChannel id:Vector<int> = messages.AffectedMessages;
+ channels.deleteUserHistory#d10dd71b channel:InputChannel user_id:InputUser = messages.AffectedHistory;
+ channels.editAbout#13e27f1e channel:InputChannel about:string = Bool;
+ channels.editAdmin#52b16962 channel:InputChannel user_id:InputUser role:ChannelParticipantRole = Bool;
+ channels.editPhoto#f12e57c9 channel:InputChannel photo:InputChatPhoto = Updates;
+ channels.editTitle#566decd0 channel:InputChannel title:string = Updates;
+ channels.exportInvite#c7560885 channel:InputChannel = ExportedChatInvite;
+ channels.getChannels#a7f6bbb id:Vector<InputChannel> = messages.Chats;
+ channels.getDialogs#a9d3d249 offset:int limit:int = messages.Dialogs;
+ channels.getFullChannel#8736a09 channel:InputChannel = messages.ChatFull;
+ channels.getImportantHistory#ddb929cb channel:InputChannel offset_id:int add_offset:int limit:int max_id:int min_id:int = messages.Messages;
+ channels.getMessages#93d7b347 channel:InputChannel id:Vector<int> = messages.Messages;
+ channels.getParticipant#546dd7a6 channel:InputChannel user_id:InputUser = channels.ChannelParticipant;
+ channels.getParticipants#24d98f92 channel:InputChannel filter:ChannelParticipantsFilter offset:int limit:int = channels.ChannelParticipants;
+ channels.inviteToChannel#199f3a6c channel:InputChannel users:Vector<InputUser> = Updates;
+ channels.joinChannel#24b524c5 channel:InputChannel = Updates;
+ channels.kickFromChannel#a672de14 channel:InputChannel user_id:InputUser kicked:Bool = Updates;
+ channels.leaveChannel#f836aa95 channel:InputChannel = Updates;
+ channels.readHistory#cc104937 channel:InputChannel max_id:int = Bool;
+ channels.reportSpam#fe087810 channel:InputChannel user_id:InputUser id:Vector<int> = Bool;
+ channels.toggleComments#aaa29e88 channel:InputChannel enabled:Bool = Updates;
+ channels.updateUsername#3514b3de channel:InputChannel username:string = Bool;
+ messages.getMessagesViews#c4c8a55d peer:InputPeer id:Vector<int> increment:Bool = Vector<int>;
+ updates.getChannelDifference#bb32d7c0 channel:InputChannel filter:ChannelMessagesFilter pts:int limit:int = updates.ChannelDifference;
```

[`channels.checkUsername`](../../method/channels.checkUsername/README.md) , [`channels.createChannel`](../../method/channels.createChannel/README.md) , [`channels.deleteChannel`](../../method/channels.deleteChannel/README.md) , [`channels.deleteMessages`](../../method/channels.deleteMessages/README.md) , [`channels.editAdmin`](../../method/channels.editAdmin/README.md) , [`channels.editPhoto`](../../method/channels.editPhoto/README.md) , [`channels.editTitle`](../../method/channels.editTitle/README.md) , [`channels.getChannels`](../../method/channels.getChannels/README.md) , [`channels.getFullChannel`](../../method/channels.getFullChannel/README.md) , [`channels.getMessages`](../../method/channels.getMessages/README.md) , [`channels.getParticipant`](../../method/channels.getParticipant/README.md) , [`channels.getParticipants`](../../method/channels.getParticipants/README.md) , [`channels.inviteToChannel`](../../method/channels.inviteToChannel/README.md) , [`channels.joinChannel`](../../method/channels.joinChannel/README.md) , [`channels.leaveChannel`](../../method/channels.leaveChannel/README.md) , [`channels.readHistory`](../../method/channels.readHistory/README.md) , [`channels.reportSpam`](../../method/channels.reportSpam/README.md) , [`channels.updateUsername`](../../method/channels.updateUsername/README.md) , [`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md) , [`updates.getChannelDifference`](../../method/updates.getChannelDifference/README.md)

### Changed 5

```diff
- contacts.resolveUsername#bf0131c username:string = User;
+ contacts.resolveUsername#f93ccba3 username:string = contacts.ResolvedPeer;
- messages.forwardMessages#55e1728d peer:InputPeer id:Vector<int> random_id:Vector<long> = Updates;
+ messages.forwardMessages#708e0195 flags:# from_peer:InputPeer id:Vector<int> random_id:Vector<long> to_peer:InputPeer = Updates;
- messages.getDialogs#eccf1df6 offset:int max_id:int limit:int = messages.Dialogs;
+ messages.getDialogs#859b3d3c offset:int limit:int = messages.Dialogs;
- messages.getHistory#92a1df2f peer:InputPeer offset:int max_id:int limit:int = messages.Messages;
+ messages.getHistory#8a8ec2da peer:InputPeer offset_id:int add_offset:int limit:int max_id:int min_id:int = messages.Messages;
- messages.search#7e9f2ab peer:InputPeer q:string filter:MessagesFilter min_date:int max_date:int offset:int max_id:int limit:int = messages.Messages;
+ messages.search#d4569248 flags:# peer:InputPeer q:string filter:MessagesFilter min_date:int max_date:int offset:int max_id:int limit:int = messages.Messages;
```

[`contacts.resolveUsername`](../../method/contacts.resolveUsername/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.search`](../../method/messages.search/README.md)

## Constructors `+40 ~8 -1`

### Added 40

```diff
+ channel#678e9587 flags:# id:int access_hash:long title:string username:flags.6?string photo:ChatPhoto date:int version:int = Chat;
+ channelForbidden#2d85832c id:int access_hash:long title:string = Chat;
+ channelFull#fab31aa3 flags:# id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int read_inbox_max_id:int unread_count:int unread_important_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite = ChatFull;
+ channelMessagesFilter#cd77d957 flags:# ranges:Vector<MessageRange> = ChannelMessagesFilter;
+ channelMessagesFilterCollapsed#fa01232e = ChannelMessagesFilter;
+ channelMessagesFilterEmpty#94d42ee7 = ChannelMessagesFilter;
+ channelParticipant#15ebac1d user_id:int date:int = ChannelParticipant;
+ channelParticipantCreator#e3e2e1f9 user_id:int = ChannelParticipant;
+ channelParticipantEditor#98192d61 user_id:int inviter_id:int date:int = ChannelParticipant;
+ channelParticipantKicked#8cc5e69a user_id:int kicked_by:int date:int = ChannelParticipant;
+ channelParticipantModerator#91057fef user_id:int inviter_id:int date:int = ChannelParticipant;
+ channelParticipantsAdmins#b4608969 = ChannelParticipantsFilter;
+ channelParticipantSelf#a3289a6d user_id:int inviter_id:int date:int = ChannelParticipant;
+ channelParticipantsKicked#3c37bb7a = ChannelParticipantsFilter;
+ channelParticipantsRecent#de3f3c79 = ChannelParticipantsFilter;
+ channelRoleEditor#820bfe8c = ChannelParticipantRole;
+ channelRoleEmpty#b285a0c6 = ChannelParticipantRole;
+ channelRoleModerator#9618d975 = ChannelParticipantRole;
+ channels.channelParticipant#d0d9b163 participant:ChannelParticipant users:Vector<User> = channels.ChannelParticipant;
+ channels.channelParticipants#f56ee2a8 count:int participants:Vector<ChannelParticipant> users:Vector<User> = channels.ChannelParticipants;
+ contacts.resolvedPeer#7f077ad9 peer:Peer chats:Vector<Chat> users:Vector<User> = contacts.ResolvedPeer;
+ dialogChannel#5b8496b2 peer:Peer top_message:int top_important_message:int read_inbox_max_id:int unread_count:int unread_important_count:int notify_settings:PeerNotifySettings pts:int = Dialog;
+ inputChannel#afeb712e channel_id:int access_hash:long = InputChannel;
+ inputChannelEmpty#ee8c1e86 = InputChannel;
+ inputPeerChannel#20adaef8 channel_id:int access_hash:long = InputPeer;
+ messageActionChannelCreate#95d2ac92 title:string = MessageAction;
+ messageGroup#e8346f53 min_id:int max_id:int count:int date:int = MessageGroup;
+ messageRange#ae30253 min_id:int max_id:int = MessageRange;
+ messages.channelMessages#bc0f17bc flags:# pts:int count:int messages:Vector<Message> collapsed:flags.0?Vector<MessageGroup> chats:Vector<Chat> users:Vector<User> = messages.Messages;
+ peerChannel#bddde532 channel_id:int = Peer;
+ updateChannel#b6d45656 channel_id:int = Update;
+ updateChannelGroup#c36c1e3c channel_id:int group:MessageGroup = Update;
+ updateChannelMessageViews#98a12b4b channel_id:int id:int views:int = Update;
+ updateChannelTooLong#60946422 channel_id:int = Update;
+ updateDeleteChannelMessages#c37521c9 channel_id:int messages:Vector<int> pts:int pts_count:int = Update;
+ updateNewChannelMessage#62ba04d9 message:Message pts:int pts_count:int = Update;
+ updateReadChannelInbox#4214f37f channel_id:int max_id:int = Update;
+ updates.channelDifference#2064674e flags:# pts:int timeout:flags.1?int new_messages:Vector<Message> other_updates:Vector<Update> chats:Vector<Chat> users:Vector<User> = updates.ChannelDifference;
+ updates.channelDifferenceEmpty#3e11affb flags:# pts:int timeout:flags.1?int = updates.ChannelDifference;
+ updates.channelDifferenceTooLong#5e167646 flags:# pts:int timeout:flags.1?int top_message:int top_important_message:int read_inbox_max_id:int unread_count:int unread_important_count:int messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = updates.ChannelDifference;
```

[`channel`](../../constructor/channel/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`channelMessagesFilter`](../../constructor/channelMessagesFilter/README.md) , [`channelMessagesFilterEmpty`](../../constructor/channelMessagesFilterEmpty/README.md) , [`channelParticipant`](../../constructor/channelParticipant/README.md) , [`channelParticipantCreator`](../../constructor/channelParticipantCreator/README.md) , [`channelParticipantsAdmins`](../../constructor/channelParticipantsAdmins/README.md) , [`channelParticipantSelf`](../../constructor/channelParticipantSelf/README.md) , [`channelParticipantsKicked`](../../constructor/channelParticipantsKicked/README.md) , [`channelParticipantsRecent`](../../constructor/channelParticipantsRecent/README.md) , [`channels.channelParticipant`](../../constructor/channels.channelParticipant/README.md) , [`channels.channelParticipants`](../../constructor/channels.channelParticipants/README.md) , [`contacts.resolvedPeer`](../../constructor/contacts.resolvedPeer/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`inputChannelEmpty`](../../constructor/inputChannelEmpty/README.md) , [`inputPeerChannel`](../../constructor/inputPeerChannel/README.md) , [`messageActionChannelCreate`](../../constructor/messageActionChannelCreate/README.md) , [`messageRange`](../../constructor/messageRange/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md) , [`updateChannel`](../../constructor/updateChannel/README.md) , [`updateChannelMessageViews`](../../constructor/updateChannelMessageViews/README.md) , [`updateChannelTooLong`](../../constructor/updateChannelTooLong/README.md) , [`updateDeleteChannelMessages`](../../constructor/updateDeleteChannelMessages/README.md) , [`updateNewChannelMessage`](../../constructor/updateNewChannelMessage/README.md) , [`updateReadChannelInbox`](../../constructor/updateReadChannelInbox/README.md) , [`updates.channelDifference`](../../constructor/updates.channelDifference/README.md) , [`updates.channelDifferenceEmpty`](../../constructor/updates.channelDifferenceEmpty/README.md) , [`updates.channelDifferenceTooLong`](../../constructor/updates.channelDifferenceTooLong/README.md)

### Changed 8

```diff
- chat#6e9c9bc7 id:int title:string photo:ChatPhoto participants_count:int date:int left:Bool version:int = Chat;
+ chat#7312bc48 flags:# id:int title:string photo:ChatPhoto participants_count:int date:int version:int = Chat;
- chatForbidden#fb0ccc41 id:int title:string date:int = Chat;
+ chatForbidden#7328bdb id:int title:string = Chat;
- chatInvite#ce917dcd title:string = ChatInvite;
+ chatInvite#93e99b60 flags:# title:string = ChatInvite;
- contacts.found#566000e results:Vector<ContactFound> users:Vector<User> = contacts.Found;
+ contacts.found#1aa1f784 results:Vector<Peer> chats:Vector<Chat> users:Vector<User> = contacts.Found;
- message#2bebfa86 flags:# id:int from_id:int to_id:Peer fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> = Message;
+ message#5ba66c13 flags:# id:int from_id:flags.8?int to_id:Peer fwd_from_id:flags.2?Peer fwd_date:flags.2?int reply_to_msg_id:flags.3?int date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int = Message;
- messageService#1d86f70e flags:int id:int from_id:int to_id:Peer date:int action:MessageAction = Message;
+ messageService#c06b9607 flags:# id:int from_id:flags.8?int to_id:Peer date:int action:MessageAction = Message;
- updateShortChatMessage#f9409b3d flags:# id:int from_id:int chat_id:int message:string pts:int pts_count:int date:int fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int entities:flags.7?Vector<MessageEntity> = Updates;
+ updateShortChatMessage#cac7fdd2 flags:# id:int from_id:int chat_id:int message:string pts:int pts_count:int date:int fwd_from_id:flags.2?Peer fwd_date:flags.2?int reply_to_msg_id:flags.3?int entities:flags.7?Vector<MessageEntity> = Updates;
- updateShortMessage#3f32d858 flags:# id:int user_id:int message:string pts:int pts_count:int date:int fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int entities:flags.7?Vector<MessageEntity> = Updates;
+ updateShortMessage#f7d91a46 flags:# id:int user_id:int message:string pts:int pts_count:int date:int fwd_from_id:flags.2?Peer fwd_date:flags.2?int reply_to_msg_id:flags.3?int entities:flags.7?Vector<MessageEntity> = Updates;
```

[`chat`](../../constructor/chat/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`chatInvite`](../../constructor/chatInvite/README.md) , [`contacts.found`](../../constructor/contacts.found/README.md) , [`message`](../../constructor/message/README.md) , [`messageService`](../../constructor/messageService/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md)

### Removed 1

```diff
- contactFound#ea879f95 user_id:int = ContactFound;
```

## Types `+11 -1`

### Added 11

`ChannelParticipantRole` , `MessageGroup`

[`ChannelMessagesFilter`](../../type/ChannelMessagesFilter/README.md) , [`ChannelParticipant`](../../type/ChannelParticipant/README.md) , [`ChannelParticipantsFilter`](../../type/ChannelParticipantsFilter/README.md) , [`channels.ChannelParticipant`](../../type/channels.ChannelParticipant/README.md) , [`channels.ChannelParticipants`](../../type/channels.ChannelParticipants/README.md) , [`contacts.ResolvedPeer`](../../type/contacts.ResolvedPeer/README.md) , [`InputChannel`](../../type/InputChannel/README.md) , [`MessageRange`](../../type/MessageRange/README.md) , [`updates.ChannelDifference`](../../type/updates.ChannelDifference/README.md)

### Removed 1

`ContactFound`
