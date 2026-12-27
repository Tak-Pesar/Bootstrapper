[Overview](../../README.md) / [Layers](../../layers.md) / Layer 3

# Layer 3

Compared with layer 2

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/3.json)
* Files : `3.json`
* Previous : [Layer 2](../../layer/2/README.md)
* Next : [Layer 4](../../layer/4/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/3/](https://tl.liveproto.dev/layer/3/)

## Methods `+1 -1`

### Added 1

```diff
+ invokeWithLayer3#b7381028 {X:Type} query:!X = X;
```

### Removed 1

```diff
- invokeWithLayer2#289dd1f6 {X:Type} query:!X = X;
```

## Constructors `+3`

### Added 3

```diff
+ messages.sentMessageLink#e9db4a3f id:int date:int pts:int seq:int links:Vector<contacts.Link> = messages.SentMessage;
+ messages.statedMessageLink#a9af2881 message:Message chats:Vector<Chat> users:Vector<User> links:Vector<contacts.Link> pts:int seq:int = messages.StatedMessage;
+ messages.statedMessagesLinks#3e74f5c6 messages:Vector<Message> chats:Vector<Chat> users:Vector<User> links:Vector<contacts.Link> pts:int seq:int = messages.StatedMessages;
```
