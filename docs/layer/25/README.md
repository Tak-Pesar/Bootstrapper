[Overview](../../README.md) / [Layers](../../layers.md) / Layer 25

# Layer 25

Compared with layer 22

* Date : 2015-03-19
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/1f7e39e184e0df2097bd42f772c4f58343c57980/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 22](../../layer/22/README.md)
* Next : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/25/](https://tl.liveproto.dev/layer/25/)

## Methods `+6 ~9 -1`

### Added 6

```diff
+ account.getPassword#548a30f5 = account.Password;
+ account.setPassword#dd2a4d8f current_password_hash:bytes new_salt:bytes new_password_hash:bytes hint:string = Bool;
+ account.updateDeviceLocked#38df3532 period:int = Bool;
+ auth.checkPassword#a63011e password_hash:bytes = auth.Authorization;
+ invokeWithLayer#da9b0d0d {X:Type} layer:int query:!X = X;
+ messages.getStickers#ae22e045 emoticon:string hash:string = messages.Stickers;
```

[`account.getPassword`](../../method/account.getPassword/README.md) , [`account.updateDeviceLocked`](../../method/account.updateDeviceLocked/README.md) , [`auth.checkPassword`](../../method/auth.checkPassword/README.md) , [`invokeWithLayer`](../../method/invokeWithLayer/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md)

### Changed 9

```diff
- initConnection#69796de9 api_id:int device_model:string system_version:string app_version:string lang_code:string query:!X = X;
+ initConnection#69796de9 {X:Type} api_id:int device_model:string system_version:string app_version:string lang_code:string query:!X = X;
- invokeAfterMsg#cb9f372d msg_id:long query:!X = X;
+ invokeAfterMsg#cb9f372d {X:Type} msg_id:long query:!X = X;
- invokeAfterMsgs#3dc4b4f0 msg_ids:Vector<long> query:!X = X;
+ invokeAfterMsgs#3dc4b4f0 {X:Type} msg_ids:Vector<long> query:!X = X;
- messages.deleteMessages#14f2dd0a id:Vector<int> = Vector<int>;
+ messages.deleteMessages#a5f18925 id:Vector<int> = messages.AffectedMessages;
- messages.forwardMessages#514cd10f peer:InputPeer id:Vector<int> = messages.StatedMessages;
+ messages.forwardMessages#ded42045 peer:InputPeer id:Vector<int> random_id:Vector<long> = messages.StatedMessages;
- messages.readHistory#eed884c6 peer:InputPeer max_id:int offset:int read_contents:Bool = messages.AffectedHistory;
+ messages.readHistory#b04f2510 peer:InputPeer max_id:int offset:int = messages.AffectedHistory;
- messages.readMessageContents#354b5bc2 id:Vector<int> = Vector<int>;
+ messages.readMessageContents#36a73f77 id:Vector<int> = messages.AffectedMessages;
- messages.sendMedia#a3c85d76 peer:InputPeer media:InputMedia random_id:long = messages.StatedMessage;
+ messages.sendMedia#fcee7fc0 peer:InputPeer reply_to_msg_id:int media:InputMedia random_id:long = messages.StatedMessage;
- messages.sendMessage#4cde0aab peer:InputPeer message:string random_id:long = messages.SentMessage;
+ messages.sendMessage#1ca852a1 peer:InputPeer reply_to_msg_id:int message:string random_id:long = messages.SentMessage;
```

[`initConnection`](../../method/initConnection/README.md) , [`invokeAfterMsg`](../../method/invokeAfterMsg/README.md) , [`invokeAfterMsgs`](../../method/invokeAfterMsgs/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.readMessageContents`](../../method/messages.readMessageContents/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md)

### Removed 1

```diff
- messages.restoreMessages#395f9d7e id:Vector<int> = Vector<int>;
```

## Constructors `+13 ~22 -11`

### Added 13

```diff
+ account.noPassword#5770e7a9 new_salt:bytes = account.Password;
+ account.password#739e5f72 current_salt:bytes new_salt:bytes hint:string = account.Password;
+ contactLinkContact#d502c2d0 = ContactLink;
+ contactLinkHasPhone#268f3f59 = ContactLink;
+ contactLinkNone#feedd3ad = ContactLink;
+ contactLinkUnknown#5f4f9247 = ContactLink;
+ disabledFeature#ae636f24 feature:string description:string = DisabledFeature;
+ inputMessagesFilterPhotoVideoDocuments#d95e73bb = MessagesFilter;
+ messages.affectedMessages#84d19185 pts:int pts_count:int = messages.AffectedMessages;
+ messages.stickers#8a8ecd32 hash:string stickers:Vector<Document> = messages.Stickers;
+ messages.stickersNotModified#f1749a22 = messages.Stickers;
+ updateReadHistoryInbox#9961fd5c peer:Peer max_id:int pts:int pts_count:int = Update;
+ updateReadHistoryOutbox#2f2f21bf peer:Peer max_id:int pts:int pts_count:int = Update;
```

[`account.password`](../../constructor/account.password/README.md) , [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`messages.stickersNotModified`](../../constructor/messages.stickersNotModified/README.md) , [`updateReadHistoryInbox`](../../constructor/updateReadHistoryInbox/README.md) , [`updateReadHistoryOutbox`](../../constructor/updateReadHistoryOutbox/README.md)

### Changed 22

```diff
- auth.checkedPhone#e300cc3b phone_registered:Bool phone_invited:Bool = auth.CheckedPhone;
+ auth.checkedPhone#811ea28e phone_registered:Bool = auth.CheckedPhone;
- config#2e54dd74 date:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int broadcast_size_max:int = Config;
+ config#3e6f732a date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int broadcast_size_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int disabled_features:Vector<DisabledFeature> = Config;
- contacts.link#eccea3f5 my_link:contacts.MyLink foreign_link:contacts.ForeignLink user:User = contacts.Link;
+ contacts.link#3ace484c my_link:ContactLink foreign_link:ContactLink user:User = contacts.Link;
- dialog#ab3a99ac peer:Peer top_message:int unread_count:int notify_settings:PeerNotifySettings = Dialog;
+ dialog#c1dd804a peer:Peer top_message:int read_inbox_max_id:int unread_count:int notify_settings:PeerNotifySettings = Dialog;
- documentAttributeSticker#fb0a5727 = DocumentAttribute;
+ documentAttributeSticker#994c9882 alt:string = DocumentAttribute;
- message#567699b3 flags:int id:int from_id:int to_id:Peer date:int message:string media:MessageMedia = Message;
+ message#a7ab1991 flags:# id:int from_id:int to_id:Peer fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int date:int message:string media:MessageMedia = Message;
- messageMediaUnsupported#29632a36 bytes:bytes = MessageMedia;
+ messageMediaUnsupported#9f84f49e = MessageMedia;
- messages.affectedHistory#b7de36f2 pts:int seq:int offset:int = messages.AffectedHistory;
+ messages.affectedHistory#b45c69d1 pts:int pts_count:int offset:int = messages.AffectedHistory;
- messages.chats#8150cbd8 chats:Vector<Chat> users:Vector<User> = messages.Chats;
+ messages.chats#64ff9fd5 chats:Vector<Chat> = messages.Chats;
- messages.sentMessage#d1f4d35c id:int date:int pts:int seq:int = messages.SentMessage;
+ messages.sentMessage#900eac40 id:int date:int pts:int pts_count:int = messages.SentMessage;
- messages.sentMessageLink#e9db4a3f id:int date:int pts:int seq:int links:Vector<contacts.Link> = messages.SentMessage;
+ messages.sentMessageLink#e923400d id:int date:int pts:int pts_count:int links:Vector<contacts.Link> seq:int = messages.SentMessage;
- messages.statedMessage#d07ae726 message:Message chats:Vector<Chat> users:Vector<User> pts:int seq:int = messages.StatedMessage;
+ messages.statedMessage#96240c6a message:Message chats:Vector<Chat> users:Vector<User> pts:int pts_count:int = messages.StatedMessage;
- messages.statedMessageLink#a9af2881 message:Message chats:Vector<Chat> users:Vector<User> links:Vector<contacts.Link> pts:int seq:int = messages.StatedMessage;
+ messages.statedMessageLink#948a288 message:Message chats:Vector<Chat> users:Vector<User> pts:int pts_count:int links:Vector<contacts.Link> seq:int = messages.StatedMessage;
- messages.statedMessages#969478bb messages:Vector<Message> chats:Vector<Chat> users:Vector<User> pts:int seq:int = messages.StatedMessages;
+ messages.statedMessages#7d84b48 messages:Vector<Message> chats:Vector<Chat> users:Vector<User> pts:int pts_count:int = messages.StatedMessages;
- messages.statedMessagesLinks#3e74f5c6 messages:Vector<Message> chats:Vector<Chat> users:Vector<User> links:Vector<contacts.Link> pts:int seq:int = messages.StatedMessages;
+ messages.statedMessagesLinks#51be5d19 messages:Vector<Message> chats:Vector<Chat> users:Vector<User> pts:int pts_count:int links:Vector<contacts.Link> seq:int = messages.StatedMessages;
- updateContactLink#51a48a9a user_id:int my_link:contacts.MyLink foreign_link:contacts.ForeignLink = Update;
+ updateContactLink#9d2e67c5 user_id:int my_link:ContactLink foreign_link:ContactLink = Update;
- updateDeleteMessages#a92bfe26 messages:Vector<int> pts:int = Update;
+ updateDeleteMessages#a20db0e5 messages:Vector<int> pts:int pts_count:int = Update;
- updateNewMessage#13abdb3 message:Message pts:int = Update;
+ updateNewMessage#1f2b0afd message:Message pts:int pts_count:int = Update;
- updateReadMessages#c6649e31 messages:Vector<int> pts:int = Update;
+ updateReadMessages#2e5ab668 messages:Vector<int> pts:int pts_count:int = Update;
- updateShortChatMessage#2b2fbd4e id:int from_id:int chat_id:int message:string pts:int date:int seq:int = Updates;
+ updateShortChatMessage#52238b3c flags:# id:int from_id:int chat_id:int message:string pts:int pts_count:int date:int fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int = Updates;
- updateShortMessage#d3f45784 id:int from_id:int message:string pts:int date:int seq:int = Updates;
+ updateShortMessage#ed5c2127 flags:# id:int user_id:int message:string pts:int pts_count:int date:int fwd_from_id:flags.2?int fwd_date:flags.2?int reply_to_msg_id:flags.3?int = Updates;
- userSelf#7007b451 id:int first_name:string last_name:string username:string phone:string photo:UserProfilePhoto status:UserStatus inactive:Bool = User;
+ userSelf#1c60e608 id:int first_name:string last_name:string username:string phone:string photo:UserProfilePhoto status:UserStatus = User;
```

[`config`](../../constructor/config/README.md) , [`dialog`](../../constructor/dialog/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`message`](../../constructor/message/README.md) , [`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md) , [`messages.chats`](../../constructor/messages.chats/README.md) , [`updateDeleteMessages`](../../constructor/updateDeleteMessages/README.md) , [`updateNewMessage`](../../constructor/updateNewMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md)

### Removed 11

```diff
- contacts.foreignLinkMutual#1bea8ce1 = contacts.ForeignLink;
- contacts.foreignLinkRequested#a7801f47 has_phone:Bool = contacts.ForeignLink;
- contacts.foreignLinkUnknown#133421f8 = contacts.ForeignLink;
- contacts.myLinkContact#c240ebd9 = contacts.MyLink;
- contacts.myLinkEmpty#d22a1c60 = contacts.MyLink;
- contacts.myLinkRequested#6c69efee contact:Bool = contacts.MyLink;
- messageForwarded#a367e716 flags:int id:int fwd_from_id:int fwd_date:int from_id:int to_id:Peer date:int message:string media:MessageMedia = Message;
- messages.chat#40e9002a chat:Chat users:Vector<User> = messages.Chat;
- messages.message#ff90c417 message:Message chats:Vector<Chat> users:Vector<User> = messages.Message;
- updateActivation#6f690963 user_id:int = Update;
- updateRestoreMessages#d15de04d messages:Vector<int> pts:int = Update;
```

## Types `+5 -3`

### Added 5

`ContactLink` , `DisabledFeature`

[`account.Password`](../../type/account.Password/README.md) , [`messages.AffectedMessages`](../../type/messages.AffectedMessages/README.md) , [`messages.Stickers`](../../type/messages.Stickers/README.md)

### Removed 3

`contacts.ForeignLink` , `contacts.MyLink` , `messages.Chat`
