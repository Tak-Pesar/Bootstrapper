[Overview](../../README.md) / [Layers](../../layers.md) / Layer 24

# Layer 24

Compared with layer 23

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/24.json)
* Files : `24.json`
* Previous : [Layer 23](../../layer/23/README.md)
* Next : [Layer 25](../../layer/25/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/24/](https://tl.liveproto.dev/layer/24/)

## Methods `+1 ~4`

### Added 1

```diff
+ auth.importBotAuthorization#67a3ff2c flags:int api_id:int api_hash:string bot_auth_token:string = auth.Authorization;
```

[`auth.importBotAuthorization`](../../method/auth.importBotAuthorization/README.md)

### Changed 4

```diff
- messages.deleteMessages#14f2dd0a id:Vector<int> = Vector<int>;
+ messages.deleteMessages#a5f18925 id:Vector<int> = messages.AffectedMessages;
- messages.forwardMessages#514cd10f peer:InputPeer id:Vector<int> = messages.StatedMessages;
+ messages.forwardMessages#ded42045 peer:InputPeer id:Vector<int> random_id:Vector<long> = messages.StatedMessages;
- messages.readHistory#eed884c6 peer:InputPeer max_id:int offset:int read_contents:Bool = messages.AffectedHistory;
+ messages.readHistory#b04f2510 peer:InputPeer max_id:int offset:int = messages.AffectedHistory;
- messages.readMessageContents#354b5bc2 id:Vector<int> = Vector<int>;
+ messages.readMessageContents#36a73f77 id:Vector<int> = messages.AffectedMessages;
```

[`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.readMessageContents`](../../method/messages.readMessageContents/README.md)

## Constructors `+8 ~19 -6`

### Added 8

```diff
+ contactLinkContact#d502c2d0 = ContactLink;
+ contactLinkHasPhone#268f3fbd = ContactLink;
+ contactLinkNone#feedd3ad = ContactLink;
+ contactLinkUnknown#5f4f9247 = ContactLink;
+ messageMediaUnsupported#9f84f49e = MessageMedia;
+ messages.affectedMessages#84d19185 pts:int pts_count:int = messages.AffectedMessages;
+ updateReadHistoryInbox#9961fd5c peer:Peer max_id:int pts:int pts_count:int = Update;
+ updateReadHistoryOutbox#2f2f21bf peer:Peer max_id:int pts:int pts_count:int = Update;
```

[`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`updateReadHistoryInbox`](../../constructor/updateReadHistoryInbox/README.md) , [`updateReadHistoryOutbox`](../../constructor/updateReadHistoryOutbox/README.md)

### Changed 19

```diff
- auth.checkedPhone#e300cc3b phone_registered:Bool phone_invited:Bool = auth.CheckedPhone;
+ auth.checkedPhone#811ea28e phone_registered:Bool = auth.CheckedPhone;
- config#7dae33e0 date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_big_size:int chat_size_max:int broadcast_size_max:int disabled_features:Vector<DisabledFeature> = Config;
+ config#3e6f732a date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int broadcast_size_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int disabled_features:Vector<DisabledFeature> = Config;
- contacts.link#eccd1d55 my_link:contacts.MyLink foreign_link:contacts.ForeignLink user:User = contacts.Link;
+ contacts.link#3ace484c my_link:ContactLink foreign_link:ContactLink user:User = contacts.Link;
- dialog#ab3a99ac peer:Peer top_message:int unread_count:int notify_settings:PeerNotifySettings = Dialog;
+ dialog#c1dd804a peer:Peer top_message:int read_inbox_max_id:int unread_count:int notify_settings:PeerNotifySettings = Dialog;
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
+ updateShortChatMessage#20e85ded id:int from_id:int chat_id:int message:string pts:int pts_count:int date:int = Updates;
- updateShortMessage#d3f45784 id:int from_id:int message:string pts:int date:int seq:int = Updates;
+ updateShortMessage#b87da3b1 id:int from_id:int message:string pts:int pts_count:int date:int = Updates;
- userSelf#7007b451 id:int first_name:string last_name:string username:string phone:string photo:UserProfilePhoto status:UserStatus inactive:Bool = User;
+ userSelf#1c60e608 id:int first_name:string last_name:string username:string phone:string photo:UserProfilePhoto status:UserStatus = User;
```

[`config`](../../constructor/config/README.md) , [`dialog`](../../constructor/dialog/README.md) , [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md) , [`messages.chats`](../../constructor/messages.chats/README.md) , [`updateDeleteMessages`](../../constructor/updateDeleteMessages/README.md) , [`updateNewMessage`](../../constructor/updateNewMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md)

### Removed 6

```diff
- contacts.foreignLinkMutual#1bea8ce1 = contacts.ForeignLink;
- contacts.foreignLinkRequested#a7801f47 has_phone:Bool = contacts.ForeignLink;
- contacts.foreignLinkUnknown#133421f8 = contacts.ForeignLink;
- contacts.myLinkContact#c240ebd9 = contacts.MyLink;
- contacts.myLinkEmpty#d22a1c60 = contacts.MyLink;
- contacts.myLinkRequested#6c69efee contact:Bool = contacts.MyLink;
```

## Types `+2 -2`

### Added 2

`ContactLink`

[`messages.AffectedMessages`](../../type/messages.AffectedMessages/README.md)

### Removed 2

`contacts.ForeignLink` , `contacts.MyLink`
