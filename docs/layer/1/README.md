[Overview](../../README.md) / [Layers](../../layers.md) / Layer 1

# Layer 1

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/1.json)
* Files : `1.json`
* Next : [Layer 2](../../layer/2/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/1/](https://tl.liveproto.dev/layer/1/)

## Methods `+66`

### Added 66

```diff
+ account.getNotifySettings#12b3ad31 peer:InputNotifyPeer = PeerNotifySettings;
+ account.getWallPapers#c04cfac2 = Vector<WallPaper>;
+ account.registerDevice#a28557ac token_type:int token:string device_model:string system_version:string app_version:string app_sandbox:Bool = Bool;
+ account.reportPeer#ae189d5f peer:InputPeer reason:ReportReason = Bool;
+ account.resetNotifySettings#db7e1747 = Bool;
+ account.unregisterDevice#65c55b40 token_type:int token:string = Bool;
+ account.updateNotifySettings#84be5b93 peer:InputNotifyPeer settings:InputPeerNotifySettings = Bool;
+ account.updateProfile#f0888d68 first_name:string last_name:string = User;
+ account.updateStatus#6628562c offline:Bool = Bool;
+ auth.bindTempAuthKey#cdd42a05 perm_auth_key_id:long nonce:long expires_at:int encrypted_message:bytes = Bool;
+ auth.checkPhone#6fe51dfb phone_number:string = auth.CheckedPhone;
+ auth.exportAuthorization#e5bfffcd dc_id:int = auth.ExportedAuthorization;
+ auth.importAuthorization#e3ef9613 id:int bytes:bytes = auth.Authorization;
+ auth.logOut#5717da40 = Bool;
+ auth.resetAuthorizations#9fab0d1a = Bool;
+ auth.sendCode#d16ff372 phone_number:string sms_type:int api_id:int api_hash:string = auth.SentCode;
+ auth.signIn#bcd51581 phone_number:string phone_code_hash:string phone_code:string = auth.Authorization;
+ auth.signUp#1b067634 phone_number:string phone_code_hash:string phone_code:string first_name:string last_name:string = auth.Authorization;
+ contacts.block#332b49fc id:InputUser = Bool;
+ contacts.deleteByPhones#1013fd9e phones:Vector<string> = Bool;
+ contacts.deleteContact#8e953744 id:InputUser = contacts.Link;
+ contacts.deleteContacts#59ab389e id:Vector<InputUser> = Bool;
+ contacts.getBlocked#f57c350f offset:int limit:int = contacts.Blocked;
+ contacts.getContacts#22c6aa08 hash:string = contacts.Contacts;
+ contacts.getStatuses#c4a353ee = Vector<ContactStatus>;
+ contacts.importContacts#da30b32d contacts:Vector<InputContact> replace:Bool = contacts.ImportedContacts;
+ contacts.unblock#e54100bd id:InputUser = Bool;
+ help.getAppUpdate#c812ac7e device_model:string system_version:string app_version:string lang_code:string = help.AppUpdate;
+ help.getConfig#c4f9186b = Config;
+ help.getInviteText#a4a95186 lang_code:string = help.InviteText;
+ help.getNearestDc#1fb33026 = NearestDc;
+ invokeAfterMsg#cb9f372d {X:Type} msg_id:long query:!X = X;
+ invokeAfterMsgs#3dc4b4f0 {X:Type} msg_ids:Vector<long> query:!X = X;
+ invokeWithLayer1#53835315 {X:Type} query:!X = X;
+ messages.addChatUser#2ee9ee9e chat_id:int user_id:InputUser fwd_limit:int = messages.StatedMessage;
+ messages.createChat#419d9aee users:Vector<InputUser> title:string = messages.StatedMessage;
+ messages.deleteChatUser#c3c5cd23 chat_id:int user_id:InputUser = messages.StatedMessage;
+ messages.deleteHistory#f4f8fb61 peer:InputPeer offset:int = messages.AffectedHistory;
+ messages.deleteMessages#14f2dd0a id:Vector<int> = Vector<int>;
+ messages.editChatPhoto#d881821d chat_id:int photo:InputChatPhoto = messages.StatedMessage;
+ messages.editChatTitle#b4bc68b5 chat_id:int title:string = messages.StatedMessage;
+ messages.forwardMessages#514cd10f peer:InputPeer id:Vector<int> = messages.StatedMessages;
+ messages.getChats#3c6aa187 id:Vector<int> = messages.Chats;
+ messages.getDialogs#eccf1df6 offset:int max_id:int limit:int = messages.Dialogs;
+ messages.getFullChat#3b831c66 chat_id:int = messages.ChatFull;
+ messages.getHistory#92a1df2f peer:InputPeer offset:int max_id:int limit:int = messages.Messages;
+ messages.getMessages#4222fa74 id:Vector<int> = messages.Messages;
+ messages.getPeerSettings#3672e09c peer:InputPeer = PeerSettings;
+ messages.hideReportSpam#a8f1709b peer:InputPeer = Bool;
+ messages.readHistory#b04f2510 peer:InputPeer max_id:int offset:int = messages.AffectedHistory;
+ messages.receivedMessages#28abcb68 max_id:int = Vector<int>;
+ messages.report#bd82b658 peer:InputPeer id:Vector<int> reason:ReportReason = Bool;
+ messages.reportSpam#cf1592db peer:InputPeer = Bool;
+ messages.search#7e9f2ab peer:InputPeer q:string filter:MessagesFilter min_date:int max_date:int offset:int max_id:int limit:int = messages.Messages;
+ messages.sendMedia#a3c85d76 peer:InputPeer media:InputMedia random_id:long = messages.StatedMessage;
+ messages.sendMessage#4cde0aab peer:InputPeer message:string random_id:long = messages.SentMessage;
+ messages.setTyping#719839e9 peer:InputPeer typing:Bool = Bool;
+ photos.deletePhotos#87cf7f2f id:Vector<InputPhoto> = Vector<long>;
+ photos.updateProfilePhoto#eef579a0 id:InputPhoto crop:InputPhotoCrop = UserProfilePhoto;
+ photos.uploadProfilePhoto#d50f9c88 file:InputFile caption:string geo_point:InputGeoPoint crop:InputPhotoCrop = photos.Photo;
+ updates.getDifference#5b36855a pts:int date:int = updates.Difference;
+ updates.getState#edd4882a = updates.State;
+ upload.getFile#e3a6cfb5 location:InputFileLocation offset:int limit:int = upload.File;
+ upload.saveFilePart#b304a621 file_id:long file_part:int bytes:bytes = Bool;
+ users.getFullUser#ca30a5b1 id:InputUser = UserFull;
+ users.getUsers#d91a548 id:Vector<InputUser> = Vector<User>;
```

[`account.getNotifySettings`](../../method/account.getNotifySettings/README.md) , [`account.getWallPapers`](../../method/account.getWallPapers/README.md) , [`account.registerDevice`](../../method/account.registerDevice/README.md) , [`account.reportPeer`](../../method/account.reportPeer/README.md) , [`account.resetNotifySettings`](../../method/account.resetNotifySettings/README.md) , [`account.unregisterDevice`](../../method/account.unregisterDevice/README.md) , [`account.updateNotifySettings`](../../method/account.updateNotifySettings/README.md) , [`account.updateProfile`](../../method/account.updateProfile/README.md) , [`account.updateStatus`](../../method/account.updateStatus/README.md) , [`auth.bindTempAuthKey`](../../method/auth.bindTempAuthKey/README.md) , [`auth.exportAuthorization`](../../method/auth.exportAuthorization/README.md) , [`auth.importAuthorization`](../../method/auth.importAuthorization/README.md) , [`auth.logOut`](../../method/auth.logOut/README.md) , [`auth.resetAuthorizations`](../../method/auth.resetAuthorizations/README.md) , [`auth.sendCode`](../../method/auth.sendCode/README.md) , [`auth.signIn`](../../method/auth.signIn/README.md) , [`auth.signUp`](../../method/auth.signUp/README.md) , [`contacts.block`](../../method/contacts.block/README.md) , [`contacts.deleteByPhones`](../../method/contacts.deleteByPhones/README.md) , [`contacts.deleteContacts`](../../method/contacts.deleteContacts/README.md) , [`contacts.getBlocked`](../../method/contacts.getBlocked/README.md) , [`contacts.getContacts`](../../method/contacts.getContacts/README.md) , [`contacts.getStatuses`](../../method/contacts.getStatuses/README.md) , [`contacts.importContacts`](../../method/contacts.importContacts/README.md) , [`contacts.unblock`](../../method/contacts.unblock/README.md) , [`help.getAppUpdate`](../../method/help.getAppUpdate/README.md) , [`help.getConfig`](../../method/help.getConfig/README.md) , [`help.getInviteText`](../../method/help.getInviteText/README.md) , [`help.getNearestDc`](../../method/help.getNearestDc/README.md) , [`invokeAfterMsg`](../../method/invokeAfterMsg/README.md) , [`invokeAfterMsgs`](../../method/invokeAfterMsgs/README.md) , [`messages.addChatUser`](../../method/messages.addChatUser/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChatUser`](../../method/messages.deleteChatUser/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editChatPhoto`](../../method/messages.editChatPhoto/README.md) , [`messages.editChatTitle`](../../method/messages.editChatTitle/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getFullChat`](../../method/messages.getFullChat/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.getPeerSettings`](../../method/messages.getPeerSettings/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md) , [`messages.report`](../../method/messages.report/README.md) , [`messages.reportSpam`](../../method/messages.reportSpam/README.md) , [`messages.search`](../../method/messages.search/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.setTyping`](../../method/messages.setTyping/README.md) , [`photos.deletePhotos`](../../method/photos.deletePhotos/README.md) , [`photos.updateProfilePhoto`](../../method/photos.updateProfilePhoto/README.md) , [`photos.uploadProfilePhoto`](../../method/photos.uploadProfilePhoto/README.md) , [`updates.getDifference`](../../method/updates.getDifference/README.md) , [`updates.getState`](../../method/updates.getState/README.md) , [`upload.getFile`](../../method/upload.getFile/README.md) , [`upload.saveFilePart`](../../method/upload.saveFilePart/README.md) , [`users.getFullUser`](../../method/users.getFullUser/README.md) , [`users.getUsers`](../../method/users.getUsers/README.md)

## Constructors `+187`

### Added 187

```diff
+ auth.authorization#f6b673a4 expires:int user:User = auth.Authorization;
+ auth.checkedPhone#e300cc3b phone_registered:Bool phone_invited:Bool = auth.CheckedPhone;
+ auth.exportedAuthorization#df969c2d id:int bytes:bytes = auth.ExportedAuthorization;
+ auth.sentCode#2215bcbd phone_registered:Bool phone_code_hash:string = auth.SentCode;
+ boolFalse#bc799737 = Bool;
+ boolTrue#997275b5 = Bool;
+ chat#6e9c9bc7 id:int title:string photo:ChatPhoto participants_count:int date:int left:Bool version:int = Chat;
+ chatEmpty#9ba2d800 id:int = Chat;
+ chatForbidden#fb0ccc41 id:int title:string date:int = Chat;
+ chatFull#630e61be id:int participants:ChatParticipants chat_photo:Photo notify_settings:PeerNotifySettings = ChatFull;
+ chatParticipant#c8d7493e user_id:int inviter_id:int date:int = ChatParticipant;
+ chatParticipants#7841b415 chat_id:int admin_id:int participants:Vector<ChatParticipant> version:int = ChatParticipants;
+ chatParticipantsForbidden#fd2bb8a chat_id:int = ChatParticipants;
+ chatPhoto#6153276a photo_small:FileLocation photo_big:FileLocation = ChatPhoto;
+ chatPhotoEmpty#37c1011c = ChatPhoto;
+ config#232d5905 date:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int = Config;
+ contact#f911c994 user_id:int mutual:Bool = Contact;
+ contactBlocked#561bc879 user_id:int date:int = ContactBlocked;
+ contacts.blocked#1c138d15 blocked:Vector<ContactBlocked> users:Vector<User> = contacts.Blocked;
+ contacts.blockedSlice#900802a1 count:int blocked:Vector<ContactBlocked> users:Vector<User> = contacts.Blocked;
+ contacts.contacts#6f8b8cb2 contacts:Vector<Contact> users:Vector<User> = contacts.Contacts;
+ contacts.contactsNotModified#b74ba9d2 = contacts.Contacts;
+ contacts.foreignLinkMutual#1bea8ce1 = contacts.ForeignLink;
+ contacts.foreignLinkRequested#a7801f47 has_phone:Bool = contacts.ForeignLink;
+ contacts.foreignLinkUnknown#133421f8 = contacts.ForeignLink;
+ contacts.importedContacts#d1cd0a4c imported:Vector<ImportedContact> users:Vector<User> = contacts.ImportedContacts;
+ contacts.link#eccd1d55 my_link:contacts.MyLink foreign_link:contacts.ForeignLink user:User = contacts.Link;
+ contacts.myLinkContact#c240ebd9 = contacts.MyLink;
+ contacts.myLinkEmpty#d22a1c60 = contacts.MyLink;
+ contacts.myLinkRequested#6c69efee contact:Bool = contacts.MyLink;
+ contactStatus#aa77b873 user_id:int expires:int = ContactStatus;
+ dcOption#2ec2a43c id:int hostname:string ip_address:string port:int = DcOption;
+ dialog#214a8cdf peer:Peer top_message:int unread_count:int = Dialog;
+ error#c4b9f9bb code:int text:string = Error;
+ fileLocation#53d69076 dc_id:int volume_id:long local_id:int secret:long = FileLocation;
+ fileLocationUnavailable#7c596b46 volume_id:long local_id:int secret:long = FileLocation;
+ geoPoint#2049d70c long:double lat:double = GeoPoint;
+ geoPointEmpty#1117dd5f = GeoPoint;
+ help.appUpdate#8987f311 id:int critical:Bool url:string text:string = help.AppUpdate;
+ help.inviteText#18cb9f78 message:string = help.InviteText;
+ help.noAppUpdate#c45a6536 = help.AppUpdate;
+ importedContact#d0028438 user_id:int client_id:long = ImportedContact;
+ inputChatPhoto#b2e1bf08 id:InputPhoto crop:InputPhotoCrop = InputChatPhoto;
+ inputChatPhotoEmpty#1ca48f57 = InputChatPhoto;
+ inputChatUploadedPhoto#94254732 file:InputFile crop:InputPhotoCrop = InputChatPhoto;
+ inputFile#f52ff27f id:long parts:int name:string md5_checksum:string = InputFile;
+ inputFileLocation#14637196 volume_id:long local_id:int secret:long = InputFileLocation;
+ inputGeoPoint#f3b7acc9 lat:double long:double = InputGeoPoint;
+ inputGeoPointEmpty#e4c123d6 = InputGeoPoint;
+ inputMediaContact#a6e45987 phone_number:string first_name:string last_name:string = InputMedia;
+ inputMediaEmpty#9664f57f = InputMedia;
+ inputMediaGeoPoint#f9c44144 geo_point:InputGeoPoint = InputMedia;
+ inputMediaPhoto#8f2ab2ec id:InputPhoto = InputMedia;
+ inputMediaUploadedPhoto#2dc53a7d file:InputFile = InputMedia;
+ inputMediaUploadedThumbVideo#e628a145 file:InputFile thumb:InputFile duration:int w:int h:int = InputMedia;
+ inputMediaUploadedVideo#4847d92a file:InputFile duration:int w:int h:int = InputMedia;
+ inputMediaVideo#7f023ae6 id:InputVideo = InputMedia;
+ inputMessagesFilterAudio#cfc87522 = MessagesFilter;
+ inputMessagesFilterAudioDocuments#5afbf764 = MessagesFilter;
+ inputMessagesFilterDocument#9eddf188 = MessagesFilter;
+ inputMessagesFilterEmpty#57e2f66c = MessagesFilter;
+ inputMessagesFilterGif#ffc86587 = MessagesFilter;
+ inputMessagesFilterPhotos#9609a51c = MessagesFilter;
+ inputMessagesFilterPhotoVideo#56e9f0e4 = MessagesFilter;
+ inputMessagesFilterUrl#7ef0dd87 = MessagesFilter;
+ inputMessagesFilterVideo#9fc00e65 = MessagesFilter;
+ inputNotifyAll#a429b886 = InputNotifyPeer;
+ inputNotifyChats#4a95e84e = InputNotifyPeer;
+ inputNotifyPeer#b8bc5b0c peer:InputPeer = InputNotifyPeer;
+ inputNotifyUsers#193b4417 = InputNotifyPeer;
+ inputPeerChat#179be863 chat_id:int = InputPeer;
+ inputPeerContact#1023dbe8 user_id:int = InputPeer;
+ inputPeerEmpty#7f3b18ea = InputPeer;
+ inputPeerForeign#9b447325 user_id:int access_hash:long = InputPeer;
+ inputPeerNotifyEventsAll#e86a2c74 = InputPeerNotifyEvents;
+ inputPeerNotifyEventsEmpty#f03064d8 = InputPeerNotifyEvents;
+ inputPeerNotifySettings#3cf4b1be mute_until:int sound:string show_previews:Bool events:InputPeerNotifyEvents = InputPeerNotifySettings;
+ inputPeerSelf#7da07ec9 = InputPeer;
+ inputPhoneContact#f392b7f4 client_id:long phone:string first_name:string last_name:string = InputContact;
+ inputPhoto#fb95c6c4 id:long access_hash:long = InputPhoto;
+ inputPhotoCrop#d9915325 crop_left:double crop_top:double crop_width:double = InputPhotoCrop;
+ inputPhotoCropAuto#ade6b004 = InputPhotoCrop;
+ inputPhotoEmpty#1cd7bf0d = InputPhoto;
+ inputReportReasonChildAbuse#adf44ee3 = ReportReason;
+ inputReportReasonOther#e1746d0a text:string = ReportReason;
+ inputReportReasonPornography#2e59d922 = ReportReason;
+ inputReportReasonSpam#58dbcab8 = ReportReason;
+ inputReportReasonViolence#1e22c78d = ReportReason;
+ inputUserContact#86e94f65 user_id:int = InputUser;
+ inputUserEmpty#b98886cf = InputUser;
+ inputUserForeign#655e74ff user_id:int access_hash:long = InputUser;
+ inputUserSelf#f7c1b13f = InputUser;
+ inputVideo#ee579652 id:long access_hash:long = InputVideo;
+ inputVideoEmpty#5508ec75 = InputVideo;
+ inputVideoFileLocation#3d0364ec id:long access_hash:long = InputFileLocation;
+ message#22eb6aba id:int from_id:int to_id:Peer out:Bool unread:Bool date:int message:string media:MessageMedia = Message;
+ messageActionChatAddUser#5e3cfc4b user_id:int = MessageAction;
+ messageActionChatCreate#a6638b9a title:string users:Vector<int> = MessageAction;
+ messageActionChatDeletePhoto#95e3f807 = MessageAction;
+ messageActionChatDeleteUser#b2ae9b0c user_id:int = MessageAction;
+ messageActionChatEditPhoto#7fcb13a8 photo:Photo = MessageAction;
+ messageActionChatEditTitle#b5a1ce5a title:string = MessageAction;
+ messageActionEmpty#b6aef7b0 = MessageAction;
+ messageEmpty#83e5de54 id:int = Message;
+ messageForwarded#5f46804 id:int fwd_from_id:int fwd_date:int from_id:int to_id:Peer out:Bool unread:Bool date:int message:string media:MessageMedia = Message;
+ messageMediaContact#5e7d2f39 phone_number:string first_name:string last_name:string user_id:int = MessageMedia;
+ messageMediaEmpty#3ded6320 = MessageMedia;
+ messageMediaGeo#56e0d474 geo:GeoPoint = MessageMedia;
+ messageMediaPhoto#c8c45a2a photo:Photo = MessageMedia;
+ messageMediaVideo#a2d24290 video:Video = MessageMedia;
+ messages.affectedHistory#b7de36f2 pts:int seq:int offset:int = messages.AffectedHistory;
+ messages.chatFull#e5d7d19c full_chat:ChatFull chats:Vector<Chat> users:Vector<User> = messages.ChatFull;
+ messages.chats#8150cbd8 chats:Vector<Chat> users:Vector<User> = messages.Chats;
+ messages.dialogs#15ba6c40 dialogs:Vector<Dialog> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Dialogs;
+ messages.dialogsSlice#71e094f3 count:int dialogs:Vector<Dialog> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Dialogs;
+ messages.messages#8c718e87 messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Messages;
+ messages.messagesSlice#b446ae3 count:int messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Messages;
+ messages.sentMessage#d1f4d35c id:int date:int pts:int seq:int = messages.SentMessage;
+ messages.statedMessage#d07ae726 message:Message chats:Vector<Chat> users:Vector<User> pts:int seq:int = messages.StatedMessage;
+ messages.statedMessages#969478bb messages:Vector<Message> chats:Vector<Chat> users:Vector<User> pts:int seq:int = messages.StatedMessages;
+ messageService#9f8d60bb id:int from_id:int to_id:Peer out:Bool unread:Bool date:int action:MessageAction = Message;
+ nearestDc#8e1a1775 country:string this_dc:int nearest_dc:int = NearestDc;
+ null#56730bcc = Null;
+ peerChat#bad0e5bb chat_id:int = Peer;
+ peerNotifyEventsAll#6d1ded88 = PeerNotifyEvents;
+ peerNotifyEventsEmpty#add53cb3 = PeerNotifyEvents;
+ peerNotifySettings#ddbcd4a5 mute_until:int sound:string show_previews:Bool events:PeerNotifyEvents = PeerNotifySettings;
+ peerSettings#8182a02d flags:# report_spam:flags.0?true = PeerSettings;
+ peerUser#9db1bc6d user_id:int = Peer;
+ photo#22b56751 id:long access_hash:long user_id:int date:int caption:string geo:GeoPoint sizes:Vector<PhotoSize> = Photo;
+ photoCachedSize#e9a734fa type:string location:FileLocation w:int h:int bytes:bytes = PhotoSize;
+ photoEmpty#2331b22d id:long = Photo;
+ photos.photo#20212ca8 photo:Photo users:Vector<User> = photos.Photo;
+ photos.photos#8dca6aa5 photos:Vector<Photo> users:Vector<User> = photos.Photos;
+ photos.photosSlice#15051f54 count:int photos:Vector<Photo> users:Vector<User> = photos.Photos;
+ photoSize#77bfb61b type:string location:FileLocation w:int h:int size:int = PhotoSize;
+ photoSizeEmpty#e17e23c type:string = PhotoSize;
+ storage.fileGif#cae1aadf = storage.FileType;
+ storage.fileJpeg#7efe0e = storage.FileType;
+ storage.fileMov#4b09ebbc = storage.FileType;
+ storage.fileMp3#528a0677 = storage.FileType;
+ storage.fileMp4#b3cea0e4 = storage.FileType;
+ storage.filePartial#40bc6f52 = storage.FileType;
+ storage.filePdf#ae1e508d = storage.FileType;
+ storage.filePng#a4f63c0 = storage.FileType;
+ storage.fileUnknown#aa963b05 = storage.FileType;
+ storage.fileWebp#1081464c = storage.FileType;
+ true#3fedd339 = True;
+ updateChatParticipants#7761198 participants:ChatParticipants = Update;
+ updateChatUserTyping#3c46cfe6 chat_id:int user_id:int = Update;
+ updateContactLink#51a48a9a user_id:int my_link:contacts.MyLink foreign_link:contacts.ForeignLink = Update;
+ updateContactRegistered#2575bbb9 user_id:int date:int = Update;
+ updateDeleteMessages#a92bfe26 messages:Vector<int> pts:int = Update;
+ updateMessageID#4e90bfd6 id:int random_id:long = Update;
+ updateNewAuthorization#8f06529a auth_key_id:long date:int device:string location:string = Update;
+ updateNewMessage#13abdb3 message:Message pts:int = Update;
+ updateReadMessages#c6649e31 messages:Vector<int> pts:int = Update;
+ updates#74ae4240 updates:Vector<Update> users:Vector<User> chats:Vector<Chat> date:int seq:int = Updates;
+ updates.difference#8adb0077 new_messages:Vector<Message> other_updates:Vector<Update> chats:Vector<Chat> users:Vector<User> state:updates.State = updates.Difference;
+ updates.differenceEmpty#5d75a138 date:int seq:int = updates.Difference;
+ updates.differenceSlice#c5e839b4 new_messages:Vector<Message> other_updates:Vector<Update> chats:Vector<Chat> users:Vector<User> intermediate_state:updates.State = updates.Difference;
+ updates.state#a0d9c0c pts:int date:int seq:int unread_count:int = updates.State;
+ updatesCombined#725b04c3 updates:Vector<Update> users:Vector<User> chats:Vector<Chat> date:int seq_start:int seq:int = Updates;
+ updateShort#78d4dec1 update:Update date:int = Updates;
+ updateShortChatMessage#2b2fbd4e id:int from_id:int chat_id:int message:string pts:int date:int seq:int = Updates;
+ updateShortMessage#d3f45784 id:int from_id:int message:string pts:int date:int seq:int = Updates;
+ updatesTooLong#e317af7e = Updates;
+ updateUserName#da22d9ad user_id:int first_name:string last_name:string = Update;
+ updateUserPhoto#bb8ba607 user_id:int photo:UserProfilePhoto = Update;
+ updateUserStatus#1bfbd823 user_id:int status:UserStatus = Update;
+ updateUserTyping#6baa8508 user_id:int = Update;
+ upload.file#96a18d5 type:storage.FileType mtime:int bytes:bytes = upload.File;
+ userContact#f2fb8319 id:int first_name:string last_name:string access_hash:long phone:string photo:UserProfilePhoto status:UserStatus = User;
+ userDeleted#b29ad7cc id:int first_name:string last_name:string = User;
+ userEmpty#200250ba id:int = User;
+ userForeign#5214c89d id:int first_name:string last_name:string access_hash:long photo:UserProfilePhoto status:UserStatus = User;
+ userFull#771095da user:User link:contacts.Link profile_photo:Photo notify_settings:PeerNotifySettings blocked:Bool real_first_name:string real_last_name:string = UserFull;
+ userProfilePhoto#990d1493 photo_small:FileLocation photo_big:FileLocation = UserProfilePhoto;
+ userProfilePhotoEmpty#4f11bae1 = UserProfilePhoto;
+ userRequest#22e8ceb0 id:int first_name:string last_name:string access_hash:long phone:string photo:UserProfilePhoto status:UserStatus = User;
+ userSelf#720535ec id:int first_name:string last_name:string phone:string photo:UserProfilePhoto status:UserStatus inactive:Bool = User;
+ userStatusEmpty#9d05049 = UserStatus;
+ userStatusOffline#8c703f was_online:int = UserStatus;
+ userStatusOnline#edb93949 expires:int = UserStatus;
+ video#5a04a49f id:long access_hash:long user_id:int date:int caption:string duration:int size:int thumb:PhotoSize dc_id:int w:int h:int = Video;
+ videoEmpty#c10658a8 id:long = Video;
+ wallPaper#ccb03657 id:int title:string sizes:Vector<PhotoSize> color:int = WallPaper;
```

[`auth.authorization`](../../constructor/auth.authorization/README.md) , [`auth.exportedAuthorization`](../../constructor/auth.exportedAuthorization/README.md) , [`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`chatParticipant`](../../constructor/chatParticipant/README.md) , [`chatParticipants`](../../constructor/chatParticipants/README.md) , [`chatParticipantsForbidden`](../../constructor/chatParticipantsForbidden/README.md) , [`chatPhoto`](../../constructor/chatPhoto/README.md) , [`chatPhotoEmpty`](../../constructor/chatPhotoEmpty/README.md) , [`config`](../../constructor/config/README.md) , [`contact`](../../constructor/contact/README.md) , [`contacts.blocked`](../../constructor/contacts.blocked/README.md) , [`contacts.blockedSlice`](../../constructor/contacts.blockedSlice/README.md) , [`contacts.contacts`](../../constructor/contacts.contacts/README.md) , [`contacts.contactsNotModified`](../../constructor/contacts.contactsNotModified/README.md) , [`contacts.importedContacts`](../../constructor/contacts.importedContacts/README.md) , [`contactStatus`](../../constructor/contactStatus/README.md) , [`dcOption`](../../constructor/dcOption/README.md) , [`dialog`](../../constructor/dialog/README.md) , [`error`](../../constructor/error/README.md) , [`geoPoint`](../../constructor/geoPoint/README.md) , [`geoPointEmpty`](../../constructor/geoPointEmpty/README.md) , [`help.appUpdate`](../../constructor/help.appUpdate/README.md) , [`help.inviteText`](../../constructor/help.inviteText/README.md) , [`help.noAppUpdate`](../../constructor/help.noAppUpdate/README.md) , [`importedContact`](../../constructor/importedContact/README.md) , [`inputChatPhoto`](../../constructor/inputChatPhoto/README.md) , [`inputChatPhotoEmpty`](../../constructor/inputChatPhotoEmpty/README.md) , [`inputChatUploadedPhoto`](../../constructor/inputChatUploadedPhoto/README.md) , [`inputFile`](../../constructor/inputFile/README.md) , [`inputFileLocation`](../../constructor/inputFileLocation/README.md) , [`inputGeoPoint`](../../constructor/inputGeoPoint/README.md) , [`inputGeoPointEmpty`](../../constructor/inputGeoPointEmpty/README.md) , [`inputMediaContact`](../../constructor/inputMediaContact/README.md) , [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputMessagesFilterDocument`](../../constructor/inputMessagesFilterDocument/README.md) , [`inputMessagesFilterEmpty`](../../constructor/inputMessagesFilterEmpty/README.md) , [`inputMessagesFilterGif`](../../constructor/inputMessagesFilterGif/README.md) , [`inputMessagesFilterPhotos`](../../constructor/inputMessagesFilterPhotos/README.md) , [`inputMessagesFilterPhotoVideo`](../../constructor/inputMessagesFilterPhotoVideo/README.md) , [`inputMessagesFilterUrl`](../../constructor/inputMessagesFilterUrl/README.md) , [`inputMessagesFilterVideo`](../../constructor/inputMessagesFilterVideo/README.md) , [`inputNotifyChats`](../../constructor/inputNotifyChats/README.md) , [`inputNotifyPeer`](../../constructor/inputNotifyPeer/README.md) , [`inputNotifyUsers`](../../constructor/inputNotifyUsers/README.md) , [`inputPeerChat`](../../constructor/inputPeerChat/README.md) , [`inputPeerEmpty`](../../constructor/inputPeerEmpty/README.md) , [`inputPeerNotifySettings`](../../constructor/inputPeerNotifySettings/README.md) , [`inputPeerSelf`](../../constructor/inputPeerSelf/README.md) , [`inputPhoneContact`](../../constructor/inputPhoneContact/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md) , [`inputPhotoEmpty`](../../constructor/inputPhotoEmpty/README.md) , [`inputReportReasonChildAbuse`](../../constructor/inputReportReasonChildAbuse/README.md) , [`inputReportReasonOther`](../../constructor/inputReportReasonOther/README.md) , [`inputReportReasonPornography`](../../constructor/inputReportReasonPornography/README.md) , [`inputReportReasonSpam`](../../constructor/inputReportReasonSpam/README.md) , [`inputReportReasonViolence`](../../constructor/inputReportReasonViolence/README.md) , [`inputUserEmpty`](../../constructor/inputUserEmpty/README.md) , [`inputUserSelf`](../../constructor/inputUserSelf/README.md) , [`message`](../../constructor/message/README.md) , [`messageActionChatAddUser`](../../constructor/messageActionChatAddUser/README.md) , [`messageActionChatCreate`](../../constructor/messageActionChatCreate/README.md) , [`messageActionChatDeletePhoto`](../../constructor/messageActionChatDeletePhoto/README.md) , [`messageActionChatDeleteUser`](../../constructor/messageActionChatDeleteUser/README.md) , [`messageActionChatEditPhoto`](../../constructor/messageActionChatEditPhoto/README.md) , [`messageActionChatEditTitle`](../../constructor/messageActionChatEditTitle/README.md) , [`messageActionEmpty`](../../constructor/messageActionEmpty/README.md) , [`messageEmpty`](../../constructor/messageEmpty/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md) , [`messages.chatFull`](../../constructor/messages.chatFull/README.md) , [`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.dialogs`](../../constructor/messages.dialogs/README.md) , [`messages.dialogsSlice`](../../constructor/messages.dialogsSlice/README.md) , [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messageService`](../../constructor/messageService/README.md) , [`nearestDc`](../../constructor/nearestDc/README.md) , [`null`](../../constructor/null/README.md) , [`peerChat`](../../constructor/peerChat/README.md) , [`peerNotifySettings`](../../constructor/peerNotifySettings/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md) , [`peerUser`](../../constructor/peerUser/README.md) , [`photo`](../../constructor/photo/README.md) , [`photoCachedSize`](../../constructor/photoCachedSize/README.md) , [`photoEmpty`](../../constructor/photoEmpty/README.md) , [`photos.photo`](../../constructor/photos.photo/README.md) , [`photos.photos`](../../constructor/photos.photos/README.md) , [`photos.photosSlice`](../../constructor/photos.photosSlice/README.md) , [`photoSize`](../../constructor/photoSize/README.md) , [`photoSizeEmpty`](../../constructor/photoSizeEmpty/README.md) , [`storage.fileGif`](../../constructor/storage.fileGif/README.md) , [`storage.fileJpeg`](../../constructor/storage.fileJpeg/README.md) , [`storage.fileMov`](../../constructor/storage.fileMov/README.md) , [`storage.fileMp3`](../../constructor/storage.fileMp3/README.md) , [`storage.fileMp4`](../../constructor/storage.fileMp4/README.md) , [`storage.filePartial`](../../constructor/storage.filePartial/README.md) , [`storage.filePdf`](../../constructor/storage.filePdf/README.md) , [`storage.filePng`](../../constructor/storage.filePng/README.md) , [`storage.fileUnknown`](../../constructor/storage.fileUnknown/README.md) , [`storage.fileWebp`](../../constructor/storage.fileWebp/README.md) , [`true`](../../constructor/true/README.md) , [`updateChatParticipants`](../../constructor/updateChatParticipants/README.md) , [`updateChatUserTyping`](../../constructor/updateChatUserTyping/README.md) , [`updateDeleteMessages`](../../constructor/updateDeleteMessages/README.md) , [`updateMessageID`](../../constructor/updateMessageID/README.md) , [`updateNewAuthorization`](../../constructor/updateNewAuthorization/README.md) , [`updateNewMessage`](../../constructor/updateNewMessage/README.md) , [`updates`](../../constructor/updates/README.md) , [`updates.difference`](../../constructor/updates.difference/README.md) , [`updates.differenceEmpty`](../../constructor/updates.differenceEmpty/README.md) , [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md) , [`updates.state`](../../constructor/updates.state/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateUserName`](../../constructor/updateUserName/README.md) , [`updateUserStatus`](../../constructor/updateUserStatus/README.md) , [`updateUserTyping`](../../constructor/updateUserTyping/README.md) , [`upload.file`](../../constructor/upload.file/README.md) , [`userEmpty`](../../constructor/userEmpty/README.md) , [`userFull`](../../constructor/userFull/README.md) , [`userProfilePhoto`](../../constructor/userProfilePhoto/README.md) , [`userProfilePhotoEmpty`](../../constructor/userProfilePhotoEmpty/README.md) , [`userStatusEmpty`](../../constructor/userStatusEmpty/README.md) , [`userStatusOffline`](../../constructor/userStatusOffline/README.md) , [`userStatusOnline`](../../constructor/userStatusOnline/README.md) , [`wallPaper`](../../constructor/wallPaper/README.md)

## Types `+78`

### Added 78

`auth.CheckedPhone` , `ContactBlocked` , `contacts.ForeignLink` , `contacts.Link` , `contacts.MyLink` , `FileLocation` , `InputPeerNotifyEvents` , `InputPhotoCrop` , `InputVideo` , `messages.SentMessage` , `messages.StatedMessage` , `messages.StatedMessages` , `PeerNotifyEvents` , `Video`

[`auth.Authorization`](../../type/auth.Authorization/README.md) , [`auth.ExportedAuthorization`](../../type/auth.ExportedAuthorization/README.md) , [`auth.SentCode`](../../type/auth.SentCode/README.md) , [`Bool`](../../type/Bool/README.md) , [`Chat`](../../type/Chat/README.md) , [`ChatFull`](../../type/ChatFull/README.md) , [`ChatParticipant`](../../type/ChatParticipant/README.md) , [`ChatParticipants`](../../type/ChatParticipants/README.md) , [`ChatPhoto`](../../type/ChatPhoto/README.md) , [`Config`](../../type/Config/README.md) , [`Contact`](../../type/Contact/README.md) , [`contacts.Blocked`](../../type/contacts.Blocked/README.md) , [`contacts.Contacts`](../../type/contacts.Contacts/README.md) , [`contacts.ImportedContacts`](../../type/contacts.ImportedContacts/README.md) , [`ContactStatus`](../../type/ContactStatus/README.md) , [`DcOption`](../../type/DcOption/README.md) , [`Dialog`](../../type/Dialog/README.md) , [`Error`](../../type/Error/README.md) , [`GeoPoint`](../../type/GeoPoint/README.md) , [`help.AppUpdate`](../../type/help.AppUpdate/README.md) , [`help.InviteText`](../../type/help.InviteText/README.md) , [`ImportedContact`](../../type/ImportedContact/README.md) , [`InputChatPhoto`](../../type/InputChatPhoto/README.md) , [`InputContact`](../../type/InputContact/README.md) , [`InputFile`](../../type/InputFile/README.md) , [`InputFileLocation`](../../type/InputFileLocation/README.md) , [`InputGeoPoint`](../../type/InputGeoPoint/README.md) , [`InputMedia`](../../type/InputMedia/README.md) , [`InputNotifyPeer`](../../type/InputNotifyPeer/README.md) , [`InputPeer`](../../type/InputPeer/README.md) , [`InputPeerNotifySettings`](../../type/InputPeerNotifySettings/README.md) , [`InputPhoto`](../../type/InputPhoto/README.md) , [`InputUser`](../../type/InputUser/README.md) , [`Message`](../../type/Message/README.md) , [`MessageAction`](../../type/MessageAction/README.md) , [`MessageMedia`](../../type/MessageMedia/README.md) , [`messages.AffectedHistory`](../../type/messages.AffectedHistory/README.md) , [`messages.ChatFull`](../../type/messages.ChatFull/README.md) , [`messages.Chats`](../../type/messages.Chats/README.md) , [`messages.Dialogs`](../../type/messages.Dialogs/README.md) , [`messages.Messages`](../../type/messages.Messages/README.md) , [`MessagesFilter`](../../type/MessagesFilter/README.md) , [`NearestDc`](../../type/NearestDc/README.md) , [`Null`](../../type/Null/README.md) , [`Peer`](../../type/Peer/README.md) , [`PeerNotifySettings`](../../type/PeerNotifySettings/README.md) , [`PeerSettings`](../../type/PeerSettings/README.md) , [`Photo`](../../type/Photo/README.md) , [`photos.Photo`](../../type/photos.Photo/README.md) , [`photos.Photos`](../../type/photos.Photos/README.md) , [`PhotoSize`](../../type/PhotoSize/README.md) , [`ReportReason`](../../type/ReportReason/README.md) , [`storage.FileType`](../../type/storage.FileType/README.md) , [`True`](../../type/True/README.md) , [`Update`](../../type/Update/README.md) , [`Updates`](../../type/Updates/README.md) , [`updates.Difference`](../../type/updates.Difference/README.md) , [`updates.State`](../../type/updates.State/README.md) , [`upload.File`](../../type/upload.File/README.md) , [`User`](../../type/User/README.md) , [`UserFull`](../../type/UserFull/README.md) , [`UserProfilePhoto`](../../type/UserProfilePhoto/README.md) , [`UserStatus`](../../type/UserStatus/README.md) , [`WallPaper`](../../type/WallPaper/README.md)
