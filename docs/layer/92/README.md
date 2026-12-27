[Overview](../../README.md) / [Layers](../../layers.md) / Layer 92

# Layer 92

Compared with layer 91

* Date : 2019-01-17
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/47edb71a683d50ab0382d2d50c841bddcc25a49c/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 91](../../layer/91/README.md)
* Next : [Layer 93](../../layer/93/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/92/](https://tl.liveproto.dev/layer/92/)

## Constructors `+1 ~1`

### Added 1

```diff
+ photoStrippedSize#e0b0bc2e type:string bytes:bytes = PhotoSize;
```

[`photoStrippedSize`](../../constructor/photoStrippedSize/README.md)

### Changed 1

```diff
- messages.messagesSlice#b446ae3 count:int messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Messages;
+ messages.messagesSlice#a6c47aaa flags:# inexact:flags.1?true count:int messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Messages;
```

[`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md)
