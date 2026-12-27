[Overview](../../README.md) / [Layers](../../layers.md) / Layer 17

# Layer 17

Compared with layer 16

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/17.json)
* Files : `17.json`
* Previous : [Layer 16](../../layer/16/README.md)
* Next : [Layer 18](../../layer/18/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/17/](https://tl.liveproto.dev/layer/17/)

## Methods `+2 ~2 -1`

### Added 2

```diff
+ invokeWithLayer17#50858a19 {X:Type} query:!X = X;
+ messages.readMessageContents#354b5bc2 id:Vector<int> = Vector<int>;
```

[`messages.readMessageContents`](../../method/messages.readMessageContents/README.md)

### Changed 2

```diff
- messages.readHistory#b04f2510 peer:InputPeer max_id:int offset:int = messages.AffectedHistory;
+ messages.readHistory#eed884c6 peer:InputPeer max_id:int offset:int read_contents:Bool = messages.AffectedHistory;
- messages.setTyping#719839e9 peer:InputPeer typing:Bool = Bool;
+ messages.setTyping#a3825e50 peer:InputPeer action:SendMessageAction = Bool;
```

[`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.setTyping`](../../method/messages.setTyping/README.md)

### Removed 1

```diff
- invokeWithLayer16#cf5f0987 {X:Type} query:!X = X;
```

## Constructors `+10 ~5`

### Added 10

```diff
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
```

[`sendMessageCancelAction`](../../constructor/sendMessageCancelAction/README.md) , [`sendMessageChooseContactAction`](../../constructor/sendMessageChooseContactAction/README.md) , [`sendMessageGeoLocationAction`](../../constructor/sendMessageGeoLocationAction/README.md) , [`sendMessageRecordAudioAction`](../../constructor/sendMessageRecordAudioAction/README.md) , [`sendMessageRecordVideoAction`](../../constructor/sendMessageRecordVideoAction/README.md) , [`sendMessageTypingAction`](../../constructor/sendMessageTypingAction/README.md) , [`sendMessageUploadAudioAction`](../../constructor/sendMessageUploadAudioAction/README.md) , [`sendMessageUploadDocumentAction`](../../constructor/sendMessageUploadDocumentAction/README.md) , [`sendMessageUploadPhotoAction`](../../constructor/sendMessageUploadPhotoAction/README.md) , [`sendMessageUploadVideoAction`](../../constructor/sendMessageUploadVideoAction/README.md)

### Changed 5

```diff
- message#22eb6aba id:int from_id:int to_id:Peer out:Bool unread:Bool date:int message:string media:MessageMedia = Message;
+ message#567699b3 flags:int id:int from_id:int to_id:Peer date:int message:string media:MessageMedia = Message;
- messageForwarded#5f46804 id:int fwd_from_id:int fwd_date:int from_id:int to_id:Peer out:Bool unread:Bool date:int message:string media:MessageMedia = Message;
+ messageForwarded#a367e716 flags:int id:int fwd_from_id:int fwd_date:int from_id:int to_id:Peer date:int message:string media:MessageMedia = Message;
- messageService#9f8d60bb id:int from_id:int to_id:Peer out:Bool unread:Bool date:int action:MessageAction = Message;
+ messageService#1d86f70e flags:int id:int from_id:int to_id:Peer date:int action:MessageAction = Message;
- updateChatUserTyping#3c46cfe6 chat_id:int user_id:int = Update;
+ updateChatUserTyping#9a65ea1f chat_id:int user_id:int action:SendMessageAction = Update;
- updateUserTyping#6baa8508 user_id:int = Update;
+ updateUserTyping#5c486927 user_id:int action:SendMessageAction = Update;
```

[`message`](../../constructor/message/README.md) , [`messageService`](../../constructor/messageService/README.md) , [`updateChatUserTyping`](../../constructor/updateChatUserTyping/README.md) , [`updateUserTyping`](../../constructor/updateUserTyping/README.md)

## Types `+1`

### Added 1

[`SendMessageAction`](../../type/SendMessageAction/README.md)
