[Overview](../../README.md) / [Layers](../../layers.md) / Layer 126

# Layer 126

Compared with layer 125

* Date : 2021-03-20
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a82d1e863e41d169d2981f6856a01ec595928730/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 125](../../layer/125/README.md)
* Next : [Layer 127](../../layer/127/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/126/](https://tl.liveproto.dev/layer/126/)

## Methods `~2`

### Changed 2

```diff
- channels.editBanned#72796912 channel:InputChannel user_id:InputUser banned_rights:ChatBannedRights = Updates;
+ channels.editBanned#96e6cd81 channel:InputChannel participant:InputPeer banned_rights:ChatBannedRights = Updates;
- channels.getParticipant#546dd7a6 channel:InputChannel user_id:InputUser = channels.ChannelParticipant;
+ channels.getParticipant#a0ab6cc6 channel:InputChannel participant:InputPeer = channels.ChannelParticipant;
```

[`channels.editBanned`](../../method/channels.editBanned/README.md) , [`channels.getParticipant`](../../method/channels.getParticipant/README.md)

## Constructors `~4`

### Changed 4

```diff
- channelParticipantBanned#1c0facaf flags:# left:flags.0?true user_id:int kicked_by:int date:int banned_rights:ChatBannedRights = ChannelParticipant;
+ channelParticipantBanned#50a1dfd6 flags:# left:flags.0?true peer:Peer kicked_by:int date:int banned_rights:ChatBannedRights = ChannelParticipant;
- channelParticipantLeft#c3c6796b user_id:int = ChannelParticipant;
+ channelParticipantLeft#1b03f006 peer:Peer = ChannelParticipant;
- channels.channelParticipant#d0d9b163 participant:ChannelParticipant users:Vector<User> = channels.ChannelParticipant;
+ channels.channelParticipant#dfb80317 participant:ChannelParticipant chats:Vector<Chat> users:Vector<User> = channels.ChannelParticipant;
- channels.channelParticipants#f56ee2a8 count:int participants:Vector<ChannelParticipant> users:Vector<User> = channels.ChannelParticipants;
+ channels.channelParticipants#9ab0feaf count:int participants:Vector<ChannelParticipant> chats:Vector<Chat> users:Vector<User> = channels.ChannelParticipants;
```

[`channelParticipantBanned`](../../constructor/channelParticipantBanned/README.md) , [`channelParticipantLeft`](../../constructor/channelParticipantLeft/README.md) , [`channels.channelParticipant`](../../constructor/channels.channelParticipant/README.md) , [`channels.channelParticipants`](../../constructor/channels.channelParticipants/README.md)
