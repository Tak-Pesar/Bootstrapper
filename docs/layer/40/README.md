[Overview](../../README.md) / [Layers](../../layers.md) / Layer 40

# Layer 40

Compared with layer 39

* Date : 2015-10-29
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/69f6a1ee79bbd4582c58e5d288d5b5e65da7c11b/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 39](../../layer/39/README.md)
* Next : [Layer 41](../../layer/41/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/40/](https://tl.liveproto.dev/layer/40/)

Layer 39 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+2 ~2`

### Added 2

```diff
+ messages.editChatAdmin#a9e69f2e chat_id:int user_id:InputUser is_admin:Bool = Bool;
+ messages.toggleChatAdmins#ec8bd9e1 chat_id:int enabled:Bool = Updates;
```

[`messages.editChatAdmin`](../../method/messages.editChatAdmin/README.md)

### Changed 2

```diff
- messages.deleteHistory#f4f8fb61 peer:InputPeer offset:int = messages.AffectedHistory;
+ messages.deleteHistory#b7c13bd9 peer:InputPeer max_id:int = messages.AffectedHistory;
- messages.readHistory#b04f2510 peer:InputPeer max_id:int offset:int = messages.AffectedHistory;
+ messages.readHistory#e306d3a peer:InputPeer max_id:int = messages.AffectedMessages;
```

[`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md)

## Constructors `+4 ~1`

### Added 4

```diff
+ chatParticipantAdmin#e2d6e436 user_id:int inviter_id:int date:int = ChatParticipant;
+ chatParticipantCreator#da13538a user_id:int = ChatParticipant;
+ updateChatAdmins#6e947941 chat_id:int enabled:Bool version:int = Update;
+ updateChatParticipantAdmin#b6901959 chat_id:int user_id:int is_admin:Bool version:int = Update;
```

[`chatParticipantAdmin`](../../constructor/chatParticipantAdmin/README.md) , [`chatParticipantCreator`](../../constructor/chatParticipantCreator/README.md) , [`updateChatParticipantAdmin`](../../constructor/updateChatParticipantAdmin/README.md)

### Changed 1

```diff
- chatParticipants#7841b415 chat_id:int admin_id:int participants:Vector<ChatParticipant> version:int = ChatParticipants;
+ chatParticipants#3f460fed chat_id:int participants:Vector<ChatParticipant> version:int = ChatParticipants;
```

[`chatParticipants`](../../constructor/chatParticipants/README.md)
