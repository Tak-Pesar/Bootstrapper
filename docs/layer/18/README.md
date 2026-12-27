[Overview](../../README.md) / [Layers](../../layers.md) / Layer 18

# Layer 18

Compared with layer 15

* Date : 2014-10-22
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/30ae07308075d119b21060697231f99cbef8f89c/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 15](../../layer/15/README.md)
* Next : [Layer 19](../../layer/19/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/18/](https://tl.liveproto.dev/layer/18/)

## Methods `+7 ~2`

### Added 7

```diff
+ account.checkUsername#2714d86c username:string = Bool;
+ account.updateUsername#3e0bdd7c username:string = User;
+ auth.bindTempAuthKey#cdd42a05 perm_auth_key_id:long nonce:long expires_at:int encrypted_message:bytes = Bool;
+ auth.sendSms#da9f3e8 phone_number:string phone_code_hash:string = Bool;
+ contacts.exportCard#84e53737 = Vector<int>;
+ contacts.importCard#4fe196fe export_card:Vector<int> = User;
+ messages.readMessageContents#354b5bc2 id:Vector<int> = Vector<int>;
```

[`account.checkUsername`](../../method/account.checkUsername/README.md) , [`account.updateUsername`](../../method/account.updateUsername/README.md) , [`auth.bindTempAuthKey`](../../method/auth.bindTempAuthKey/README.md) , [`messages.readMessageContents`](../../method/messages.readMessageContents/README.md)

### Changed 2

```diff
- messages.readHistory#b04f2510 peer:InputPeer max_id:int offset:int = messages.AffectedHistory;
+ messages.readHistory#eed884c6 peer:InputPeer max_id:int offset:int read_contents:Bool = messages.AffectedHistory;
- messages.setTyping#719839e9 peer:InputPeer typing:Bool = Bool;
+ messages.setTyping#a3825e50 peer:InputPeer action:SendMessageAction = Bool;
```

[`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.setTyping`](../../method/messages.setTyping/README.md)

## Constructors `+12 ~11 -16`

### Added 12

```diff
+ auth.sentAppCode#e325edcf phone_registered:Bool phone_code_hash:string send_call_timeout:int is_password:Bool = auth.SentCode;
+ sendMessageCancelAction#fd5ec8f5 = SendMessageAction;
+ sendMessageChooseContactAction#628cbc6f = SendMessageAction;
+ sendMessageGeoLocationAction#176f8ba1 = SendMessageAction;
+ sendMessageRecordAudioAction#d52f73f7 = SendMessageAction;
+ sendMessageRecordVideoAction#a187d66f = SendMessageAction;
+ sendMessageTypingAction#16bf744e = SendMessageAction;
+ sendMessageUploadAudioAction#e6ac8a6f = SendMessageAction;
+ sendMessageUploadDocumentAction#8faee98e = SendMessageAction;
+ sendMessageUploadPhotoAction#990a3c1a = SendMessageAction;
+ sendMessageUploadVideoAction#92042ff7 = SendMessageAction;
+ updateServiceNotification#382dd3e4 type:string message:string media:MessageMedia popup:Bool = Update;
```

[`sendMessageCancelAction`](../../constructor/sendMessageCancelAction/README.md) , [`sendMessageChooseContactAction`](../../constructor/sendMessageChooseContactAction/README.md) , [`sendMessageGeoLocationAction`](../../constructor/sendMessageGeoLocationAction/README.md) , [`sendMessageRecordAudioAction`](../../constructor/sendMessageRecordAudioAction/README.md) , [`sendMessageRecordVideoAction`](../../constructor/sendMessageRecordVideoAction/README.md) , [`sendMessageTypingAction`](../../constructor/sendMessageTypingAction/README.md) , [`sendMessageUploadAudioAction`](../../constructor/sendMessageUploadAudioAction/README.md) , [`sendMessageUploadDocumentAction`](../../constructor/sendMessageUploadDocumentAction/README.md) , [`sendMessageUploadPhotoAction`](../../constructor/sendMessageUploadPhotoAction/README.md) , [`sendMessageUploadVideoAction`](../../constructor/sendMessageUploadVideoAction/README.md) , [`updateServiceNotification`](../../constructor/updateServiceNotification/README.md)

### Changed 11

```diff
- message#22eb6aba id:int from_id:int to_id:Peer out:Bool unread:Bool date:int message:string media:MessageMedia = Message;
+ message#567699b3 flags:int id:int from_id:int to_id:Peer date:int message:string media:MessageMedia = Message;
- messageForwarded#5f46804 id:int fwd_from_id:int fwd_date:int from_id:int to_id:Peer out:Bool unread:Bool date:int message:string media:MessageMedia = Message;
+ messageForwarded#a367e716 flags:int id:int fwd_from_id:int fwd_date:int from_id:int to_id:Peer date:int message:string media:MessageMedia = Message;
- messageService#9f8d60bb id:int from_id:int to_id:Peer out:Bool unread:Bool date:int action:MessageAction = Message;
+ messageService#1d86f70e flags:int id:int from_id:int to_id:Peer date:int action:MessageAction = Message;
- updateChatUserTyping#3c46cfe6 chat_id:int user_id:int = Update;
+ updateChatUserTyping#9a65ea1f chat_id:int user_id:int action:SendMessageAction = Update;
- updateUserName#da22d9ad user_id:int first_name:string last_name:string = Update;
+ updateUserName#a7332b73 user_id:int first_name:string last_name:string username:string = Update;
- updateUserTyping#6baa8508 user_id:int = Update;
+ updateUserTyping#5c486927 user_id:int action:SendMessageAction = Update;
- userContact#f2fb8319 id:int first_name:string last_name:string access_hash:long phone:string photo:UserProfilePhoto status:UserStatus = User;
+ userContact#cab35e18 id:int first_name:string last_name:string username:string access_hash:long phone:string photo:UserProfilePhoto status:UserStatus = User;
- userDeleted#b29ad7cc id:int first_name:string last_name:string = User;
+ userDeleted#d6016d7a id:int first_name:string last_name:string username:string = User;
- userForeign#5214c89d id:int first_name:string last_name:string access_hash:long photo:UserProfilePhoto status:UserStatus = User;
+ userForeign#75cf7a8 id:int first_name:string last_name:string username:string access_hash:long photo:UserProfilePhoto status:UserStatus = User;
- userRequest#22e8ceb0 id:int first_name:string last_name:string access_hash:long phone:string photo:UserProfilePhoto status:UserStatus = User;
+ userRequest#d9ccc4ef id:int first_name:string last_name:string username:string access_hash:long phone:string photo:UserProfilePhoto status:UserStatus = User;
- userSelf#720535ec id:int first_name:string last_name:string phone:string photo:UserProfilePhoto status:UserStatus inactive:Bool = User;
+ userSelf#7007b451 id:int first_name:string last_name:string username:string phone:string photo:UserProfilePhoto status:UserStatus inactive:Bool = User;
```

[`message`](../../constructor/message/README.md) , [`messageService`](../../constructor/messageService/README.md) , [`updateChatUserTyping`](../../constructor/updateChatUserTyping/README.md) , [`updateUserName`](../../constructor/updateUserName/README.md) , [`updateUserTyping`](../../constructor/updateUserTyping/README.md)

### Removed 16

```diff
- decryptedMessage#1f814f1f random_id:long random_bytes:bytes message:string media:DecryptedMessageMedia = DecryptedMessage;
- decryptedMessageActionDeleteMessages#65614304 random_ids:Vector<long> = DecryptedMessageAction;
- decryptedMessageActionFlushHistory#6719e45c = DecryptedMessageAction;
- decryptedMessageActionNotifyLayer#f3048883 layer:int = DecryptedMessageAction;
- decryptedMessageActionReadMessages#c4f40be random_ids:Vector<long> = DecryptedMessageAction;
- decryptedMessageActionScreenshotMessages#8ac1f475 random_ids:Vector<long> = DecryptedMessageAction;
- decryptedMessageActionSetMessageTTL#a1733aec ttl_seconds:int = DecryptedMessageAction;
- decryptedMessageLayer#99a438cf layer:int message:DecryptedMessage = DecryptedMessageLayer;
- decryptedMessageMediaAudio#57e0a9cb duration:int mime_type:string size:int key:bytes iv:bytes = DecryptedMessageMedia;
- decryptedMessageMediaContact#588a0a97 phone_number:string first_name:string last_name:string user_id:int = DecryptedMessageMedia;
- decryptedMessageMediaDocument#b095434b thumb:bytes thumb_w:int thumb_h:int file_name:string mime_type:string size:int key:bytes iv:bytes = DecryptedMessageMedia;
- decryptedMessageMediaEmpty#89f5c4a = DecryptedMessageMedia;
- decryptedMessageMediaGeoPoint#35480a59 lat:double long:double = DecryptedMessageMedia;
- decryptedMessageMediaPhoto#32798a8c thumb:bytes thumb_w:int thumb_h:int w:int h:int size:int key:bytes iv:bytes = DecryptedMessageMedia;
- decryptedMessageMediaVideo#524a415d thumb:bytes thumb_w:int thumb_h:int duration:int mime_type:string w:int h:int size:int key:bytes iv:bytes = DecryptedMessageMedia;
- decryptedMessageService#aa48327d random_id:long random_bytes:bytes action:DecryptedMessageAction = DecryptedMessage;
```

## Types `+1 -4`

### Added 1

[`SendMessageAction`](../../type/SendMessageAction/README.md)

### Removed 4

`DecryptedMessage` , `DecryptedMessageAction` , `DecryptedMessageLayer` , `DecryptedMessageMedia`
