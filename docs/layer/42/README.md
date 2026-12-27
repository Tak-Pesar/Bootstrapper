[Overview](../../README.md) / [Layers](../../layers.md) / Layer 42

# Layer 42

Compared with layer 41

* Date : 2015-11-19
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/583c0e590459f78508cfc2f793f3db03b80a215b/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 41](../../layer/41/README.md)
* Next : [Layer 43](../../layer/43/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/42/](https://tl.liveproto.dev/layer/42/)

## Methods `~2`

### Changed 2

```diff
- channels.editAdmin#52b16962 channel:InputChannel user_id:InputUser role:ChannelParticipantRole = Bool;
+ channels.editAdmin#eb7611d0 channel:InputChannel user_id:InputUser role:ChannelParticipantRole = Updates;
- messages.getDialogs#859b3d3c offset:int limit:int = messages.Dialogs;
+ messages.getDialogs#6b47f94d offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
```

[`channels.editAdmin`](../../method/channels.editAdmin/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md)

## Constructors `~1`

### Changed 1

```diff
- channelMessagesFilter#cd77d957 flags:# important_only:flags.0?true ranges:Vector<MessageRange> = ChannelMessagesFilter;
+ channelMessagesFilter#cd77d957 flags:# important_only:flags.0?true exclude_new_messages:flags.1?true ranges:Vector<MessageRange> = ChannelMessagesFilter;
```

[`channelMessagesFilter`](../../constructor/channelMessagesFilter/README.md)
