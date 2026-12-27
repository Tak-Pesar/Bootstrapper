[Overview](../../README.md) / [Layers](../../layers.md) / Layer 37

# Layer 37

Compared with layer 36

* Date : 2015-09-10
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/7bc27ba0bf20a7430b77f41155b88d1d3da76317/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 36](../../layer/36/README.md)
* Next : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/37/](https://tl.liveproto.dev/layer/37/)

## Methods `+1`

### Added 1

```diff
+ messages.reportSpam#cf1592db peer:InputPeer = Bool;
```

[`messages.reportSpam`](../../method/messages.reportSpam/README.md)

## Constructors `~3`

### Changed 3

```diff
- chatParticipantsForbidden#fd2bb8a chat_id:int = ChatParticipants;
+ chatParticipantsForbidden#fc900c2b flags:# chat_id:int self_participant:flags.0?ChatParticipant = ChatParticipants;
- updateChatParticipantAdd#3a0eeb22 chat_id:int user_id:int inviter_id:int version:int = Update;
+ updateChatParticipantAdd#ea4b0e5c chat_id:int user_id:int inviter_id:int date:int version:int = Update;
- updateWebPage#2cc36971 webpage:WebPage = Update;
+ updateWebPage#7f891213 webpage:WebPage pts:int pts_count:int = Update;
```

[`chatParticipantsForbidden`](../../constructor/chatParticipantsForbidden/README.md) , [`updateChatParticipantAdd`](../../constructor/updateChatParticipantAdd/README.md) , [`updateWebPage`](../../constructor/updateWebPage/README.md)
