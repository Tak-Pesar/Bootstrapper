[Overview](../../README.md) / [Layers](../../layers.md) / Layer 8

# Layer 8

Compared with layer 7

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/8.json)
* Files : `8.json`
* Previous : [Layer 7](../../layer/7/README.md)
* Next : [Layer 9](../../layer/9/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/8/](https://tl.liveproto.dev/layer/8/)

## Methods `+12 ~1 -1`

### Added 12

```diff
+ invokeWithLayer8#e9abd9fd {X:Type} query:!X = X;
+ messages.acceptEncryption#3dbc0415 peer:InputEncryptedChat g_b:bytes key_fingerprint:long = EncryptedChat;
+ messages.discardEncryption#edd923c5 chat_id:int = Bool;
+ messages.getDhConfig#26cf8950 version:int random_length:int = messages.DhConfig;
+ messages.readEncryptedHistory#7f4b690a peer:InputEncryptedChat max_date:int = Bool;
+ messages.receivedQueue#55a5bb66 max_qts:int = Vector<long>;
+ messages.reportEncryptedSpam#4b0c8c0f peer:InputEncryptedChat = Bool;
+ messages.requestEncryption#f64daf43 user_id:InputUser random_id:int g_a:bytes = EncryptedChat;
+ messages.sendEncrypted#a9776773 peer:InputEncryptedChat random_id:long data:bytes = messages.SentEncryptedMessage;
+ messages.sendEncryptedFile#9a901b66 peer:InputEncryptedChat random_id:long data:bytes file:InputEncryptedFile = messages.SentEncryptedMessage;
+ messages.sendEncryptedService#32d439a4 peer:InputEncryptedChat random_id:long data:bytes = messages.SentEncryptedMessage;
+ messages.setEncryptedTyping#791451ed peer:InputEncryptedChat typing:Bool = Bool;
```

[`messages.acceptEncryption`](../../method/messages.acceptEncryption/README.md) , [`messages.discardEncryption`](../../method/messages.discardEncryption/README.md) , [`messages.getDhConfig`](../../method/messages.getDhConfig/README.md) , [`messages.readEncryptedHistory`](../../method/messages.readEncryptedHistory/README.md) , [`messages.receivedQueue`](../../method/messages.receivedQueue/README.md) , [`messages.reportEncryptedSpam`](../../method/messages.reportEncryptedSpam/README.md) , [`messages.requestEncryption`](../../method/messages.requestEncryption/README.md) , [`messages.sendEncrypted`](../../method/messages.sendEncrypted/README.md) , [`messages.sendEncryptedFile`](../../method/messages.sendEncryptedFile/README.md) , [`messages.sendEncryptedService`](../../method/messages.sendEncryptedService/README.md) , [`messages.setEncryptedTyping`](../../method/messages.setEncryptedTyping/README.md)

### Changed 1

```diff
- updates.getDifference#5b36855a pts:int date:int = updates.Difference;
+ updates.getDifference#a041495 pts:int date:int qts:int = updates.Difference;
```

[`updates.getDifference`](../../method/updates.getDifference/README.md)

### Removed 1

```diff
- invokeWithLayer7#a5be56d3 {X:Type} query:!X = X;
```

## Constructors `+22 ~3`

### Added 22

```diff
+ encryptedChat#6601d14f id:int access_hash:long date:int admin_id:int participant_id:int g_a_or_b:bytes nonce:bytes key_fingerprint:long = EncryptedChat;
+ encryptedChatDiscarded#13d6dd27 id:int = EncryptedChat;
+ encryptedChatEmpty#ab7ec0a0 id:int = EncryptedChat;
+ encryptedChatRequested#fda9a7b7 id:int access_hash:long date:int admin_id:int participant_id:int g_a:bytes nonce:bytes = EncryptedChat;
+ encryptedChatWaiting#3bf703dc id:int access_hash:long date:int admin_id:int participant_id:int = EncryptedChat;
+ encryptedFile#4a70994c id:long access_hash:long size:int dc_id:int key_fingerprint:int = EncryptedFile;
+ encryptedFileEmpty#c21f497e = EncryptedFile;
+ encryptedMessage#ed18c118 random_id:long chat_id:int date:int bytes:bytes file:EncryptedFile = EncryptedMessage;
+ encryptedMessageService#23734b06 random_id:long chat_id:int date:int bytes:bytes = EncryptedMessage;
+ inputEncryptedChat#f141b5e1 chat_id:int access_hash:long = InputEncryptedChat;
+ inputEncryptedFile#5a17b5e5 id:long access_hash:long = InputEncryptedFile;
+ inputEncryptedFileEmpty#1837c364 = InputEncryptedFile;
+ inputEncryptedFileLocation#f5235d55 id:long access_hash:long = InputFileLocation;
+ inputEncryptedFileUploaded#64bd0306 id:long parts:int md5_checksum:string key_fingerprint:int = InputEncryptedFile;
+ messages.dhConfig#2c221edd g:int p:bytes version:int random:bytes = messages.DhConfig;
+ messages.dhConfigNotModified#c0e24635 random:bytes = messages.DhConfig;
+ messages.sentEncryptedFile#9493ff32 date:int file:EncryptedFile = messages.SentEncryptedMessage;
+ messages.sentEncryptedMessage#560f8935 date:int = messages.SentEncryptedMessage;
+ updateEncryptedChatTyping#1710f156 chat_id:int = Update;
+ updateEncryptedMessagesRead#38fe25b7 chat_id:int max_date:int date:int = Update;
+ updateEncryption#b4a2e88d chat:EncryptedChat date:int = Update;
+ updateNewEncryptedMessage#12bcbd9a message:EncryptedMessage qts:int = Update;
```

[`encryptedChat`](../../constructor/encryptedChat/README.md) , [`encryptedChatDiscarded`](../../constructor/encryptedChatDiscarded/README.md) , [`encryptedChatEmpty`](../../constructor/encryptedChatEmpty/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`encryptedChatWaiting`](../../constructor/encryptedChatWaiting/README.md) , [`encryptedFile`](../../constructor/encryptedFile/README.md) , [`encryptedFileEmpty`](../../constructor/encryptedFileEmpty/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`encryptedMessageService`](../../constructor/encryptedMessageService/README.md) , [`inputEncryptedChat`](../../constructor/inputEncryptedChat/README.md) , [`inputEncryptedFile`](../../constructor/inputEncryptedFile/README.md) , [`inputEncryptedFileEmpty`](../../constructor/inputEncryptedFileEmpty/README.md) , [`inputEncryptedFileLocation`](../../constructor/inputEncryptedFileLocation/README.md) , [`inputEncryptedFileUploaded`](../../constructor/inputEncryptedFileUploaded/README.md) , [`messages.dhConfig`](../../constructor/messages.dhConfig/README.md) , [`messages.dhConfigNotModified`](../../constructor/messages.dhConfigNotModified/README.md) , [`messages.sentEncryptedFile`](../../constructor/messages.sentEncryptedFile/README.md) , [`messages.sentEncryptedMessage`](../../constructor/messages.sentEncryptedMessage/README.md) , [`updateEncryptedChatTyping`](../../constructor/updateEncryptedChatTyping/README.md) , [`updateEncryptedMessagesRead`](../../constructor/updateEncryptedMessagesRead/README.md) , [`updateEncryption`](../../constructor/updateEncryption/README.md) , [`updateNewEncryptedMessage`](../../constructor/updateNewEncryptedMessage/README.md)

### Changed 3

```diff
- updates.difference#8adb0077 new_messages:Vector<Message> other_updates:Vector<Update> chats:Vector<Chat> users:Vector<User> state:updates.State = updates.Difference;
+ updates.difference#f49ca0 new_messages:Vector<Message> new_encrypted_messages:Vector<EncryptedMessage> other_updates:Vector<Update> chats:Vector<Chat> users:Vector<User> state:updates.State = updates.Difference;
- updates.differenceSlice#c5e839b4 new_messages:Vector<Message> other_updates:Vector<Update> chats:Vector<Chat> users:Vector<User> intermediate_state:updates.State = updates.Difference;
+ updates.differenceSlice#a8fb1981 new_messages:Vector<Message> new_encrypted_messages:Vector<EncryptedMessage> other_updates:Vector<Update> chats:Vector<Chat> users:Vector<User> intermediate_state:updates.State = updates.Difference;
- updates.state#a0d9c0c pts:int date:int seq:int unread_count:int = updates.State;
+ updates.state#a56c2a3e pts:int qts:int date:int seq:int unread_count:int = updates.State;
```

[`updates.difference`](../../constructor/updates.difference/README.md) , [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md) , [`updates.state`](../../constructor/updates.state/README.md)

## Types `+7`

### Added 7

[`EncryptedChat`](../../type/EncryptedChat/README.md) , [`EncryptedFile`](../../type/EncryptedFile/README.md) , [`EncryptedMessage`](../../type/EncryptedMessage/README.md) , [`InputEncryptedChat`](../../type/InputEncryptedChat/README.md) , [`InputEncryptedFile`](../../type/InputEncryptedFile/README.md) , [`messages.DhConfig`](../../type/messages.DhConfig/README.md) , [`messages.SentEncryptedMessage`](../../type/messages.SentEncryptedMessage/README.md)
